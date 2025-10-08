<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Student') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl border-0 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-100" style="background: linear-gradient(to right, #fffbeb, #fff7ed);">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="rounded-full p-3 shadow-lg" style="background: linear-gradient(to right, #f59e0b, #ea580c);">
                                <i class="fas fa-user-edit text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800 leading-tight">
                                    Edit Student: {{ $student->name }}
                                </h1>
                                <p class="text-gray-600 mt-1 leading-relaxed">
                                    Update student information in the system
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('students.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition-all duration-200 shadow-sm hover:shadow-md">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Students
                        </a>
                    </div>
                </div>

                <div class="p-8">
                    @if($errors->any())
                    <div class="mb-8 border border-red-200 rounded-xl p-6 shadow-sm" style="background: linear-gradient(to right, #fef2f2, #fdf2f8);">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-red-500 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-semibold text-red-800 mb-2">Please correct the following errors:</h3>
                                <ul class="text-sm text-red-700 space-y-1">
                                    @foreach($errors->all() as $error)
                                    <li class="flex items-center">
                                        <i class="fas fa-circle text-xs mr-2"></i>
                                        {{ $error }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif

                    <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')
                        
                        <!-- Personal Information Section -->
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex items-center mb-6">
                                <div class="rounded-full p-2 mr-3" style="background: linear-gradient(to right, #22c55e, #059669);">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Personal Information</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Student ID -->
                                <div class="space-y-2">
                                    <label for="id" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-id-card mr-2 text-blue-500"></i>
                                        Student ID
                                        <span class="ml-2 text-xs text-gray-500">(Read-only)</span>
                                    </label>
                                    <input type="text" id="id" name="id" value="{{ old('id', $student->id) }}" required readonly
                                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-gray-100 text-gray-600 cursor-not-allowed shadow-sm">
                                    <p class="mt-2 text-xs italic text-gray-500">Student ID cannot be changed</p>
                                    @error('id')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>

                                <!-- Roll Number -->
                                <div class="space-y-2">
                                    <label for="roll_number" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-hashtag mr-2 text-blue-500"></i>
                                        Roll Number
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <input type="text" id="roll_number" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" required
                                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 placeholder-gray-400" placeholder="Enter roll number">
                                    @error('roll_number')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>

                                <!-- Name -->
                                <div class="space-y-2">
                                    <label for="name" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-user mr-2 text-green-500"></i>
                                        Full Name
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" required
                                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 placeholder-gray-400" placeholder="Enter full name">
                                    @error('name')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="space-y-2">
                                    <label for="email" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-envelope mr-2 text-purple-500"></i>
                                        Email Address
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" required
                                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 placeholder-gray-400" placeholder="Enter email address">
                                    @error('email')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>

                                <!-- Phone -->
                                <div class="space-y-2">
                                    <label for="phone" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-phone mr-2 text-indigo-500"></i>
                                        Phone Number
                                    </label>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}"
                                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 placeholder-gray-400" placeholder="Enter phone number">
                                    @error('phone')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Academic Information Section -->
                        <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                            <div class="flex items-center mb-6">
                                <div class="rounded-full p-2 mr-3" style="background: linear-gradient(to right, #3b82f6, #0891b2);">
                                    <i class="fas fa-graduation-cap text-white text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Academic Information</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <!-- Department -->
                                <div class="space-y-2">
                                    <label for="department" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-building mr-2 text-orange-500"></i>
                                        Department
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="department" name="department_id" required
                                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 appearance-none">
                                            <option value="">Select Department</option>
                                            @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ old('department_id', $student->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('department_id')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>

                                <!-- Year -->
                                <div class="space-y-2">
                                    <label for="year" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-calendar-alt mr-2 text-teal-500"></i>
                                        Academic Year
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="year" name="year" required
                                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 appearance-none">
                                            <option value="">Loading...</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('year')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>

                                <!-- Joined Year -->
                                <div class="space-y-2">
                                    <label for="joined_year" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-calendar-plus mr-2 text-indigo-500"></i>
                                        Joined Year
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="joined_year" name="joined_year" required
                                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 appearance-none">
                                            <option value="">Select Joined Year</option>
                                            @for($year = date('Y') - 10; $year <= date('Y') + 1; $year++)
                                                <option value="{{ $year }}" {{ old('joined_year', $student->joined_year ?? date('Y')) == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endfor
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 flex items-center">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Year when the student first joined the institution
                                    </p>
                                    @error('joined_year')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>

                                <!-- Current Semester -->
                                <div class="space-y-2">
                                    <label for="current_semester" class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-layer-group mr-2 text-purple-500"></i>
                                        Current Semester
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="current_semester" name="current_semester" required
                                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all duration-200 bg-white shadow-sm hover:shadow-md text-gray-700 appearance-none">
                                            <option value="">Select Semester</option>
                                            @for($sem = 1; $sem <= 8; $sem++)
                                                <option value="{{ $sem }}" {{ old('current_semester', $student->current_semester ?? 1) == $sem ? 'selected' : '' }}>
                                                    Semester {{ $sem }}
                                                </option>
                                            @endfor
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 flex items-center">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Current semester the student is enrolled in
                                    </p>
                                    @error('current_semester')
                                    <p class="text-xs text-red-500 flex items-center mt-1">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                            <a href="{{ route('students.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition-all duration-200 shadow-sm hover:shadow-md">
                                <i class="fas fa-times mr-2"></i>
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-8 py-3 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-amber-300 focus:ring-opacity-50" style="background: linear-gradient(to right, #f59e0b, #ea580c);" onmouseover="this.style.background='linear-gradient(to right, #d97706, #c2410c)'" onmouseout="this.style.background='linear-gradient(to right, #f59e0b, #ea580c)'">
                                <i class="fas fa-save mr-2"></i>
                                Update Student
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const departmentSelect = document.getElementById('department');
            const yearSelect = document.getElementById('year');
            const currentYear = '{{ old("year", $student->year) }}';
            
            // Function to update year options
            function updateYearOptions(departmentId, selectedYear = null) {
                if (!departmentId) {
                    yearSelect.innerHTML = '<option value="">Select Department First</option>';
                    yearSelect.disabled = true;
                    return;
                }
                
                // Show loading state
                yearSelect.innerHTML = '<option value="">Loading...</option>';
                yearSelect.disabled = true;
                
                // Fetch years for the selected department
                fetch(`/students/department/${departmentId}/years`)
                    .then(response => response.json())
                    .then(data => {
                        yearSelect.innerHTML = '<option value="">Select Year</option>';
                        
                        data.years.forEach(year => {
                            const option = document.createElement('option');
                            option.value = year;
                            option.textContent = `Year ${year}`;
                            
                            // Select the year if it matches the selected year
                            if (selectedYear && selectedYear == year) {
                                option.selected = true;
                            }
                            
                            yearSelect.appendChild(option);
                        });
                        
                        yearSelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error fetching years:', error);
                        yearSelect.innerHTML = '<option value="">Error loading years</option>';
                        yearSelect.disabled = true;
                    });
            }
            
            // Handle department change
            departmentSelect.addEventListener('change', function() {
                updateYearOptions(this.value);
            });
            
            // Initialize on page load with current department and year
            if (departmentSelect.value) {
                updateYearOptions(departmentSelect.value, currentYear);
            }
        });
    </script>
</x-app-layout>