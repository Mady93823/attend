<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Navigation Tabs -->
            <div class="mb-6">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button onclick="showTab('profile')" id="profile-tab" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm active">
                            Profile
                        </button>
                        <button onclick="showTab('academic')" id="academic-tab" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            Academic Information
                        </button>
                        <button onclick="showTab('homepage')" id="homepage-tab" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            Homepage Settings
                        </button>
                        @role('admin')
                        <button onclick="showTab('semester')" id="semester-tab" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            Semester Management
                        </button>
                        <button onclick="showTab('dashboard')" id="dashboard-tab" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            Dashboard Settings
                        </button>
                        <button onclick="showTab('chatbot')" id="chatbot-tab" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            AI Chatbot
                        </button>
                        @endrole
                    </nav>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Settings</h2>
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Profile Tab Content -->
                    <div id="profile-content" class="tab-content">
                        <div class="mb-8">
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4">Profile Information</h3>
                                <form method="POST" action="{{ route('settings.profile.update') }}">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('name')
                                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('email')
                                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mt-6">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Update Profile
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        @if(auth()->user()->hasRole('admin'))
                        <!-- College Start Date Settings (Admin Only) -->
                        <div class="mb-8">
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4">College Start Date</h3>
                                <p class="text-sm text-gray-600 mb-4">Set the college start date to determine the attendance data range displayed on the homepage. If not set, the system will show the last 10 days by default.</p>
                                
                                <form method="POST" action="{{ route('settings.college-start-date.update') }}">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="college_start_date" class="block text-sm font-medium text-gray-700 mb-2">College Start Date</label>
                                            <input type="date" id="college_start_date" name="college_start_date" 
                                                   value="{{ old('college_start_date', $setting ? $setting->college_start_date?->format('Y-m-d') : '') }}"
                                                   max="{{ date('Y-m-d') }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('college_start_date')
                                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                            @enderror
                                            <p class="text-xs text-gray-500 mt-1">Current setting: {{ $setting && $setting->college_start_date ? $setting->college_start_date->format('F j, Y') : 'Not set (using last 10 days)' }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-6">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Update College Start Date
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Academic Information Tab Content -->
                    <div id="academic-content" class="tab-content hidden">
                        <div class="mb-8">
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4">Academic Information</h3>
                                <form method="POST" action="{{ route('settings.profile.update') }}">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                                            <input type="text" id="student_id" name="student_id"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>
                                        
                                        <div>
                                            <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                            <select id="department" name="department"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="">Select Department</option>
                                                <option value="computer_science">Computer Science</option>
                                                <option value="engineering">Engineering</option>
                                                <option value="business">Business</option>
                                                <option value="arts">Arts</option>
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label for="year_level" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                                            <select id="year_level" name="year_level"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="">Select Year</option>
                                                <option value="1">1st Year</option>
                                                <option value="2">2nd Year</option>
                                                <option value="3">3rd Year</option>
                                                <option value="4">4th Year</option>
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label for="section" class="block text-sm font-medium text-gray-700 mb-2">Section</label>
                                            <input type="text" id="section" name="section"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>
                                    </div>
                                    
                                    <div class="mt-6">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Update Academic Information
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Homepage Settings Tab Content -->
                    <div id="homepage-content" class="tab-content hidden">
                        <div class="mb-8">
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4">Homepage Settings</h3>
                                <form method="POST" action="{{ route('settings.preferences.update') }}">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="grid grid-cols-1 gap-6">
                                        <div>
                                            <label for="homepage_layout" class="block text-sm font-medium text-gray-700 mb-2">Homepage Layout</label>
                                            <select id="homepage_layout" name="homepage_layout"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="default">Default Layout</option>
                                                <option value="compact">Compact Layout</option>
                                                <option value="detailed">Detailed Layout</option>
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-3">Dashboard Widgets</label>
                                            <div class="space-y-2">
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="widgets[]" value="attendance_summary" class="mr-2" checked>
                                                    <span class="text-sm text-gray-700">Attendance Summary</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="widgets[]" value="recent_activities" class="mr-2" checked>
                                                    <span class="text-sm text-gray-700">Recent Activities</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="widgets[]" value="quick_stats" class="mr-2">
                                                    <span class="text-sm text-gray-700">Quick Statistics</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="widgets[]" value="calendar" class="mr-2">
                                                    <span class="text-sm text-gray-700">Calendar Widget</span>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label for="timezone" class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                                            <select id="timezone" name="timezone"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="UTC" {{ session('user_timezone', 'UTC') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                                <option value="America/New_York" {{ session('user_timezone') == 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                                                <option value="America/Chicago" {{ session('user_timezone') == 'America/Chicago' ? 'selected' : '' }}>Central Time</option>
                                                <option value="America/Denver" {{ session('user_timezone') == 'America/Denver' ? 'selected' : '' }}>Mountain Time</option>
                                                <option value="America/Los_Angeles" {{ session('user_timezone') == 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time</option>
                                                <option value="Asia/Manila" {{ session('user_timezone') == 'Asia/Manila' ? 'selected' : '' }}>Philippines Time</option>
                                            </select>
                                            @error('timezone')
                                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="date_format" class="block text-sm font-medium text-gray-700 mb-2">Date Format</label>
                                            <select id="date_format" name="date_format"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="Y-m-d" {{ session('user_date_format', 'Y-m-d') == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                                <option value="m/d/Y" {{ session('user_date_format') == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                                <option value="d/m/Y" {{ session('user_date_format') == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                                <option value="F j, Y" {{ session('user_date_format') == 'F j, Y' ? 'selected' : '' }}>Month DD, YYYY</option>
                                            </select>
                                            @error('date_format')
                                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mt-6">
                                        <label class="flex items-center">
                                            <input type="checkbox" name="notifications" value="1" class="mr-2" {{ session('user_notifications', false) ? 'checked' : '' }}>
                                            <span class="text-sm text-gray-700">Enable email notifications</span>
                                        </label>
                                    </div>
                                    
                                    <div class="mt-6">
                                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                            Save Homepage Settings
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Semester Management Tab Content -->
                    @role('admin')
                    <div id="semester-content" class="tab-content hidden">
                        <div class="mb-8">
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4">Current Semester Management</h3>
                                <form method="POST" action="{{ route('settings.semester.update') }}" class="space-y-6">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div>
                                            <label for="current_semester" class="block text-sm font-medium text-gray-700 mb-2">
                                                Current Semester
                                            </label>
                                            <select id="current_semester" 
                                                    name="current_semester" 
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                @for($i = 1; $i <= 6; $i++)
                                                    <option value="{{ $i }}" {{ ($semesterSettings['current_semester'] ?? 1) == $i ? 'selected' : '' }}>
                                                        Semester {{ $i }} (Year {{ \App\Models\Setting::getStudentYear($i) }})
                                                    </option>
                                                @endfor
                                            </select>
                                            @error('current_semester')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="current_semester_start_date" class="block text-sm font-medium text-gray-700 mb-2">
                                                Semester Start Date
                                            </label>
                                            <input type="date" 
                                                   id="current_semester_start_date" 
                                                   name="current_semester_start_date" 
                                                   value="{{ old('current_semester_start_date', $semesterSettings['current_semester_start_date'] ?? '') }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('current_semester_start_date')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="current_semester_end_date" class="block text-sm font-medium text-gray-700 mb-2">
                                                Semester End Date
                                            </label>
                                            <input type="date" 
                                                   id="current_semester_end_date" 
                                                   name="current_semester_end_date" 
                                                   value="{{ old('current_semester_end_date', $semesterSettings['current_semester_end_date'] ?? '') }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('current_semester_end_date')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                                        <h4 class="text-sm font-semibold text-blue-800 mb-2">Current Semester Information</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-blue-700">
                                            <div>• Active Semester: <span class="font-semibold">{{ $semesterSettings['current_semester'] ?? 1 }}</span></div>
                                            <div>• Academic Year: <span class="font-semibold">{{ \App\Models\Setting::getStudentYear($semesterSettings['current_semester'] ?? 1) }}</span></div>
                                            <div>• Status: <span class="font-semibold text-green-600">Active</span></div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-4">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Update Semester Settings
                                        </button>
                                        @if(($semesterSettings['current_semester'] ?? 1) < 6)
                                        <button type="button" onclick="closeSemester()" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                            Close Current Semester
                                        </button>
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Semester History -->
                        <div class="mb-8">
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4">Semester History</h3>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">End Date</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Closed Date</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @for($i = 1; $i <= 6; $i++)
                                                @php
                                                    $history = \App\Models\Setting::getSemesterHistory($i);
                                                    $currentSemester = $semesterSettings['current_semester'] ?? 1;
                                                @endphp
                                                <tr class="{{ $i == $currentSemester ? 'bg-blue-50' : '' }}">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        Semester {{ $i }}
                                                        @if($i == $currentSemester)
                                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Year {{ \App\Models\Setting::getStudentYear($i) }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {{ $history['start'] ? $history['start']->format('M d, Y') : ($i == $currentSemester ? ($semesterSettings['current_semester_start_date'] ?? 'Not set') : 'Not set') }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {{ $history['end'] ? $history['end']->format('M d, Y') : ($i == $currentSemester ? ($semesterSettings['current_semester_end_date'] ?? 'Not set') : 'Not set') }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        @if($i == $currentSemester)
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                                                        @elseif($history['closed_at'])
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Closed</span>
                                                        @else
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {{ $history['closed_at'] ? $history['closed_at']->format('M d, Y H:i') : '-' }}
                                                    </td>
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endrole

                    <!-- Dashboard Settings Tab Content -->
                    @role('admin')
                    <div id="dashboard-content" class="tab-content hidden">
                        <div class="mb-8">
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4">Dashboard Configuration</h3>
                                <form method="POST" action="{{ route('settings.dashboard.update') }}" class="space-y-6">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="top_performers_threshold" class="block text-sm font-medium text-gray-700 mb-2">
                                                Top Performers Minimum Attendance (%)
                                            </label>
                                            <input type="number" 
                                                   id="top_performers_threshold" 
                                                   name="top_performers_threshold" 
                                                   value="{{ old('top_performers_threshold', $dashboardSettings['top_performers_threshold'] ?? 85) }}"
                                                   min="0" 
                                                   max="100" 
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('top_performers_threshold')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="need_attention_threshold" class="block text-sm font-medium text-gray-700 mb-2">
                                                Need Attention Maximum Attendance (%)
                                            </label>
                                            <input type="number" 
                                                   id="need_attention_threshold" 
                                                   name="need_attention_threshold" 
                                                   value="{{ old('need_attention_threshold', $dashboardSettings['need_attention_threshold'] ?? 75) }}"
                                                   min="0" 
                                                   max="100" 
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('need_attention_threshold')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="long_absent_days" class="block text-sm font-medium text-gray-700 mb-2">
                                                Long Absent Days Threshold
                                            </label>
                                            <input type="number" 
                                                   id="long_absent_days" 
                                                   name="long_absent_days" 
                                                   value="{{ old('long_absent_days', $dashboardSettings['long_absent_days'] ?? 3) }}"
                                                   min="1" 
                                                   max="30" 
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('long_absent_days')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="frequent_bunkers_threshold" class="block text-sm font-medium text-gray-700 mb-2">
                                                Frequent Bunkers Minimum Count
                                            </label>
                                            <input type="number" 
                                                   id="frequent_bunkers_threshold" 
                                                   name="frequent_bunkers_threshold" 
                                                   value="{{ old('frequent_bunkers_threshold', $dashboardSettings['frequent_bunkers_threshold'] ?? 3) }}"
                                                   min="1" 
                                                   max="20" 
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('frequent_bunkers_threshold')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                                        <h4 class="text-sm font-semibold text-blue-800 mb-2">Current Settings Preview</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-700">
                                            <div>• Top Performers: ≥ <span id="preview-top">{{ $dashboardSettings['top_performers_threshold'] ?? 85 }}</span>% attendance</div>
                                            <div>• Need Attention: ≤ <span id="preview-attention">{{ $dashboardSettings['need_attention_threshold'] ?? 75 }}</span>% attendance</div>
                                            <div>• Long Absentees: > <span id="preview-absent">{{ $dashboardSettings['long_absent_days'] ?? 3 }}</span> consecutive days</div>
                                            <div>• Frequent Bunkers: ≥ <span id="preview-bunkers">{{ $dashboardSettings['frequent_bunkers_threshold'] ?? 3 }}</span> times together</div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-6">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Save Dashboard Settings
                                        </button>
                                        <button type="button" onclick="resetToDefaults()" class="ml-3 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                            Reset to Defaults
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endrole

                    <!-- AI Chatbot Settings Tab Content -->
                    @role('admin')
                    <div id="chatbot-content" class="tab-content hidden">
                        <div class="mb-8">
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4">AI Chatbot Configuration</h3>
                                <form method="POST" action="{{ route('settings.chatbot.update') }}" class="space-y-6">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="grid grid-cols-1 gap-6">
                                        <!-- Enable/Disable Chatbot -->
                                        <div class="flex items-center">
                                            <input type="checkbox" 
                                                   id="chatbot_enabled" 
                                                   name="chatbot_enabled" 
                                                   value="1"
                                                   {{ old('chatbot_enabled', $setting->chatbot_enabled ?? false) ? 'checked' : '' }}
                                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <label for="chatbot_enabled" class="ml-2 block text-sm font-medium text-gray-700">
                                                Enable AI Chatbot
                                            </label>
                                        </div>
                                        
                                        <!-- API Provider Selection -->
                                        <div>
                                            <label for="chatbot_api_provider" class="block text-sm font-medium text-gray-700 mb-2">
                                                AI Provider
                                            </label>
                                            <select id="chatbot_api_provider" 
                                                    name="chatbot_api_provider" 
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="gemini" {{ old('chatbot_api_provider', $setting->chatbot_api_provider ?? 'gemini') == 'gemini' ? 'selected' : '' }}>
                                                    Google Gemini
                                                </option>
                                                <option value="openai" {{ old('chatbot_api_provider', $setting->chatbot_api_provider ?? 'gemini') == 'openai' ? 'selected' : '' }}>
                                                    OpenAI GPT
                                                </option>
                                            </select>
                                            @error('chatbot_api_provider')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <!-- API Key -->
                                        <div>
                                            <label for="chatbot_api_key" class="block text-sm font-medium text-gray-700 mb-2">
                                                API Key
                                            </label>
                                            <input type="password" 
                                                   id="chatbot_api_key" 
                                                   name="chatbot_api_key" 
                                                   value="{{ old('chatbot_api_key', $chatbotSettings['chatbot_api_key'] ?? '') }}"
                                                   placeholder="Enter your API key"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('chatbot_api_key')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">Your API key will be encrypted and stored securely.</p>
                                        </div>
                                        
                                        <!-- Model Selection -->
                                        <div>
                                            <label for="chatbot_model" class="block text-sm font-medium text-gray-700 mb-2">
                                                Model
                                            </label>
                                            <input type="text" 
                                                   id="chatbot_model" 
                                                   name="chatbot_model" 
                                                   value="{{ old('chatbot_model', $setting->chatbot_model ?? 'gemini-pro') }}"
                                                   placeholder="e.g., gemini-pro, gpt-3.5-turbo"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @error('chatbot_model')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <!-- Advanced Settings -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label for="chatbot_max_tokens" class="block text-sm font-medium text-gray-700 mb-2">
                                                    Max Tokens
                                                </label>
                                                <input type="number" 
                                                       id="chatbot_max_tokens" 
                                                       name="chatbot_max_tokens" 
                                                       value="{{ old('chatbot_max_tokens', $setting->chatbot_max_tokens ?? 1000) }}"
                                                       min="100" 
                                                       max="4000" 
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                @error('chatbot_max_tokens')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            <div>
                                                <label for="chatbot_temperature" class="block text-sm font-medium text-gray-700 mb-2">
                                                    Temperature (0.0 - 1.0)
                                                </label>
                                                <input type="number" 
                                                       id="chatbot_temperature" 
                                                       name="chatbot_temperature" 
                                                       value="{{ old('chatbot_temperature', $setting->chatbot_temperature ?? 0.7) }}"
                                                       min="0" 
                                                       max="1" 
                                                       step="0.1" 
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                @error('chatbot_temperature')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <!-- System Prompt -->
                                        <div>
                                            <label for="chatbot_system_prompt" class="block text-sm font-medium text-gray-700 mb-2">
                                                System Prompt
                                            </label>
                                            <textarea id="chatbot_system_prompt" 
                                                      name="chatbot_system_prompt" 
                                                      rows="4"
                                                      placeholder="Define how the AI should behave and respond..."
                                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('chatbot_system_prompt', $setting->chatbot_system_prompt ?? 'You are an AI assistant for an attendance management system. Help users with questions about student attendance, performance, and provide insights based on the data available.') }}</textarea>
                                            @error('chatbot_system_prompt')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Configuration Preview -->
                                    <div class="mt-8 p-4 bg-green-50 rounded-lg">
                                        <h4 class="text-sm font-semibold text-green-800 mb-2">Current Configuration</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-green-700">
                                            <div>• Status: <span class="font-medium">{{ $setting->chatbot_enabled ?? false ? 'Enabled' : 'Disabled' }}</span></div>
                                            <div>• Provider: <span class="font-medium">{{ ucfirst($setting->chatbot_api_provider ?? 'gemini') }}</span></div>
                                            <div>• Model: <span class="font-medium">{{ $setting->chatbot_model ?? 'gemini-pro' }}</span></div>
                                            <div>• Max Tokens: <span class="font-medium">{{ $setting->chatbot_max_tokens ?? 1000 }}</span></div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-6">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Save Chatbot Settings
                                        </button>
                                        <button type="button" onclick="testChatbot()" class="ml-3 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                            Test Connection
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endrole

                    <!-- System Information -->
                    @role('admin')
                    <div class="mb-8">
                        <div class="bg-white shadow rounded-lg p-6">
                            <h3 class="text-lg font-semibold mb-4">System Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm text-gray-600">Laravel Version</p>
                                    <p class="font-semibold">{{ app()->version() }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">PHP Version</p>
                                    <p class="font-semibold">{{ phpversion() }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Environment</p>
                                    <p class="font-semibold">{{ app()->environment() }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Debug Mode</p>
                                    <p class="font-semibold">{{ config('app.debug') ? 'Enabled' : 'Disabled' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endrole
                </div>
            </div>
        </div>
    </div>

    <style>
        .tab-button {
            transition: all 0.2s ease-in-out;
        }
        
        .tab-button:hover {
            border-color: #d1d5db;
            color: #374151;
        }
        
        .tab-button.active {
            border-color: #4f46e5 !important;
            color: #4f46e5 !important;
        }
        
        .tab-content {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all tab buttons
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => {
                button.classList.remove('active', 'border-indigo-500', 'text-indigo-600');
                button.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-content').classList.remove('hidden');
            
            // Add active class to selected tab button
            const activeButton = document.getElementById(tabName + '-tab');
            activeButton.classList.add('active', 'border-indigo-500', 'text-indigo-600');
            activeButton.classList.remove('border-transparent', 'text-gray-500');
        }
        
        // Initialize first tab as active
        document.addEventListener('DOMContentLoaded', function() {
            showTab('profile');
            
            // Add event listeners for dashboard settings preview updates
            const dashboardInputs = ['top_performers_threshold', 'need_attention_threshold', 'long_absent_days', 'frequent_bunkers_threshold'];
            dashboardInputs.forEach(inputId => {
                const input = document.getElementById(inputId);
                if (input) {
                    input.addEventListener('input', updatePreview);
                }
            });
        });
        
        function updatePreview() {
            const topPerformers = document.getElementById('top_performers_threshold')?.value || 85;
            const needAttention = document.getElementById('need_attention_threshold')?.value || 75;
            const longAbsent = document.getElementById('long_absent_days')?.value || 3;
            const frequentBunkers = document.getElementById('frequent_bunkers_threshold')?.value || 3;
            
            document.getElementById('preview-top').textContent = topPerformers;
            document.getElementById('preview-attention').textContent = needAttention;
            document.getElementById('preview-absent').textContent = longAbsent;
            document.getElementById('preview-bunkers').textContent = frequentBunkers;
        }
        
        function resetToDefaults() {
            document.getElementById('top_performers_threshold').value = 85;
            document.getElementById('need_attention_threshold').value = 75;
            document.getElementById('long_absent_days').value = 3;
            document.getElementById('frequent_bunkers_threshold').value = 3;
            updatePreview();
        }
        
        // Test chatbot connection
        function testChatbot() {
            const apiKey = document.getElementById('chatbot_api_key').value;
            const provider = document.getElementById('chatbot_api_provider').value;
            const model = document.getElementById('chatbot_model').value;
            
            if (!apiKey) {
                alert('Please enter an API key first.');
                return;
            }
            
            // Show loading state
            const button = event.target;
            const originalText = button.textContent;
            button.textContent = 'Testing...';
            button.disabled = true;
            
            // Make test request
            fetch('/api/chatbot/test', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    api_key: apiKey,
                    provider: provider,
                    model: model
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Connection successful! The chatbot is working properly.');
                } else {
                    alert('❌ Connection failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                alert('❌ Connection failed: ' + error.message);
            })
            .finally(() => {
                button.textContent = originalText;
                button.disabled = false;
            });
        }
        
        // Semester management functions
        function closeSemester() {
            if (confirm('Are you sure you want to close the current semester? This action will archive all attendance data and cannot be undone.')) {
                // Create a form to submit the close semester request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("settings.semester.close") }}';
                
                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                // Add method override for PUT
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'PUT';
                form.appendChild(methodField);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</x-app-layout>