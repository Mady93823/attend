<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-700 mb-1">
                    Edit Attendance
                </h2>
                <p class="text-sm text-slate-500">
                    Modify attendance records for {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
                </p>
            </div>
            <a href="{{ route('attendance.index') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-slate-600 to-slate-700 border border-transparent rounded-lg font-medium text-xs text-white uppercase tracking-wider hover:from-slate-700 hover:to-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Attendance
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl border-0 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-8 py-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="bg-gradient-to-r from-purple-500 to-pink-600 rounded-full p-3 shadow-lg">
                                <i class="fas fa-edit text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800 leading-tight">
                                    Edit Past Attendance
                                </h1>
                                <p class="text-gray-600 mt-1 leading-relaxed">
                                    Update attendance records and provide reasons for changes
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-8">
                    
                    @if(session('success'))
                    <div class="mb-8 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6 shadow-sm">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-500 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-semibold text-green-800 mb-1">Success!</h3>
                                <p class="text-sm text-green-700">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(session('error'))
                    <div class="mb-8 bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-xl p-6 shadow-sm">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-semibold text-red-800 mb-1">Error!</h3>
                                <p class="text-sm text-red-700">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <form action="{{ route('attendance.past.update', $date) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-8 bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full p-2 mr-3">
                                    <i class="fas fa-filter text-white text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Filter Options</h3>
                            </div>
                            <div class="space-y-2">
                                <label for="department-filter" class="flex items-center text-sm font-semibold text-gray-700">
                                    <i class="fas fa-building mr-2 text-orange-500"></i>
                                    Filter by Department
                                </label>
                                <div class="relative">
                                    <select id="department-filter" class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 appearance-none">
                                        <option value="">All Departments</option>
                                        @foreach($departments as $dept)
                                        <option value="{{ $dept }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-8">
                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                                <div class="flex items-center">
                                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full p-2 mr-3">
                                        <i class="fas fa-users text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-800">Student Attendance Records</h3>
                                        <p class="text-sm text-gray-600 mt-1">Update attendance status and provide reasons for changes</p>
                                    </div>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <i class="fas fa-id-card mr-2 text-blue-500"></i>
                                                    Reg No
                                                </div>
                                            </th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <i class="fas fa-user mr-2 text-green-500"></i>
                                                    Full Name
                                                </div>
                                            </th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <i class="fas fa-building mr-2 text-orange-500"></i>
                                                    Department
                                                </div>
                                            </th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <i class="fas fa-calendar-alt mr-2 text-teal-500"></i>
                                                    Year
                                                </div>
                                            </th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <i class="fas fa-check-circle mr-2 text-purple-500"></i>
                                                    Attendance Status
                                                </div>
                                            </th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <i class="fas fa-comment mr-2 text-pink-500"></i>
                                                    Reason for Change
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse ($attendances as $attendance)
                                    <tr class="student-row hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200" data-department="{{ $attendance->student->department ? $attendance->student->department->name : $attendance->student->department }}">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="bg-blue-100 rounded-lg px-3 py-1">
                                                    <span class="text-sm font-semibold text-blue-800">{{ $attendance->student->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="bg-green-100 rounded-full w-8 h-8 flex items-center justify-center mr-3">
                                                    <i class="fas fa-user text-green-600 text-sm"></i>
                                                </div>
                                                <span class="text-sm font-medium text-gray-900 leading-relaxed">{{ $attendance->student->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="bg-orange-100 rounded-lg px-3 py-1 inline-block">
                                                <span class="text-sm font-medium text-orange-800">{{ $attendance->student->department ? $attendance->student->department->name : $attendance->student->department }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="bg-teal-100 rounded-lg px-3 py-1 inline-block">
                                                <span class="text-sm font-medium text-teal-800">{{ $attendance->student->year }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex space-x-3">
                                                <label class="inline-flex items-center cursor-pointer group">
                                                    <div class="relative">
                                                        <input type="radio" name="attendance[{{ $attendance->id }}]" value="present" 
                                                               {{ $attendance->status === 'present' ? 'checked' : '' }}
                                                               class="sr-only peer">
                                                        <div class="w-5 h-5 border-2 border-green-300 rounded-full peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 group-hover:border-green-400">
                                                            <div class="w-2 h-2 bg-white rounded-full absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity duration-200"></div>
                                                        </div>
                                                    </div>
                                                    <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-green-600 transition-colors duration-200">
                                                        <i class="fas fa-check-circle mr-1 text-green-500"></i>
                                                        Present
                                                    </span>
                                                </label>
                                                <label class="inline-flex items-center cursor-pointer group">
                                                    <div class="relative">
                                                        <input type="radio" name="attendance[{{ $attendance->id }}]" value="absent" 
                                                               {{ $attendance->status === 'absent' ? 'checked' : '' }}
                                                               class="sr-only peer">
                                                        <div class="w-5 h-5 border-2 border-red-300 rounded-full peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 group-hover:border-red-400">
                                                            <div class="w-2 h-2 bg-white rounded-full absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity duration-200"></div>
                                                        </div>
                                                    </div>
                                                    <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-red-600 transition-colors duration-200">
                                                        <i class="fas fa-times-circle mr-1 text-red-500"></i>
                                                        Absent
                                                    </span>
                                                </label>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="relative">
                                                <input type="text" name="reason[{{ $attendance->id }}]" 
                                                       placeholder="Enter reason for change..."
                                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-pink-100 focus:border-pink-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md placeholder-gray-400">
                                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                    <i class="fas fa-comment text-gray-400 text-sm"></i>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <i class="fas fa-calendar-times text-4xl text-slate-300 mb-3"></i>
                                                <p class="text-slate-500 font-medium">No attendance records found</p>
                                                <p class="text-sm text-slate-400 mt-1">No attendance data available for this date</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                        
                    <div class="flex justify-end mt-8 pt-6 border-t border-gray-200">
                        <button type="submit" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-wider hover:from-purple-700 hover:to-pink-700 focus:outline-none focus:ring-4 focus:ring-purple-300 focus:ring-offset-2 active:from-purple-800 active:to-pink-800 disabled:opacity-50 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-save mr-3 text-lg"></i>
                            Update Attendance Records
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
            const departmentFilter = document.getElementById('department-filter');
            const studentRows = document.querySelectorAll('.student-row');
            
            departmentFilter.addEventListener('change', function() {
                const selectedDepartment = this.value;
                
                studentRows.forEach(row => {
                    const rowDepartment = row.getAttribute('data-department');
                    
                    if (selectedDepartment === '' || rowDepartment === selectedDepartment) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>