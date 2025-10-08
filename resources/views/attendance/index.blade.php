<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Attendance') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold mb-2">
                                <i class="fas fa-calendar-check text-green-400 mr-3"></i>
                                Attendance Management
                            </h1>
                            <p class="text-blue-100 text-lg">{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</p>
                        </div>
                        
                        @if(auth()->user()->hasRole(['admin', 'leader']))
                        <div>
                            <a href="{{ route('attendance.create') }}" class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 hover:bg-blue-50">
                                <i class="fas fa-plus text-blue-600 mr-2"></i>
                                Record Attendance
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-8">
                    
                    <!-- Date and Department Filters -->
                    <div class="mb-8">
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-700 mb-4">
                                <i class="fas fa-filter text-slate-500 mr-2"></i>
                                Filter Options
                            </h3>
                            <form action="{{ route('attendance.index') }}" method="GET" class="flex flex-wrap items-end gap-6">
                                <div class="flex flex-col min-w-0 flex-1">
                                    <label for="date" class="text-sm font-semibold text-slate-600 mb-2">
                                        <i class="fas fa-calendar text-slate-400 mr-1"></i>
                                        Date
                                    </label>
                                    <input type="date" id="date" name="date" value="{{ $date }}" 
                                        class="w-full px-4 py-3 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white hover:border-slate-400">
                                </div>
                                <div class="flex flex-col min-w-0 flex-1">
                                    <label for="department" class="text-sm font-semibold text-slate-600 mb-2">
                                        <i class="fas fa-building text-slate-400 mr-1"></i>
                                        Department
                                    </label>
                                    <div class="relative">
                                        <select id="department" name="department" class="w-full px-4 py-3 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white hover:border-slate-400 appearance-none">
                                            @foreach($departments as $dept)
                                            <option value="{{ $dept }}" {{ $department == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                            @endforeach
                                        </select>
                                        <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                                    </div>
                                </div>
                                <div class="flex flex-col">
                                    <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-slate-600 to-slate-700 hover:from-slate-700 hover:to-slate-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-slate-300 focus:ring-opacity-50">
                                        <i class="fas fa-search text-white mr-2"></i>
                                        Apply Filters
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    @if(auth()->user()->hasRole(['admin', 'leader']))
                    <div class="mb-6">
                        <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl p-6 border border-indigo-200">
                            <h3 class="text-lg font-semibold text-indigo-800 mb-4">
                                <i class="fas fa-bolt text-indigo-600 mr-2"></i>
                                Quick Actions
                            </h3>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('attendance.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                    <i class="fas fa-user-check text-white mr-2"></i>
                                    Mark Attendance
                                </a>
                                <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                    <i class="fas fa-chart-bar text-white mr-2"></i>
                                    View Reports
                                </a>
                                <button onclick="exportAttendance()" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                    <i class="fas fa-download text-white mr-2"></i>
                                    Export Data
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Attendance Summary -->
                    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="relative flex flex-col bg-clip-border rounded-xl bg-white text-gray-700 shadow-md">
                            <div class="p-4 text-center">
                                <div class="bg-clip-border mb-4 rounded-xl overflow-hidden bg-gradient-to-tr from-green-600 to-green-400 text-white shadow-green-500/40 shadow-lg flex h-16 w-16 items-center justify-center mx-auto">
                                    <img src="{{ asset('icons/check-circle.svg') }}" alt="Present" class="w-8 h-8 text-white filter invert brightness-0">
                                </div>
                                <p class="block antialiased font-sans text-sm leading-normal font-normal text-blue-gray-600">Present</p>
                                <h4 class="block antialiased tracking-normal font-sans text-2xl font-semibold leading-snug text-blue-gray-900">{{ $students->filter(function($student) { return $student->attendances->count() && $student->attendances->first()->status == 'present'; })->count() }}</h4>
                            </div>
                        </div>
                        <div class="relative flex flex-col bg-clip-border rounded-xl bg-white text-gray-700 shadow-md">
                            <div class="p-4 text-center">
                                <div class="bg-clip-border mb-4 rounded-xl overflow-hidden bg-gradient-to-tr from-red-600 to-red-400 text-white shadow-red-500/40 shadow-lg flex h-16 w-16 items-center justify-center mx-auto">
                                    <img src="{{ asset('icons/x-circle.svg') }}" alt="Absent" class="w-8 h-8 text-white">
                                </div>
                                <p class="block antialiased font-sans text-sm leading-normal font-normal text-blue-gray-600">Absent</p>
                                <h4 class="block antialiased tracking-normal font-sans text-2xl font-semibold leading-snug text-blue-gray-900">{{ $students->filter(function($student) { return !$student->attendances->count() || $student->attendances->first()->status == 'absent'; })->count() }}</h4>
                            </div>
                        </div>
                        <div class="relative flex flex-col bg-clip-border rounded-xl bg-white text-gray-700 shadow-md">
                            <div class="p-4 text-center">
                                <div class="bg-clip-border mb-4 rounded-xl overflow-hidden bg-gradient-to-tr from-purple-600 to-purple-400 text-white shadow-purple-500/40 shadow-lg flex h-16 w-16 items-center justify-center mx-auto">
                                    <img src="{{ asset('icons/percent.svg') }}" alt="Percentage" class="w-8 h-8 text-white">
                                </div>
                                <p class="block antialiased font-sans text-sm leading-normal font-normal text-blue-gray-600">Total Students</p>
                                <h4 class="block antialiased tracking-normal font-sans text-2xl font-semibold leading-snug text-blue-gray-900">{{ $students->count() }}</h4>
                            </div>
                        </div>
                        <div class="relative flex flex-col bg-clip-border rounded-xl bg-white text-gray-700 shadow-md">
                            <div class="p-4 text-center">
                                <div class="bg-clip-border mb-4 rounded-xl overflow-hidden bg-gradient-to-tr from-purple-600 to-purple-400 text-white shadow-purple-500/40 shadow-lg flex h-16 w-16 items-center justify-center mx-auto">
                                    <img src="{{ asset('icons/percent.svg') }}" alt="Percentage" class="w-8 h-8 text-white">
                                </div>
                                <p class="block antialiased font-sans text-sm leading-normal font-normal text-blue-gray-600">Attendance Rate</p>
                                <h4 class="block antialiased tracking-normal font-sans text-2xl font-semibold leading-snug text-blue-gray-900">{{ $students->count() > 0 ? round(($students->filter(function($student) { return $student->attendances->count() && $student->attendances->first()->status == 'present'; })->count() / $students->count()) * 100, 2) : 0 }}%</h4>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Attendance Records Table -->
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full p-2 mr-3">
                    <i class="fas fa-table text-white"></i>
                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Attendance Records</h3>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gradient-to-r from-slate-50 to-blue-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <i class="fas fa-hashtag mr-2 text-blue-500"></i>
                                                Student ID
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <i class="fas fa-user mr-2 text-green-500"></i>
                                                Student Details
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <i class="fas fa-building mr-2 text-orange-500"></i>
                                                Department
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <i class="fas fa-graduation-cap mr-2 text-teal-500"></i>
                                                Academic Year
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <i class="fas fa-user-check mr-2 text-purple-500"></i>
                                                Attendance Status
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center">
                                                <i class="fas fa-clock mr-2 text-pink-500"></i>
                                                Recorded Time
                                            </div>
                                        </th>
                                        @if(auth()->user()->hasRole(['admin', 'leader']))
                                        <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                                            <div class="flex items-center justify-center">
                                                <i class="fas fa-tools mr-2 text-red-500"></i>
                                                Actions
                                            </div>
                                        </th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse($students as $student)
                                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200">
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
                                                            <i class="fas fa-hashtag mr-1 text-gray-400"></i>
                                                            Roll: {{ $student->roll_number }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap">
                                                <div class="bg-orange-100 rounded-lg px-4 py-2 inline-block border border-orange-200">
                                                    <span class="text-sm font-semibold text-orange-800 flex items-center">
                                                        <i class="fas fa-building mr-2 text-orange-600"></i>
                                                        {{ is_object($student->department) ? $student->department->name : $student->department }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap">
                                                <div class="bg-teal-100 rounded-lg px-4 py-2 inline-block border border-teal-200">
                                                    <span class="text-sm font-semibold text-teal-800 flex items-center">
                                                        <i class="fas fa-graduation-cap mr-2 text-teal-600"></i>
                                                        {{ $student->year }} Year
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap">
                                                @if($student->attendances->count())
                                                    @php $attendance = $student->attendances->first(); @endphp
                                                    @if($attendance->status === 'present')
                                                        <div class="bg-green-100 rounded-lg px-4 py-2 inline-block border border-green-200">
                                                            <span class="text-sm font-semibold text-green-800 flex items-center">
                                                                <i class="fas fa-check-circle mr-2 text-green-600"></i>
                                                                Present
                                                            </span>
                                                        </div>
                                                    @else
                                                        <div class="bg-red-100 rounded-lg px-4 py-2 inline-block border border-red-200">
                                                            <span class="text-sm font-semibold text-red-800 flex items-center">
                                                                <i class="fas fa-times-circle mr-2 text-red-600"></i>
                                                                Absent
                                                            </span>
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="bg-gray-100 rounded-lg px-4 py-2 inline-block border border-gray-200">
                                                        <span class="text-sm font-semibold text-gray-800 flex items-center">
                                                            <i class="fas fa-user-clock mr-2 text-gray-600"></i>
                                                            Not Recorded
                                                        </span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap">
                                @if($student->attendances->count())
                                    @php $attendance = $student->attendances->first(); @endphp
                                    @if($attendance->status === 'present')
                                        <div class="bg-purple-100 rounded-lg px-3 py-2 inline-block border border-purple-200">
                                            <div class="text-sm font-semibold text-purple-800 flex items-center">
                                                <i class="fas fa-clock mr-2 text-purple-600"></i>
                                                {{ \Carbon\Carbon::parse($attendance->created_at)->format('M d, Y') }}
                                            </div>
                                            <div class="text-xs text-purple-600 mt-1">
                                                {{ \Carbon\Carbon::parse($attendance->created_at)->format('h:i A') }}
                                            </div>
                                        </div>
                                    @else
                                        <div class="bg-red-100 rounded-lg px-3 py-2 inline-block border border-red-200">
                                            <div class="text-sm font-semibold text-red-800 flex items-center">
                                                <i class="fas fa-clock mr-2 text-red-600"></i>
                                                {{ \Carbon\Carbon::parse($attendance->created_at)->format('M d, Y') }}
                                            </div>
                                            <div class="text-xs text-red-600 mt-1">
                                                {{ \Carbon\Carbon::parse($attendance->created_at)->format('h:i A') }}
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="bg-gray-100 rounded-lg px-3 py-2 inline-block border border-gray-200">
                                        <span class="text-sm text-gray-600 flex items-center">
                                            <i class="fas fa-clock mr-2 text-gray-400"></i>
                                            Not recorded
                                        </span>
                                    </div>
                                @endif
                            </td>
                                            @if(auth()->user()->hasRole(['admin', 'leader']))
                                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                                @if($student->attendances->count())
                                                    <a href="{{ route('attendance.edit', $student->attendances->first()->id) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-xs font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 border border-blue-300">
                                                        <i class="fas fa-user-edit mr-2"></i>
                                                        Edit Record
                                                    </a>
                                                @endif
                                            </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ auth()->user()->hasRole(['admin', 'leader']) ? '7' : '6' }}" class="px-6 py-16 text-center">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-20 h-20 bg-gradient-to-r from-blue-100 to-indigo-200 rounded-full flex items-center justify-center mb-6 shadow-lg">
                                                        <i class="fas fa-user-clock text-blue-500 text-3xl"></i>
                                                    </div>
                                                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No attendance records found</h3>
                                                    <p class="text-gray-500 mb-4 leading-relaxed">Attendance records will appear here once they are recorded for the selected date.</p>
                                                    @if(auth()->user()->hasRole(['admin', 'leader']))
                                                    <a href="{{ route('attendance.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                                                        <i class="fas fa-user-plus mr-2"></i>
                                                        Record Attendance
                                                    </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
function exportAttendance() {
    // Get current date and department from the form
    const date = document.getElementById('date').value;
    const department = document.getElementById('department').value;
    
    // Create export URL with current filters
    const exportUrl = `{{ route('attendance.index') }}?date=${date}&department=${encodeURIComponent(department)}&export=csv`;
    
    // Show loading state
    const button = event.target.closest('button');
    const originalContent = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Exporting...';
    button.disabled = true;
    
    // Create temporary link and trigger download
    const link = document.createElement('a');
    link.href = exportUrl;
    link.download = `attendance-${date}-${department}.csv`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Reset button state after 2 seconds
    setTimeout(() => {
        button.innerHTML = originalContent;
        button.disabled = false;
    }, 2000);
}

// Add smooth scrolling to table when filters are applied
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('date') || urlParams.has('department')) {
        setTimeout(() => {
            document.querySelector('.overflow-x-auto')?.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
        }, 100);
    }
    
    // Add hover effects to statistics cards
    const statCards = document.querySelectorAll('.relative.flex.flex-col');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.transition = 'transform 0.2s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>