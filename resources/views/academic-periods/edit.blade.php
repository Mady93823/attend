<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Academic Period') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('academic-periods.show', $period) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    View Period
                </a>
                <a href="{{ route('academic-periods.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Periods
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('academic-periods.update', $period) }}">
                        @csrf
                        @method('PUT')

                        <!-- Period Name -->
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Period Name</label>
                            <input type="text" name="name" id="name" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('name', $period->name) }}" required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Period Code -->
                        <div class="mb-4">
                            <label for="code" class="block text-sm font-medium text-gray-700">Period Code</label>
                            <input type="text" name="code" id="code" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('code', $period->code) }}" required>
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">Must be unique across all periods</p>
                        </div>

                        <!-- Academic Year -->
                        <div class="mb-4">
                            <label for="academic_year" class="block text-sm font-medium text-gray-700">Academic Year</label>
                            <input type="number" name="academic_year" id="academic_year" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('academic_year', $period->academic_year) }}" min="2020" max="{{ date('Y') + 10 }}" required>
                            @error('academic_year')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Start Date -->
                        <div class="mb-4">
                            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input type="date" name="start_date" id="start_date" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('start_date', $period->start_date->format('Y-m-d')) }}" required>
                            @error('start_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($period->attendanceRecords()->count() > 0)
                                <p class="mt-1 text-sm text-yellow-600">
                                    <strong>Warning:</strong> This period has {{ $period->attendanceRecords()->count() }} attendance records. 
                                    Changing dates may affect existing data.
                                </p>
                            @endif
                        </div>

                        <!-- End Date -->
                        <div class="mb-4">
                            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                            <input type="date" name="end_date" id="end_date" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('end_date', $period->end_date->format('Y-m-d')) }}" required>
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
                                       {{ old('is_current', $period->is_current) ? 'checked' : '' }}>
                                <label for="is_current" class="ml-2 block text-sm text-gray-900">
                                    Set as current academic period
                                </label>
                            </div>
                            @error('is_current')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($period->is_current)
                                <p class="mt-1 text-sm text-green-600">This is currently the active period for attendance tracking.</p>
                            @else
                                <p class="mt-1 text-sm text-gray-500">
                                    @if($currentPeriod && $currentPeriod->id !== $period->id)
                                        Current period "{{ $currentPeriod->name }}" will be deactivated if this is checked.
                                    @else
                                        This will make this period active for attendance tracking.
                                    @endif
                                </p>
                            @endif
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Optional description or notes about this academic period">{{ old('description', $period->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('academic-periods.show', $period) }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Period
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Period Statistics -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Period Statistics</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $period->students()->count() }}</div>
                            <div class="text-sm text-gray-500">Students Enrolled</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $period->attendanceRecords()->count() }}</div>
                            <div class="text-sm text-gray-500">Attendance Records</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ $period->start_date->diffInDays($period->end_date) }}</div>
                            <div class="text-sm text-gray-500">Total Days</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            @if($period->students()->count() == 0 && $period->attendanceRecords()->count() == 0 && !$period->is_current)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 bg-red-50 border border-red-200">
                        <h3 class="text-lg font-medium text-red-900 mb-4">Danger Zone</h3>
                        <p class="text-sm text-red-700 mb-4">
                            This period has no students or attendance records. You can safely delete it if it's no longer needed.
                        </p>
                        <form method="POST" action="{{ route('academic-periods.destroy', $period) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Are you sure you want to delete this academic period? This action cannot be undone.')">
                                Delete Period
                            </button>
                        </form>
                    </div>
                </div>
            @elseif($period->students()->count() > 0 || $period->attendanceRecords()->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 bg-yellow-50 border border-yellow-200">
                        <h3 class="text-lg font-medium text-yellow-900 mb-4">Cannot Delete</h3>
                        <p class="text-sm text-yellow-700">
                            This period cannot be deleted because it has:
                        </p>
                        <ul class="text-sm text-yellow-700 mt-2 list-disc list-inside">
                            @if($period->students()->count() > 0)
                                <li>{{ $period->students()->count() }} enrolled students</li>
                            @endif
                            @if($period->attendanceRecords()->count() > 0)
                                <li>{{ $period->attendanceRecords()->count() }} attendance records</li>
                            @endif
                        </ul>
                        <p class="text-sm text-yellow-700 mt-2">
                            To delete this period, you must first remove all associated data.
                        </p>
                    </div>
                </div>
            @endif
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

        document.getElementById('start_date').addEventListener('change', updateDuration);
        document.getElementById('end_date').addEventListener('change', updateDuration);
        
        // Initialize duration display
        updateDuration();
    </script>
</x-app-layout>