<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Students') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg border border-slate-200 rounded-2xl hover:shadow-xl transition-all duration-300">
                <div class="px-8 py-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-0">Student Management</h2>
                        @can('create', App\Models\Student::class)
                        <div class="flex space-x-3">
                            <a href="{{ route('students.create') }}" class="inline-flex items-center px-6 py-3 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200" style="background: linear-gradient(to right, #3b82f6, #2563eb);" onmouseover="this.style.background='linear-gradient(to right, #2563eb, #1d4ed8)'" onmouseout="this.style.background='linear-gradient(to right, #3b82f6, #2563eb)'">
                                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Add New Student
                            </a>
                            <button onclick="openBulkImportModal()" class="inline-flex items-center px-6 py-3 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200" style="background: linear-gradient(to right, #10b981, #059669);" onmouseover="this.style.background='linear-gradient(to right, #059669, #047857)'" onmouseout="this.style.background='linear-gradient(to right, #10b981, #059669)'">
                                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                                </svg>
                                Bulk Import
                            </button>
                        </div>
                        @endcan
                    </div>

                    @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                    @endif

                    <!-- Filters -->
                    <div class="mb-8 p-6 rounded-2xl border border-gray-200" style="background: linear-gradient(to right, #f9fafb, #f3f4f6);">
                        <form action="{{ route('students.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <label for="department" class="block text-sm font-semibold text-gray-700 mb-2">Department</label>
                                <select id="department" name="department" class="mt-1 block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-3 px-4">
                                    <option value="">All Departments</option>
                                    @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="year" class="block text-sm font-semibold text-gray-700 mb-2">Year</label>
                                <select id="year" name="year" class="mt-1 block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-3 px-4">
                                    <option value="">All Years</option>
                                    @foreach($years as $yr)
                                    <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Search</label>
                                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name or ID" class="mt-1 block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-3 px-4">
                            </div>
                            
                            <div class="flex items-end gap-3">
                                <button type="submit" class="inline-flex items-center px-6 py-3 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200" style="background: linear-gradient(to right, #3b82f6, #2563eb);" onmouseover="this.style.background='linear-gradient(to right, #2563eb, #1d4ed8)'" onmouseout="this.style.background='linear-gradient(to right, #3b82f6, #2563eb)'">
                                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Filter
                                </button>
                                <a href="{{ route('students.index') }}" class="inline-flex items-center px-6 py-3 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200" style="background: linear-gradient(to right, #6b7280, #4b5563);" onmouseover="this.style.background='linear-gradient(to right, #4b5563, #374151)'" onmouseout="this.style.background='linear-gradient(to right, #6b7280, #4b5563)'">
                                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    Reset
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Students Table -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="px-6 py-4 border-b border-gray-200" style="background: linear-gradient(to right, #eef2ff, #faf5ff);">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0 mr-3">
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-800 leading-tight">Student Directory</h3>
                                        <p class="text-xs text-slate-500 leading-relaxed">Manage student records</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <button id="bulk-delete-btn" type="button" class="hidden inline-flex items-center px-4 py-2 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200" style="background: linear-gradient(to right, #ef4444, #dc2626);" onclick="confirmBulkDelete(event)">
                                        <i class="fas fa-trash mr-2"></i>
                                        Delete Selected
                                    </button>
                                    <span id="selected-count" class="hidden text-sm text-gray-600">0 selected</span>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead style="background: linear-gradient(to right, #eff6ff, #eef2ff);">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 mr-2">
                                                <div class="w-3 h-3 rounded bg-blue-500 mr-2"></div>
                                                Select
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <div class="w-3 h-3 rounded bg-indigo-500 mr-2"></div>
                                                Reg No
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <div class="w-3 h-3 rounded bg-green-500 mr-2"></div>
                                                Student Details
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <div class="w-3 h-3 rounded bg-orange-500 mr-2"></div>
                                                Department
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <div class="w-3 h-3 rounded bg-teal-500 mr-2"></div>
                                                Academic Year
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <div class="w-3 h-3 rounded bg-purple-500 mr-2"></div>
                                                Attendance Rate
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center justify-center">
                                                <div class="w-3 h-3 rounded bg-pink-500 mr-2"></div>
                                                Actions
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse($students as $student)
                                    <tr class="transition-all duration-200" onmouseover="this.style.background='linear-gradient(to right, #eff6ff, #eef2ff)'" onmouseout="this.style.background=''">
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="student-checkbox rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="bg-blue-100 rounded-lg px-3 py-2 inline-block">
                                                <span class="text-sm font-bold text-blue-800">{{ $student->roll_number }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-shrink-0">
                                                    <div class="h-12 w-12 rounded-full flex items-center justify-center shadow-lg ring-2" style="background: linear-gradient(to right, #22c55e, #16a34a); --tw-ring-color: rgb(187 247 208);">
                                                        <span class="text-lg font-bold text-white">{{ substr($student->name, 0, 1) }}</span>
                                                    </div>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="text-sm font-semibold text-gray-900 leading-relaxed">{{ $student->name }}</div>
                                                    <div class="text-sm text-gray-600 leading-relaxed flex items-center">
                                                        <i class="fas fa-id-badge mr-1 text-gray-400"></i>
                                                        Roll: {{ $student->roll_number }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="bg-orange-100 rounded-lg px-4 py-2 inline-block border border-orange-200">
                                                <span class="text-sm font-semibold text-orange-800 flex items-center">
                                                    <div class="w-2 h-2 rounded bg-orange-600 mr-2"></div>
                                                    {{ is_object($student->department) ? $student->department->name : $student->department }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="bg-teal-100 rounded-lg px-4 py-2 inline-block border border-teal-200">
                                                <span class="text-sm font-semibold text-teal-800 flex items-center">
                                                    <div class="w-2 h-2 rounded bg-teal-600 mr-2"></div>
                                                    {{ $student->year }} Year
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center space-x-3">
                                                <div class="flex-1">
                                                    <div class="w-24 bg-gray-200 rounded-full h-3 shadow-inner">
                                                        <div class="h-3 rounded-full shadow-sm transition-all duration-300" style="background: linear-gradient(to right, #c084fc, #9333ea); width: {{ $student->attendance_rate }}%"></div>
                                                    </div>
                                                </div>
                                                <div class="bg-purple-100 rounded-lg px-3 py-1">
                                                    <span class="text-sm font-bold text-purple-800">{{ $student->attendance_rate }}%</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex justify-center space-x-2">
                                                <a href="{{ route('students.show', $student) }}" class="inline-flex items-center px-3 py-2 text-white text-xs font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 border border-blue-300" style="background: linear-gradient(to right, #3b82f6, #2563eb);" onmouseover="this.style.background='linear-gradient(to right, #2563eb, #1d4ed8)'" onmouseout="this.style.background='linear-gradient(to right, #3b82f6, #2563eb)'">
                                                    <div class="w-2 h-2 rounded bg-white mr-2"></div>
                                                    View
                                                </a>
                                                @can('update', $student)
                                                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center px-3 py-2 text-white text-xs font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 border border-amber-300" style="background: linear-gradient(to right, #f59e0b, #ea580c);" onmouseover="this.style.background='linear-gradient(to right, #d97706, #c2410c)'" onmouseout="this.style.background='linear-gradient(to right, #f59e0b, #ea580c)'">
                                                    <div class="w-2 h-2 rounded bg-white mr-2"></div>
                                                    Edit
                                                </a>
                                                @endcan
                                                @can('delete', $student)
                                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline-block" onsubmit="return confirmIndividualDelete(event, '{{ $student->name }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-3 py-2 text-white text-xs font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 border border-red-300" style="background: linear-gradient(to right, #ef4444, #dc2626);" onmouseover="this.style.background='linear-gradient(to right, #dc2626, #b91c1c)'" onmouseout="this.style.background='linear-gradient(to right, #ef4444, #dc2626)'">
                                                        <div class="w-2 h-2 rounded bg-white mr-2"></div>
                                                        Delete
                                                    </button>
                                                </form>
                                                @endcan
                                            </div>
                                        </td>
                                </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-16 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="w-20 h-20 rounded-full flex items-center justify-center mb-6 shadow-lg" style="background: linear-gradient(to right, #f3f4f6, #e5e7eb);">
                                                    <img src="{{ asset('icons/circle-gray.svg') }}" alt="Gray indicator" class="w-12 h-12 flex-shrink-0">
                                                </div>
                                                <h3 class="text-xl font-semibold text-gray-700 mb-2">No students found</h3>
                                                <p class="text-gray-500 mb-4 leading-relaxed">Try adjusting your search criteria or add a new student to get started.</p>
                                                @can('create', App\Models\Student::class)
                                                <a href="{{ route('students.create') }}" class="inline-flex items-center px-4 py-2 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200" style="background: linear-gradient(to right, #3b82f6, #2563eb);" onmouseover="this.style.background='linear-gradient(to right, #2563eb, #1d4ed8)'" onmouseout="this.style.background='linear-gradient(to right, #3b82f6, #2563eb)'">
                                                    <div class="w-2 h-2 rounded bg-white mr-2"></div>
                                                    Add First Student
                                                </a>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 flex justify-center">
                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Delete Form -->
    <form id="bulk-delete-form" action="{{ route('students.bulk-delete') }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
        <input type="hidden" id="bulk-student-ids" name="student_ids">
    </form>

    <script>
        // Select All functionality
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.student-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkDeleteButton();
        });

        // Individual checkbox functionality
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('student-checkbox')) {
                updateBulkDeleteButton();
                
                // Update select-all checkbox
                const allCheckboxes = document.querySelectorAll('.student-checkbox');
                const checkedCheckboxes = document.querySelectorAll('.student-checkbox:checked');
                const selectAllCheckbox = document.getElementById('select-all');
                
                if (checkedCheckboxes.length === 0) {
                    selectAllCheckbox.indeterminate = false;
                    selectAllCheckbox.checked = false;
                } else if (checkedCheckboxes.length === allCheckboxes.length) {
                    selectAllCheckbox.indeterminate = false;
                    selectAllCheckbox.checked = true;
                } else {
                    selectAllCheckbox.indeterminate = true;
                }
            }
        });

        function updateBulkDeleteButton() {
            const checkedCheckboxes = document.querySelectorAll('.student-checkbox:checked');
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const selectedCount = document.getElementById('selected-count');
            
            if (checkedCheckboxes.length > 0) {
                bulkDeleteBtn.classList.remove('hidden');
                selectedCount.classList.remove('hidden');
                selectedCount.textContent = checkedCheckboxes.length + ' selected';
            } else {
                bulkDeleteBtn.classList.add('hidden');
                selectedCount.classList.add('hidden');
            }
        }

        function confirmBulkDelete(event) {
            console.log('confirmBulkDelete called');
            
            // Prevent any default behavior
            if (event) {
                event.preventDefault();
                event.stopPropagation();
                console.log('Event prevented');
            }
            
            const checkedCheckboxes = document.querySelectorAll('.student-checkbox:checked');
            console.log('Checked checkboxes:', checkedCheckboxes.length);
            
            if (checkedCheckboxes.length === 0) {
                alert('Please select at least one student to delete.');
                return false;
            }
            
            // Create a more prominent confirmation dialog
            const studentNames = Array.from(checkedCheckboxes).map(cb => {
                const row = cb.closest('tr');
                const nameCell = row.querySelector('td:nth-child(3)');
                return nameCell ? nameCell.textContent.trim() : 'Unknown';
            });
            
            // Show custom modal instead of browser confirm
            showBulkDeleteModal(checkedCheckboxes, studentNames);
            
            return false;
        }
        
        function showBulkDeleteModal(checkedCheckboxes, studentNames) {
            // Create modal HTML
            const modalHtml = `
                <div id="bulk-delete-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                    <div style="background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 90%; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <div style="font-size: 48px; color: #ef4444; margin-bottom: 10px;">⚠️</div>
                            <h2 style="color: #dc2626; font-size: 24px; font-weight: bold; margin: 0;">BULK DELETE CONFIRMATION</h2>
                        </div>
                        <div style="margin-bottom: 20px; line-height: 1.6;">
                            <p style="margin-bottom: 15px; font-size: 16px;">You are about to delete <strong>${checkedCheckboxes.length} student(s)</strong>:</p>
                            <div style="background: #f3f4f6; padding: 15px; border-radius: 8px; margin-bottom: 15px; max-height: 150px; overflow-y: auto;">
                                ${studentNames.map(name => `<div style="margin-bottom: 5px;">• ${name}</div>`).join('')}
                            </div>
                            <p style="color: #dc2626; font-weight: bold; margin: 0;">❗ This action CANNOT be undone!</p>
                        </div>
                        <div style="display: flex; gap: 15px; justify-content: center;">
                            <button id="cancel-bulk-delete" style="padding: 12px 24px; background: #6b7280; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600;">Cancel</button>
                            <button id="confirm-bulk-delete" style="padding: 12px 24px; background: #dc2626; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600;">Delete Students</button>
                        </div>
                    </div>
                </div>
            `;
            
            // Add modal to page
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Add event listeners
            document.getElementById('cancel-bulk-delete').addEventListener('click', function() {
                document.getElementById('bulk-delete-modal').remove();
            });
            
            document.getElementById('confirm-bulk-delete').addEventListener('click', function() {
                const studentIds = Array.from(checkedCheckboxes).map(cb => cb.value);
                document.getElementById('bulk-student-ids').value = JSON.stringify(studentIds);
                document.getElementById('bulk-delete-form').submit();
                document.getElementById('bulk-delete-modal').remove();
            });
            
            // Close modal when clicking outside
            document.getElementById('bulk-delete-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.remove();
                }
            });
        }
        
        function confirmIndividualDelete(event, studentName) {
            const confirmMessage = `⚠️ DELETE CONFIRMATION ⚠️\n\n` +
                `You are about to delete student: ${studentName}\n\n` +
                `❗ This action CANNOT be undone!\n\n` +
                `Are you absolutely sure you want to proceed?`;
            
            // Return true to allow form submission, false to prevent it
            return confirm(confirmMessage);
        }

        // Bulk Import Modal Functions
        function openBulkImportModal() {
            const modal = document.createElement('div');
            modal.id = 'bulk-import-modal';
            modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50';
            modal.innerHTML = `
                <div class="relative top-10 mx-auto p-0 w-11/12 md:w-3/4 lg:w-1/2 xl:w-2/5 shadow-2xl rounded-3xl bg-white overflow-hidden">
                    <!-- Header with gradient background -->
                    <div class="px-8 py-6 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold">Bulk Import Students</h3>
                                    <p class="text-blue-100 text-sm">Import multiple students from Excel file</p>
                                </div>
                            </div>
                            <button onclick="closeBulkImportModal()" class="text-white hover:text-blue-200 transition-colors p-2 hover:bg-white hover:bg-opacity-10 rounded-lg">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-8">
                        <!-- Instructions and Demo Download -->
                        <div class="mb-8">
                            <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-6 border border-blue-100">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-800 mb-2">📋 Getting Started</h4>
                                        <p class="text-gray-600 mb-4">Follow these simple steps to import your students:</p>
                                        <ol class="text-sm text-gray-600 space-y-1 ml-4">
                                            <li class="flex items-center"><span class="w-5 h-5 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs mr-2">1</span>Download the demo template</li>
                                            <li class="flex items-center"><span class="w-5 h-5 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs mr-2">2</span>Fill in your student data</li>
                                            <li class="flex items-center"><span class="w-5 h-5 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs mr-2">3</span>Upload the completed file</li>
                                        </ol>
                                    </div>
                                    <button onclick="downloadDemoExcel()" class="ml-4 inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 hover:from-green-600 hover:to-emerald-600">
                                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        Download Template
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Upload Area -->
                        <div id="drop-zone" class="relative border-2 border-dashed border-gray-300 rounded-2xl p-12 text-center hover:border-blue-400 hover:bg-blue-50 transition-all duration-300 cursor-pointer group">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-purple-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl"></div>
                            <div class="relative z-10">
                                <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-100 to-purple-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <svg class="h-8 w-8 text-blue-600" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-xl font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">Drop your Excel file here</p>
                                    <p class="text-gray-500">or <span class="text-blue-600 font-medium">click to browse</span></p>
                                    <div class="flex items-center justify-center space-x-4 mt-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            .xlsx
                                        </span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            .xls
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <input type="file" id="excel-file-input" accept=".xlsx,.xls" class="hidden">
                        </div>
                        
                        <!-- File Info -->
                        <div id="file-info" class="mt-6 hidden">
                            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center mr-3">
                                        <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-green-800">File Ready</p>
                                        <p id="file-name" class="text-sm text-green-600"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Progress Indicator -->
                        <div id="import-progress" class="mt-6 hidden">
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mr-3">
                                        <svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-blue-800">Processing Import</p>
                                        <p class="text-sm text-blue-600">Please wait while we import your students...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer Actions -->
                    <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                        <div class="flex justify-end space-x-4">
                            <button onclick="closeBulkImportModal()" class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-100 hover:border-gray-400 transition-all duration-200">
                                Cancel
                            </button>
                            <button id="import-btn" onclick="processImport()" disabled class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none disabled:shadow-lg">
                                <span class="flex items-center">
                                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    Import Students
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            setupDropZone();
        }

        function closeBulkImportModal() {
            const modal = document.getElementById('bulk-import-modal');
            if (modal) {
                modal.remove();
            }
        }

        function setupDropZone() {
            const dropZone = document.getElementById('drop-zone');
            const fileInput = document.getElementById('excel-file-input');
            const fileInfo = document.getElementById('file-info');
            const fileName = document.getElementById('file-name');
            const importBtn = document.getElementById('import-btn');

            // Make drop zone clickable
            dropZone.addEventListener('click', () => {
                fileInput.click();
            });

            // Drag and drop event handlers
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });

            function highlight(e) {
                dropZone.classList.add('border-blue-500', 'bg-blue-100');
                dropZone.classList.remove('border-gray-300');
            }

            function unhighlight(e) {
                dropZone.classList.remove('border-blue-500', 'bg-blue-100');
                dropZone.classList.add('border-gray-300');
            }

            dropZone.addEventListener('drop', handleDrop, false);
            fileInput.addEventListener('change', handleFileSelect, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                handleFiles(files);
            }

            function handleFileSelect(e) {
                const files = e.target.files;
                handleFiles(files);
            }

            function handleFiles(files) {
                if (files.length > 0) {
                    const file = files[0];
                    if (file.type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' || 
                        file.type === 'application/vnd.ms-excel' || 
                        file.name.endsWith('.xlsx') || 
                        file.name.endsWith('.xls')) {
                        fileName.textContent = file.name;
                        fileInfo.classList.remove('hidden');
                        importBtn.disabled = false;
                        window.selectedFile = file;
                    } else {
                        showError('Please select a valid Excel file (.xlsx or .xls)');
                    }
                }
            }
        }

        function showError(message) {
            // Create a temporary error notification
            const errorDiv = document.createElement('div');
            errorDiv.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            errorDiv.textContent = message;
            document.body.appendChild(errorDiv);
            
            // Animate in
            setTimeout(() => {
                errorDiv.classList.remove('translate-x-full');
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                errorDiv.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(errorDiv);
                }, 300);
            }, 3000);
        }

        function downloadDemoExcel() {
            // Use the direct route to download the demo Excel file
            window.location.href = '/demo_student_data.xlsx';
        }

        function showSuccessMessage(message) {
            // Remove any existing notifications
            const existingNotifications = document.querySelectorAll('.notification-popup');
            existingNotifications.forEach(n => n.remove());
            
            const notification = document.createElement('div');
            notification.className = 'notification-popup fixed top-4 right-4 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            notification.innerHTML = `
                <div class="flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>${message}</span>
                </div>
            `;
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }

        function showErrorMessage(message) {
            // Remove any existing notifications
            const existingNotifications = document.querySelectorAll('.notification-popup');
            existingNotifications.forEach(n => n.remove());
            
            const notification = document.createElement('div');
            notification.className = 'notification-popup fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            notification.innerHTML = `
                <div class="flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            `;
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Auto remove after 10 seconds (longer for errors)
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => notification.remove(), 300);
            }, 10000);
        }

        function processImport() {
            if (!window.selectedFile) {
                alert('Please select a file first');
                return;
            }

            const formData = new FormData();
            formData.append('excel_file', window.selectedFile);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            document.getElementById('import-progress').classList.remove('hidden');
            document.getElementById('import-btn').disabled = true;

            fetch('/students/bulk-import', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Check if response is ok and content type is JSON
                if (!response.ok) {
                    throw new Error(`Server error: ${response.status} ${response.statusText}`);
                }
                
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Server returned non-JSON response. Please check server logs.');
                }
                
                return response.json();
            })
            .then(data => {
                document.getElementById('import-progress').classList.add('hidden');
                if (data.success) {
                    showSuccessMessage(`Successfully imported ${data.count} students!`);
                    closeBulkImportModal();
                    location.reload();
                } else {
                    showErrorMessage('Import failed: ' + (data.message || 'Unknown error'));
                    document.getElementById('import-btn').disabled = false;
                }
            })
            .catch(error => {
                document.getElementById('import-progress').classList.add('hidden');
                document.getElementById('import-btn').disabled = false;
                showErrorMessage('Import failed: ' + error.message);
            });
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target && e.target.id === 'bulk-import-modal') {
                closeBulkImportModal();
            }
        });
    </script>
</x-app-layout>