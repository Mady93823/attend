<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-slate-50 to-blue-50 rounded-2xl p-8 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-lg">
                        <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0">
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-slate-800 leading-tight">Edit Department</h1>
                        <p class="text-slate-600 mt-2 text-lg">Update department information and settings</p>
                        <div class="flex items-center space-x-4 mt-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <div class="w-3 h-3 rounded bg-blue-600 mr-2"></div>
                                {{ $department->name }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <div class="w-3 h-3 rounded bg-green-600 mr-2"></div>
                                {{ $department->default_years }} Years
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('departments.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-xl flex items-center space-x-3 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <div class="w-4 h-4 rounded bg-white"></div>
                        <span class="font-semibold">Back to Departments</span>
                    </a>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="bg-gradient-to-r from-slate-50 to-blue-50 p-8 border-b border-slate-200">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-8 h-8 flex-shrink-0">
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800 leading-tight">Department Information</h2>
                            <p class="text-slate-600 text-base mt-1">Update the department details below</p>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <!-- Display Validation Errors -->
                    @if ($errors->any())
                        <div class="bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 text-red-800 px-6 py-4 rounded-2xl mb-6 shadow-lg">
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-md flex-shrink-0 mt-1">
                                    <div class="w-4 h-4 rounded bg-white"></div>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-red-900 mb-2">Please correct the following errors:</p>
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li class="text-red-700">{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('departments.update', $department) }}" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- Department Name -->
                        <div class="space-y-3">
                            <label for="name" class="block text-lg font-bold text-slate-800">
                                Department Name
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $department->name) }}" 
                                   required 
                                   class="w-full px-6 py-4 text-lg border-2 border-slate-200 rounded-2xl focus:border-blue-500 focus:ring-4 focus:ring-blue-200 focus:ring-opacity-50 transition-all duration-200 shadow-sm hover:shadow-md"
                                   placeholder="Enter department name">
                            @error('name')
                                <p class="text-red-600 text-sm mt-2 flex items-center">
                                    <div class="w-3 h-3 rounded bg-red-600 mr-2"></div>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Default Years -->
                        <div class="space-y-3">
                            <label for="default_years" class="block text-lg font-bold text-slate-800">
                                Default Years
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <select id="default_years" 
                                    name="default_years" 
                                    required 
                                    class="w-full px-6 py-4 text-lg border-2 border-slate-200 rounded-2xl focus:border-blue-500 focus:ring-4 focus:ring-blue-200 focus:ring-opacity-50 transition-all duration-200 shadow-sm hover:shadow-md">
                                <option value="">Select number of years</option>
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ old('default_years', $department->default_years) == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i == 1 ? 'Year' : 'Years' }}
                                    </option>
                                @endfor
                            </select>
                            @error('default_years')
                                <p class="text-red-600 text-sm mt-2 flex items-center">
                                    <div class="w-3 h-3 rounded bg-red-600 mr-2"></div>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="space-y-3">
                            <label for="description" class="block text-lg font-bold text-slate-800">
                                Description
                                <span class="text-slate-500 text-sm font-normal ml-2">(Optional)</span>
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4" 
                                      class="w-full px-6 py-4 text-lg border-2 border-slate-200 rounded-2xl focus:border-blue-500 focus:ring-4 focus:ring-blue-200 focus:ring-opacity-50 transition-all duration-200 shadow-sm hover:shadow-md resize-none"
                                      placeholder="Enter department description (optional)">{{ old('description', $department->description) }}</textarea>
                            @error('description')
                                <p class="text-red-600 text-sm mt-2 flex items-center">
                                    <div class="w-3 h-3 rounded bg-red-600 mr-2"></div>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Active Status -->
                        <div class="space-y-3">
                            <label class="block text-lg font-bold text-slate-800">
                                Department Status
                            </label>
                            <div class="flex items-center space-x-4">
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="checkbox" 
                                           id="is_active" 
                                           name="is_active" 
                                           value="1"
                                           {{ old('is_active', $department->is_active) ? 'checked' : '' }}
                                           class="w-5 h-5 text-blue-600 border-2 border-slate-300 rounded focus:ring-blue-500 focus:ring-2">
                                    <span class="text-lg text-slate-700">Active Department</span>
                                </label>
                            </div>
                            <p class="text-sm text-slate-600 mt-2">
                                Inactive departments will not appear in student registration forms
                            </p>
                            @error('is_active')
                                <p class="text-red-600 text-sm mt-2 flex items-center">
                                    <div class="w-3 h-3 rounded bg-red-600 mr-2"></div>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-8 border-t border-slate-200">
                            <a href="{{ route('departments.index') }}" class="inline-flex items-center px-8 py-3 text-slate-700 font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-slate-300 focus:ring-opacity-50 bg-gradient-to-r from-slate-100 to-slate-200 hover:from-slate-200 hover:to-slate-300">
                                <div class="w-4 h-4 rounded bg-slate-600 mr-2"></div>
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-8 py-3 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-blue-300 focus:ring-opacity-50 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700">
                                <div class="w-4 h-4 rounded bg-white mr-2"></div>
                                Update Department
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>