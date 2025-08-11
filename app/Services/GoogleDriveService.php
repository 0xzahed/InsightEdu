<?php

namespace App\Services;

use Google\Client as Google_Client;
use Google\Service\Drive as Google_Service_Drive;
use Google\Service\Drive\DriveFile as Google_Service_Drive_DriveFile;
use Google\Service\Drive\Permission as Google_Service_Drive_Permission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Exception;

class GoogleDriveService
{
    private $client;
    private $service;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect'));
        $this->client->setAccessType('offline');
        $this->client->setApprovalPrompt('force');
        $this->client->addScope('https://www.googleapis.com/auth/drive');

        // Only set access token if Google credentials are properly configured
        if ($this->isGoogleCredentialsConfigured()) {
            // Set refresh token if available
            if (config('services.google.refresh_token') && config('services.google.refresh_token') !== 'your_refresh_token_here') {
                // Try to refresh the access token
                try {
                    $accessToken = $this->client->fetchAccessTokenWithRefreshToken(config('services.google.refresh_token'));
                    if (isset($accessToken['access_token'])) {
                        $this->client->setAccessToken($accessToken);
                    }
                } catch (Exception $e) {
                    // Log the error for debugging
                    Log::warning('Google Drive token refresh failed: ' . $e->getMessage());
                }
            }
        }

