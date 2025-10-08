<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-700 mb-1">
                    Edit Attendance Record
                </h2>
                <p class="text-sm text-slate-500">
                    Modify attendance for {{ $student->name }} on {{ \Carbon\Carbon::parse($attendance->date)->format('F d, Y') }}
                </p>
            </div>
            <a href="{{ route('attendance.index', ['date' => $attendance->date]) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-slate-600 to-slate-700 border border-transparent rounded-lg font-medium text-xs text-white uppercase tracking-wider hover:from-slate-700 hover:to-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg">
                <div class="w-3 h-3 rounded bg-white mr-2"></div>
                Back to Attendance
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl border-0 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-8 py-6 border-b border-gray-100">
                    <div class="flex items-center space-x-4">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full p-3 shadow-lg">
                            <div class="w-6 h-6 rounded bg-white"></div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Student Information</h3>
                            <p class="text-sm text-gray-600">Current attendance status and details</p>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <!-- Student Details Card -->
                    <div class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl p-6 mb-8 border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Student Name</label>
                                <div class="bg-white rounded-lg px-4 py-3 border border-gray-200 text-gray-900 font-medium">
                                    {{ $student->name }}
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Roll Number</label>
                                <div class="bg-white rounded-lg px-4 py-3 border border-gray-200 text-gray-900 font-medium">
                                    {{ $student->roll_number }}
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Department</label>
                                <div class="bg-white rounded-lg px-4 py-3 border border-gray-200 text-gray-900 font-medium">
                                    {{ is_object($student->department) ? $student->department->name : $student->department }}
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Year</label>
                                <div class="bg-white rounded-lg px-4 py-3 border border-gray-200 text-gray-900 font-medium">
                                    Year {{ $student->year }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Form -->
                    <form method="POST" action="{{ route('attendance.update', $attendance) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Current Status Display -->
                        <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-6 border border-yellow-200">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="bg-gradient-to-r from-yellow-500 to-orange-600 rounded-full p-2 shadow-lg">
                                    <div class="w-4 h-4 rounded bg-white"></div>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Current Status</h4>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="text-sm font-medium text-gray-700">Status:</span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                    {{ $attendance->status === 'present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <div class="w-2 h-2 rounded-full mr-2 {{ $attendance->status === 'present' ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                    {{ ucfirst($attendance->status) }}
                                </span>
                                <span class="text-sm text-gray-500">on {{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</span>
                            </div>
                        </div>

                        <!-- New Status Selection -->
                        <div class="space-y-4">
                            <label class="block text-sm font-semibold text-gray-700">New Attendance Status</label>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="status" value="present" 
                                           {{ old('status', $attendance->status) === 'present' ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="bg-white border-2 border-gray-200 rounded-xl p-4 text-center transition-all duration-200 peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-green-300 hover:bg-green-25">
                                        <div class="flex items-center justify-center space-x-2">
                                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                            <span class="font-semibold text-gray-900">Present</span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1">Mark as present</p>
                                    </div>
                                </label>
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="status" value="absent" 
                                           {{ old('status', $attendance->status) === 'absent' ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="bg-white border-2 border-gray-200 rounded-xl p-4 text-center transition-all duration-200 peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300 hover:bg-red-25">
                                        <div class="flex items-center justify-center space-x-2">
                                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                            <span class="font-semibold text-gray-900">Absent</span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1">Mark as absent</p>
                                    </div>
                                </label>
                            </div>
                            @error('status')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mandatory Reason Field -->
                        <div class="space-y-4">
                            <label for="edit_reason" class="block text-sm font-semibold text-gray-700">
                                Reason for Edit <span class="text-red-500">*</span>
                            </label>
                            <div class="bg-gradient-to-br from-red-50 to-pink-50 rounded-xl p-4 border border-red-200 mb-4">
                                <div class="flex items-start space-x-3">
                                    <div class="bg-gradient-to-r from-red-500 to-pink-600 rounded-full p-1 shadow-lg mt-0.5">
                                        <div class="w-3 h-3 rounded bg-white"></div>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-semibold text-red-800">Security Notice</h5>
                                        <p class="text-xs text-red-700 mt-1">
                                            A reason is required for all attendance edits to prevent unauthorized changes and maintain audit trails.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <textarea 
                                id="edit_reason" 
                                name="edit_reason" 
                                rows="4" 
                                class="mt-1 block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-3 px-4" 
                                placeholder="Please provide a detailed reason for this attendance change (e.g., student was present but marked absent by mistake, medical certificate provided, etc.)"
                                required>{{ old('edit_reason') }}</textarea>
                            @error('edit_reason')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                            <a href="{{ route('attendance.index', ['date' => $attendance->date]) }}" 
                               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                                <div class="w-3 h-3 rounded bg-gray-400 mr-2"></div>
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                Update Attendance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>