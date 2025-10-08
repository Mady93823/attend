<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-slate-50 to-blue-50 rounded-2xl p-8 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-lg">
                        <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="Department Management" class="w-12 h-12 flex-shrink-0 text-white filter invert brightness-0 invert">
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-slate-800 leading-tight">Department Management</h1>
                        <p class="text-slate-600 mt-2 text-lg">Professional academic department and year level administration</p>
                        <div class="flex items-center space-x-4 mt-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="Departments" class="w-4 h-4 mr-2 text-blue-600">
                                {{ $departments->count() }} Departments
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <img src="{{ asset('icons/stats-icon.svg') }}" alt="Combinations" class="w-4 h-4 mr-2 text-green-600">
                                {{ $departments->sum('default_years') }} Combinations
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="openAddModal()" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl flex items-center space-x-3 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <img src="{{ asset('icons/plus-icon.svg') }}" alt="Add" class="w-5 h-5 text-white">
                        <span class="font-semibold">Add New Department</span>
                    </button>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col space-y-6">

    <!-- Professional Bulk Actions Bar -->
    <div id="bulkActionsBar" class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-2xl p-6 hidden shadow-lg">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-md">
                    <img src="{{ asset('icons/bulk-select-icon.svg') }}" alt="Bulk Select" class="w-6 h-6 text-white">
                </div>
                <div>
                    <span class="text-blue-900 font-bold text-lg" id="selectedCount">0 departments selected</span>
                    <p class="text-blue-700 text-sm mt-1">Bulk operations available for selected items</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="deselectAll()" class="bg-white text-blue-600 hover:text-blue-800 hover:bg-blue-50 px-4 py-2 rounded-lg transition-all duration-200 border border-blue-200 font-medium shadow-sm">
                    <img src="{{ asset('icons/x-circle.svg') }}" alt="Deselect" class="w-4 h-4 mr-2 text-blue-600">
                    Deselect All
                </button>
                <button onclick="openBulkDeleteModal()" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-5 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <img src="{{ asset('icons/delete-icon.svg') }}" alt="Delete" class="w-4 h-4 text-white">
                    <span class="font-semibold">Delete Selected</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Professional Success/Error Messages -->
    @if(session('success'))
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 text-green-800 px-6 py-4 rounded-2xl flex items-center space-x-4 shadow-lg">
            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-md">
                <img src="{{ asset('icons/check-circle.svg') }}" alt="Success" class="w-6 h-6 text-white">
            </div>
            <div>
                <p class="font-semibold text-green-900">Success!</p>
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 text-red-800 px-6 py-4 rounded-2xl flex items-center space-x-4 shadow-lg">
            <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-md">
                <img src="{{ asset('icons/x-circle.svg') }}" alt="Error" class="w-6 h-6 text-white">
            </div>
            <div>
                <p class="font-semibold text-red-900">Error!</p>
                <p class="text-red-700">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Professional Department-Year Combinations Grid -->
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="bg-gradient-to-r from-slate-50 to-blue-50 p-8 border-b border-slate-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-slate-600 to-slate-700 rounded-xl flex items-center justify-center shadow-lg">
                        <img src="{{ asset('icons/stats-icon.svg') }}" alt="Department Statistics" class="w-8 h-8 flex-shrink-0 text-white filter invert brightness-0 invert">
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 leading-tight">Department-Year Combinations</h2>
                        <p class="text-slate-600 text-base mt-1">Comprehensive overview of all academic department and year level combinations</p>
                    </div>
                </div>
                @if($departments->count() > 0)
                <div class="flex items-center space-x-3 bg-white rounded-xl px-4 py-3 shadow-md border border-slate-200">
                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded-lg focus:ring-blue-500 focus:ring-2">
                    <label for="selectAll" class="text-base font-semibold text-slate-700">Select All Departments</label>
                </div>
                @endif
            </div>
        </div>
        
        <div class="p-8">
            @if($departments->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($departments as $department)
                        @for($year = 1; $year <= $department->default_years; $year++)
                            @php
                                 $studentCount = $department->getStudentCountForYear($year);
                             @endphp
                            <div class="bg-gradient-to-br from-white to-slate-50 border-2 border-slate-200 rounded-2xl p-6 hover:shadow-2xl hover:border-blue-300 transition-all duration-300 relative group transform hover:-translate-y-1">
                                <!-- Professional Checkbox for selection -->
                                <div class="absolute top-4 left-4 z-20">
                                    <div class="relative">
                                        <input type="checkbox" 
                                               class="department-checkbox w-5 h-5 text-blue-600 bg-white border-2 border-slate-300 rounded-lg focus:ring-blue-500 focus:ring-2 transition-all duration-200 relative z-10" 
                                               value="{{ $department->id }}" 
                                               onchange="updateBulkActions()">
                                        <div class="absolute inset-0 rounded-lg bg-blue-100 opacity-0 group-hover:opacity-20 transition-opacity duration-200 pointer-events-none"></div>
                                    </div>
                                </div>
                                
                                <div class="flex items-start justify-between mb-4 ml-8">
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="Department" class="w-12 h-12 flex-shrink-0 text-blue-600">
                                        <div>
                                            <h3 class="font-bold text-slate-800 text-lg leading-tight">{{ $department->name }}</h3>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-800">

                                                    Year {{ $year }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button onclick="editDepartment({{ $department->id }})" 
                                                class="w-8 h-8 bg-blue-100 hover:bg-blue-200 text-blue-600 hover:text-blue-700 rounded-lg flex items-center justify-center transition-all duration-200 shadow-sm hover:shadow-md" 
                                                title="Edit department">
                                            <img src="{{ asset('icons/edit-icon.svg') }}" alt="Edit" class="w-4 h-4 text-blue-600">
                                        </button>
                                        @if($department->getTotalStudentCount() == 0)
                                            <button onclick="deleteDepartment({{ $department->id }}, '{{ $department->name }}')" 
                                                    class="w-8 h-8 bg-gradient-to-br from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-lg flex items-center justify-center transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5" 
                                                    title="Delete department">
                                                <img src="{{ asset('icons/delete-icon.svg') }}" alt="Delete" class="w-4 h-4 text-white">
                                            </button>
                                        @else
                                            <div class="w-8 h-8 bg-gray-100 text-gray-400 rounded-lg flex items-center justify-center" title="Cannot delete - has students">
                                                <img src="{{ asset('icons/delete-icon.svg') }}" alt="Cannot Delete" class="w-4 h-4 text-gray-400 opacity-50">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Professional Student Count and Info Section -->
                                <div class="mt-6 pt-4 border-t border-slate-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <img src="{{ asset('icons/students-icon.svg') }}" alt="Students" class="w-5 h-5 text-green-600">
                                            <div>
                                                <p class="text-slate-600 text-sm font-medium">Enrolled Students</p>
                                                <p class="text-slate-800 text-lg font-bold">{{ $studentCount }}</p>
                                            </div>
                                        </div>
                                        
                                        @if($department->description)
                                            <div class="group relative">
                                                <div class="w-8 h-8 bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-600 rounded-lg flex items-center justify-center transition-all duration-200 cursor-help">
                                    <div class="w-3 h-3 rounded bg-slate-500"></div>
                                </div>
                                                <div class="absolute right-0 top-10 w-64 bg-slate-800 text-white text-sm rounded-lg p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-20 shadow-xl">
                                                    <div class="absolute -top-1 right-3 w-2 h-2 bg-slate-800 transform rotate-45"></div>
                                                    {{ $department->description }}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endfor
                    @endforeach
                </div>
            @else
                <div class="text-center py-20">
                    <div class="w-24 h-24 bg-gradient-to-br from-slate-100 to-slate-200 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-lg">
                        <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="No Departments" class="w-16 h-16 flex-shrink-0 text-slate-400">
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-3">No Departments Found</h3>
                    <p class="text-slate-600 text-lg mb-8 max-w-md mx-auto leading-relaxed">Start building your academic structure by adding your first department with year levels</p>
                    <div class="flex flex-col sm:flex-row items-center justify-center space-y-3 sm:space-y-0 sm:space-x-4">
                        <button onclick="openAddModal()" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-8 py-4 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center space-x-3">
                            <img src="{{ asset('icons/plus-icon.svg') }}" alt="Add" class="w-5 h-5 text-white">
                            <span class="font-semibold text-lg">Add Your First Department</span>
                        </button>
                        <div class="text-slate-500 text-sm">
                            <img src="{{ asset('icons/check-circle.svg') }}" alt="Quick" class="w-4 h-4 mr-2 inline-block text-yellow-500">
                            Quick setup in just a few clicks
                        </div>
                    </div>
                </div>
            @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-white to-slate-50 rounded-2xl shadow-xl border border-slate-200/50 p-8">
                <div class="flex items-center mb-8">
                    <img src="{{ asset('icons/stats-icon.svg') }}" alt="Statistics" class="w-12 h-12 flex-shrink-0 mr-4 text-slate-600">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-800">Quick Statistics</h3>
                        <p class="text-slate-600">Overview of your department structure</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center group">
                        <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="Departments" class="w-12 h-12 flex-shrink-0 mx-auto mb-4 text-blue-600">
                        <div class="text-3xl font-bold text-blue-600 mb-2">{{ $departments->count() }}</div>
                        <div class="text-slate-600 font-medium">Total Departments</div>
                        <div class="text-xs text-slate-500 mt-1">Active academic units</div>
                    </div>
                    <div class="text-center group">
                        <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="Years" class="w-12 h-12 flex-shrink-0 mx-auto mb-4 text-green-600">
                        <div class="text-3xl font-bold text-green-600 mb-2">{{ $departments->max('default_years') ?? 0 }}</div>
                        <div class="text-slate-600 font-medium">Available Years</div>
                        <div class="text-xs text-slate-500 mt-1">Academic year levels</div>
                    </div>
                    <div class="text-center group">
                        <img src="{{ asset('icons/stats-icon.svg') }}" alt="Combinations" class="w-12 h-12 flex-shrink-0 mx-auto mb-4 text-purple-600">
                        <div class="text-3xl font-bold text-purple-600 mb-2">{{ $departments->sum('default_years') }}</div>
                        <div class="text-slate-600 font-medium">Total Combinations</div>
                        <div class="text-xs text-slate-500 mt-1">Department-year pairs</div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>

<!-- Add Department Modal -->
<div id="addModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden z-50 flex items-start justify-center py-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 my-4 transform transition-all duration-300 max-h-[calc(100vh-2rem)]">
        <form action="{{ route('departments.store') }}" method="POST" class="flex flex-col h-full">
            @csrf
            <div class="p-8 flex-shrink-0">
                <div class="flex justify-between items-center mb-8">
                    <div class="flex items-center space-x-4">
                        <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="Add Department" class="w-12 h-12 flex-shrink-0 text-blue-600 ">
                        <div>
                            <h3 class="text-2xl font-bold text-slate-800">Add New Department</h3>
                            <p class="text-slate-600 text-sm">Create a new academic department</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-2 rounded-lg transition-all duration-200">
                        <img src="{{ asset('icons/x-circle.svg') }}" alt="Close" class="w-5 h-5 text-slate-400">
                    </button>
                </div>
            </div>
            
            <div class="p-8 space-y-6 flex-1 overflow-y-auto">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-3">Department Name</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="Name" class="w-4 h-4 text-slate-400">
                        </div>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               class="w-full pl-12 pr-4 py-4 border-2 border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50 focus:bg-white @error('name') border-red-500 @enderror" 
                               placeholder="e.g., Computer Science, Biology, Mathematics"
                               required>
                    </div>
                    @error('name')
                        <p class="text-red-500 text-sm mt-2 flex items-center"><img src="{{ asset('icons/x-circle.svg') }}" alt="Error" class="w-4 h-4 mr-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="default_years" class="block text-sm font-semibold text-slate-700 mb-3">Default Years</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <img src="{{ asset('icons/graduation-cap-icon.svg') }}" alt="Years" class="w-4 h-4 text-slate-400">
                        </div>
                        <select id="default_years" 
                                name="default_years" 
                                class="w-full pl-12 pr-4 py-4 border-2 border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50 focus:bg-white @error('default_years') border-red-500 @enderror" 
                                required>
                            <option value="">Select number of years</option>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ old('default_years') == $i ? 'selected' : '' }}>{{ $i }} Year{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    @error('default_years')
                        <p class="text-red-500 text-sm mt-2 flex items-center"><img src="{{ asset('icons/x-circle.svg') }}" alt="Error" class="w-4 h-4 mr-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-3">Description (Optional)</label>
                    <div class="relative">
                        <div class="absolute top-4 left-4 pointer-events-none">
                            <img src="{{ asset('icons/edit-icon.svg') }}" alt="Description" class="w-4 h-4 text-slate-400">
                        </div>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  class="w-full pl-12 pr-4 py-4 border-2 border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50 focus:bg-white resize-none @error('description') border-red-500 @enderror" 
                                  placeholder="Brief description of the department">{{ old('description') }}</textarea>
                    </div>
                    @error('description')
                        <p class="text-red-500 text-sm mt-2 flex items-center"><img src="{{ asset('icons/x-circle.svg') }}" alt="Error" class="w-4 h-4 mr-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start space-x-2">
                        <img src="{{ asset('icons/check-circle.svg') }}" alt="Info" class="w-4 h-4 mt-0.5 text-blue-600">
                        <div class="text-sm text-blue-800">
                            <p class="font-medium mb-1">What happens next?</p>
                            <p>This will create the department and make it available for all year levels (1-5). Students can then be assigned to specific department-year combinations.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-8 border-t border-slate-200 flex justify-end space-x-4 flex-shrink-0">
                <button type="button" onclick="closeAddModal()" class="px-6 py-3 text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all duration-200 font-semibold flex items-center space-x-2 shadow-sm hover:shadow-md">
                    <img src="{{ asset('icons/x-circle.svg') }}" alt="Cancel" class="w-4 h-4 text-slate-700">
                    <span>Cancel</span>
                </button>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl transition-all duration-200 font-semibold flex items-center space-x-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <img src="{{ asset('icons/plus-icon.svg') }}" alt="Add" class="w-4 h-4 text-white">
                    <span>Add Department</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 transform transition-all duration-300">
        <div class="p-8">
            <div class="flex items-center space-x-4 mb-8">
                <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <img src="{{ asset('icons/delete-icon.svg') }}" alt="Delete" class="w-8 h-8 text-white">
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-slate-800">Delete Department</h3>
                    <p class="text-slate-600">This action cannot be undone</p>
                </div>
            </div>
            
            <div class="bg-red-50 border-2 border-red-200 rounded-xl p-6 mb-8">
                <p class="text-slate-700 text-lg leading-relaxed">Are you sure you want to delete <span id="deleteDepartmentName" class="font-bold text-red-700"></span>? This will permanently remove the entire department and all its associated data.</p>
                <div class="flex items-center space-x-2 mt-4 text-red-600">
                    <img src="{{ asset('icons/x-circle.svg') }}" alt="Warning" class="w-4 h-4 text-red-600">
                    <span class="text-sm font-medium">This action cannot be reversed</span>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeDeleteModal()" class="px-6 py-3 text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all duration-200 font-semibold flex items-center space-x-2 shadow-sm hover:shadow-md">
                    <img src="{{ asset('icons/x-circle.svg') }}" alt="Cancel" class="w-4 h-4 text-slate-700">
                    <span>Cancel</span>
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-xl transition-all duration-200 font-semibold flex items-center space-x-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <img src="{{ asset('icons/delete-icon.svg') }}" alt="Delete" class="w-4 h-4 text-white">
                        <span>Delete Department</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Delete Confirmation Modal -->
<div id="bulkDeleteModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 transform transition-all duration-300">
        <div class="p-8">
            <div class="flex items-center space-x-4 mb-8">
                <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <img src="{{ asset('icons/bulk-select-icon.svg') }}" alt="Bulk Delete" class="w-8 h-8 text-white">
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-slate-800">Delete Multiple Departments</h3>
                    <p class="text-slate-600">This action cannot be undone</p>
                </div>
            </div>
            
            <div class="bg-red-50 border-2 border-red-200 rounded-xl p-6 mb-8">
                <p class="text-slate-700 text-lg leading-relaxed">Are you sure you want to delete <span id="bulkDeleteCount" class="font-bold text-red-700"></span> selected departments? This will permanently remove all selected departments and their associated data.</p>
                <div class="flex items-center space-x-2 mt-4 text-red-600">
                    <img src="{{ asset('icons/x-circle.svg') }}" alt="Warning" class="w-4 h-4 text-red-600">
                    <span class="text-sm font-medium">This action cannot be reversed</span>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeBulkDeleteModal()" class="px-6 py-3 text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all duration-200 font-semibold flex items-center space-x-2 shadow-sm hover:shadow-md">
                    <img src="{{ asset('icons/x-circle.svg') }}" alt="Cancel" class="w-4 h-4 text-slate-700">
                    <span>Cancel</span>
                </button>
                <form id="bulkDeleteForm" method="POST" action="{{ route('departments.bulk-delete') }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <div id="bulkDeleteInputs"></div>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-xl transition-all duration-200 font-semibold flex items-center space-x-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <img src="{{ asset('icons/delete-icon.svg') }}" alt="Delete" class="w-4 h-4 text-white">
                        <span>Delete Departments</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
}

