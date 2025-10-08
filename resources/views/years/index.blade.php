<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Academic Years Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Success/Error Messages -->
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Add New Year Form -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Academic Year</h3>
                        <form method="POST" action="{{ route('years.store') }}" class="flex items-center space-x-4">
                            @csrf
                            <div>
                                <label for="year" class="block text-sm font-medium text-gray-700">Year Level</label>
                                <select name="year" id="year" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select Year</option>
                                    @foreach($availableYears as $availableYear)
                                        <option value="{{ $availableYear['year'] }}" {{ $availableYear['exists'] ? 'disabled' : '' }}>
                                            Year {{ $availableYear['year'] }} {{ $availableYear['exists'] ? '(Already exists)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('year')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="pt-6">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Add Year
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Current Academic Years -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Current Academic Years</h3>
                        
                        @if($years->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Year Level
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Total Students
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($years as $yearData)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    Year {{ $yearData['year'] }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $yearData['student_count'] }} students
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                    <div class="flex space-x-2">
                                                        <button onclick="viewStatistics({{ $yearData['year'] }})" class="text-indigo-600 hover:text-indigo-900">
                                                            View Stats
                                                        </button>
                                                        @if($yearData['student_count'] == 0)
                                                            <form method="POST" action="{{ route('years.destroy', $yearData['year']) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete Year {{ $yearData['year'] }}?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                                    Delete
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="text-gray-400">Cannot delete (has students)</span>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-gray-500">No academic years found. Add a new year to get started.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Statistics Modal -->
                    <div id="statisticsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
                        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                            <div class="mt-3">
                                <h3 class="text-lg font-medium text-gray-900 mb-4" id="modalTitle">Year Statistics</h3>
                                <div id="statisticsContent">
                                    <!-- Statistics will be loaded here -->
                                </div>
                                <div class="mt-4">
                                    <button onclick="closeStatistics()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function viewStatistics(year) {
            document.getElementById('modalTitle').textContent = `Year ${year} Statistics`;
            document.getElementById('statisticsContent').innerHTML = '<p>Loading...</p>';
            document.getElementById('statisticsModal').classList.remove('hidden');
            
            // Fetch statistics
            fetch(`/years/${year}/statistics`)
                .then(response => response.json())
                .then(data => {
                    let content = `
                        <div class="space-y-2">
                            <p><strong>Total Students:</strong> ${data.total_students}</p>
                            <div>
                                <strong>Students by Department:</strong>
                                <ul class="mt-1 ml-4">
                    `;
                    
                    for (const [dept, count] of Object.entries(data.departments)) {
                        content += `<li>${dept}: ${count} students</li>`;
                    }
                    
                    content += `
                                </ul>
                            </div>
                        </div>
                    `;
                    
                    document.getElementById('statisticsContent').innerHTML = content;
                })
                .catch(error => {
                    document.getElementById('statisticsContent').innerHTML = '<p class="text-red-600">Error loading statistics</p>';
                });
        }
        
        function closeStatistics() {
            document.getElementById('statisticsModal').classList.add('hidden');
        }
        
        // Close modal when clicking outside
        document.getElementById('statisticsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeStatistics();
            }
        });
    </script>
</x-app-layout>