<x-app-layout>
    <x-slot name="header">
        <div class="px-8 py-6 border-b border-slate-200" style="background: linear-gradient(to right, #f8fafc, #f1f5f9);">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 leading-tight">
                        <div class="w-6 h-6 rounded bg-slate-600 mr-3 inline-block"></div>
                        Reports Dashboard
                    </h1>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">Generate and export comprehensive attendance reports</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            <!-- Page Header -->
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-slate-800 mb-3 leading-tight">Attendance Reports</h2>
                <p class="text-slate-600 text-lg leading-relaxed">Access detailed attendance analytics and export data in multiple formats</p>
            </div>
                    
            <!-- Report Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Overall Attendance Report Card -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background: linear-gradient(to bottom right, #3b82f6, #2563eb);">
                                <img src="{{ asset('icons/circle-blue.svg') }}" alt="Blue indicator" class="w-12 h-12 flex-shrink-0">
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-slate-800 leading-tight">Overall Report</h3>
                                <p class="text-sm text-slate-500 leading-relaxed">Comprehensive attendance data</p>
                            </div>
                        </div>
                        <p class="text-slate-600 text-sm mb-6 leading-relaxed">Generate complete attendance reports across all departments and years with advanced filtering options.</p>
                        <a href="{{ route('reports.all') }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #3b82f6, #2563eb);" onmouseover="this.style.background='linear-gradient(to right, #2563eb, #1d4ed8)'" onmouseout="this.style.background='linear-gradient(to right, #3b82f6, #2563eb)'">
                            <div class="w-3 h-3 rounded bg-white mr-2"></div>
                            View Report
                        </a>
                    </div>
                </div>
                
                <!-- Department-wise Report Card -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background: linear-gradient(to bottom right, #a855f7, #9333ea);">
                                <img src="{{ asset('icons/circle-purple.svg') }}" alt="Purple indicator" class="w-12 h-12 flex-shrink-0">
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-slate-800 leading-tight">Department Report</h3>
                                <p class="text-sm text-slate-500 leading-relaxed">Statistics by department</p>
                            </div>
                        </div>
                        <p class="text-slate-600 text-sm mb-6 leading-relaxed">Analyze attendance patterns across departments and compare performance metrics.</p>
                        <div class="space-y-2">
                            <select id="departmentSelect" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm">
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department }}">{{ $department }}</option>
                                @endforeach
                            </select>
                            <button onclick="viewDepartmentReport()" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #a855f7, #9333ea);" onmouseover="this.style.background='linear-gradient(to right, #9333ea, #7c3aed)'" onmouseout="this.style.background='linear-gradient(to right, #a855f7, #9333ea)'">
                                <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                View Report
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Student-specific Report Card -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background: linear-gradient(to bottom right, #22c55e, #16a34a);">
                                <img src="{{ asset('icons/circle-green.svg') }}" alt="Green indicator" class="w-12 h-12 flex-shrink-0">
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-slate-800 leading-tight">Student Report</h3>
                                <p class="text-sm text-slate-500 leading-relaxed">Individual attendance details</p>
                            </div>
                        </div>
                        <p class="text-slate-600 text-sm mb-6 leading-relaxed">Generate detailed reports for individual students with attendance history and trends.</p>
                        <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #22c55e, #16a34a);" onmouseover="this.style.background='linear-gradient(to right, #16a34a, #15803d)'" onmouseout="this.style.background='linear-gradient(to right, #22c55e, #16a34a)'">
                            <div class="w-3 h-3 rounded bg-white mr-2"></div>
                            Select Student
                        </a>
                    </div>
                </div>
            </div>
                    
            <!-- Export Options -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="px-8 py-6 border-b border-slate-200 rounded-t-xl" style="background: linear-gradient(to right, #f8fafc, #f1f5f9);">
                    <h3 class="text-lg font-semibold text-slate-800 leading-tight">
                        <div class="w-5 h-5 rounded bg-slate-600 mr-3 inline-block"></div>
                        Export Options
                    </h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">Download attendance data in various formats for analysis and record-keeping</p>
                </div>
                
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- PDF Export Section -->
                        <div class="space-y-4">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-4" style="background: linear-gradient(to bottom right, #ef4444, #dc2626);">
                                    <img src="{{ asset('icons/circle-red.svg') }}" alt="Red indicator" class="w-12 h-12 flex-shrink-0">
                                </div>
                                <h4 class="text-lg font-semibold text-slate-800 leading-tight">PDF Export</h4>
                            </div>
                            
                            <div class="space-y-3">
                                <form action="{{ route('reports.export') }}" method="GET" class="space-y-3">
                                    <input type="hidden" name="export_type" value="all">
                                    <input type="hidden" name="format" value="pdf">
                                    <input type="hidden" name="start_date" value="{{ now()->subDays(30)->format('Y-m-d') }}">
                                    <input type="hidden" name="end_date" value="{{ now()->format('Y-m-d') }}">
                                    <button type="submit" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #ef4444, #dc2626);" onmouseover="this.style.background='linear-gradient(to right, #dc2626, #b91c1c)'" onmouseout="this.style.background='linear-gradient(to right, #ef4444, #dc2626)'">
                                        <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                        Export All Data (PDF)
                                    </button>
                                </form>
                                
                                <div class="space-y-2">
                                    <select id="exportDeptSelect" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm">
                                        <option value="">Select Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department }}">{{ $department }}</option>
                                        @endforeach
                                    </select>
                                    <button onclick="exportDepartmentPDF()" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #ef4444, #dc2626);" onmouseover="this.style.background='linear-gradient(to right, #dc2626, #b91c1c)'" onmouseout="this.style.background='linear-gradient(to right, #ef4444, #dc2626)'">
                                        <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                        Export Department Data (PDF)
                                    </button>
                                </div>
                                
                                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #ef4444, #dc2626);" onmouseover="this.style.background='linear-gradient(to right, #dc2626, #b91c1c)'" onmouseout="this.style.background='linear-gradient(to right, #ef4444, #dc2626)'">
                                    <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                    Select Student for Export
                                </a>
                            </div>
                        </div>
                        
                        <!-- CSV Export Section -->
                        <div class="space-y-4">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-4" style="background: linear-gradient(to bottom right, #22c55e, #16a34a);">
                                    <img src="{{ asset('icons/circle-green.svg') }}" alt="Green indicator" class="w-12 h-12 flex-shrink-0">
                                </div>
                                <h4 class="text-lg font-semibold text-slate-800 leading-tight">CSV Export</h4>
                            </div>
                            
                            <div class="space-y-3">
                                <form action="{{ route('reports.export') }}" method="GET" class="space-y-3">
                                    <input type="hidden" name="export_type" value="all">
                                    <input type="hidden" name="format" value="csv">
                                    <input type="hidden" name="start_date" value="{{ now()->subDays(30)->format('Y-m-d') }}">
                                    <input type="hidden" name="end_date" value="{{ now()->format('Y-m-d') }}">
                                    <button type="submit" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #22c55e, #16a34a);" onmouseover="this.style.background='linear-gradient(to right, #16a34a, #15803d)'" onmouseout="this.style.background='linear-gradient(to right, #22c55e, #16a34a)'">
                                        <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                        Export All Data (CSV)
                                    </button>
                                </form>
                                
                                <div class="space-y-2">
                                    <select id="exportDeptSelectCSV" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">
                                        <option value="">Select Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department }}">{{ $department }}</option>
                                        @endforeach
                                    </select>
                                    <button onclick="exportDepartmentCSV()" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #22c55e, #16a34a);" onmouseover="this.style.background='linear-gradient(to right, #16a34a, #15803d)'" onmouseout="this.style.background='linear-gradient(to right, #22c55e, #16a34a)'">
                                        <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                        Export Department Data (CSV)
                                    </button>
                                </div>
                                
                                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-all duration-200 shadow-sm" style="background: linear-gradient(to right, #22c55e, #16a34a);" onmouseover="this.style.background='linear-gradient(to right, #16a34a, #15803d)'" onmouseout="this.style.background='linear-gradient(to right, #22c55e, #16a34a)'">
                                    <div class="w-3 h-3 rounded bg-white mr-2"></div>
                                    Select Student for Export
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewDepartmentReport() {
            const department = document.getElementById('departmentSelect').value;
            if (!department) {
                alert('Please select a department first.');
                return;
            }
            window.location.href = `/reports/department/${encodeURIComponent(department)}`;
        }

        function exportDepartmentPDF() {
            const department = document.getElementById('exportDeptSelect').value;
            if (!department) {
                alert('Please select a department first.');
                return;
            }
            
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = '{{ route("reports.export") }}';
            
            const fields = {
                'export_type': 'department',
                'format': 'pdf',
                'department': department,
                'start_date': '{{ now()->subDays(30)->format("Y-m-d") }}',
                'end_date': '{{ now()->format("Y-m-d") }}'
            };
            
            for (const [key, value] of Object.entries(fields)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }

        function exportDepartmentCSV() {
            const department = document.getElementById('exportDeptSelectCSV').value;
            if (!department) {
                alert('Please select a department first.');
                return;
            }
            
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = '{{ route("reports.export") }}';
            
            const fields = {
                'export_type': 'department',
                'format': 'csv',
                'department': department,
                'start_date': '{{ now()->subDays(30)->format("Y-m-d") }}',
                'end_date': '{{ now()->format("Y-m-d") }}'
            };
            
            for (const [key, value] of Object.entries(fields)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    </script>
</x-app-layout>