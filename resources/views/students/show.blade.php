<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">{{ $student->name }}</h2>
                        <a href="{{ route('students.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Back to Students
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Student Information Card -->
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">Student Information</h3>
                            
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-500 text-sm">Roll Number:</span>
                                    <p class="font-medium">{{ $student->roll_number }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-gray-500 text-sm">Department:</span>
                                    <p class="font-medium">{{ is_object($student->department) ? $student->department->name : $student->department }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-gray-500 text-sm">Year:</span>
                                    <p class="font-medium">{{ $student->year }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-gray-500 text-sm">Phone:</span>
                                    <p class="font-medium">{{ $student->phone ?? 'Not provided' }}</p>
                                </div>
                            </div>
                            
                            @can('update', $student)
                            <div class="mt-6">
                                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150 w-full justify-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit Student
                                </a>
                            </div>
                            @endcan
                        </div>
                        
                        <!-- Attendance Statistics Card -->
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">Attendance Statistics</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <span class="text-gray-500 text-sm">Total Classes:</span>
                                    <p class="font-medium text-lg">{{ $stats['total'] }}</p>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-green-600 h-2.5 rounded-full" style="width: {{ $stats['presentPercentage'] }}%"></div>
                                    </div>
                                    <span class="ml-2 text-sm font-medium text-gray-700">{{ $stats['presentPercentage'] }}%</span>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 mt-2">
                                    <div class="bg-green-50 p-3 rounded-lg">
                                        <span class="text-gray-500 text-sm">Present:</span>
                                        <p class="font-medium text-green-600">{{ $stats['present'] }}</p>
                                    </div>
                                    
                                    <div class="bg-red-50 p-3 rounded-lg">
                                        <span class="text-gray-500 text-sm">Absent:</span>
                                        <p class="font-medium text-red-600">{{ $stats['absent'] }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-6">
                                <a href="{{ route('reports.student', $student) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 w-full justify-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    View Full Report
                                </a>
                            </div>
                        </div>
                        
                        <!-- Recent Activity Card -->
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">Recent Activity</h3>
                            
                            <div class="space-y-4">
                                @forelse($recentAttendance as $attendance)
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        @if($attendance->status === 'present')
                                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-green-100 text-green-500">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        @else
                                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-red-100 text-red-500">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $attendance->status === 'present' ? 'Present' : 'Absent' }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($attendance->date)->format('F d, Y') }}
                                        </p>
                                    </div>
                                    <div class="ml-auto text-right">
                                        <p class="text-xs text-gray-500">
                                            {{ $attendance->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                                @empty
                                <p class="text-gray-500 text-sm">No recent attendance records</p>
                                @endforelse
                            </div>
                            
                            @if(count($recentAttendance) > 0)
                            <div class="mt-6">
                                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-900">View all activity →</a>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Attendance History -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">Attendance History</h3>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recorded By</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Updated</th>
                                        @can('update', $student)
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($recentAttendance as $attendance)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($attendance->date)->format('F d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($attendance->status === 'present')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Present
                                            </span>
                                            @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Absent
                                            </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $attendance->user->name ?? 'System' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $attendance->updated_at->diffForHumans() }}
                                        </td>
                                        @can('update', $student)
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('attendance.past.edit', $attendance->date) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        </td>
                                        @endcan
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No attendance records found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            @if($recentAttendance->count() >= 10)
                        <div class="mt-4 text-center">
                            <a href="{{ route('student.history', $student) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                View Full Attendance History →
                            </a>
                        </div>
                        @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>