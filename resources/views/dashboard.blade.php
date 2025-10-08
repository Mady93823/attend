<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600 mt-1">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">{{ now()->format('l, F j, Y') }}</p>
                <p class="text-xs text-gray-400">{{ now()->format('g:i A') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Students Card -->
                <div class="relative flex flex-col bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                    <div class="absolute top-4 left-4 w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center">
                        <div class="flex items-center justify-center w-full h-full">
                            <img src="{{ asset('icons/HomePage/student.svg') }}" alt="Students" class="w-8 h-8" style="filter: brightness(0) invert(0);">
                        </div>
                    </div>
                    <div class="pt-24 pb-4 px-6 text-right">
                        <p class="block antialiased font-sans text-sm leading-normal font-medium text-slate-500 mb-2">Total Students</p>
                        <h4 class="block antialiased tracking-normal font-sans text-3xl font-bold leading-snug text-slate-700">{{ $todayStats['total'] }}</h4>
                    </div>
                    <div class="border-t border-slate-100 px-6 py-4">
                        <p class="block antialiased font-sans text-sm leading-relaxed font-normal text-slate-600">
                            <strong class="text-blue-600">Registered students</strong>
                        </p>
                    </div>
                </div>
                
                <!-- Present Students Card -->
                <div class="relative flex flex-col bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                    <div class="absolute top-4 left-4 w-16 h-16 rounded-full flex items-center justify-center bg-gray-100">
                        <img src="{{ asset('icons/HomePage/octagon-check.svg') }}" alt="Present" class="w-8 h-8 text-gray-600">
                    </div>
                    <div class="pt-24 pb-4 px-6 text-right">
                        <p class="block antialiased font-sans text-sm leading-normal font-medium text-slate-500 mb-2">Present Today</p>
                        <h4 class="block antialiased tracking-normal font-sans text-3xl font-bold leading-snug text-green-600">{{ $todayStats['present'] }}</h4>
                    </div>
                    <div class="border-t border-slate-100 px-6 py-4">
                        <p class="block antialiased font-sans text-sm leading-relaxed font-normal text-slate-600">
                            <strong class="text-green-600">{{ number_format(($todayStats['present'] / max($todayStats['total'], 1)) * 100, 1) }}%</strong> attendance
                        </p>
                    </div>
                </div>
                
                <!-- Absent Students Card -->
                <div class="relative flex flex-col bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                    <div class="absolute top-4 left-4 w-16 h-16 rounded-full flex items-center justify-center bg-gray-100">
                        <img src="{{ asset('icons/HomePage/cross-circle.svg') }}" alt="Absent" class="w-8 h-8 text-gray-600">
                    </div>
                    <div class="pt-24 pb-4 px-6 text-right">
                        <p class="block antialiased font-sans text-sm leading-normal font-medium text-slate-500 mb-2">Absent Today</p>
                        <h4 class="block antialiased tracking-normal font-sans text-3xl font-bold leading-snug text-red-600">{{ $todayStats['absent'] }}</h4>
                    </div>
                    <div class="border-t border-slate-100 px-6 py-4">
                        <p class="block antialiased font-sans text-sm leading-relaxed font-normal text-slate-600">
                            <strong class="text-red-600">{{ number_format(($todayStats['absent'] / max($todayStats['total'], 1)) * 100, 1) }}%</strong> absent
                        </p>
                    </div>
                </div>
                
                <!-- Late Students Card -->
                <div class="relative flex flex-col bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                    <div class="absolute top-4 left-4 w-16 h-16 rounded-full flex items-center justify-center bg-gray-100">
                        <img src="{{ asset('icons/HomePage/pending.svg') }}" alt="Late" class="w-8 h-8 text-gray-600">
                    </div>
                    <div class="pt-24 pb-4 px-6 text-right">
                        <p class="block antialiased font-sans text-sm leading-normal font-medium text-slate-500 mb-2">Late Arrivals</p>
                        <h4 class="block antialiased tracking-normal font-sans text-3xl font-bold leading-snug text-yellow-600">{{ $todayStats['late'] ?? 0 }}</h4>
                    </div>
                    <div class="border-t border-slate-100 px-6 py-4">
                        <p class="block antialiased font-sans text-sm leading-relaxed font-normal text-slate-600">
                            <strong class="text-yellow-600">Students</strong> arrived late
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quick Actions -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-3 shadow-lg" style="background: linear-gradient(to right, #3b82f6, #2563eb);">
                            <div class="w-4 h-4 bg-yellow-400 rounded-sm"></div>
                        </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 leading-tight">Quick Actions</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Common tasks</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <a href="{{ route('attendance.create') }}" class="flex items-center p-4 rounded-xl transition-all duration-200 group hover:shadow-md" style="background: linear-gradient(to right, #eff6ff, #dbeafe);" onmouseover="this.style.background='linear-gradient(to right, #dbeafe, #bfdbfe)'" onmouseout="this.style.background='linear-gradient(to right, #eff6ff, #dbeafe)'">
                                <div class="rounded-xl p-3 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #3b82f6, #2563eb);" onmouseover="this.style.background='linear-gradient(to right, #2563eb, #1d4ed8)'" onmouseout="this.style.background='linear-gradient(to right, #3b82f6, #2563eb)'">
                                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-semibold text-gray-900 group-hover:text-blue-700 transition-colors">Take Attendance</p>
                                    <p class="text-xs text-gray-500">Record today's attendance</p>
                                </div>
                            </a>
                            
                            @hasanyrole(['admin', 'leader'])
                            <a href="{{ route('students.create') }}" class="flex items-center p-4 rounded-xl transition-all duration-200 group hover:shadow-md" style="background: linear-gradient(to right, #f0fdf4, #dcfce7);" onmouseover="this.style.background='linear-gradient(to right, #dcfce7, #bbf7d0)'" onmouseout="this.style.background='linear-gradient(to right, #f0fdf4, #dcfce7)'">
                                <div class="rounded-xl p-3 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #22c55e, #16a34a);" onmouseover="this.style.background='linear-gradient(to right, #16a34a, #15803d)'" onmouseout="this.style.background='linear-gradient(to right, #22c55e, #16a34a)'">
                                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-semibold text-gray-900 group-hover:text-green-700 transition-colors">Add Student</p>
                                    <p class="text-xs text-gray-500">Register new student</p>
                                </div>
                            </a>
                            
                            <a href="{{ route('reports.index') }}" class="flex items-center p-4 rounded-xl transition-all duration-200 group hover:shadow-md" style="background: linear-gradient(to right, #faf5ff, #f3e8ff);" onmouseover="this.style.background='linear-gradient(to right, #f3e8ff, #e9d5ff)'" onmouseout="this.style.background='linear-gradient(to right, #faf5ff, #f3e8ff)'">
                                <div class="rounded-xl p-3 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #a855f7, #9333ea);" onmouseover="this.style.background='linear-gradient(to right, #9333ea, #7c3aed)'" onmouseout="this.style.background='linear-gradient(to right, #a855f7, #9333ea)'">
                                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-semibold text-gray-900 group-hover:text-purple-700 transition-colors">View Reports</p>
                                    <p class="text-xs text-gray-500">Attendance analytics</p>
                                </div>
                            </a>
                            @endhasanyrole
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-3 shadow-lg" style="background: linear-gradient(to right, #22c55e, #16a34a);">
                            <i class="fas fa-clock text-white text-lg"></i>
                        </div>
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800 leading-tight">Recent Attendance</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed">Latest activity</p>
                                </div>
                            </div>
                            <a href="{{ route('attendance.index') }}" class="inline-flex items-center px-3 py-1.5 text-white text-xs font-semibold rounded-lg transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #22c55e, #16a34a);" onmouseover="this.style.background='linear-gradient(to right, #16a34a, #15803d)'" onmouseout="this.style.background='linear-gradient(to right, #22c55e, #16a34a)'">
                                <i class="fas fa-eye mr-1"></i>
                                View All
                            </a>
                        </div>
                        <div class="space-y-3">
                            @forelse ($recentLogs->take(5) as $log)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 {{ $log->new_status == 'present' ? 'bg-green-500' : 'bg-red-500' }} rounded-full mr-3"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $log->student_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $log->date }} • {{ $log->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full {{ $log->new_status == 'present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $log->new_status }}</span>
                            </div>
                            @empty
                            <p class="text-sm text-gray-500 text-center py-4">No recent activity</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            
    <!-- Department Statistics -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 mb-6 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-3 shadow-lg" style="background: linear-gradient(to right, #a855f7, #9333ea);">
                <i class="fas fa-building text-white text-lg"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800 leading-tight">Department-wise Attendance</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Performance by department</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($departmentStats as $dept)
            <div class="rounded-xl p-4 border border-gray-200" style="background: linear-gradient(135deg, #f9fafb, #f3f4f6);">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-semibold text-gray-900">{{ $dept->department }}</h4>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $dept->percentage }}%</span>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total:</span>
                        <span class="font-medium">{{ $dept->total }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-green-600">Present:</span>
                        <span class="font-medium text-green-700">{{ $dept->present }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-red-600">Absent:</span>
                        <span class="font-medium text-red-700">{{ $dept->total - $dept->present }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 mt-3">
                            <div class="h-2 rounded-full transition-all duration-300" style="background: linear-gradient(to right, #3b82f6, #2563eb); width: {{ $dept->percentage }}%"></div>
                        </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8">
                <p class="text-gray-500">No department data available</p>
            </div>
            @endforelse
        </div>
    </div>
            
    <!-- Advanced Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Top Performers -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-3 shadow-lg" style="background: linear-gradient(to right, #facc15, #eab308);">
                        <i class="fas fa-trophy text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 leading-tight">Top Performers</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Highest attendance rates</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full text-green-800 border border-green-300 shadow-sm" style="background: linear-gradient(to right, #dcfce7, #bbf7d0);">
                    <i class="fas fa-check-circle mr-1"></i>
                    Most Present
                </span>
            </div>
            
            <div class="space-y-4">
                @forelse ($mostPresentStudents as $index => $student)
                <div class="flex items-center p-4 rounded-xl border border-green-200 hover:shadow-md transition-all duration-200" style="background: linear-gradient(to right, #f0fdf4, #ecfdf5);">
                    <div class="flex-shrink-0 w-10 h-10 text-white rounded-full flex items-center justify-center text-sm font-bold mr-4 shadow-lg" style="background: linear-gradient(to right, #10b981, #059669);">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center mb-1">
                            <i class="fas fa-user-graduate text-slate-500 text-xs mr-2"></i>
                            <p class="text-sm font-semibold text-slate-900 leading-tight">{{ $student->name }}</p>
                        </div>
                        <div class="flex items-center text-xs text-slate-600">
                            <i class="fas fa-id-card text-slate-400 mr-1"></i>
                            <span class="mr-2">{{ $student->roll_number }}</span>
                            <i class="fas fa-building text-slate-400 mr-1"></i>
                            <span>{{ is_object($student->department) ? $student->department->name : $student->department }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-green-600 leading-tight">{{ $student->percentage }}%</p>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $student->present_count }}/{{ $student->total_days }} days</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg" style="background: linear-gradient(to right, #f1f5f9, #e2e8f0);">
                        <i class="fas fa-chart-line text-slate-400 text-2xl"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-600">No performance data available</p>
                    <p class="text-xs text-slate-500 mt-1">Check back once attendance is recorded</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Students Needing Attention -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-3 shadow-lg" style="background: linear-gradient(to right, #f87171, #ef4444);">
                        <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 leading-tight">Need Attention</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Students requiring follow-up</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full text-red-800 border border-red-300 shadow-sm" style="background: linear-gradient(to right, #fee2e2, #fecaca);">
                    <i class="fas fa-times-circle mr-1"></i>
                    Most Absent
                </span>
            </div>
            
            <div class="space-y-4">
                @forelse ($mostAbsentStudents as $student)
                <div class="flex items-center p-4 rounded-xl border border-red-200 hover:shadow-md transition-all duration-200" style="background: linear-gradient(to right, #fef2f2, #fdf2f8);">
                    <div class="flex-shrink-0 w-10 h-10 text-white rounded-full flex items-center justify-center mr-4 shadow-lg" style="background: linear-gradient(to right, #ef4444, #dc2626);">
                        <i class="fas fa-exclamation text-sm font-bold"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center mb-1">
                            <i class="fas fa-user-graduate text-slate-500 text-xs mr-2"></i>
                            <p class="text-sm font-semibold text-slate-900 leading-tight">{{ $student->name }}</p>
                        </div>
                        <div class="flex items-center text-xs text-slate-600">
                            <i class="fas fa-id-card text-slate-400 mr-1"></i>
                            <span class="mr-2">{{ $student->roll_number }}</span>
                            <i class="fas fa-building text-slate-400 mr-1"></i>
                            <span>{{ is_object($student->department) ? $student->department->name : $student->department }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-red-600 leading-tight">{{ $student->attendance_percentage }}%</p>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $student->absent_count }}/{{ $student->total_days }} absent</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg" style="background: linear-gradient(to right, #f1f5f9, #e2e8f0);">
                        <i class="fas fa-user-check text-slate-400 text-2xl"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-600">All students performing well</p>
                    <p class="text-xs text-slate-500 mt-1">No students require immediate attention</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
            
            <!-- Long Absentees and Frequent Bunkers -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Long Absentees -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-3 shadow-lg" style="background: linear-gradient(to right, #f97316, #ea580c);">
                                <i class="fas fa-calendar-times text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 leading-tight">Long Absentees</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Extended absences</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full text-orange-800 border border-orange-300 shadow-sm" style="background: linear-gradient(to right, #fed7aa, #fde68a);">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            3+ Days
                        </span>
                    </div>
                    
                    <div class="space-y-3">
                        @forelse ($longAbsentees as $student)
                        <div class="flex items-center p-4 rounded-xl border border-orange-200" style="background: linear-gradient(to right, #fff7ed, #fef2f2);">
                            <div class="flex-shrink-0 w-10 h-10 text-white rounded-full flex items-center justify-center mr-4" style="background: #f97316;">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900">{{ $student['name'] }}</p>
                                <p class="text-xs text-gray-600">{{ $student['roll_number'] }} • {{ $student['department'] }}</p>
                            </div>
                            <div class="text-right">
                                @if($student['current_streak'] > 0)
                                    <div class="bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-bold mb-1">
                                        {{ $student['current_streak'] }} days
                                    </div>
                                @endif
                                <p class="text-xs text-gray-500">Max: {{ $student['max_consecutive_absent'] }} days</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-900 mb-1">🎉 Great Attendance!</p>
                            <p class="text-xs text-gray-500">No long absentees found</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                
                <!-- Frequent Bunkers -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-3 shadow-lg" style="background: linear-gradient(to right, #eab308, #ca8a04);">
                                <i class="fas fa-users text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 leading-tight">Frequent Bunkers</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Group absences</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 border border-yellow-300 shadow-sm">
                            <i class="fas fa-user-friends mr-1"></i>
                            3+ Times
                        </span>
                    </div>
                    
                    <div class="space-y-3">
                        @forelse ($frequentBunkers as $pair)
                        <div class="p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl border border-yellow-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10 text-white rounded-full flex items-center justify-center mr-4" style="background: #eab308;">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">{{ $pair['student1_name'] }} & {{ $pair['student2_name'] }}</p>
                                        <p class="text-xs text-gray-600">
                                            {{ $pair['student1_roll'] }} ({{ $pair['student1_department'] }}) • 
                                            {{ $pair['student2_roll'] }} ({{ $pair['student2_department'] }})
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                        {{ $pair['bunk_count'] }} times
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Last 30 days</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-900 mb-1">👍 Good Individual Attendance!</p>
                            <p class="text-xs text-gray-500">No frequent bunkers detected</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <!-- Recent Attendance Logs -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-3 shadow-lg" style="background: linear-gradient(to right, #6366f1, #4f46e5);">
                            <i class="fas fa-clipboard-list text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 leading-tight">Recent Attendance Changes</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Latest modifications</p>
                        </div>
                    </div>
                    <a href="{{ route('logs.index') }}" class="inline-flex items-center px-4 py-2 text-white text-sm font-medium rounded-xl transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #6366f1, #4f46e5);" onmouseover="this.style.background='linear-gradient(to right, #4f46e5, #4338ca)'" onmouseout="this.style.background='linear-gradient(to right, #6366f1, #4f46e5)'">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        View All Logs
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <div class="min-w-full">
                        <div class="grid grid-cols-6 gap-4 p-4 bg-gray-50 rounded-t-xl text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div>Time</div>
                            <div>Student</div>
                            <div>Date</div>
                            <div>Change</div>
                            <div>Updated By</div>
                            <div>Reason</div>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @forelse ($recentLogs as $log)
                            <div class="grid grid-cols-6 gap-4 p-4 hover:bg-gray-50 transition-colors">
                                <div class="text-sm text-gray-500">{{ $log->created_at->diffForHumans() }}</div>
                                <div class="text-sm font-medium text-gray-900">{{ $log->student_name }}</div>
                                <div class="text-sm text-gray-500">{{ $log->date }}</div>
                                <div class="text-sm text-gray-500">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $log->old_status == 'present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $log->old_status }}</span>
                                        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                        <span class="px-2 py-1 text-xs rounded-full {{ $log->new_status == 'present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $log->new_status }}</span>
                                    </div>
                                </div>
                                <div class="text-sm text-gray-500">{{ $log->edited_by }}</div>
                                <div class="text-sm text-gray-500">{{ $log->reason ?: 'No reason provided' }}</div>
                            </div>
                            @empty
                            <div class="text-center py-12">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-500">No recent attendance changes</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>