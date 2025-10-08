<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-8">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl font-bold text-white">
                    <div class="w-7 h-7 rounded bg-slate-300 mr-3 inline-block"></div>
                    Department Attendance Report
                </h1>
                <p class="text-slate-300 mt-2">Comprehensive attendance analysis by department</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">
                                <div class="w-6 h-6 rounded bg-slate-600 mr-2 inline-block"></div>
                                Department Analysis
                            </h2>
                            <p class="text-slate-600 mt-1">Select a department to view detailed attendance statistics</p>
                        </div>
                        <a href="{{ route('reports.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-slate-600 to-slate-700 text-white font-semibold rounded-xl shadow-lg hover:from-slate-700 hover:to-slate-800 transform hover:scale-105 transition-all duration-200">
                            <div class="w-4 h-4 rounded bg-white mr-2"></div>
                            Back to Reports
                        </a>
                    </div>

                    <!-- Department Selection and Date Range Filter -->
                    <div class="mb-8 bg-gradient-to-r from-slate-50 to-slate-100 p-6 rounded-xl border border-slate-200">
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold text-slate-800">
                                <div class="w-5 h-5 rounded bg-slate-600 mr-2 inline-block"></div>
                                Report Filters
                            </h3>
                            <p class="text-slate-600 text-sm mt-1">Configure your department report parameters</p>
                        </div>
                        
                        <form id="departmentReportForm" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <label for="department" class="block text-sm font-semibold text-slate-700 mb-2">
                                    <div class="w-3 h-3 rounded bg-slate-500 mr-1 inline-block"></div>
                                    Department
                                </label>
                                <select id="department" name="department" class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)
                                    <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-2">
                                    <div class="w-3 h-3 rounded bg-slate-500 mr-1 inline-block"></div>
                                    Start Date
                                </label>
                                <input type="date" id="start_date" name="start_date" value="{{ request('start_date', $defaultStartDate) }}"
                                    class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            </div>
                            
                            <div>
                                <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-2">
                                    <div class="w-3 h-3 rounded bg-slate-500 mr-1 inline-block"></div>
                                    End Date
                                </label>
                                <input type="date" id="end_date" name="end_date" value="{{ request('end_date', $defaultEndDate) }}"
                                    class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            </div>
                            
                            <div class="flex flex-col justify-end space-y-2">
                                <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl shadow-lg hover:from-blue-700 hover:to-blue-800 transform hover:scale-105 transition-all duration-200">
                                    <div class="w-4 h-4 rounded bg-white mr-2"></div>
                                    Generate Report
                                </button>
                                @if(request('department'))
                                <div class="flex space-x-2">
                                    <a href="{{ route('reports.export.department') }}?department={{ request('department') }}&start_date={{ request('start_date', $defaultStartDate) }}&end_date={{ request('end_date', $defaultEndDate) }}" class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white font-medium rounded-lg shadow hover:from-red-600 hover:to-red-700 transition-all duration-200">
                                        <div class="w-3 h-3 rounded bg-white mr-1"></div>
                                        PDF
                                    </a>
                                    <a href="{{ route('reports.export.department') }}?department={{ request('department') }}&start_date={{ request('start_date', $defaultStartDate) }}&end_date={{ request('end_date', $defaultEndDate) }}&format=csv" class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-lg shadow hover:from-green-600 hover:to-green-700 transition-all duration-200">
                                        <div class="w-3 h-3 rounded bg-white mr-1"></div>
                                        CSV
                                    </a>
                                </div>
                                @endif
                            </div>
                        </form>
                    </div>

                    @if(request('department'))
                    <!-- Department Summary -->
                    <div class="mb-8">
                        <div class="mb-6">
                            <h3 class="text-xl font-bold text-slate-800">
                                <div class="w-5 h-5 rounded bg-slate-600 mr-2 inline-block"></div>
                                {{ request('department') }} Department Summary
                            </h3>
                            <p class="text-slate-600 text-sm mt-1">Key attendance metrics for the selected period</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-xl shadow-lg border border-blue-200 hover:shadow-xl transition-all duration-300">
                                <div class="flex items-center">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-full p-3 mr-4 shadow-lg">
                                        <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-blue-700">Total Students</p>
                                        <p class="text-2xl font-bold text-blue-900">{{ $stats['totalStudents'] }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-xl shadow-lg border border-green-200 hover:shadow-xl transition-all duration-300">
                                <div class="flex items-center">
                                    <div class="rounded-full p-3 mr-4 shadow-lg" style="background: linear-gradient(to right, #22c55e, #16a34a);">
                                        <img src="{{ asset('icons/circle-green.svg') }}" alt="Green indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-green-700">Present Records</p>
                                        <p class="text-2xl font-bold text-green-900">{{ $stats['presentCount'] ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-red-50 to-red-100 p-6 rounded-xl shadow-lg border border-red-200 hover:shadow-xl transition-all duration-300">
                                <div class="flex items-center">
                                    <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-full p-3 mr-4 shadow-lg">
                                        <img src="{{ asset('icons/circle-red.svg') }}" alt="Red indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-red-700">Absent Records</p>
                                        <p class="text-2xl font-bold text-red-900">{{ $stats['absentCount'] ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-xl shadow-lg border border-purple-200 hover:shadow-xl transition-all duration-300">
                                <div class="flex items-center">
                                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-full p-3 mr-4 shadow-lg">
                                        <img src="{{ asset('icons/circle-purple.svg') }}" alt="Purple indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-purple-700">Attendance Rate</p>
                                        <p class="text-2xl font-bold text-purple-900">{{ $stats['attendanceRate'] ?? 0 }}%</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Year-wise Statistics -->
                    <div class="bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-xl border border-gray-200 mb-8">
                        <div class="flex items-center mb-6">
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full p-3 mr-4 shadow-lg">
                                <div class="w-5 h-5 rounded bg-white"></div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">Year-wise Statistics</h3>
                                <p class="text-gray-600">Attendance breakdown by academic year</p>
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto rounded-xl shadow-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gradient-to-r from-indigo-500 to-purple-600">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Year
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Total Students
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Present Records
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Absent Records
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Attendance Rate
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($yearStats as $year => $stats)
                                    <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-blue-50 transition-all duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">Year {{ $year }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ $stats['totalStudents'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-700 font-medium">{{ $stats['presentCount'] ?? 0 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-700 font-medium">{{ $stats['absentCount'] ?? 0 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-20 bg-gray-200 rounded-full h-3 mr-3 shadow-inner">
                                                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full transition-all duration-300" style="width: {{ $stats['attendanceRate'] ?? 0 }}%"></div>
                                                </div>
                                                <span class="text-sm font-semibold text-gray-800">{{ $stats['attendanceRate'] ?? 0 }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Date-wise Attendance Trend -->
                    <div class="bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-xl border border-gray-200 mb-8">
                        <div class="flex items-center mb-6">
                            <div class="bg-gradient-to-r from-blue-500 to-cyan-600 rounded-full p-3 mr-4 shadow-lg">
                                <div class="w-5 h-5 rounded bg-white"></div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">Date-wise Attendance Trend</h3>
                                <p class="text-gray-600">Daily attendance patterns and trends</p>
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto rounded-xl shadow-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gradient-to-r from-blue-500 to-cyan-600">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Date
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Present
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Absent
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Total
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider">
                                            <div class="w-3 h-3 rounded bg-white mr-2"></div>Attendance Rate
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @if(!empty($dateStats))
                                        @foreach($dateStats as $date => $stats)
                                        <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-cyan-50 transition-all duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-700 font-medium">{{ $stats['presentCount'] ?? 0 }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-700 font-medium">{{ $stats['absentCount'] ?? 0 }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ $stats['totalCount'] ?? 0 }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-20 bg-gray-200 rounded-full h-3 mr-3 shadow-inner">
                                                        <div class="bg-gradient-to-r from-blue-400 to-cyan-600 h-3 rounded-full transition-all duration-300" style="width: {{ $stats['attendanceRate'] ?? 0 }}%"></div>
                                                    </div>
                                                    <span class="text-sm font-semibold text-gray-800">{{ $stats['attendanceRate'] ?? 0 }}%</span>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center mb-3">
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                        </svg>
                                                    </div>
                                                    <p class="text-lg font-medium">No attendance data found</p>
                                                    <p class="text-sm">No attendance records available for the selected date range.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Student-wise Attendance Details -->
                        <div class="bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-xl border border-gray-200">
                            <div class="flex items-center mb-6">
                                <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-full p-3 mr-4 shadow-lg">
                                    <div class="w-5 h-5 rounded bg-white"></div>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-800 leading-tight">Student-wise Attendance Details</h3>
                                    <p class="text-gray-600 leading-relaxed">Individual student attendance records and performance</p>
                                </div>
                            </div>
                            <div class="overflow-x-auto rounded-xl shadow-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gradient-to-r from-emerald-500 to-teal-600">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-white mr-2"></div>Student Details
                                            </th>
                                            <th class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-white mr-2"></div>Academic Year
                                            </th>
                                            <th class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-white mr-2"></div>Present Days
                                            </th>
                                            <th class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-white mr-2"></div>Absent Days
                                            </th>
                                            <th class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-white mr-2"></div>Attendance Rate
                                            </th>
                                            <th class="px-6 py-4 text-left text-sm font-semibold text-white uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-white mr-2"></div>Actions
                                            </th>
                                        </tr>
                                    </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse($studentStats as $student)
                                    <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-emerald-50 transition-all duration-200 leading-relaxed">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex flex-col">
                                                <div class="flex items-center mb-1">
                                                    <div class="w-8 h-8 bg-gradient-to-r from-indigo-100 to-indigo-200 rounded-lg flex items-center justify-center mr-3">
                                                        <div class="w-3 h-3 rounded bg-indigo-600"></div>
                                                    </div>
                                                    <span class="text-sm font-semibold text-gray-900">{{ $student['name'] }}</span>
                                                </div>
                                                <div class="flex items-center ml-11">
                                                    <span class="text-xs font-mono text-gray-600 bg-gray-100 px-2 py-1 rounded">{{ $student['id'] }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                <div class="w-2 h-2 rounded bg-orange-800 mr-1"></div>
                                                Year {{ $student['year'] }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gradient-to-r from-green-100 to-green-200 rounded-lg flex items-center justify-center mr-2">
                                                    <div class="w-3 h-3 rounded bg-green-600"></div>
                                                </div>
                                                <span class="text-sm font-bold text-green-700">{{ $student['presentCount'] ?? 0 }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gradient-to-r from-red-100 to-red-200 rounded-lg flex items-center justify-center mr-2">
                                                    <div class="w-3 h-3 rounded bg-red-600"></div>
                                                </div>
                                                <span class="text-sm font-bold text-red-700">{{ $student['absentCount'] ?? 0 }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-20 bg-gray-200 rounded-full h-3 mr-3 shadow-inner">
                                                    <div class="bg-gradient-to-r from-emerald-400 to-teal-600 h-3 rounded-full shadow-sm transition-all duration-300" style="width: {{ $student['attendanceRate'] ?? 0 }}%"></div>
                                                </div>
                                                <span class="text-sm font-bold text-gray-800 min-w-[45px]">{{ $student['attendanceRate'] ?? 0 }}%</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('reports.student', $student['id']) }}?start_date={{ request('start_date', $defaultStartDate) }}&end_date={{ request('end_date', $defaultEndDate) }}" class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-lg bg-gradient-to-r from-emerald-500 to-teal-600 text-white hover:from-emerald-600 hover:to-teal-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                                <div class="w-3 h-3 rounded bg-white mr-2"></div>View Details
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <div class="w-16 h-16 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-lg">
                                                    <div class="w-8 h-8 rounded bg-gray-400"></div>
                                                </div>
                                                <p class="text-lg font-semibold text-gray-600">No students found in this department</p>
                                                <p class="text-sm text-gray-500 mt-1">Please select a department and date range to view student attendance details.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            {{ $studentStats->appends(request()->except('page'))->links() }}
                        </div>
                    </div>
                    @else
                    <div class="text-center py-8 text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No department selected</h3>
                        <p class="mt-1 text-sm text-gray-500">Please select a department to generate the report.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

<script>
document.getElementById('departmentReportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const department = document.getElementById('department').value;
    if (!department) {
        alert('Please select a department first.');
        return;
    }
    
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    // Build the URL with parameters
    const url = `/reports/department/${encodeURIComponent(department)}?start_date=${startDate}&end_date=${endDate}`;
    
    // Navigate to the URL
    window.location.href = url;
});
</script>

</x-app-layout>