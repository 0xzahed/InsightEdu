<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($course->title); ?> - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .tab-button.active { background-color: #3B82F6; color: white; border-color: #3B82F6; }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Back Button & Logo -->
                <div class="flex items-center">
                    <?php if(Auth::user()->role === 'instructor'): ?>
                        <a href="<?php echo e(route('courses.index')); ?>" class="p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 mr-4">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('student.dashboard')); ?>" class="p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 mr-4">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </a>
                    <?php endif; ?>
                    <div class="flex items-center">
                        <i class="fas fa-graduation-cap text-2xl text-indigo-600 mr-3"></i>
                        <h1 class="text-xl font-bold text-gray-800">InsightEdu</h1>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3 p-2 rounded-lg">
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-medium"><?php echo e(substr(Auth::user()->first_name, 0, 1)); ?><?php echo e(substr(Auth::user()->last_name, 0, 1)); ?></span>
                        </div>
                        <div class="text-left hidden sm:block">
                            <p class="text-sm font-medium text-gray-700"><?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e(ucfirst(Auth::user()->role)); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Flash Messages -->
        <?php if(session('success')): ?>
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-600 mr-3 mt-0.5"></i>
                    <p class="text-green-800"><?php echo e(session('success')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-600 mr-3 mt-0.5"></i>
                    <p class="text-red-800"><?php echo e(session('error')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Course Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
            <!-- Course Banner -->
            <div class="h-48 bg-gradient-to-r from-blue-600 to-purple-600 rounded-t-xl"></div>

            <!-- Course Info -->
            <div class="p-8">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex-1">
                        <div class="flex items-center mb-4">
                            <div class="w-16 h-16 bg-white rounded-xl shadow-lg flex items-center justify-center -mt-16 mr-6">
                                <i class="fas fa-book text-2xl text-blue-600"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900 mb-2"><?php echo e($course->title); ?></h1>
                                <p class="text-lg text-gray-600"><?php echo e($course->code); ?> • <?php echo e($course->credits); ?> Credits</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-user-tie text-blue-600 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Instructor</p>
                                    <p class="font-medium"><?php echo e($course->instructor->first_name ?? 'TBD'); ?> <?php echo e($course->instructor->last_name ?? ''); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar text-blue-600 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Schedule</p>
                                    <p class="font-medium"><?php echo e($scheduleInfo['days'] ?? 'TBD'); ?> • <?php echo e($scheduleInfo['time'] ?? 'TBD'); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-blue-600 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Location</p>
                                    <p class="font-medium"><?php echo e($scheduleInfo['room'] ?? 'TBD'); ?></p>
                                </div>
                            </div>
                        </div>

                        <?php if($course->description): ?>
                        <div class="mb-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Course Description</h3>
                            <p class="text-gray-700"><?php echo e($course->description); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if($course->prerequisites): ?>
                        <div class="mb-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Prerequisites</h3>
                            <p class="text-gray-700"><?php echo e($course->prerequisites); ?></p>
                        </div>
                        <?php endif; ?>

                        <!-- Instructor Management Actions -->
                        <?php if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id): ?>
                        <div class="flex flex-wrap gap-3">
                            <a href="<?php echo e(route('courses.edit', $course->id)); ?>" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-edit mr-2"></i>Edit Course
                            </a>
                            <a href="<?php echo e(route('gradebook.index')); ?>" 
                               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-chart-line mr-2"></i>Gradebook
                            </a>
                            <a href="<?php echo e(route('assignments.create')); ?>" 
                               class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Add Assignment
                            </a>
                            <a href="<?php echo e(route('announcements.create')); ?>" 
                               class="inline-flex items-center px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                                <i class="fas fa-bullhorn mr-2"></i>Announcement
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Progress Card -->
                    <div class="lg:w-80 mt-6 lg:mt-0 lg:ml-8">
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h3 class="font-semibold text-gray-900 mb-4">Course Progress</h3>
                            <div class="mb-4">
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-gray-600">Overall Progress</span>
                                    <span class="font-medium"><?php echo e($progressPercentage ?? 0); ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-blue-600 h-3 rounded-full" style="width: <?php echo e($progressPercentage ?? 0); ?>%"></div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Assignments</span>
                                    <span class="text-sm font-medium"><?php echo e($assignments->count() ?? 0); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Classmates</span>
                                    <span class="text-sm font-medium"><?php echo e($totalEnrolled ?? 0); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Average Grade</span>
                                    <span class="text-sm font-medium"><?php echo e($averageGrade ?? 0); ?>%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    <button class="tab-button py-4 px-1 border-b-2 border-blue-500 text-blue-600 font-medium text-sm active" data-tab="overview">
                        <i class="fas fa-home mr-2"></i>Overview
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="assignments">
                        <i class="fas fa-tasks mr-2"></i>Assignments (<?php echo e($assignments->count() ?? 0); ?>)
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="materials">
                        <i class="fas fa-file-alt mr-2"></i>Materials
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="classmates">
                        <i class="fas fa-users mr-2"></i>Classmates (<?php echo e($totalEnrolled ?? 0); ?>)
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="grades">
                        <i class="fas fa-chart-bar mr-2"></i>Grades
                    </button>
                </nav>
            </div>

            <!-- Tab Contents -->
            <div class="p-6">
                <!-- Overview Tab -->
                <div id="overview" class="tab-content active">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Recent Announcements -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Announcements</h3>
                            <?php if($announcements && $announcements->count() > 0): ?>
                                <div class="space-y-4">
                                    <?php $__currentLoopData = $announcements->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                        <h4 class="font-medium text-blue-900 mb-2"><?php echo e($announcement->title); ?></h4>
                                        <p class="text-blue-800 text-sm"><?php echo e(Str::limit($announcement->content, 100)); ?></p>
                                        <p class="text-xs text-blue-600 mt-2"><?php echo e($announcement->created_at->diffForHumans()); ?></p>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-8">
                                    <i class="fas fa-bullhorn text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500">No announcements yet</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Recent Activity -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
                            <div class="text-center py-8">
                                <i class="fas fa-clock text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500">No recent activity</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assignments Tab -->
                <div id="assignments" class="tab-content">
                    <?php if($assignments && $assignments->count() > 0): ?>
                        <div class="space-y-4">
                            <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-2"><?php echo e($assignment->title); ?></h4>
                                        <p class="text-gray-600 mb-3"><?php echo e(Str::limit($assignment->description, 150)); ?></p>
                                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                                            <span><i class="fas fa-calendar mr-1"></i>Due: <?php echo e($assignment->due_date ? $assignment->due_date->format('M j, Y') : 'No due date'); ?></span>
                                            <span><i class="fas fa-star mr-1"></i><?php echo e($assignment->points ?? 0); ?> points</span>
                                        </div>
                                    </div>
                                    <a href="<?php echo e(route('assignments.show', $assignment->id)); ?>" class="ml-4 inline-flex items-center px-3 py-2 border border-blue-300 rounded-md text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100">
                                        View Details
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i class="fas fa-tasks text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">No assignments yet</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Materials Tab -->
                <div id="materials" class="tab-content">
                    <!-- Upload Materials Button (Instructor Only) -->
                    <?php if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id): ?>
                    <div class="mb-6">
                        <button onclick="openUploadModal()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-upload mr-2"></i>Upload Material
                        </button>
                    </div>
                    <?php endif; ?>

                    <?php if($materials && $materials->count() > 0): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <?php $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $material): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                <div class="flex items-center mb-3">
                                    <i class="fas fa-file-alt text-blue-600 text-lg mr-3"></i>
                                    <h4 class="font-medium text-gray-900"><?php echo e($material->title); ?></h4>
                                </div>
                                <p class="text-sm text-gray-600 mb-3"><?php echo e(Str::limit($material->description, 80)); ?></p>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500"><?php echo e($material->created_at->format('M j, Y')); ?></span>
                                    <div class="flex space-x-2">
                                        <?php if($material->file_path): ?>
                                            <a href="<?php echo e(route('materials.download.local', $material->id)); ?>" class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-download mr-1"></i>Download
                                            </a>
                                        <?php endif; ?>
                                        <?php if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id): ?>
                                            <button onclick="deleteMaterial(<?php echo e($material->id); ?>)" class="text-red-600 hover:text-red-800 text-sm">
                                                <i class="fas fa-trash mr-1"></i>Delete
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">No materials uploaded yet</p>
                            <?php if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id): ?>
                                <button onclick="openUploadModal()" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-upload mr-2"></i>Upload First Material
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Classmates Tab -->
                <div id="classmates" class="tab-content">
                    <?php if($enrolledStudents && $enrolledStudents->count() > 0): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <?php $__currentLoopData = $enrolledStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-white text-sm font-medium"><?php echo e(substr($student->first_name, 0, 1)); ?><?php echo e(substr($student->last_name, 0, 1)); ?></span>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900"><?php echo e($student->first_name); ?> <?php echo e($student->last_name); ?></h4>
                                        <p class="text-sm text-gray-600"><?php echo e($student->email); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">No students enrolled yet</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Grades Tab -->
                <div id="grades" class="tab-content">
                    <div class="text-center py-12">
                        <i class="fas fa-chart-bar text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Grades section coming soon</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Material Modal -->
    <div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Upload Material</h3>
                    <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form action="<?php echo e(route('courses.materials.store', $course->id)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">File</label>
                            <input type="file" name="file" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Max file size: 10MB</p>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeUploadModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetTab = button.getAttribute('data-tab');

                    // Remove active class from all tabs and contents
                    tabButtons.forEach(btn => {
                        btn.classList.remove('active', 'border-blue-500', 'text-blue-600');
                        btn.classList.add('border-transparent', 'text-gray-500');
                    });

                    tabContents.forEach(content => {
                        content.classList.remove('active');
                    });

                    // Add active class to clicked tab and corresponding content
                    button.classList.add('active', 'border-blue-500', 'text-blue-600');
                    button.classList.remove('border-transparent', 'text-gray-500');

                    document.getElementById(targetTab).classList.add('active');
                });
            });
        });

        // Material upload modal functions
        function openUploadModal() {
            document.getElementById('uploadModal').classList.remove('hidden');
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.add('hidden');
        }

        function deleteMaterial(materialId) {
            if (confirm('Are you sure you want to delete this material?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/courses/<?php echo e($course->id); ?>/materials/${materialId}`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '<?php echo e(csrf_token()); ?>';
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
<?php /**PATH D:\Course_management_system\course-management-system\resources\views/courses/details.blade.php ENDPATH**/ ?>