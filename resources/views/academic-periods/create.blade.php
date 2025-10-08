<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create Academic Period') }}
            </h2>
            <a href="{{ route('academic-periods.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to Periods
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('academic-periods.store') }}">
                        @csrf

                        <!-- Period Name -->
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Period Name</label>
                            <input type="text" name="name" id="name" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('name') }}" required placeholder="e.g., Fall 2024, Spring 2025">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">A descriptive name for this academic period</p>
                        </div>

                        <!-- Period Code -->
                        <div class="mb-4">
                            <label for="code" class="block text-sm font-medium text-gray-700">Period Code</label>
                            <input type="text" name="code" id="code" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('code') }}" required placeholder="e.g., F24, S25">
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">Short unique code for this period</p>
                        </div>

                        <!-- Academic Year -->
                        <div class="mb-4">
                            <label for="academic_year" class="block text-sm font-medium text-gray-700">Academic Year</label>
                            <input type="number" name="academic_year" id="academic_year" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('academic_year', date('Y')) }}" min="2020" max="{{ date('Y') + 10 }}" required>
                            @error('academic_year')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Start Date -->
                        <div class="mb-4">
                            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input type="date" name="start_date" id="start_date" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('start_date') }}" required>
                            @error('start_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- End Date -->
                        <div class="mb-4">
                            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                            <input type="date" name="end_date" id="end_date" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('end_date') }}" required>
                            @error('end_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500" id="duration-info"></p>
                        </div>

                        <!-- Set as Current -->
                        <div class="mb-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_current" id="is_current" value="1"
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       {{ old('is_current') ? 'checked' : '' }}>
                                <label for="is_current" class="ml-2 block text-sm text-gray-900">
                                    Set as current academic period
                                </label>
                            </div>
                            @error('is_current')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                This will make this period active for attendance tracking. 
                                @if($currentPeriod)
                                    Current period "{{ $currentPeriod->name }}" will be deactivated.
                                @endif
                            </p>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Optional description or notes about this academic period">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('academic-periods.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Create Period
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Helper Information -->
            <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-blue-900 mb-4">Tips for Creating Academic Periods</h3>
                    <ul class="text-sm text-blue-800 space-y-2">
                        <li>• Choose clear, descriptive names like "Fall 2024" or "Spring Semester 2025"</li>
                        <li>• Period codes should be short and unique (e.g., "F24", "S25", "SUM24")</li>
                        <li>• Make sure dates don't overlap with existing periods</li>
                        <li>• Only one period can be current at a time</li>
                        <li>• Students will be automatically associated with the current period when enrolled</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Calculate and display duration when dates change
        function updateDuration() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const durationInfo = document.getElementById('duration-info');
            
            if (startDate && endDate) {
                const start = new Date(startDate);
                const end = new Date(endDate);
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (end > start) {
                    durationInfo.textContent = `Duration: ${diffDays} days`;
                    durationInfo.className = 'mt-1 text-sm text-gray-500';
                } else {
                    durationInfo.textContent = 'End date must be after start date';
                    durationInfo.className = 'mt-1 text-sm text-red-600';
                }
            } else {
                durationInfo.textContent = '';
            }
        }

        // Auto-generate code from name
        function generateCode() {
            const name = document.getElementById('name').value;
            const codeField = document.getElementById('code');
            
            if (name && !codeField.value) {
                // Simple code generation logic
                let code = name.replace(/\s+/g, '').substring(0, 6).toUpperCase();
                
                // Try to make it more meaningful
                if (name.toLowerCase().includes('fall')) {
                    code = 'F' + name.match(/\d{4}/)?.[0]?.substring(2) || code;
                } else if (name.toLowerCase().includes('spring')) {
                    code = 'S' + name.match(/\d{4}/)?.[0]?.substring(2) || code;
                } else if (name.toLowerCase().includes('summer')) {
                    code = 'SUM' + name.match(/\d{4}/)?.[0]?.substring(2) || code;
                }
                
                codeField.value = code;
            }
        }

        document.getElementById('start_date').addEventListener('change', updateDuration);
        document.getElementById('end_date').addEventListener('change', updateDuration);
        document.getElementById('name').addEventListener('blur', generateCode);
    </script>
</x-app-layout>