<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Attendance Report') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-white to-gray-50 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-200">
                <div class="p-8 bg-gradient-to-r from-white to-gray-50">
                    <div class="flex justify-between items-center mb-8">
                        <div class="flex items-center">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full p-4 mr-4 shadow-lg">
                                <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0">
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold text-gray-800">Student Attendance Report</h2>
                                <p class="text-gray-600 mt-1">Detailed attendance analysis for individual students</p>
                            </div>
                        </div>
                        <a href="{{ route('reports.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-3 rounded-xl hover:from-gray-600 hover:to-gray-700 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                            <div class="w-4 h-4 rounded bg-white mr-2"></div>
                            Back to Reports
                        </a>
                    </div>

                    <!-- Student Selection and Date Range Filter -->
                    <div class="mb-8 bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-xl border border-gray-200">
                        <div class="flex items-center mb-6">
                            <div class="bg-gradient-to-r from-purple-500 to-pink-600 rounded-full p-3 mr-4 shadow-lg">
                                <img src="{{ asset('icons/circle-purple.svg') }}" alt="Purple indicator" class="w-12 h-12 flex-shrink-0">
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">Report Filters</h3>
                                <p class="text-gray-600">Select student and date range for detailed analysis</p>
                            </div>
                        </div>
                        <form action="{{ route('reports.student') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <label for="student_id" class="flex items-center text-sm font-semibold text-gray-700 mb-3">
                                    <div class="w-3 h-3 rounded bg-purple-600 mr-2"></div>Student
                                </label>
                                <select id="student_id" name="student_id" class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all duration-200 bg-white shadow-sm" required>
                                    <option value="">Select Student</option>
                                    @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>{{ $student->id }} - {{ $student->name }} ({{ is_object($student->department) ? $student->department->name : $student->department }})</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="start_date" class="flex items-center text-sm font-semibold text-gray-700 mb-3">
                                    <div class="w-3 h-3 rounded bg-purple-600 mr-2"></div>Start Date
                                </label>
                                <input type="date" id="start_date" name="start_date" value="{{ request('start_date', $defaultStartDate) }}"
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all duration-200 bg-white shadow-sm">
                            </div>
                            
                            <div>
                                <label for="end_date" class="flex items-center text-sm font-semibold text-gray-700 mb-3">
                                    <div class="w-3 h-3 rounded bg-purple-600 mr-2"></div>End Date
                                </label>
                                <input type="date" id="end_date" name="end_date" value="{{ request('end_date', $defaultEndDate) }}"
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all duration-200 bg-white shadow-sm">
                            </div>
                            
                            <div class="flex flex-col justify-end space-y-3">
                                <button type="submit" class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-6 py-3 rounded-xl hover:from-purple-600 hover:to-pink-700 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center">
                                    <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                    Generate Report
                                </button>
                                @if(request('student_id'))
                                <div class="flex space-x-2">
                                    <a href="{{ route('reports.export.student') }}?student_id={{ request('student_id') }}&start_date={{ request('start_date', $defaultStartDate) }}&end_date={{ request('end_date', $defaultEndDate) }}" class="flex-1 bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-2 rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center text-sm">
                                        <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                        PDF
                                    </a>
                                    <a href="{{ route('reports.export.student') }}?student_id={{ request('student_id') }}&start_date={{ request('start_date', $defaultStartDate) }}&end_date={{ request('end_date', $defaultEndDate) }}&format=csv" class="flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center text-sm">
                                        <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                        CSV
                                    </a>
                                </div>
                                @endif
                            </div>
                        </form>
                    </div>

                    @if(isset($student))
                    <!-- Student Information -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 p-8 mb-8 hover:shadow-2xl transition-all duration-300">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                                <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0">
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Student Information</h3>
                                <p class="text-gray-500 text-sm">Personal details and academic information</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                                    <div class="sm:col-span-1 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100/50 hover:shadow-md transition-all duration-200">
                                        <dt class="flex items-center text-sm font-semibold text-blue-600 mb-2">
                                            <div class="w-4 h-4 rounded bg-blue-600 mr-2 inline-block"></div>
                                            Reg No
                                        </dt>
                                        <dd class="text-gray-800 font-bold text-lg">{{ $student->id }}</dd>
                                    </div>
                                    <div class="sm:col-span-1 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-4 border border-green-100/50 hover:shadow-md transition-all duration-200">
                                        <dt class="flex items-center text-sm font-semibold text-green-600 mb-2">
                                            <div class="w-4 h-4 rounded bg-green-600 mr-2 inline-block"></div>
                                            Name
                                        </dt>
                                        <dd class="text-gray-800 font-bold text-lg">{{ $student->name }}</dd>
                                    </div>
                                    <div class="sm:col-span-1 bg-gradient-to-br from-purple-50 to-violet-50 rounded-xl p-4 border border-purple-100/50 hover:shadow-md transition-all duration-200">
                                        <dt class="flex items-center text-sm font-semibold text-purple-600 mb-2">
                                            <div class="w-4 h-4 rounded bg-purple-600 mr-2 inline-block"></div>
                                            Department
                                        </dt>
                                        <dd class="text-gray-800 font-bold text-lg">{{ is_object($student->department) ? $student->department->name : $student->department }}</dd>
                                    </div>
                                    <div class="sm:col-span-1 bg-gradient-to-br from-orange-50 to-amber-50 rounded-xl p-4 border border-orange-100/50 hover:shadow-md transition-all duration-200">
                                        <dt class="flex items-center text-sm font-semibold text-orange-600 mb-2">
                                            <div class="w-4 h-4 rounded bg-orange-600 mr-2 inline-block"></div>
                                            Year
                                        </dt>
                                        <dd class="text-gray-800 font-bold text-lg">{{ $student->year }}</dd>
                                    </div>
                                    <div class="sm:col-span-1 bg-gradient-to-br from-pink-50 to-rose-50 rounded-xl p-4 border border-pink-100/50 hover:shadow-md transition-all duration-200">
                                        <dt class="flex items-center text-sm font-semibold text-pink-600 mb-2">
                                            <div class="w-4 h-4 rounded bg-pink-600 mr-2 inline-block"></div>
                                            Email
                                        </dt>
                                        <dd class="text-gray-800 font-bold text-lg">{{ $student->email }}</dd>
                                    </div>
                                    <div class="sm:col-span-1 bg-gradient-to-br from-teal-50 to-cyan-50 rounded-xl p-4 border border-teal-100/50 hover:shadow-md transition-all duration-200">
                                        <dt class="flex items-center text-sm font-semibold text-teal-600 mb-2">
                                            <div class="w-4 h-4 rounded bg-teal-600 mr-2 inline-block"></div>
                                            Phone
                                        </dt>
                                        <dd class="text-gray-800 font-bold text-lg">{{ $student->phone }}</dd>
                                    </div>
                                </dl>
                            </div>
                            
                            <div>
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">Report Period</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse(request('start_date', $defaultStartDate))->format('M d, Y') }} - {{ \Carbon\Carbon::parse(request('end_date', $defaultEndDate))->format('M d, Y') }}</dd>
                                    </div>
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">Total Days</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $stats['totalDays'] }}</dd>
                                    </div>
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">Present Days</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $stats['presentCount'] ?? 0 }}</dd>
                                    </div>
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">Absent Days</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $stats['absentCount'] ?? 0 }}</dd>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <dt class="text-sm font-medium text-gray-500">Attendance Rate</dt>
                                        <dd class="mt-1">
                                            <div class="flex items-center">
                                                <div class="w-full bg-gray-200 rounded-full h-2.5 mr-2">
                                                    <div class="bg-green-600 h-2.5 rounded-full" style="width: {{ $stats['attendanceRate'] ?? 0 }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">{{ $stats['attendanceRate'] ?? 0 }}%</span>
                                            </div>
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>

                    <!-- Report Period Summary -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 p-8 mb-8 hover:shadow-2xl transition-all duration-300">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                                <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0">
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Report Period Summary</h3>
                                <p class="text-gray-500 text-sm">Attendance statistics for the selected period</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-100 p-6 rounded-2xl border border-blue-200/50 hover:shadow-lg hover:scale-105 transition-all duration-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-blue-700">{{ $stats['totalDays'] }}</p>
                                        <p class="text-sm font-semibold text-blue-600">Total Days</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-green-50 to-emerald-100 p-6 rounded-2xl border border-green-200/50 hover:shadow-lg hover:scale-105 transition-all duration-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <img src="{{ asset('icons/circle-green.svg') }}" alt="Green indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-green-700">{{ $stats['presentCount'] ?? 0 }}</p>
                                        <p class="text-sm font-semibold text-green-600">Present Days</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-red-50 to-rose-100 p-6 rounded-2xl border border-red-200/50 hover:shadow-lg hover:scale-105 transition-all duration-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <img src="{{ asset('icons/circle-red.svg') }}" alt="Red indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-red-700">{{ $stats['absentCount'] ?? 0 }}</p>
                                        <p class="text-sm font-semibold text-red-600">Absent Days</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-violet-100 p-6 rounded-2xl border border-purple-200/50 hover:shadow-lg hover:scale-105 transition-all duration-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <img src="{{ asset('icons/circle-purple.svg') }}" alt="Purple indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-purple-700">{{ $stats['attendanceRate'] ?? 0 }}%</p>
                                        <p class="text-sm font-semibold text-purple-600">Attendance Rate</p>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <div class="bg-purple-200/50 rounded-full h-3 shadow-inner">
                                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-3 rounded-full shadow-lg transition-all duration-500" style="width: {{ $stats['attendanceRate'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Attendance Summary -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 mb-8 overflow-hidden hover:shadow-2xl transition-all duration-300">
                        <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200/50">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                                    <div class="stats-indicator blue"></div>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent leading-tight">Monthly Attendance Summary</h3>
                                    <p class="text-gray-500 text-sm leading-relaxed">Month-wise attendance breakdown</p>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <tr>
                                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-blue-500 mr-2 inline-block"></div>Month
                                        </th>
                                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-indigo-500 mr-2 inline-block"></div>Total Days
                                        </th>
                                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-green-500 mr-2 inline-block"></div>Present
                                        </th>
                                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-red-500 mr-2 inline-block"></div>Absent
                                        </th>
                                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-purple-500 mr-2 inline-block"></div>Attendance Rate
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white/50 backdrop-blur-sm divide-y divide-gray-100">
                                    @foreach($monthlyStats as $month => $stats)
                                    <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-indigo-50/50 transition-all duration-200 leading-relaxed">
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gradient-to-r from-blue-100 to-blue-200 rounded-lg flex items-center justify-center mr-3">
                                                    <div class="w-3 h-3 rounded bg-blue-600"></div>
                                                </div>
                                                <span class="text-sm font-bold text-gray-800">{{ $month }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                <div class="w-2 h-2 rounded bg-indigo-600 mr-1 inline-block"></div>
                                                {{ $stats['totalDays'] }} days
                                            </span>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gradient-to-r from-green-100 to-green-200 rounded-lg flex items-center justify-center mr-2">
                                                    <div class="w-3 h-3 rounded bg-green-600"></div>
                                                </div>
                                                <span class="text-sm font-semibold text-green-600">{{ $stats['presentCount'] ?? 0 }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gradient-to-r from-red-100 to-red-200 rounded-lg flex items-center justify-center mr-2">
                                                    <div class="w-3 h-3 rounded bg-red-600"></div>
                                                </div>
                                                <span class="text-sm font-semibold text-red-600">{{ $stats['absentCount'] ?? 0 }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-20 bg-gray-200/70 rounded-full h-3 shadow-inner">
                                                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-3 rounded-full shadow-lg transition-all duration-500" style="width: {{ $stats['attendanceRate'] ?? 0 }}%"></div>
                                                </div>
                                                <span class="text-sm font-bold text-purple-700 min-w-[50px]">{{ $stats['attendanceRate'] ?? 0 }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Detailed Attendance Records -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 mb-8 overflow-hidden hover:shadow-2xl transition-all duration-300">
                        <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-gray-200/50">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                                    <img src="{{ asset('icons/circle-green.svg') }}" alt="Green indicator" class="w-12 h-12 flex-shrink-0">
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent leading-tight">Detailed Attendance Records</h3>
                                    <p class="text-gray-500 text-sm leading-relaxed">Complete attendance history with timestamps</p>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-blue-500 mr-2 inline-block"></div>Date
                                        </th>
                                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-indigo-500 mr-2 inline-block"></div>Status
                                        </th>
                                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-green-500 mr-2 inline-block"></div>Time
                                        </th>
                                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-orange-500 mr-2 inline-block"></div>Last Updated
                                        </th>
                                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider leading-relaxed">
                                            <div class="w-3 h-3 rounded bg-purple-500 mr-2 inline-block"></div>Updated By
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white/50 backdrop-blur-sm divide-y divide-gray-100">
                                    @forelse($attendanceRecords as $record)
                                    <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-indigo-50/50 transition-all duration-200 leading-relaxed">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gradient-to-r from-blue-100 to-blue-200 rounded-lg flex items-center justify-center mr-3">
                                                    <div class="w-3 h-3 rounded bg-blue-600"></div>
                                                </div>
                                                <span class="text-sm font-semibold text-gray-800">{{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($record->status === 'present')
                                            <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-lg bg-gradient-to-r from-green-100 to-green-200 text-green-800 border border-green-300 shadow-sm">
                                                <div class="w-3 h-3 rounded bg-green-600 mr-2 inline-block"></div>Present
                                            </span>
                                            @else
                                            <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-lg bg-gradient-to-r from-red-100 to-red-200 text-red-800 border border-red-300 shadow-sm">
                                                <div class="w-3 h-3 rounded bg-red-600 mr-2 inline-block"></div>Absent
                                            </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-6 h-6 bg-gradient-to-r from-green-100 to-green-200 rounded-md flex items-center justify-center mr-2">
                                                    <div class="w-3 h-3 rounded bg-green-600"></div>
                                                </div>
                                                <span class="text-sm text-gray-600 font-mono">{{ $record->time ? \Carbon\Carbon::parse($record->time)->format('g:i A') : 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-6 h-6 bg-gradient-to-r from-orange-100 to-orange-200 rounded-md flex items-center justify-center mr-2">
                                                    <div class="w-3 h-3 rounded bg-orange-600"></div>
                                                </div>
                                                <span class="text-sm text-gray-600">{{ $record->updated_at->format('M d, Y g:i A') }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-6 h-6 bg-gradient-to-r from-purple-100 to-purple-200 rounded-md flex items-center justify-center mr-2">
                                                    <div class="w-3 h-3 rounded bg-purple-600"></div>
                                                </div>
                                                <span class="text-sm text-gray-600">{{ $record->updatedBy ? $record->updatedBy->name : 'System' }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="w-16 h-16 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-lg">
                                                    <div class="w-8 h-8 rounded bg-gray-400"></div>
                                                </div>
                                                <p class="text-gray-500 font-semibold text-lg">No attendance records found</p>
                                                <p class="text-gray-400 text-sm mt-1">No records available for the selected period</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200/50">
                            {{ $attendanceRecords->appends(request()->except('page'))->links() }}
                        </div>
                    </div>
                    @else
                    <div class="text-center py-8 text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No student selected</h3>
                        <p class="mt-1 text-sm text-gray-500">Please select a student to generate the report.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>