@extends('layouts.dashboard')

@section('title', $course->title)

@section('styles')
<style>
    .section-card {
        transition: all 0.3s ease;
    }

    .section-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .expandable-section {
        transition: max-height 0.3s ease;
        overflow: hidden;
    }

    .add-section-btn {
        border: 2px dashed #d1d5db;
        transition: all 0.3s ease;
    }

    .add-section-btn:hover {
        border-color: #6366f1;
        background-color: #f8fafc;
    }

    .material-item {
        transition: all 0.2s ease;
    }

    .material-item:hover {
        background-color: #f9fafb;
    }

    /* Toast Notification Styles */
    .toast-container {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 400px;
        width: 100%;
        padding: 0 20px;
    }

    .toast {
        padding: 16px 20px;
        border-radius: 12px;
        color: white;
        font-weight: 500;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        transform: translateX(400px);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .toast.show {
        transform: translateX(0);
        opacity: 1;
    }

    .toast.success {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .toast.error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .toast.warning {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .toast.info {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .toast-icon {
        font-size: 20px;
        flex-shrink: 0;
    }

    .toast-close {
        margin-left: auto;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        transition: background-color 0.2s;
    }

    .toast-close:hover {
        background-color: rgba(255, 255, 255, 0.2);
    }
</style>
@endsection

@section('content')
<!-- Flash Messages -->
@if(session('success'))
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold">Success!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none'">
                <title>Close</title>
                <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
            </svg>
        </span>
    </div>
</div>
@endif

@if(session('error'))
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none'">
                <title>Close</title>
                <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
            </svg>
        </span>
    </div>
</div>
@endif

@if($errors->any())
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold">Validation Errors!</strong>
        <ul class="mt-2 list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none'">
                <title>Close</title>
                <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
            </svg>
        </span>
    </div>
</div>
@endif

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Course Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl p-8 mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $course->title }}</h1>
                <p class="text-indigo-100 mb-4">{{ $course->code }} • {{ $course->credits }} Credits</p>
                <p class="text-indigo-50">{{ $course->description }}</p>
            </div>
            <div class="text-right">
                <div class="bg-white bg-opacity-20 rounded-lg p-4 mb-4">
                    <div class="text-2xl font-bold">{{ $course->students->count() }}</div>
                    <div class="text-sm text-indigo-100">Enrolled Students</div>
                </div>
                <a href="{{ route('courses.manage') }}" class="inline-flex items-center px-4 py-2 bg-white text-indigo-600 rounded-lg hover:bg-indigo-50">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Courses
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Course Materials Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                <h3 class="font-semibold text-gray-800 mb-4">Course Materials</h3>
                <div class="space-y-3">
                    @foreach($course->materials as $material)
                    <div class="material-item p-3 rounded-lg border border-gray-200 cursor-pointer" onclick="scrollToSection('material-{{ $material->id }}')">
                        <div class="flex items-center">
                            <i class="fas fa-file-alt text-gray-400 mr-3"></i>
                            <div>
                                <p class="font-medium text-sm">{{ $material->title }}</p>
                                <p class="text-xs text-gray-500">{{ $material->type }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <button onclick="addNewMaterial()" class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-500 hover:border-indigo-500 hover:text-indigo-500 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Add Material
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="lg:col-span-3">
            <!-- Course Sections -->
            <div class="space-y-6">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">Course Content</h2>
                    <button onclick="addNewSection()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        <i class="fas fa-plus mr-2"></i>Add Section
                    </button>
                </div>

                <!-- Dynamic Sections -->
                <div id="courseSections">
                    @php
                        // Get stored sections
                        $storedSections = json_decode($course->sections ?? '[]', true);
                        
                        // Get sections from materials  
                        $materialSections = $course->materials->groupBy('section');
                        
                        // Merge all sections (stored sections that are empty + material sections)
                        $allSections = collect($storedSections)->mapWithKeys(function($section) {
                            return [$section => collect()];
                        })->merge($materialSections);
                        
                        // Remove empty keys and sort
                        $allSections = $allSections->filter(function($materials, $sectionName) {
                            return !empty(trim($sectionName));
                        });
                    @endphp

                    @forelse($allSections as $sectionName => $materials)
                    <div class="section-card bg-white rounded-xl shadow-sm border border-gray-200 p-6" data-section="{{ $sectionName }}">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-semibold text-gray-800">{{ $sectionName ?: 'General' }}</h3>
                            <div class="flex items-center space-x-2">
                                <button onclick="editSection('{{ $sectionName }}')" class="text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="toggleSection('{{ $sectionName }}')" class="text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-chevron-down section-toggle"></i>
                                </button>
                            </div>
                        </div>

                        <div class="expandable-section section-content" style="max-height: none;">
                            <div class="space-y-4">
                                @if($materials->count() > 0)
                                    @foreach($materials as $material)
                                    <div id="material-{{ $material->id }}" class="bg-gray-50 rounded-lg p-4 {{ $material->is_private ? 'border-l-4 border-red-400' : '' }}">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <div class="flex items-center mb-2">
                                                    <h4 class="font-medium text-gray-800">{{ $material->title }}</h4>
                                                    @if($material->is_private)
                                                    <span class="ml-2 px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full flex items-center">
                                                        <i class="fas fa-eye-slash mr-1"></i>Private
                                                    </span>
                                                    @else
                                                    <span class="ml-2 px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full flex items-center">
                                                        <i class="fas fa-eye mr-1"></i>Public
                                                    </span>
                                                    @endif
                                                </div>
                                                <p class="text-gray-600 text-sm mb-3">{{ $material->description }}</p>

                                                @if($material->type === 'text' && $material->content)
                                                <div class="prose max-w-none bg-white p-4 rounded border">
                                                    {!! nl2br(e($material->content)) !!}
                                                </div>
                                                @elseif($material->type === 'file' && $material->file_path)
                                                <div class="bg-white p-4 rounded border">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <i class="fas fa-file-{{ $material->file_type === 'pdf' ? 'pdf' : ($material->file_type === 'doc' || $material->file_type === 'docx' ? 'word' : ($material->file_type === 'ppt' || $material->file_type === 'pptx' ? 'powerpoint' : 'alt')) }} text-2xl text-indigo-600 mr-3"></i>
                                                            <div>
                                                                <p class="font-medium text-gray-800">{{ $material->file_name }}</p>
                                                                <p class="text-sm text-gray-500">{{ number_format($material->file_size / 1024, 1) }} KB</p>
                                                            </div>
                                                        </div>
                                                        <a href="{{ route('courses.materials.download', [$course, $material]) }}" 
                                                           class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                                                            @if($material->google_drive_url)
                                                                <i class="fab fa-google-drive mr-2"></i>View on Drive
                                                            @else
                                                                <i class="fas fa-download mr-2"></i>Download
                                                            @endif
                                                        </a>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="flex items-center space-x-2 ml-4">
                                                <button onclick="toggleMaterialPrivacy({{ $material->id }}, {{ $material->is_private ? 'true' : 'false' }})"
                                                    class="text-{{ $material->is_private ? 'red' : 'green' }}-400 hover:text-{{ $material->is_private ? 'red' : 'green' }}-600"
                                                    title="{{ $material->is_private ? 'Make Public' : 'Make Private' }}">
                                                    <i class="fas fa-{{ $material->is_private ? 'eye-slash' : 'eye' }}"></i>
                                                </button>
                                                <button onclick="editMaterial({{ $material->id }})" class="text-blue-400 hover:text-blue-600" title="Edit Material">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button onclick="deleteMaterial({{ $material->id }})" class="text-red-400 hover:text-red-600" title="Delete Material">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-8">
                                        <i class="fas fa-folder-open text-gray-300 text-4xl mb-3"></i>
                                        <p class="text-gray-500">This section is empty. Add some content to get started.</p>
                                    </div>
                                @endif

                                <!-- Add content button -->
                                <button onclick="addContentToSection('{{ $sectionName }}')" class="w-full p-4 border-2 border-dashed border-gray-300 rounded-lg text-gray-500 hover:border-indigo-500 hover:text-indigo-500 transition-colors add-section-btn">
                                    <i class="fas fa-plus mr-2"></i>Add Content to This Section
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book text-gray-400 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-800 mb-2">No Course Content Yet</h3>
                        <p class="text-gray-500 mb-4">Start building your course by adding sections and materials.</p>
                        <button onclick="addNewSection()" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <i class="fas fa-plus mr-2"></i>Add First Section
                        </button>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div id="toastContainer" class="toast-container"></div>

<!-- Add Section Modal -->
<div id="sectionModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Add New Section</h3>
        <form id="sectionForm">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Section Name</label>
                <input type="text" id="sectionName" placeholder="e.g., Week 1: Introduction"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeSectionModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Create Section
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Material Modal -->
<div id="materialModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Add Course Material</h3>
        <form id="materialForm" action="{{ route('courses.materials.store', $course) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                        <input type="text" id="materialTitle" name="title" placeholder="Material title" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Section</label>
                        <select id="materialSection" name="section_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Section</option>
                            @php
                                $storedSections = json_decode($course->sections ?? '[]', true);
                                $materialSections = $course->materials->pluck('section')->unique()->filter()->toArray();
                                $allAvailableSections = array_unique(array_merge($storedSections, $materialSections));
                            @endphp
                            @foreach($allAvailableSections as $section)
                            <option value="{{ $section }}">{{ $section }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select id="materialType" name="material_type" onchange="toggleMaterialFields()" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="text">Text Content</option>
                        <option value="file" selected>File Upload</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="materialDescription" name="description" rows="2" placeholder="Brief description"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Privacy Settings</label>
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="is_private" value="0" checked class="mr-2">
                            <i class="fas fa-eye text-green-500 mr-1"></i>
                            <span>Public (Students can see)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="is_private" value="1" class="mr-2">
                            <i class="fas fa-eye-slash text-red-500 mr-1"></i>
                            <span>Private (Only you can see)</span>
                        </label>
                    </div>
                </div>

                <!-- File Upload Field -->
                <div id="fileField" class="material-field">
                    <label class="block text-sm font-medium text-gray-700 mb-3">File Upload</label>
                    <div class="file-upload-area border-2 border-dashed border-indigo-300 rounded-xl p-8 text-center hover:border-indigo-500 hover:bg-indigo-50 transition-all duration-200">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-cloud-upload-alt text-2xl text-indigo-600"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-800 mb-2">Choose File to Upload</h3>
                            <p class="text-gray-500 mb-4">Drag and drop or click to browse</p>
                            <input type="file" id="materialFile" name="file" accept=".pdf,.ppt,.pptx,.doc,.docx,.jpg,.jpeg,.png,.gif" 
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-xs text-gray-400 mt-2">Supported: PDF, PPT, DOC, Images (Max: 10MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Text Content Field -->
                <div id="textField" class="material-field" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                    <textarea id="materialContent" name="content" rows="6" placeholder="Enter your text content here..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeMaterialModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Add Material
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Material Modal -->
<div id="editMaterialModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Edit Material</h3>
        <form id="editMaterialForm" enctype="multipart/form-data">
            <input type="hidden" id="editMaterialId">
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                        <input type="text" id="editMaterialTitle" placeholder="Material title"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Section</label>
                        <select id="editMaterialSection" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Section</option>
                            @php
                                $storedSections = json_decode($course->sections ?? '[]', true);
                                $materialSections = $course->materials->pluck('section')->unique()->filter()->toArray();
                                $allAvailableSections = array_unique(array_merge($storedSections, $materialSections));
                            @endphp
                            @foreach($allAvailableSections as $section)
                            <option value="{{ $section }}">{{ $section }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="editMaterialDescription" rows="2" placeholder="Brief description"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Privacy Settings</label>
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="editPrivacy" value="0" id="editPublic" class="mr-2">
                            <i class="fas fa-eye text-green-500 mr-1"></i>
                            <span>Public (Students can see)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="editPrivacy" value="1" id="editPrivate" class="mr-2">
                            <i class="fas fa-eye-slash text-red-500 mr-1"></i>
                            <span>Private (Only you can see)</span>
                        </label>
                    </div>
                </div>

                <!-- Content based on type - will be populated dynamically -->
                <div id="editContentContainer">
                    <!-- Dynamic content fields will be inserted here -->
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeEditMaterialModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Update Material
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentSection = '';
    let editingMaterialId = null;

    // Toast Notification System
    function showToast(message, type = 'info', duration = 4000) {
        const toastContainer = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;

        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-triangle',
            warning: 'fa-exclamation-circle',
            info: 'fa-info-circle'
        };

        toast.innerHTML = `
            <i class="fas ${icons[type]} toast-icon"></i>
            <span>${message}</span>
            <i class="fas fa-times toast-close" onclick="this.parentElement.remove()"></i>
        `;

        toastContainer.appendChild(toast);

        // Trigger animation
        setTimeout(() => toast.classList.add('show'), 100);

        // Auto remove after duration
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 400);
        }, duration);
    }

    // Section Management
    function addNewSection() {
        document.getElementById('sectionModal').style.display = 'flex';
        document.getElementById('sectionName').focus();
    }

    function closeSectionModal() {
        document.getElementById('sectionModal').style.display = 'none';
        document.getElementById('sectionForm').reset();
    }

    function toggleSection(sectionName) {
        const section = document.querySelector(`[data-section="${sectionName}"] .section-content`);
        const toggle = document.querySelector(`[data-section="${sectionName}"] .section-toggle`);

        if (section.style.maxHeight === '0px' || section.style.maxHeight === '') {
            section.style.maxHeight = section.scrollHeight + 'px';
            toggle.style.transform = 'rotate(180deg)';
        } else {
            section.style.maxHeight = '0px';
            toggle.style.transform = 'rotate(0deg)';
        }
    }

    // Material Management
    function addNewMaterial() {
        currentSection = '';
        document.getElementById('materialModal').style.display = 'flex';
        
        // Reset form
        document.getElementById('materialForm').reset();
        document.getElementById('materialType').value = 'file';
        toggleMaterialFields();
        
        document.getElementById('materialTitle').focus();
    }

    function addContentToSection(sectionName) {
        currentSection = sectionName;
        document.getElementById('materialModal').style.display = 'flex';
        
        // Reset form
        document.getElementById('materialForm').reset();
        document.getElementById('materialType').value = 'file';
        document.getElementById('materialSection').value = sectionName;
        toggleMaterialFields();
        
        document.getElementById('materialTitle').focus();
    }

    function closeMaterialModal() {
        document.getElementById('materialModal').style.display = 'none';
        document.getElementById('materialForm').reset();
        
        // Clear form data only
        document.getElementById('materialForm').reset();
    }

    function scrollToSection(elementId) {
        document.getElementById(elementId).scrollIntoView({
            behavior: 'smooth'
        });
    }

    // Material actions
    function editMaterial(materialId) {
        editingMaterialId = materialId;

        // Fetch material data
        fetch(`/courses/{{ $course->id }}/materials/${materialId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const material = data.material;

                    // Populate form
                    document.getElementById('editMaterialId').value = material.id;
                    document.getElementById('editMaterialTitle').value = material.title;
                    document.getElementById('editMaterialSection').value = material.section || '';
                    document.getElementById('editMaterialDescription').value = material.description || '';

                    // Set privacy radio button
                    if (material.is_private) {
                        document.getElementById('editPrivate').checked = true;
                    } else {
                        document.getElementById('editPublic').checked = true;
                    }

                    // Create content fields based on type
                    createEditContentFields(material);

                    // Show modal
                    document.getElementById('editMaterialModal').style.display = 'flex';
                } else {
                    showToast(data.message || 'Failed to load material data', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred while loading material data', 'error');
            });
    }

    function createEditContentFields(material) {
        const container = document.getElementById('editContentContainer');

        if (material.type === 'text') {
            container.innerHTML = `
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                    <textarea id="editMaterialContent" rows="6" placeholder="Enter your text content here..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">${material.content || ''}</textarea>
                </div>
            `;
        } else if (material.type === 'file') {
            container.innerHTML = `
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current File</label>
                    <div class="flex items-center space-x-3 mb-3 p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-file text-indigo-600"></i>
                        <span>${material.file_name || material.original_name}</span>
                        ${material.file_size ? `<span class="text-gray-500 text-sm">(${(material.file_size / 1024).toFixed(1)} KB)</span>` : ''}
                    </div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Replace File (Optional)</label>
                    <input type="file" id="editMaterialFile"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
            `;
        } else if (material.type === 'link') {
            container.innerHTML = `
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">URL</label>
                    <input type="url" id="editMaterialUrl" placeholder="https://example.com" value="${material.url || ''}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
            `;
        }
    }

    function closeEditMaterialModal() {
        document.getElementById('editMaterialModal').style.display = 'none';
        document.getElementById('editMaterialForm').reset();
        document.getElementById('editContentContainer').innerHTML = '';
        editingMaterialId = null;
    }

    function toggleMaterialPrivacy(materialId, currentPrivacy) {
        const newPrivacy = !currentPrivacy;

        fetch(`/courses/{{ $course->id }}/materials/${materialId}/privacy`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    is_private: newPrivacy
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(`Material ${newPrivacy ? 'made private' : 'made public'} successfully!`, 'success');
                    // Reload to update the UI
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(data.message || 'Failed to update privacy', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred while updating privacy', 'error');
            });
    }

    function deleteMaterial(materialId) {
        console.log('Delete material called with ID:', materialId);

        // Create a beautiful confirmation modal instead of using confirm()
        const confirmModal = document.createElement('div');
        confirmModal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
        confirmModal.id = `deleteModal-${materialId}`;
        confirmModal.innerHTML = `
            <div class="bg-white rounded-xl max-w-md w-full p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-trash text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Delete Material</h3>
                        <p class="text-gray-600 text-sm">This action cannot be undone</p>
                    </div>
                </div>
                <p class="text-gray-700 mb-6">Are you sure you want to delete this material? This will permanently remove it from the course.</p>
                <div class="flex justify-end space-x-3">
                    <button id="cancelDelete-${materialId}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button id="confirmDelete-${materialId}" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Delete Material
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(confirmModal);

        // Add event listeners
        document.getElementById(`cancelDelete-${materialId}`).addEventListener('click', function() {
            confirmModal.remove();
        });

        document.getElementById(`confirmDelete-${materialId}`).addEventListener('click', function() {
            confirmModal.remove();
            confirmDeleteMaterial(materialId);
        });
    }

    function confirmDeleteMaterial(materialId) {
        console.log('confirmDeleteMaterial called with ID:', materialId);

        // Show loading toast
        showToast('Deleting material...', 'info', 2000);

        const deleteUrl = `/courses/{{ $course->id }}/materials/${materialId}`;
        console.log('Delete URL:', deleteUrl);

        fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response ok:', response.ok);

                if (!response.ok) {
                    return response.text().then(text => {
                        console.log('Error response text:', text);
                        throw new Error(`Server error: ${response.status}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Success response:', data);

                if (data && data.success) {
                    showToast('Material deleted successfully!', 'success');

                    // Simply remove the material element without any animation
                    const materialElement = document.getElementById(`material-${materialId}`);
                    console.log('Material element found:', !!materialElement);

                    if (materialElement) {
                        const sectionElement = materialElement.closest('.section-card');

                        // Remove material immediately - no animation
                        materialElement.remove();
                        console.log('Material element removed immediately');

                        // Check if section is empty
                        if (sectionElement) {
                            const remainingMaterials = sectionElement.querySelectorAll('[id^="material-"]');
                            console.log('Remaining materials in section:', remainingMaterials.length);

                            if (remainingMaterials.length === 0) {
                                console.log('Section is empty, removing immediately...');

                                // Remove section immediately - no animation
                                sectionElement.remove();
                                console.log('Section removed immediately');

                                // Check if any sections left
                                const courseSections = document.getElementById('courseSections');
                                const remainingSections = courseSections.querySelectorAll('.section-card');
                                console.log('Remaining sections:', remainingSections.length);

                                if (remainingSections.length === 0) {
                                    // Add empty state immediately - no animation
                                    courseSections.innerHTML = `
                                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-book text-gray-400 text-2xl"></i>
                                            </div>
                                            <h3 class="text-lg font-medium text-gray-800 mb-2">No Course Content Yet</h3>
                                            <p class="text-gray-500 mb-4">Start building your course by adding sections and materials.</p>
                                            <button onclick="addNewSection()" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                                <i class="fas fa-plus mr-2"></i>Add First Section
                                            </button>
                                        </div>
                                    `;
                                    console.log('Empty state message added immediately');
                                }
                            }
                        }
                    } else {
                        console.log('Material element not found, reloading page...');
                        setTimeout(() => window.location.reload(), 1000);
                    }
                } else {
                    console.log('Delete failed:', data);
                    showToast(data.message || 'Failed to delete material', 'error');
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                showToast('Error deleting material: ' + error.message, 'error');
            });
    }

    // Form Submissions
    document.getElementById('sectionForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const sectionName = document.getElementById('sectionName').value;

        if (sectionName.trim()) {
            // Save section to database
            fetch(`/courses/{{ $course->id }}/sections`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    section_name: sectionName
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Add new section to the page
                    const sectionsContainer = document.getElementById('courseSections');

                    // Check if there's a "No Course Content Yet" message and remove it
                    const noContentMessage = sectionsContainer.querySelector('.text-center');
                    if (noContentMessage && noContentMessage.querySelector('.text-lg')) {
                        noContentMessage.remove();
                    }

                    const newSection = createSectionElement(sectionName);
                    sectionsContainer.appendChild(newSection);

                    // Update material section dropdown
                    const option = new Option(sectionName, sectionName);
                    document.getElementById('materialSection').appendChild(option);

                    closeSectionModal();
                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.error || 'Failed to create section', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Failed to create section', 'error');
            });
        }
    });

    // Edit Material Form Submission
    document.getElementById('editMaterialForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const materialId = document.getElementById('editMaterialId').value;
        const title = document.getElementById('editMaterialTitle').value;
        const section = document.getElementById('editMaterialSection').value || 'General';
        const description = document.getElementById('editMaterialDescription').value;
        const isPrivate = document.querySelector('input[name="editPrivacy"]:checked').value;

        if (!title.trim()) {
            showToast('Please enter a title for the material', 'warning');
            return;
        }

        // Prepare form data
        const formData = new FormData();
        formData.append('title', title);
        formData.append('section_name', section);
        formData.append('description', description);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');

        // Add type-specific data based on what fields exist
        const contentField = document.getElementById('editMaterialContent');
        const fileField = document.getElementById('editMaterialFile');
        const urlField = document.getElementById('editMaterialUrl');

        if (contentField) {
            formData.append('content', contentField.value);
        } else if (fileField && fileField.files[0]) {
            formData.append('file', fileField.files[0]);
        } else if (urlField) {
            const url = urlField.value;
            if (!url.trim()) {
                showToast('Please enter a URL for the link material', 'warning');
                return;
            }
            formData.append('content', url);
        }

        // Show loading toast
        showToast('Updating material...', 'info', 1000);

        // Submit to server
        fetch(`/courses/{{ $course->id }}/materials/${materialId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    if (response.status === 422) {
                        return response.json().then(data => {
                            const errors = Object.values(data.details || {}).flat();
                            showToast(errors.join(', ') || 'Validation error', 'error');
                        });
                    }
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast('Material updated successfully!', 'success');
                    closeEditMaterialModal();
                    // Reload the page to show the updated material
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(data.message || 'Failed to update material', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred while updating the material', 'error');
            });
    });

    function createSectionElement(sectionName) {
        const div = document.createElement('div');
        div.className = 'section-card bg-white rounded-xl shadow-sm border border-gray-200 p-6';
        div.setAttribute('data-section', sectionName);

        div.innerHTML = `
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800">${sectionName}</h3>
                <div class="flex items-center space-x-2">
                    <button onclick="editSection('${sectionName}')" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="toggleSection('${sectionName}')" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-chevron-down section-toggle"></i>
                    </button>
                </div>
            </div>
            
            <div class="expandable-section section-content" style="max-height: none;">
                <div class="space-y-4">
                    <button onclick="addContentToSection('${sectionName}')" class="w-full p-4 border-2 border-dashed border-gray-300 rounded-lg text-gray-500 hover:border-indigo-500 hover:text-indigo-500 transition-colors add-section-btn">
                        <i class="fas fa-plus mr-2"></i>Add Content to This Section
                    </button>
                </div>
            </div>
        `;

        return div;
    }

    // Simple JavaScript for UI interactions only
    function scrollToSection(elementId) {
        document.getElementById(elementId).scrollIntoView({
            behavior: 'smooth'
        });
    }

    function toggleMaterialFields() {
        const materialType = document.getElementById('materialType').value;
        const textField = document.getElementById('textField');
        const fileField = document.getElementById('fileField');

        if (materialType === 'text') {
            textField.style.display = 'block';
            fileField.style.display = 'none';
        } else if (materialType === 'file') {
            textField.style.display = 'none';
            fileField.style.display = 'block';
        }
    }
</script>
@endsection