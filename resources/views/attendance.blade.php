<x-app-layout>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-2xl font-bold mb-4">Today's Attendance</h2>
                
                <div class="mb-4 flex justify-between items-center">
                    <div>
                        <span class="text-gray-700">Date: {{ isset($date) ? $date : date('Y-m-d') }}</span>
                    </div>
                    <div class="flex space-x-2">
                        <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                            Present: <span id="present-count">0</span>
                        </div>
                        <div class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                            Absent: <span id="absent-count">0</span>
                        </div>
                        <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                            Total: <span id="total-count">0</span>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex">
                        <div class="mr-2">
                            <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
                            <select id="department" name="department" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mr-2">
                            <label for="year" class="block text-sm font-medium text-gray-700">Year</label>
                            <select id="year" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="">All Years</option>
                                <option value="1">First Year</option>
                                <option value="2">Second Year</option>
                                <option value="3">Third Year</option>
                            </select>
                        </div>
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                            <input type="text" name="search" id="search" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" placeholder="Search by name or ID" value="{{ request('search') }}">
                        </div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="attendance-table-body">
                            <!-- Table rows will be populated dynamically -->
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Loading attendance data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Fetch attendance data
        fetchAttendanceData();
        
        // Add event listeners for filters
        document.getElementById('department').addEventListener('change', fetchAttendanceData);
        document.getElementById('year').addEventListener('change', fetchAttendanceData);
        document.getElementById('search').addEventListener('input', fetchAttendanceData);
        
        function fetchAttendanceData() {
            const department = document.getElementById('department').value;
            const year = document.getElementById('year').value;
            const search = document.getElementById('search').value;
            
            // Show loading state
            document.getElementById('attendance-table-body').innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-indigo-500 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Loading attendance data...
                    </td>
                </tr>
            `;
            
            // Make AJAX call to the server
            fetch(`/attendance?department=${encodeURIComponent(department)}&year=${encodeURIComponent(year)}&search=${encodeURIComponent(search)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(response => {
                // Update table with real data
                updateTable(response.data);
                
                // Update counters
                document.getElementById('present-count').textContent = response.meta.present;
                document.getElementById('absent-count').textContent = response.meta.absent;
                document.getElementById('total-count').textContent = response.meta.total;
            })
            .catch(error => {
                console.error('Error fetching attendance data:', error);
                document.getElementById('attendance-table-body').innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-red-500">
                            Error loading attendance data. Please try again.
                        </td>
                    </tr>
                `;
            });
        }
        
        function updateTable(data) {
            const tableBody = document.getElementById('attendance-table-body');
            
            if (data.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">No attendance records found matching your criteria.</td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            
            data.forEach(item => {
                const statusClass = item.status === 'present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                const time = item.status === 'present' ? item.time : '-';
                
                html += `
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${item.roll_number}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.student_name || item.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.department}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.year}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass}">
                                ${item.status}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${time}</td>
                    </tr>
                `;
            });
            
            tableBody.innerHTML = html;
        }
    });
</script>
@endpush
</x-app-layout>