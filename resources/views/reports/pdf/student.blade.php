<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #1e40af;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #6b7280;
            margin: 5px 0 0 0;
            font-size: 14px;
        }
        .student-info {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .student-info h2 {
            color: #1e40af;
            margin: 0 0 15px 0;
            font-size: 20px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
        }
        .info-label {
            font-weight: bold;
            color: #374151;
        }
        .info-value {
            color: #6b7280;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            color: #1e40af;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
            margin-bottom: 15px;
            font-size: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
            color: #374151;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .text-center {
            text-align: center;
        }
        .status-present {
            color: #059669;
            font-weight: bold;
        }
        .status-absent {
            color: #dc2626;
            font-weight: bold;
        }
        .summary-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>{{ $date_range }}</p>
        <p>Generated on {{ date('d M Y, H:i') }}</p>
    </div>

    @if(isset($student))
    <div class="student-info">
        <h2>Student Information</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Name:</span>
                <span class="info-value">{{ $student->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Roll Number:</span>
                <span class="info-value">{{ $student->roll_number }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Department:</span>
                <span class="info-value">{{ $student->department->name ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Year:</span>
                <span class="info-value">{{ $student->year }}</span>
            </div>
        </div>
    </div>
    @endif

    @if(isset($summary))
    <div class="summary-stats">
        <div class="stat-card">
            <div class="stat-number">{{ $summary['total_days'] }}</div>
            <div class="stat-label">Total Days</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $summary['present_days'] }}</div>
            <div class="stat-label">Present Days</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $summary['absent_days'] }}</div>
            <div class="stat-label">Absent Days</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $summary['percentage'] }}%</div>
            <div class="stat-label">Attendance Rate</div>
        </div>
    </div>
    @endif

    @if(isset($attendance_records) && count($attendance_records) > 0)
    <div class="section">
        <h2>Attendance Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th class="text-center">Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendance_records as $record)
                <tr>
                    <td>{{ date('d M Y', strtotime($record->date)) }}</td>
                    <td class="text-center">
                        <span class="{{ $record->status === 'present' ? 'status-present' : 'status-absent' }}">
                            {{ ucfirst($record->status) }}
                        </span>
                    </td>
                    <td>{{ $record->remarks ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="section">
        <p style="text-align: center; color: #6b7280; font-style: italic;">No attendance records available for the selected date range.</p>
    </div>
    @endif

    <div class="footer">
        <p>This report was automatically generated by the Attendance Management System</p>
    </div>
</body>
</html>