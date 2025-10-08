<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-8 py-6 border-b border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 leading-tight">
                        <i class="fas fa-history mr-3 text-slate-600"></i>
                        Attendance Logs
                    </h1>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">Track and monitor all attendance record changes</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
                <div class="px-8 py-6 bg-gradient-to-r from-slate-50 to-slate-100 border-b border-slate-200">
                    <h2 class="text-2xl font-bold text-slate-800 mb-2 leading-tight">Attendance Change History</h2>
                    <p class="text-slate-600 leading-relaxed">Review all modifications made to attendance records</p>
                    
                </div>
                
                <div class="px-8 py-6">
                    <!-- Enhanced Filters -->
                    <div class="mb-8">
                        <form action="{{ route('logs.index') }}" method="GET" class="space-y-6">
                            <!-- Date Range Filters -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="start_date" class="block text-sm font-medium text-slate-700 mb-2 leading-relaxed">Start Date</label>
                                    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" 
                                        class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 text-sm transition-all duration-200">
                                </div>
                                <div>
                                    <label for="end_date" class="block text-sm font-medium text-slate-700 mb-2 leading-relaxed">End Date</label>
                                    <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" 
                                        class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 text-sm transition-all duration-200">
                                </div>
                                <div>
                                    <label for="filter_type" class="block text-sm font-medium text-slate-700 mb-2 leading-relaxed">Record Type</label>
                                    <select id="filter_type" name="filter_type" class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 text-sm transition-all duration-200">
                                        <option value="">All Records</option>
                                        <option value="edited" {{ request('filter_type') === 'edited' ? 'selected' : '' }}>Edited Records Only</option>
                                        <option value="created" {{ request('filter_type') === 'created' ? 'selected' : '' }}>Initial Records Only</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Additional Filters -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="student_search" class="block text-sm font-medium text-slate-700 mb-2 leading-relaxed">Student Name</label>
                                    <input type="text" id="student_search" name="student_search" value="{{ request('student_search') }}" 
                                        placeholder="Search by student name..." 
                                        class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 text-sm transition-all duration-200">
                                </div>
                                <div>
                                    <label for="editor_search" class="block text-sm font-medium text-slate-700 mb-2 leading-relaxed">Edited By</label>
                                    <input type="text" id="editor_search" name="editor_search" value="{{ request('editor_search') }}" 
                                        placeholder="Search by editor name..." 
                                        class="w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 text-sm transition-all duration-200">
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex flex-wrap items-center gap-3">
                                <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-medium rounded-xl hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition-all duration-200 shadow-sm">
                                    <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                    Apply Filters
                                </button>
                                <a href="{{ route('logs.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-slate-500 to-slate-600 text-white text-sm font-medium rounded-xl hover:from-slate-600 hover:to-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-1 transition-all duration-200 shadow-sm">
                                    <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                    Clear Filters
                                </a>
                                @if(request()->hasAny(['start_date', 'end_date', 'filter_type', 'student_search', 'editor_search']))
                                    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-xl px-4 py-2">
                                        <span class="text-sm text-yellow-800 font-medium">Filters Active</span>
                                    </div>
                                @endif
                            </div>
                        </form>
                    </div>
                    
                    <!-- Logs Table -->
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider leading-relaxed">Time</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider leading-relaxed">Student</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider leading-relaxed">Date</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider leading-relaxed">Change</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider leading-relaxed">Updated By</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider leading-relaxed">Reason</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                @forelse ($logs as $log)
                                <tr class="hover:bg-slate-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 leading-relaxed">
                                        {{ $log->created_at->format('M d, Y H:i:s') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-800 leading-relaxed">
                                        {{ $log->attendance && $log->attendance->student ? $log->attendance->student->name : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 leading-relaxed">
                                        {{ $log->attendance && $log->attendance->date ? $log->attendance->date->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                        <div class="flex items-center space-x-2">
                                            <span class="px-3 py-1 text-xs font-medium rounded-full {{ $log->old_status == 'present' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ ucfirst($log->old_status) }}
                                            </span>
                                            <i class="fas fa-arrow-right text-slate-400 text-xs"></i>
                                            <span class="px-3 py-1 text-xs font-medium rounded-full {{ $log->new_status == 'present' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ ucfirst($log->new_status) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 leading-relaxed">
                                        {{ $log->editor->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 leading-relaxed">
                                        {{ $log->reason ?: 'null' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-history text-slate-300 text-4xl mb-3"></i>
                                            <p class="text-slate-500 text-sm leading-relaxed">No attendance logs found</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-8 flex justify-center">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>