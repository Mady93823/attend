<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-700 mb-1">
                    Record Attendance
                </h2>
                <p class="text-sm text-slate-500">
                    Mark student attendance for {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
                </p>
            </div>
            <a href="{{ route('attendance.index') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-slate-600 to-slate-700 border border-transparent rounded-lg font-medium text-xs text-white uppercase tracking-wider hover:from-slate-700 hover:to-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg">
                <div class="w-3 h-3 bg-white rounded mr-2"></div>
                Back to Attendance
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg border border-slate-200 rounded-2xl hover:shadow-xl transition-all duration-300">
                <div class="px-8 py-6 text-gray-900">
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-bold text-gray-800">Record Attendance</h3>
                            
                            <!-- Attendance Status Indicator -->
                            <div id="attendance-status-indicator" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 border border-gray-300 rounded-lg" style="display: none;">
                                <div id="status-dot" class="w-3 h-3 bg-gray-500 rounded-full mr-3 animate-pulse"></div>
                                <span id="status-text" class="text-gray-800 font-semibold text-sm">Select department and year to check status</span>
                            </div>
                        </div>
                    </div>
                    
                    @if(session('success'))
                    <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl shadow-sm" role="alert">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-green-500 rounded mr-3"></div>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                    @endif
                    
                    @if(session('error'))
                    <div class="mb-6 bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 text-red-800 px-6 py-4 rounded-xl shadow-sm" role="alert">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-red-500 rounded mr-3"></div>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                    @endif
                    
                    <form action="{{ route('attendance.store') }}" method="POST" id="attendance-form">
                        @csrf
                        
                        <!-- Hidden fields for date and department -->
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="department" id="selected-department" value="">
                        
                        <div class="mb-8 bg-gradient-to-r from-gray-50 to-gray-100 p-6 rounded-2xl border border-gray-200">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label for="date" class="block text-sm font-semibold text-gray-700 mb-2">Date</label>
                                    <input type="date" id="date" name="date" value="{{ date('Y-m-d') }}" class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-3 px-4" required>
                                </div>
                                <div>
                                    <label for="department-filter" class="block text-sm font-semibold text-gray-700 mb-2">Department</label>
                                    <select id="department-filter" class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-3 px-4" required>
                                        <option value="">Select Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}" {{ $defaultDepartment && $defaultDepartment->id == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="year-filter" class="block text-sm font-semibold text-gray-700 mb-2">Year</label>
                                    <select id="year-filter" class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-3 px-4" required>
                                        <option value="">Select Year</option>
                                        <option value="1">1st Year</option>
                                        <option value="2">2nd Year</option>
                                        <option value="3">3rd Year</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-8 hover:shadow-xl transition-all duration-300">
                            <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-slate-100 border-b border-slate-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-r from-slate-500 to-slate-600 rounded-xl flex items-center justify-center mr-3 shadow-lg">
                                            <i class="fas fa-users text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-lg font-bold text-slate-800 leading-tight">Student Attendance</h4>
                                            <p class="text-xs text-slate-500 leading-relaxed">Mark attendance for each student in the selected department</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4 text-xs">
                                        <div class="flex items-center">
                                            <div class="w-3 h-3 bg-green-400 rounded mr-2"></div>
                                            <span class="text-slate-600">Already Recorded</span>
                                        </div>
                                        <div class="flex items-center">
                                            <div class="w-3 h-3 bg-yellow-400 rounded mr-2"></div>
                                            <span class="text-slate-600">Not Recorded</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="overflow-x-auto bg-white rounded-2xl shadow-xl border border-gray-100">
                                <table class="min-w-full divide-y divide-gray-100">
                                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                        <tr>
                                            <th scope="col" class="px-8 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">ID</th>
                                            <th scope="col" class="px-8 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Name</th>
                                            <th scope="col" class="px-8 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Department</th>
                                            <th scope="col" class="px-8 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Year</th>
                                            <th scope="col" class="px-8 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">Attendance Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="students-table-body" class="bg-white divide-y divide-gray-100">
                                        <!-- Students will be loaded here dynamically -->
                                        <tr>
                                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                                <i class="fas fa-info-circle text-2xl mb-2 block"></i>
                                                Select both department and year to load students
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <div class="flex justify-end mt-8">
                            <button type="submit" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <i class="fas fa-save mr-3"></i>
                                Save Attendance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners for department and year filters
            document.getElementById('department-filter').addEventListener('change', function() {
                loadStudents();
                checkAttendanceStatus();
            });
            document.getElementById('year-filter').addEventListener('change', function() {
                loadStudents();
                checkAttendanceStatus();
            });
            document.getElementById('date').addEventListener('change', function() {
                loadStudents();
                checkAttendanceStatus();
            });
            
            // Load students for the default department on page load
            loadStudents();
            
            // Add form submission handler
            document.getElementById('attendance-form').addEventListener('submit', function(e) {
                const department = document.getElementById('department-filter').value;
                const year = document.getElementById('year-filter').value;
                if (!department || !year) {
                    e.preventDefault();
                    alert('Please select both department and year first.');
                    return;
                }
                
                const studentRows = document.querySelectorAll('.student-row');
                if (studentRows.length === 0) {
                    e.preventDefault();
                    alert('No students loaded. Please select a department.');
                    return;
                }
                
                // Update the hidden department field
                document.getElementById('selected-department').value = department;
            });
            
            function loadStudents() {
                const department = document.getElementById('department-filter').value;
                const year = document.getElementById('year-filter').value;
                const tableBody = document.getElementById('students-table-body');
                
                // If no department or year is selected, show selection message
                if (!department || !year) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                <i class="fas fa-info-circle text-2xl mb-2 block"></i>
                                Select both department and year to load students
                            </td>
                        </tr>
                    `;
                    return;
                }
                
                // Show loading state
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-8 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <svg class="animate-spin h-8 w-8 text-blue-500 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-lg font-semibold text-gray-600">Loading students...</span>
                                <span class="text-sm text-gray-500 mt-1">Please wait while we fetch the student list.</span>
                            </div>
                        </td>
                    </tr>
                `;
                
                // Get the current date from the hidden input
                const currentDate = document.querySelector('input[name="date"]').value;
                
                // Fetch students from the server
                fetch(`/ajax/students?department=${encodeURIComponent(department)}&year=${encodeURIComponent(year)}&date=${encodeURIComponent(currentDate)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    // Handle different response formats
                    const students = Array.isArray(data) ? data : (data.data || []);
                    
                    if (students.length === 0) {
                        tableBody.innerHTML = `
                            <tr>
                                <td colspan="5" class="px-8 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-user-slash text-4xl text-gray-400 mb-4"></i>
                                        <p class="text-lg font-semibold text-gray-600">No students found</p>
                                        <p class="text-sm text-gray-500 mt-1">No students are registered in this department.</p>
                                    </div>
                                </td>
                            </tr>
                        `;
                        return;
                    }
                    
                    let html = '';
                    
                    students.forEach((student, index) => {
                        // Determine which radio button should be checked based on existing attendance
                        const presentChecked = student.attendance_status === 'present' ? 'checked' : '';
                        const absentChecked = student.attendance_status === 'absent' ? 'checked' : '';
                        
                        // Add visual indicator for students with existing attendance
                        const hasAttendance = student.attendance_status !== null;
                        const rowClass = hasAttendance ? 'bg-green-50 border-l-4 border-green-400' : 'bg-yellow-50 border-l-4 border-yellow-400';
                        
                        // Disable radio buttons if attendance is already recorded
                        const disabledAttr = hasAttendance ? 'disabled' : '';
                        const cursorClass = hasAttendance ? 'cursor-not-allowed' : 'cursor-pointer';
                        const opacityClass = hasAttendance ? 'opacity-60' : '';
                        
                        html += `
                            <tr class="student-row hover:bg-gray-50 transition-colors duration-200 ${rowClass}" data-department="${student.department}">
                                <input type="hidden" name="attendance[${index}][student_id]" value="${student.id}">
                                ${hasAttendance ? `<input type="hidden" name="attendance[${index}][status]" value="${student.attendance_status}">` : ''}
                                <td class="px-8 py-5 whitespace-nowrap text-sm font-semibold text-gray-900">${student.roll_number}</td>
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center shadow-lg">
                                                <span class="text-sm font-bold text-white">${student.name.charAt(0)}</span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">${student.name}</div>
                                            ${hasAttendance ? '<div class="text-xs text-green-600 font-medium">Already recorded</div>' : ''}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                        ${student.department}
                                    </span>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        ${student.year} Year
                                    </span>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <div class="flex items-center justify-center space-x-8 ${opacityClass}">
                                        <label class="inline-flex items-center ${cursorClass} group">
                                            <input type="radio" name="attendance[${index}][status]" value="present" class="sr-only" ${presentChecked} ${disabledAttr}>
                                            <div class="relative">
                                                <div class="w-6 h-6 rounded-full border-2 border-green-300 group-hover:border-green-400 transition-all duration-200 ${presentChecked ? 'bg-green-500 border-green-500 shadow-lg' : 'bg-white hover:shadow-md'}"></div>
                                                ${presentChecked ? '<div class="absolute inset-0 flex items-center justify-center"><i class="fas fa-check text-white text-xs"></i></div>' : ''}
                                            </div>
                                            <span class="ml-3 text-sm font-semibold text-green-700">Present</span>
                                        </label>
                                        <label class="inline-flex items-center ${cursorClass} group">
                                            <input type="radio" name="attendance[${index}][status]" value="absent" class="sr-only" ${absentChecked} ${disabledAttr}>
                                            <div class="relative">
                                                <div class="w-6 h-6 rounded-full border-2 border-red-300 group-hover:border-red-400 transition-all duration-200 ${absentChecked ? 'bg-red-500 border-red-500 shadow-lg' : 'bg-white hover:shadow-md'}"></div>
                                                ${absentChecked ? '<div class="absolute inset-0 flex items-center justify-center"><i class="fas fa-times text-white text-xs"></i></div>' : ''}
                                            </div>
                                            <span class="ml-3 text-sm font-semibold text-red-700">Absent</span>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                    
                    tableBody.innerHTML = html;
                    
                    // Add event listeners for radio buttons to update visual state
                    addRadioButtonListeners();
                })
                .catch(error => {
                    console.error('Error loading students:', error);
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-8 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-exclamation-triangle text-4xl text-red-400 mb-4"></i>
                                    <p class="text-lg font-semibold text-red-600">Error loading students</p>
                                    <p class="text-sm text-red-500 mt-1">${error.message}</p>
                                </div>
                            </td>
                        </tr>
                    `;
                });            }
        });
        
        // Function to check attendance status
        function checkAttendanceStatus() {
            const department = document.getElementById('department-filter').value;
            const year = document.getElementById('year-filter').value;
            const date = document.getElementById('date').value;
            const indicator = document.getElementById('attendance-status-indicator');
            const statusDot = document.getElementById('status-dot');
            const statusText = document.getElementById('status-text');
            
            if (!department || !year) {
                indicator.style.display = 'none';
                return;
            }
            
            // Show indicator with loading state
            indicator.style.display = 'inline-flex';
            indicator.className = 'inline-flex items-center px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 border border-gray-300 rounded-lg';
            statusDot.className = 'w-3 h-3 bg-gray-500 rounded-full mr-3 animate-pulse';
            statusText.className = 'text-gray-800 font-semibold text-sm';
            statusText.textContent = 'Checking attendance status...';
            
            fetch(`/ajax/attendance-status?department=${encodeURIComponent(department)}&year=${encodeURIComponent(year)}&date=${encodeURIComponent(date)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.hasAttendance) {
                        indicator.className = 'inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-100 to-emerald-100 border border-green-300 rounded-lg';
                        statusDot.className = 'w-3 h-3 bg-green-500 rounded-full mr-3 animate-pulse';
                        statusText.className = 'text-green-800 font-semibold text-sm';
                        statusText.textContent = 'Attendance Already Recorded';
                    } else {
                        indicator.className = 'inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-100 to-pink-100 border border-red-300 rounded-lg';
                        statusDot.className = 'w-3 h-3 bg-red-500 rounded-full mr-3 animate-pulse';
                        statusText.className = 'text-red-800 font-semibold text-sm';
                        statusText.textContent = 'Attendance Not Recorded Today';
                    }
                })
                .catch(error => {
                    console.error('Error checking attendance status:', error);
                    indicator.className = 'inline-flex items-center px-4 py-2 bg-gradient-to-r from-yellow-100 to-orange-100 border border-yellow-300 rounded-lg';
                    statusDot.className = 'w-3 h-3 bg-yellow-500 rounded-full mr-3 animate-pulse';
                    statusText.className = 'text-yellow-800 font-semibold text-sm';
                    statusText.textContent = 'Error checking status';
                });
        }
         
         // Function to add event listeners for radio buttons
         function addRadioButtonListeners() {
             const radioButtons = document.querySelectorAll('input[type="radio"][name*="[status]"]');
             
             radioButtons.forEach(radio => {
                 radio.addEventListener('change', function() {
                     const label = this.closest('label');
                     const radioGroup = document.querySelectorAll(`input[name="${this.name}"]`);
                     
                     // Reset all radio buttons in this group
                     radioGroup.forEach(r => {
                         const rLabel = r.closest('label');
                         const circle = rLabel.querySelector('div > div');
                         const iconContainer = rLabel.querySelector('div > div:last-child');
                         
                         if (r.value === 'present') {
                             circle.className = 'w-6 h-6 rounded-full border-2 border-green-300 group-hover:border-green-400 transition-all duration-200 bg-white hover:shadow-md';
                             if (iconContainer && iconContainer.querySelector('i')) {
                                 iconContainer.remove();
                             }
                         } else {
                             circle.className = 'w-6 h-6 rounded-full border-2 border-red-300 group-hover:border-red-400 transition-all duration-200 bg-white hover:shadow-md';
                             if (iconContainer && iconContainer.querySelector('i')) {
                                 iconContainer.remove();
                             }
                         }
                     });
                     
                     // Update the selected radio button
                     const selectedCircle = label.querySelector('div > div');
                     const relativeContainer = label.querySelector('div');
                     
                     if (this.value === 'present') {
                         selectedCircle.className = 'w-6 h-6 rounded-full border-2 border-green-300 group-hover:border-green-400 transition-all duration-200 bg-green-500 border-green-500 shadow-lg';
                         // Add check icon
                         const iconDiv = document.createElement('div');
                         iconDiv.className = 'absolute inset-0 flex items-center justify-center';
                         iconDiv.innerHTML = '<i class="fas fa-check text-white text-xs"></i>';
                         relativeContainer.appendChild(iconDiv);
                     } else {
                         selectedCircle.className = 'w-6 h-6 rounded-full border-2 border-red-300 group-hover:border-red-400 transition-all duration-200 bg-red-500 border-red-500 shadow-lg';
                         // Add times icon
                         const iconDiv = document.createElement('div');
                         iconDiv.className = 'absolute inset-0 flex items-center justify-center';
                         iconDiv.innerHTML = '<i class="fas fa-times text-white text-xs"></i>';
                         relativeContainer.appendChild(iconDiv);
                     }
                 });
             });
         }
    </script>
    @endpush
</x-app-layout>