        $this->service = new Google_Service_Drive($this->client);
    }

    private function isGoogleCredentialsConfigured(): bool
    {
        return config('services.google.client_id') && 
               config('services.google.client_secret') && 
               config('services.google.refresh_token') &&
               config('services.google.client_id') !== 'your_client_id_here' &&
               config('services.google.client_secret') !== 'your_client_secret_here' &&
               config('services.google.refresh_token') !== 'your_refresh_token_here';
    }

    /**
     * Public helper to let controllers check if Drive is configured
     */
    public function isConfigured(): bool
    {
        return $this->isGoogleCredentialsConfigured();
    }

    /**
     * Create a folder in Google Drive
     */
    public function createFolder(string $folderName, string $parentFolderId = null): array
    {
        try {
            $parents = [];
            if ($parentFolderId) {
                $parents = [$parentFolderId];
            } elseif (config('services.google.folder_id')) {
                $parents = [config('services.google.folder_id')];
            }

            $driveFile = new Google_Service_Drive_DriveFile([
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
                'parents' => $parents ?: null
            ]);

            $folder = $this->service->files->create($driveFile, [
                'fields' => 'id,name,webViewLink'
            ]);

            return [
                'success' => true,
                'folder_id' => $folder->id,
                'name' => $folder->name,
                'web_view_link' => $folder->webViewLink,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Upload file to Google Drive
     */
    public function uploadFile(UploadedFile $file, string $fileName = null, string $folderId = null): array
    {
        try {
            if (!$this->isGoogleCredentialsConfigured()) {
                return [
                    'success' => false,
                    'error' => 'Google Drive credentials not configured (client id/secret/refresh token missing).'
                ];
            }
            // Use original filename if no specific filename is provided
            $fileName = $fileName ?: $file->getClientOriginalName();

            $parents = [];
            if ($folderId) {
                $parents = [$folderId];
            } elseif (config('services.google.folder_id')) {
                $parents = [config('services.google.folder_id')];
            }

            $driveFile = new Google_Service_Drive_DriveFile([
                'name' => $fileName,
                'parents' => $parents ?: null
            ]);

            $content = file_get_contents($file->getRealPath());

            $uploadedFile = $this->service->files->create($driveFile, [
                'data' => $content,
                'mimeType' => $file->getMimeType(),
                'uploadType' => 'multipart',
                'fields' => 'id,name,size,mimeType,webViewLink,webContentLink'
            ]);

            return [
                'success' => true,
                // Provide both keys for compatibility with existing controllers
                'id' => $uploadedFile->id,
                'file_id' => $uploadedFile->id,
                'name' => $uploadedFile->name,
                'size' => $uploadedFile->size,
                'mime_type' => $uploadedFile->mimeType,
                'web_view_link' => $uploadedFile->webViewLink,
                'web_content_link' => $uploadedFile->webContentLink,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check if folder exists by name
     */
    public function folderExists(string $folderName, string $parentFolderId = null): array
    {
        try {
            $query = "name='{$folderName}' and mimeType='application/vnd.google-apps.folder' and trashed=false";

            if ($parentFolderId) {
                $query .= " and '{$parentFolderId}' in parents";
            } elseif (config('services.google.folder_id')) {
                $query .= " and '" . config('services.google.folder_id') . "' in parents";
            }

            $response = $this->service->files->listFiles([
                'q' => $query,
                'fields' => 'files(id,name,webViewLink)'
            ]);

            $files = $response->getFiles();

            if (count($files) > 0) {
                return [
                    'success' => true,
                    'exists' => true,
                    'folder_id' => $files[0]->id,
                    'name' => $files[0]->name,
                    'web_view_link' => $files[0]->webViewLink,
                ];
            }

            return [
                'success' => true,
                'exists' => false
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get or create course folder
     */
    public function getOrCreateCourseFolder(string $courseCode, string $courseTitle): array
    {
        try {
            $folderName = $courseCode . ' - ' . $courseTitle;

            // Check if folder exists
            $existsResult = $this->folderExists($folderName);

            if (!$existsResult['success']) {
                return $existsResult;
            }

            if ($existsResult['exists']) {
                return [
                    'success' => true,
                    'folder_id' => $existsResult['folder_id'],
                    'name' => $existsResult['name'],
                    'web_view_link' => $existsResult['web_view_link'],
                    'created' => false
                ];
            }

            // Create folder if it doesn't exist
            $createResult = $this->createFolder($folderName);

            if ($createResult['success']) {
                $createResult['created'] = true;
            }

            return $createResult;
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Download file from Google Drive
     */
    public function downloadFile(string $fileId): array
    {
        try {
            $file = $this->service->files->get($fileId, ['fields' => 'name,mimeType,size']);
            $content = $this->service->files->get($fileId, ['alt' => 'media']);

            return [
                'success' => true,
                'content' => $content,
                'name' => $file->name,
                'mime_type' => $file->mimeType,
                'size' => $file->size
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete file from Google Drive
     */
    public function deleteFile(string $fileId): array
    {
        try {
            $this->service->files->delete($fileId);

            return [
                'success' => true,
                'message' => 'File deleted successfully'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get file metadata from Google Drive
     */
    public function getFileMetadata(string $fileId): array
    {
        try {
            $file = $this->service->files->get($fileId, [
                'fields' => 'id,name,size,mimeType,webViewLink,webContentLink,createdTime,modifiedTime'
            ]);

            return [
                'success' => true,
                'file' => [
                    'id' => $file->id,
                    'name' => $file->name,
                    'size' => $file->size,
                    'mime_type' => $file->mimeType,
                    'web_view_link' => $file->webViewLink,
                    'web_content_link' => $file->webContentLink,
                    'created_time' => $file->createdTime,
                    'modified_time' => $file->modifiedTime,
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Make file public (anyone with link can view)
     */
    public function makeFilePublic(string $fileId): array
    {
        try {
            $permission = new Google_Service_Drive_Permission([
                'type' => 'anyone',
                'role' => 'reader'
            ]);

            $this->service->permissions->create($fileId, $permission);

            return [
                'success' => true,
                'message' => 'File made public successfully'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get authorization URL for first-time setup
     */
    public function getAuthUrl(): string
    {
        return $this->client->createAuthUrl();
    }

    /**
     * Handle authorization callback and get refresh token
     */
    public function handleCallback(string $code): array
    {
        try {
            $token = $this->client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                throw new Exception($token['error_description']);
            }

            return [
                'success' => true,
                'refresh_token' => $token['refresh_token'] ?? null,
                'access_token' => $token['access_token'],
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Upload instructor assignment files to Google Drive
     */
    public function uploadInstructorAssignmentFile(UploadedFile $file, string $assignmentTitle, string $courseCode): array
    {
        try {
            // If a fixed assignments root folder is configured, prefer that
            $assignmentsRootId = config('services.google.assignments_folder_id');

            if ($assignmentsRootId) {
                // Create or get course folder under the fixed assignments root
                $courseFolderName = $courseCode . ' - Course Materials';
                $courseFolderCheck = $this->folderExists($courseFolderName, $assignmentsRootId);

                if (!($courseFolderCheck['success'] ?? false)) {
                    return $courseFolderCheck;
                }

                if (!($courseFolderCheck['exists'] ?? false)) {
                    $courseFolderCheck = $this->createFolder($courseFolderName, $assignmentsRootId);
                    if (!($courseFolderCheck['success'] ?? false)) {
                        return $courseFolderCheck;
                    }
                }

                $courseFolderId = $courseFolderCheck['folder_id'];

                // Ensure Assignments folder under course
                $assignmentsFolderName = 'Assignments';
                $assignmentsFolderCheck = $this->folderExists($assignmentsFolderName, $courseFolderId);

                if (!($assignmentsFolderCheck['exists'] ?? false)) {
                    $assignmentsFolderCheck = $this->createFolder($assignmentsFolderName, $courseFolderId);
                    if (!($assignmentsFolderCheck['success'] ?? false)) {
                        return $assignmentsFolderCheck;
                    }
                }

                $assignmentsFolderId = $assignmentsFolderCheck['folder_id'];

                // Create/ensure specific assignment folder
                $assignmentFolderName = $assignmentTitle . ' - Instructor Files';
                $assignmentFolderCheck = $this->folderExists($assignmentFolderName, $assignmentsFolderId);

                if (!($assignmentFolderCheck['exists'] ?? false)) {
                    $assignmentFolderCheck = $this->createFolder($assignmentFolderName, $assignmentsFolderId);
                    if (!($assignmentFolderCheck['success'] ?? false)) {
                        return $assignmentFolderCheck;
                    }
                }

                $targetFolderId = $assignmentFolderCheck['folder_id'];

                // Upload the file into the target assignment folder
                $fileName = $file->getClientOriginalName();
                $uploadResult = $this->uploadFile($file, $fileName, $targetFolderId);
            } else {
                // Fallback to existing behavior using default root folder
                // Get or create course folder
                $courseFolderResult = $this->getOrCreateCourseFolder($courseCode, 'Course Materials');
                if (!$courseFolderResult['success']) {
                    return $courseFolderResult;
                }

                // Create assignments folder inside course folder
                $assignmentsFolderName = 'Assignments';
                $assignmentsFolderResult = $this->folderExists($assignmentsFolderName, $courseFolderResult['folder_id']);

                if (!$assignmentsFolderResult['exists']) {
                    $assignmentsFolderResult = $this->createFolder($assignmentsFolderName, $courseFolderResult['folder_id']);
                    if (!$assignmentsFolderResult['success']) {
                        return $assignmentsFolderResult;
                    }
                }

                // Create specific assignment folder
                $assignmentFolderName = $assignmentTitle . ' - Instructor Files';
                $assignmentFolderResult = $this->folderExists($assignmentFolderName, $assignmentsFolderResult['folder_id']);

                if (!$assignmentFolderResult['exists']) {
                    $assignmentFolderResult = $this->createFolder($assignmentFolderName, $assignmentsFolderResult['folder_id']);
                    if (!$assignmentFolderResult['success']) {
                        return $assignmentFolderResult;
                    }
                }

                // Upload the file
                $fileName = $file->getClientOriginalName();
                $uploadResult = $this->uploadFile($file, $fileName, $assignmentFolderResult['folder_id']);
            }

            if ($uploadResult['success']) {
                return [
                    'success' => true,
                    'file_id' => $uploadResult['file_id'],
                    'file_name' => $fileName,
                    'folder_id' => $targetFolderId ?? ($assignmentFolderResult['folder_id'] ?? null),
                    'download_url' => $uploadResult['download_url'] ?? null
                ];
            }

            return $uploadResult;
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Failed to upload instructor file: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get download URL for a file
     */
    public function getFileDownloadUrl(string $fileId): array
    {
        try {
            $file = $this->service->files->get($fileId, ['fields' => 'webContentLink,webViewLink,name']);
            
            return [
                'success' => true,
                'data' => [
                    'downloadUrl' => $file->webContentLink ?? $file->webViewLink,
                    'viewUrl' => $file->webViewLink,
                    'name' => $file->name
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Failed to get download URL: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Upload student submission files to a fixed Google Drive folder hierarchy
     * Structure: [SubmissionsRoot]/[COURSE_CODE]/[ASSIGNMENT_TITLE]/[STUDENT_ID or NAME]/files
     */
    public function uploadStudentSubmissionFile(UploadedFile $file, string $assignmentTitle, string $courseCode, string $studentLabel): array
    {
        try {
            // Prefer dedicated submissions root; fallback to general folder_id if present
            $submissionsRootId = config('services.google.submissions_folder_id') ?: config('services.google.folder_id');

            if (!$submissionsRootId) {
                return [
                    'success' => false,
                    'error' => 'Submissions root folder ID is not configured. Set GOOGLE_ASSIGNMENT_SUBMISSIONS_FOLDER_ID or GOOGLE_DRIVE_FOLDER_ID in .env.'
                ];
            }

            // Create/Get course folder
            $courseFolderCheck = $this->folderExists($courseCode, $submissionsRootId);
            if (!($courseFolderCheck['success'] ?? false)) {
                return $courseFolderCheck;
            }
            if (!($courseFolderCheck['exists'] ?? false)) {
                $courseFolderCheck = $this->createFolder($courseCode, $submissionsRootId);
                if (!($courseFolderCheck['success'] ?? false)) {
                    return $courseFolderCheck;
                }
            }
            $courseFolderId = $courseFolderCheck['folder_id'];

            // Create/Get assignment folder
            $assignmentFolderCheck = $this->folderExists($assignmentTitle, $courseFolderId);
            if (!($assignmentFolderCheck['exists'] ?? false)) {
                $assignmentFolderCheck = $this->createFolder($assignmentTitle, $courseFolderId);
                if (!($assignmentFolderCheck['success'] ?? false)) {
                    return $assignmentFolderCheck;
                }
            }
            $assignmentFolderId = $assignmentFolderCheck['folder_id'];

            // Create/Get student folder
            $studentFolderCheck = $this->folderExists($studentLabel, $assignmentFolderId);
            if (!($studentFolderCheck['exists'] ?? false)) {
                $studentFolderCheck = $this->createFolder($studentLabel, $assignmentFolderId);
                if (!($studentFolderCheck['success'] ?? false)) {
                    return $studentFolderCheck;
                }
            }
            $studentFolderId = $studentFolderCheck['folder_id'];

            // Upload the file
            $fileName = $file->getClientOriginalName();
            $uploadResult = $this->uploadFile($file, $fileName, $studentFolderId);

            if ($uploadResult['success']) {
                return [
                    'success' => true,
                    'file_id' => $uploadResult['file_id'],
                    'file_name' => $fileName,
                    'folder_id' => $studentFolderId,
                    'web_view_link' => $uploadResult['web_view_link'] ?? null,
                    'web_content_link' => $uploadResult['web_content_link'] ?? null
                ];
            }

            return $uploadResult;
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Failed to upload student submission: ' . $e->getMessage()
            ];
        }
    }
}
