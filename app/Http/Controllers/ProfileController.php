<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function __construct(private GoogleDriveService $driveService)
    {
    }
    /**
     * Show the profile settings page
     */
    public function settings()
    {
        $user = Auth::user();

        // Return different profile views based on user role
        if ($user->role === 'instructor') {
            return view('profile.instructor-settings', compact('user'));
        } else {
            return view('profile.student-settings', compact('user'));
        }
    }

    /**
     * Update user profile information
     */
    public function update(Request $request)
    {
    /** @var User $user */
    $user = Auth::user();

        // Debug log
        Log::info('Profile update request', [
            'user_id' => $user->id,
            'role' => $user->role,
            'has_file' => $request->hasFile('profile_photo'),
            'files' => $request->allFiles()
        ]);

        // Base validation rules - excluding protected fields (email, names, IDs)
        $rules = [
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ];

        // Add student-specific validation rules (excluding student_id which is protected)
        if ($user->role === 'student') {
            $rules = array_merge($rules, [
                'year_of_study' => 'nullable|integer|min:1|max:8',
                'email_notifications' => 'nullable|boolean',
                'assignment_reminders' => 'nullable|boolean',
            ]);
        }

        // Add instructor-specific validation rules (excluding employee_id which is protected)
        if ($user->role === 'instructor') {
            $rules = array_merge($rules, [
                'title' => 'nullable|string|max:50',
                'specialization' => 'nullable|string|max:255',
                'office_hours' => 'nullable|string|max:255',
                'research_interests' => 'nullable|string|max:1000',
            ]);
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the errors below.');
        }

        try {
            DB::beginTransaction();

            // Update basic profile fields (excluding protected fields)
            // Protected fields: first_name, last_name, email, student_id, employee_id
            $user->phone = $request->phone;
            $user->department = $request->department;
            $user->bio = $request->bio;
            $user->date_of_birth = $request->date_of_birth;
            $user->gender = $request->gender;

            // Handle profile photo upload => attempt Google Drive first, fallback local
            if ($request->hasFile('profile_photo')) {
                Log::info('Profile photo upload attempt', [
                    'user_id' => $user->id,
                    'file_name' => $request->file('profile_photo')->getClientOriginalName(),
                    'file_size' => $request->file('profile_photo')->getSize(),
                    'mime_type' => $request->file('profile_photo')->getMimeType()
                ]);

                // Validate file
                $file = $request->file('profile_photo');
                if (!$file->isValid()) {
                    Log::error('Invalid file uploaded', ['user_id' => $user->id]);
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Invalid file uploaded.');
                }

                $oldLocalPath = $user->profile_photo;
                $oldDriveId = $user->profile_photo_drive_id;

                $driveFolderId = config('services.google.profile_photos_folder_id');

                $uploadedToDrive = null;
                $driveAttempted = false;
                if ($driveFolderId && $this->driveService->isConfigured()) {
                    $driveAttempted = true;
                    $uploadedToDrive = $this->driveService->uploadFile(
                        $file,
                        'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension(),
                        $driveFolderId
                    );
                    Log::info('Drive upload result', [
                        'user_id' => $user->id,
                        'attempted' => true,
                        'res' => $uploadedToDrive
                    ]);
                } else {
                    Log::notice('Drive upload skipped (missing folder id or not configured)', [
                        'user_id' => $user->id,
                        'folder_id_present' => (bool) $driveFolderId,
                        'configured' => method_exists($this->driveService, 'isConfigured') ? $this->driveService->isConfigured() : null
                    ]);
                }

                if ($uploadedToDrive && ($uploadedToDrive['success'] ?? false)) {
                    // Make file public
                    $makePublic = $this->driveService->makeFilePublic($uploadedToDrive['file_id']);
                    if (!($makePublic['success'] ?? false)) {
                        Log::warning('Failed to make profile photo public', ['user_id' => $user->id, 'file_id' => $uploadedToDrive['file_id'], 'error' => $makePublic['error'] ?? null]);
                    }

                    $user->profile_photo_drive_id = $uploadedToDrive['file_id'];
                    $user->profile_photo_url = $uploadedToDrive['web_view_link'] ?? $uploadedToDrive['web_content_link'] ?? null;
                    $user->profile_photo = null; // clear local path if previously used

                    Log::info('Profile photo uploaded to Google Drive', [
                        'user_id' => $user->id,
                        'drive_file_id' => $uploadedToDrive['file_id'],
                        'drive_url' => $user->profile_photo_url
                    ]);

                    // Optionally delete old local file
                    if ($oldLocalPath && Storage::disk('public')->exists($oldLocalPath)) {
                        try { Storage::disk('public')->delete($oldLocalPath); } catch(\Exception $e) {}
                    }
                    // (We intentionally do not delete old drive file now to keep history – could add later)
                } else {
                    if ($driveAttempted) {
                        Log::warning('Drive upload failed, using local fallback', [
                            'user_id' => $user->id,
                            'error' => $uploadedToDrive['error'] ?? null
                        ]);
                    }
                    // Fallback to local storage if Drive failed or skipped
                    $photoPath = $file->store('profile-photos', 'public');
                    if (!$photoPath) {
                        Log::error('Failed to store profile photo (drive + local failed)', ['user_id' => $user->id]);
                        DB::rollBack();
                        return redirect()->back()->with('error', 'Failed to upload profile photo.');
                    }
                    $user->profile_photo = $photoPath;
                    $user->profile_photo_drive_id = null;
                    $user->profile_photo_url = null;
                    if ($oldLocalPath && $oldLocalPath !== $photoPath && Storage::disk('public')->exists($oldLocalPath)) {
                        try { Storage::disk('public')->delete($oldLocalPath); } catch(\Exception $e) {}
                    }
                }
            }

            // Update student-specific fields (excluding protected student_id)
            if ($user->role === 'student') {
                $user->year_of_study = $request->year_of_study;
                $user->email_notifications = $request->has('email_notifications') ? 1 : 0;
                $user->assignment_reminders = $request->has('assignment_reminders') ? 1 : 0;
            }

            // Update instructor-specific fields (excluding protected employee_id)
            if ($user->role === 'instructor') {
                $user->title = $request->title;
                $user->specialization = $request->specialization;
                $user->office_hours = $request->office_hours;
                $user->research_interests = $request->research_interests;
            }

            $user->save();

            // Commit the transaction
            DB::commit();

            Log::info('Profile updated successfully', ['user_id' => $user->id]);
            return redirect()->back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();

            Log::error('Profile update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Failed to update profile: ' . $e->getMessage());
        }
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
    /** @var User $user */
    $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'password')
                ->with('error', 'Please fix the password errors below.');
        }

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Current password is incorrect.'], 'password')
                ->with('error', 'Current password is incorrect.');
        }

        try {
            $user->password = Hash::make($request->password);
            $user->save();

            return redirect()->back()->with('success', 'Password updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update password. Please try again.');
        }
    }

    /**
     * Update user preferences
     */
    public function updatePreferences(Request $request)
    {
    /** @var User $user */
    $user = Auth::user();

        try {
            $preferences = [
                'learning_style' => $request->learning_style,
                'study_time_preference' => $request->study_time_preference,
                'notifications' => $request->notifications ?? [],
                'teaching_methods' => $request->teaching_methods ?? [],
                'assessment_methods' => $request->assessment_methods ?? [],
                'communication_methods' => $request->communication_methods ?? [],
                'response_time' => $request->response_time,
            ];

            $user->preferences = $preferences;
            $user->save();

            return redirect()->back()->with('success', 'Preferences updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update preferences. Please try again.');
        }
    }

    /**
     * Update course settings (for instructors)
     */
    public function updateCourseSettings(Request $request)
    {
    /** @var User $user */
    $user = Auth::user();

        // Only allow instructors to update course settings
        if ($user->role !== 'instructor') {
            return redirect()->back()->with('error', 'Access denied.');
        }

        $validator = Validator::make($request->all(), [
            'default_grade_scale' => 'required|string|in:percentage,letter,gpa,points',
            'default_assignment_duration' => 'required|integer|min:1|max:365',
            'default_exam_duration' => 'required|integer|min:15|max:480',
            'late_penalty' => 'nullable|integer|min:0|max:100',
            'response_time' => 'nullable|string|in:same_day,24_hours,48_hours,72_hours,week',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Please fix the errors below.');
        }

        try {
            $courseSettings = [
                'default_grade_scale' => $request->default_grade_scale,
                'default_assignment_duration' => $request->default_assignment_duration,
                'default_exam_duration' => $request->default_exam_duration,
                'late_penalty' => $request->late_penalty,
                'allow_late_submissions' => $request->has('allow_late_submissions'),
                'randomize_questions' => $request->has('randomize_questions'),
                'show_results_immediately' => $request->has('show_results_immediately'),
                'response_time' => $request->response_time,
                'course_notifications' => $request->course_notifications ?? [],
            ];

            // Store course settings in user course_settings JSON column
            $user->course_settings = $courseSettings;
            $user->save();

            return redirect()->back()->with('success', 'Course settings updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update course settings. Please try again.');
        }
    }

    /**
     * Update student ID (limited to 2 updates)
     */
    public function updateStudentId(Request $request)
    {
    /** @var User $user */
    $user = Auth::user();

        // Only students can update student ID
        if ($user->role !== 'student') {
            return redirect()->back()->with('error', 'Only students can update student ID.');
        }

        // Check if user has exceeded update limit
        if ($user->student_id_update_count >= 2) {
            return redirect()->back()->with('error', 'You have reached the maximum limit of 2 student ID updates.');
        }

        $request->validate([
            'user_id' => 'required|string|max:50|unique:users,user_id,' . $user->id,
        ]);

        try {
            DB::beginTransaction();

            // Update student ID and increment counter
            $user->user_id = $request->user_id;
            $user->student_id_update_count = $user->student_id_update_count + 1;
            $user->save();

            DB::commit();

            $remainingUpdates = 2 - $user->student_id_update_count;
            $message = "Student ID updated successfully! You have {$remainingUpdates} updates remaining.";

            Log::info('Student ID updated', [
                'user_id' => $user->id,
                'new_student_id' => $request->user_id,
                'update_count' => $user->student_id_update_count
            ]);

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Student ID update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()->with('error', 'Failed to update student ID. Please try again.');
        }
    }
}
