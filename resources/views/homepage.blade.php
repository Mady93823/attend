<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>College Attendance Management System</title>
    
    <!-- Cache Prevention Meta Tags -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="robots" content="noindex, nofollow">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    

</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
    <header class="bg-white shadow-xl rounded-2xl mx-4 mt-4 mb-6">
            <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
                <div class="flex justify-between items-center py-8">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-primary bg-clip-text text-transparent">Student Attendance System</h1>
                        <p class="text-gray-600 text-sm mt-1">Manage and track student attendance efficiently</p>
                    </div>
                    <div>
                        <a href="/admin" class="soft-button">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Admin Login
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Filter Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
            <div class="bg-white shadow-xl rounded-2xl p-6">
                <form method="GET" action="{{ route('homepage') }}" class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-64">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Student</label>
                        <input type="text" id="search" name="search" value="{{ $search }}" 
                               placeholder="Search by name or roll number..." 
                               class="soft-input">
                    </div>
                    
                    <div class="min-w-48">
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select id="department" name="department" class="soft-select">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ $selectedDepartment == $dept ? 'selected' : '' }}>
                                    {{ $dept }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="min-w-32">
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                        <select id="year" name="year" class="soft-select">
                            <option value="">All Years</option>
                            <option value="1" {{ $selectedYear == '1' ? 'selected' : '' }}>1st Year</option>
                            <option value="2" {{ $selectedYear == '2' ? 'selected' : '' }}>2nd Year</option>
                            <option value="3" {{ $selectedYear == '3' ? 'selected' : '' }}>3rd Year</option>
                        </select>
                    </div>
                    
                    <div>
                        <button type="submit" class="soft-button">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"></path>
                            </svg>
                            Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="stats-card">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-card-icon primary">
                                <img src="{{ asset('icons/HomePage/student.svg') }}" alt="Students" class="w-6 h-6">
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-500 mb-1">Total Students</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $students->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-card-icon warning">
                                <img src="{{ asset('icons/HomePage/pending.svg') }}" alt="Not Recorded" class="w-6 h-6">
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-500 mb-1">Not Recorded</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $students->filter(function($student) use ($dates) { 
                                    return isset($student['dates'][$dates->first()]) && $student['dates'][$dates->first()] === 'not_recorded'; 
                                })->count() }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-card-icon success">
                                <img src="{{ asset('icons/HomePage/octagon-check.svg') }}" alt="Present" class="w-6 h-6">

                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-500 mb-1">Today Present</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $students->filter(function($student) use ($dates) { 
                                    return isset($student['dates'][$dates->first()]) && $student['dates'][$dates->first()] === 'present'; 
                                })->count() }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-card-icon danger">
                                <img src="{{ asset('icons/HomePage/cross-circle.svg') }}" alt="Absent" class="w-6 h-6">
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-500 mb-1">Today Absent</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $students->filter(function($student) use ($dates) { 
                                    return isset($student['dates'][$dates->first()]) && $student['dates'][$dates->first()] === 'absent'; 
                                })->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="attendance-table-container">
                <div class="table-header">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h2 class="text-2xl font-bold bg-gradient-to-r from-slate-800 via-slate-700 to-slate-600 bg-clip-text text-transparent">Attendance Records</h2>
                                <div class="flex items-center space-x-1">
                                    <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>
                                    <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                                    <div class="w-2 h-2 bg-purple-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                                </div>
                            </div>
                            <p class="text-sm text-slate-600 font-medium mb-1">{{ $dateRangeText }} • Showing most recent dates first</p>
                            <div class="flex items-center space-x-2">
                                <div class="flex items-center space-x-1">
                                    <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                    <span class="text-xs text-slate-500">Live Data</span>
                                </div>
                                <span class="text-xs text-slate-400">•</span>
                                <span class="text-xs text-blue-600 font-semibold">Today: {{ \Carbon\Carbon::today()->format('l, F j, Y') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="stats-card-icon info transform hover:scale-110 transition-transform duration-200">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Total Records</p>
                                <p class="text-lg font-bold text-slate-700">{{ $students->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="attendance-table">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="sticky-col">
                                    <div class="flex items-center space-x-1">
                                        <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">#</span>
                                    </div>
                                </th>
                                <th class="sticky-col-2">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                                        </svg>
                                        <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Student Name</span>
                                    </div>
                                </th>
                                <th class="sticky-col-3 mobile-hidden">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Roll No</span>
                                    </div>
                                </th>
                                <th class="sticky-col-4 mobile-hidden">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Department</span>
                                    </div>
                                </th>
                                @foreach($dates as $date)
                                    <th class="date-col">
                                        <div class="text-center">
                                            <div class="text-xs font-bold text-slate-700 mb-1">{{ \Carbon\Carbon::parse($date)->format('d') }}</div>
                                            <div class="text-xs text-slate-500 uppercase tracking-wide">{{ \Carbon\Carbon::parse($date)->format('M') }}</div>
                                            <div class="text-xs text-slate-400 mt-1">{{ \Carbon\Carbon::parse($date)->format('D') }}</div>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($students as $student)
                                <tr class="hover:bg-gray-50 cursor-pointer" onclick="window.location.href='/student/{{ $student['id'] }}/history'">
                                    <td class="sticky-col px-3 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student['sno'] }}</td>
                                    <td class="sticky-col-2 px-3 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student['name'] }}</td>
                                    <td class="sticky-col-3 mobile-hidden px-3 py-4 whitespace-nowrap text-sm text-gray-500">
                                        @if(strlen($student['roll_number']) > 7)
                                            **{{ substr($student['roll_number'], -4) }}
                                        @else
                                            {{ $student['roll_number'] }}
                                        @endif
                                    </td>
                                    <td class="sticky-col-4 mobile-hidden px-3 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $student['department'] }} {{ $student['year'] }}{{ $student['year'] == 1 ? 'st' : ($student['year'] == 2 ? 'nd' : ($student['year'] == 3 ? 'rd' : 'th')) }}
                                    </td>
                                    @foreach($dates as $date)
                                        <td class="date-col px-3 py-4 whitespace-nowrap text-sm text-center">
                                            @if(isset($student['dates'][$date]) && $student['dates'][$date] !== null)
                                                @if($student['dates'][$date] === 'present')
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold present">P</span>
                                                @elseif($student['dates'][$date] === 'absent')
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold absent">A</span>
                                                @elseif($student['dates'][$date] === 'leave')
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold leave">L</span>
                                                @elseif($student['dates'][$date] === 'not_recorded')
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold not_recorded">N</span>
                                                @endif
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 4 + $dates->count() }}" class="px-6 py-4 text-center text-gray-500">
                                        No students found matching your criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Legend -->
            <div class="mt-4 flex justify-center space-x-4 flex-wrap">
                <div class="flex items-center mb-2">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold present mr-2">P</span>
                    <span class="text-sm text-gray-600">Present</span>
                </div>
                <div class="flex items-center mb-2">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold absent mr-2">A</span>
                    <span class="text-sm text-gray-600">Absent</span>
                </div>
                <div class="flex items-center mb-2">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold leave mr-2">L</span>
                    <span class="text-sm text-gray-600">Leave (Weekend)</span>
                </div>
                <div class="flex items-center mb-2">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold not_recorded mr-2">N</span>
                    <span class="text-sm text-gray-600">Not Recorded</span>
                </div>
            </div>
        </main>
    </div>
</body>
</html>