function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}

function editDepartment(departmentId) {
    window.location.href = '{{ url("/departments") }}/' + departmentId + '/edit';
}

function deleteDepartment(departmentId, departmentName) {
    document.getElementById('deleteDepartmentName').textContent = departmentName;
    document.getElementById('deleteForm').action = '{{ url("/departments") }}/' + departmentId;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Bulk selection functions
function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const departmentCheckboxes = document.querySelectorAll('.department-checkbox');
    
    departmentCheckboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
    
    updateBulkActions();
}

function updateBulkActions() {
    const departmentCheckboxes = document.querySelectorAll('.department-checkbox');
    const checkedBoxes = document.querySelectorAll('.department-checkbox:checked');
    const selectAllCheckbox = document.getElementById('selectAll');
    const bulkActionsBar = document.getElementById('bulkActionsBar');
    const selectedCount = document.getElementById('selectedCount');
    
    // Update select all checkbox state
    if (selectAllCheckbox) {
        if (checkedBoxes.length === 0) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = false;
        } else if (checkedBoxes.length === departmentCheckboxes.length) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = true;
        } else {
            selectAllCheckbox.indeterminate = true;
            selectAllCheckbox.checked = false;
        }
    }
    
    // Show/hide bulk actions bar
    if (checkedBoxes.length > 0) {
        if (bulkActionsBar) bulkActionsBar.classList.remove('hidden');
        if (selectedCount) selectedCount.textContent = checkedBoxes.length + ' department' + (checkedBoxes.length > 1 ? 's' : '') + ' selected';
    } else {
        if (bulkActionsBar) bulkActionsBar.classList.add('hidden');
    }
}

