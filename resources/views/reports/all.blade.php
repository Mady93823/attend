<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-xl shadow-lg">
            <div class="px-6 py-4">
                <h2 class="text-xl font-bold text-white">
                    <div class="w-5 h-5 rounded bg-white mr-2 inline-block"></div>
                    Overall Attendance Report
                </h2>
                <p class="text-slate-300 text-sm mt-1">Comprehensive attendance analysis and statistics</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-slate-100 border-b border-slate-200 rounded-t-xl">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">
                                <div class="w-6 h-6 rounded bg-slate-600 mr-2 inline-block"></div>
                                Overall Attendance Report
                            </h2>
                            <p class="text-slate-600 text-sm mt-1">View comprehensive attendance data and statistics</p>
                        </div>
                        <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-slate-600 to-slate-700 text-white text-sm font-medium rounded-lg hover:from-slate-700 hover:to-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-1 transition-all duration-200 shadow-sm">
                            <div class="w-3 h-3 rounded bg-white mr-2"></div>
                            Back to Reports
                        </a>
                    </div>
                </div>
                
                <div class="p-6">

                    <!-- Date Range Filter -->
                    <div class="mb-8 bg-gradient-to-r from-slate-50 to-slate-100 rounded-xl border border-slate-200 shadow-sm">
                        <div class="px-6 py-4 border-b border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-800">
                                <div class="w-5 h-5 rounded bg-slate-600 mr-2 inline-block"></div>
                                Filter Options
                            </h3>
                            <p class="text-sm text-slate-600 mt-1">Customize your report by date range and department</p>
                        </div>
                        
                        <div class="p-6">
                            <form action="{{ route('reports.all') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                <div>
                                    <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-2">
                                        <div class="w-3 h-3 rounded bg-slate-500 mr-1 inline-block"></div>
                                        Start Date
                                    </label>
                                    <input type="date" id="start_date" name="start_date" value="{{ request('start_date', $defaultStartDate) }}"
                                        class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                </div>
                                
                                <div>
                                    <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-2">
                                        <div class="w-3 h-3 rounded bg-slate-500 mr-1 inline-block"></div>
                                        End Date
                                    </label>
                                    <input type="date" id="end_date" name="end_date" value="{{ request('end_date', $defaultEndDate) }}"
                                        class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                </div>
                                
                                <div>
                                    <label for="department" class="block text-sm font-semibold text-slate-700 mb-2">
                                        <div class="w-3 h-3 rounded bg-slate-500 mr-1 inline-block"></div>
                                        Department (Optional)
                                    </label>
                                    <div class="relative">
                                        <select id="department" name="department" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 appearance-none">
                                            <option value="">All Departments</option>
                                            @foreach($departments as $dept)
                                            <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                            @endforeach
                                        </select>
                                        <div class="w-2 h-2 rounded bg-slate-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none"></div>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col justify-end gap-3">
                                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition-all duration-200 shadow-sm">
                                        <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                        Apply Filter
                                    </button>
                                    <a href="{{ route('reports.export.all') }}?start_date={{ request('start_date', $defaultStartDate) }}&end_date={{ request('end_date', $defaultEndDate) }}&department={{ request('department', '') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-medium rounded-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 transition-all duration-200 shadow-sm">
                                        <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                        Export PDF
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Summary Statistics -->
                    <div class="mb-8">
                        <div class="mb-6">
                            <h3 class="text-xl font-bold text-slate-800">
                                <div class="w-5 h-5 rounded bg-slate-600 mr-2 inline-block"></div>
                                Summary Statistics
                            </h3>
                            <p class="text-slate-600 text-sm mt-1">Overview of attendance data for the selected period</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border border-blue-200 shadow-sm hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-4 shadow-sm">
                                        <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-blue-700">Total Students</p>
                                        <p class="text-2xl font-bold text-blue-900">{{ $stats['totalStudents'] }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border border-green-200 shadow-sm hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mr-4 shadow-sm">
                                        <img src="{{ asset('icons/circle-green.svg') }}" alt="Green indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-green-700">Present Records</p>
                                        <p class="text-2xl font-bold text-green-900">{{ $stats['presentCount'] ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-6 border border-red-200 shadow-sm hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center mr-4 shadow-sm">
                                        <img src="{{ asset('icons/circle-red.svg') }}" alt="Red indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-red-700">Absent Records</p>
                                        <p class="text-2xl font-bold text-red-900">{{ $stats['absentCount'] ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl p-6 border border-amber-200 shadow-sm hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center mr-4 shadow-sm">
                                        <img src="{{ asset('icons/circle-yellow.svg') }}" alt="Yellow indicator" class="w-12 h-12 flex-shrink-0">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-amber-700">Attendance Rate</p>
                                        <p class="text-2xl font-bold text-amber-900">{{ $stats['attendanceRate'] ?? 0 }}%</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                     </div>

                    <!-- Department-wise Statistics -->
                    <div class="mb-8">
                        <div class="mb-6">
                            <h3 class="text-xl font-bold text-slate-800 leading-tight">
                                <div class="w-3 h-3 rounded bg-slate-600 mr-2"></div>
                                Department Performance Overview
                            </h3>
                            <p class="text-slate-600 text-sm mt-1 leading-relaxed">Comprehensive attendance breakdown by department</p>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                            <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-slate-100 border-b border-slate-200">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                                        <div class="w-3 h-3 rounded bg-white"></div>
                                    </div>
                                    <h4 class="text-lg font-semibold text-slate-800 leading-tight">Department Statistics</h4>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead class="bg-gradient-to-r from-slate-100 to-slate-200">
                                        <tr>
                                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-blue-500 mr-2"></div>
                                                Department
                                            </th>
                                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-indigo-500 mr-2"></div>
                                                Total Students
                                            </th>
                                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-green-500 mr-2"></div>
                                                Present Records
                                            </th>
                                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-red-500 mr-2"></div>
                                                Absent Records
                                            </th>
                                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider leading-relaxed">
                                                <div class="w-3 h-3 rounded bg-purple-500 mr-2"></div>
                                                Attendance Rate
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-slate-100">
                                        @foreach($departmentStats as $stats)
                                        <tr class="hover:bg-gradient-to-r hover:from-slate-50 hover:to-blue-50 transition-all duration-200 leading-relaxed">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-gradient-to-r from-blue-100 to-blue-200 rounded-lg flex items-center justify-center mr-3">
                                                        <div class="w-2 h-2 rounded bg-blue-600"></div>
                                                    </div>
                                                    <span class="text-sm font-semibold text-slate-900">{{ $stats->department }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                    <div class="w-2 h-2 rounded bg-indigo-800 mr-1"></div>
                                                    {{ $stats->total_students }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <div class="w-2 h-2 rounded bg-green-800 mr-1"></div>
                                                    {{ $stats->present_students }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    <div class="w-2 h-2 rounded bg-red-800 mr-1"></div>
                                                    {{ $stats->total_students - $stats->present_students }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-24 bg-slate-200 rounded-full h-3 shadow-inner">
                                                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-3 rounded-full transition-all duration-500 shadow-sm" style="width: {{ $stats->percentage }}%"></div>
                                                    </div>
                                                    <span class="text-sm font-bold text-purple-700 min-w-[45px]">{{ $stats->percentage }}%</span>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</x-app-layout>