function deselectAll() {
    const departmentCheckboxes = document.querySelectorAll('.department-checkbox');
    const selectAllCheckbox = document.getElementById('selectAll');
    
    departmentCheckboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    selectAllCheckbox.checked = false;
    selectAllCheckbox.indeterminate = false;
    
    updateBulkActions();
}

function openBulkDeleteModal() {
    const checkedBoxes = document.querySelectorAll('.department-checkbox:checked');
    
    if (checkedBoxes.length === 0) {
        alert('Please select departments to delete.');
        return;
    }
    
    // Update modal content
    document.getElementById('bulkDeleteCount').textContent = checkedBoxes.length;
    
    // Clear previous inputs
    const inputsContainer = document.getElementById('bulkDeleteInputs');
    inputsContainer.innerHTML = '';
    
    // Add hidden inputs for selected department IDs
    checkedBoxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'department_ids[]';
        input.value = checkbox.value;
        inputsContainer.appendChild(input);
    });
    
    document.getElementById('bulkDeleteModal').classList.remove('hidden');
}

function closeBulkDeleteModal() {
    document.getElementById('bulkDeleteModal').classList.add('hidden');
}

// Show modal if there are validation errors
@if($errors->has('name') || $errors->has('default_years') || $errors->has('description'))
    document.addEventListener('DOMContentLoaded', function() {
        openAddModal();
    });
@endif

// Close modals when clicking outside
document.getElementById('addModal').addEventListener('click', function(e) {
    if (e.target === this) closeAddModal();
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

document.getElementById('bulkDeleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeBulkDeleteModal();
});
</script>
</x-app-layout>