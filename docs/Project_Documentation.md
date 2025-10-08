# Student Attendance Management System — Full Project Documentation

## Table of Contents
- [Overview](#overview)
- [List of Abbreviations](#list-of-abbreviations)
- [Abstract](#abstract)
- [Introduction](#introduction)
- [Literature Review](#literature-review)
- [System Analysis](#system-analysis)
  - [Problem Definition](#problem-definition)
  - [Proposed Solution and Comparison](#proposed-solution-and-comparison)
  - [Hardware and Software Requirements](#hardware-and-software-requirements)
  - [Past Issues and Improvements](#past-issues-and-improvements)
- [System Design](#system-design)
  - [Architecture Overview](#architecture-overview)
  - [Components and Workflow](#components-and-workflow)
  - [Data Model](#data-model)
- [Algorithms and Modules](#algorithms-and-modules)
- [Dataset and Materials](#dataset-and-materials)
- [Implementation](#implementation)
  - [Backend (Laravel)](#backend-laravel)
  - [Frontend (Blade + Tailwind)](#frontend-blade--tailwind)
  - [Mobile (Flutter)](#mobile-flutter)
- [Testing](#testing)
- [Results and Discussion](#results-and-discussion)
- [Conclusion](#conclusion)
- [Future Enhancements](#future-enhancements)
- [References](#references)
- [Appendix](#appendix)

---

## Overview
- Purpose: Digitize college attendance recording and analytics across departments and years, with web and mobile clients.
- Scope: Daily attendance creation, updates, semester-aware analytics, exports (CSV/PDF), REST APIs for Flutter app.
- Tech stack: Laravel (PHP 8+), MySQL/MariaDB, Tailwind CSS, Vite, Node.js, Flutter.
- Repo layout: Backend Laravel app under `app/`, frontend views in `resources/views`, API in `routes/api.php`, report generator in `scripts/`.

## List of Abbreviations
- `API` — Application Programming Interface
- `REST` — Representational State Transfer
- `MVC` — Model–View–Controller
- `ORM` — Object–Relational Mapping
- `RBAC` — Role-Based Access Control
- `CRUD` — Create, Read, Update, Delete
- `CSV` — Comma-Separated Values
- `JSON` — JavaScript Object Notation
- `KPI` — Key Performance Indicator
- `CI` — Continuous Integration
- `CSRF` — Cross-Site Request Forgery

## Abstract
- Aim: Develop an attendance management system with robust RBAC, semester-aware analytics, and export capabilities, accessible via web and mobile.
- Methodology: Laravel MVC, Eloquent ORM, REST endpoints, Tailwind UI; Flutter mobile client consuming `/api/*`.
- Results: Faster recording, detailed analytics per department/year/student, consistent data exports, and auditability with logs.
- Conclusion: Improves operational efficiency and governance through traceable logs and actionable analytics.

## Introduction
- Motivation: Manual attendance (paper/Excel) is error-prone and delays interventions.
- Background: Existing solutions vary from web apps to hardware (RFID/QR/biometric); analytics and auditability often lacking.
- Objectives: Streamline attendance creation/editing, provide analytics, support mobile dashboards, and allow exports.

## Literature Review
- Prior approaches: Paper-based, spreadsheets, hardware capture; each has trade-offs.
- Technologies: Laravel for backend (MVC/ORM), Tailwind for UI, Flutter for cross-platform mobile.
- Gaps: Lack of auditability, missing semester context, limited export/reporting.

## System Analysis

### Problem Definition
- Institutions require reliable, centralized systems for daily attendance and analytics, with traceable edits and exports.

### Proposed Solution and Comparison
- Solution: Laravel web app with RBAC, semester-aware scopes, reporting, exports; REST APIs for a Flutter mobile app.
- Comparison: Versus paper/Excel — improved analytics and audit logs; versus hardware — lower cost and maintainable, with strong reporting.

### Hardware and Software Requirements
- Hardware: Standard PC/server; optional smartphones for mobile.
- Software: `PHP 8+`, Composer, Laravel, MySQL/MariaDB, `Node.js`, Vite, Tailwind CSS; Flutter SDK for mobile.

### Past Issues and Improvements
- Past issues: fragmented data, weak auditing, no semester context, poor analytics.
- Improvements: detailed logs, semester-aware scopes, exports, REST endpoints for dashboards.

## System Design

### Architecture Overview
- Web: Laravel MVC with controllers (`app/Http/Controllers`), models (`app/Models`), Blade views (`resources/views`), routes (`routes`).
- Mobile: Flutter app consuming `/api` endpoints: auth, dashboard stats, attendance.
- Security: RBAC via `spatie/laravel-permission`, CSRF protection, auth guards.

### Components and Workflow
- Authentication: Laravel Breeze (web) and Sanctum (API) or similar.
- Attendance creation: Filter students by department/year; select status; submit and log changes.
- Reports: Analytics by department/year/student; export (CSV/PDF) from controllers.
- Settings: Configure semester dates, thresholds.

### Data Model
- Entities: `Attendance`, `Student`, `Department`, `AcademicPeriod`, `Setting`, `User`, `AttendanceLog`.
- Relationships: `Student` belongs to `Department`; `Student` has many `Attendance`; `Attendance` references `AcademicPeriod`.
- Scopes: Semester-aware filtering; date range queries; percentage calculations.

## Algorithms and Modules
- Attendance Logging: Append logs on create/update with old/new status, recorder, reason.
- Semester Scopes: Resolve `AcademicPeriod::current()` or fallback to `Setting`-based semester and year.
- Analytics: SQL aggregation for present/absent counts and percentage metrics.
- Mobile Dashboard: Compute today/weekly stats with department splits and recent non-weekend days.

## Dataset and Materials
- Database: `attendance_system (2).sql` — schema and sample data.
- Demo import: `demo_student_data.csv` / `.xlsx` for bulk imports.
- Environment: `.env.example`, Composer/NPM packages, Tailwind assets.
- Mobile: `attendance_app/` Flutter project configured for REST consumption.

## Implementation

### Backend (Laravel)
- Routes: Public homepage, attendance management, reports, settings; `/api` endpoints for mobile.
- Controllers: Attendance, Student, Report, Dashboard.
- Models: Eloquent models with scopes and lifecycle hooks.
- RBAC: Roles and permissions restrict create/edit/export/report routes.

#### Example: `routes/api.php`
```php
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/attendance', [AttendanceController::class, 'index']);
    Route::post('/attendance', [AttendanceController::class, 'store']);
});
```

#### Example: `app/Models/Attendance.php` (excerpt)
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Setting;

class Attendance extends Model
{
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->semester = Setting::getCurrentSemester();
            $model->year = Setting::getCurrentYear();
        });
    }

    public function scopeCurrentSemester($query)
    {
        return $query->where('semester', Setting::getCurrentSemester())
                     ->where('year', Setting::getCurrentYear());
    }
}
```

#### Example: `app/Http/Controllers/ReportController.php` (excerpt)
```php
<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function departmentSummary()
    {
        $rows = DB::table('attendances')
            ->selectRaw('department_id, SUM(status = "present") as present, COUNT(*) as total')
            ->groupBy('department_id')
            ->get();

        return view('reports.department', ['rows' => $rows]);
    }
}
```

### Frontend (Blade + Tailwind)
- Tailwind styles in `resources/css/app.css`; Vite bundling via `vite.config.js`.
- Blade views under `resources/views/*`.

#### Example: `resources/views/attendance/index.blade.php` (excerpt)
```blade
@extends('layouts.app')
@section('content')
<div class="p-6">
  <h1 class="text-2xl font-semibold">Attendance</h1>
  <form method="POST" action="{{ route('attendance.store') }}">
    @csrf
    <!-- Filters for department/year/student -->
    <button class="btn btn-primary">Save</button>
  </form>
</div>
@endsection
```

### Mobile (Flutter)
- Flutter app under `attendance_app/` uses Dart services to call `/api`.

#### Example: `lib/services/api_service.dart` (excerpt)
```dart
import 'package:http/http.dart' as http;

class ApiService {
  final String baseUrl;
  ApiService(this.baseUrl);

  Future<String> stats(String token) async {
    final res = await http.get(
      Uri.parse('$baseUrl/api/dashboard/stats'),
      headers: { 'Authorization': 'Bearer $token' },
    );
    return res.body;
  }
}
```

## Testing
- Strategy: Unit tests for model scopes and semester transitions; feature tests for auth routes and RBAC; API tests for login flow, stats endpoint shape, attendance CRUD.
- CI: GitHub Actions under `.github/workflows/tests.yml` run test suites.
- Commands:
  - `php artisan test` — run tests
  - `npm run build` — verify frontend builds

## Results and Discussion
- Outcomes: Streamlined recording, analytics by department/year/student, mobile dashboard, exports.
- Strengths: Robust RBAC, auditability, comprehensive reporting.
- Limitations: Token lifecycle improvements and potential hardware integration.
- Example Results Table (conceptual):

```text
Department | Present % | Absent %
---------- | --------- | --------
CSE        | 92        | 8
ECE        | 89        | 11
ME         | 85        | 15
```

## Conclusion
- The system delivers end-to-end attendance workflows, analytics, exports, and mobile access, improving efficiency and governance.

## Future Enhancements
- QR/RFID/biometric capture integration
- Offline sync and push notifications in mobile
- Advanced analytics: anomaly detection, forecasting
- Security hardening: OAuth2/JWT or rotating tokens, MFA

## References
- Laravel: https://laravel.com/docs
- Eloquent ORM: https://laravel.com/docs/eloquent
- Sanctum: https://laravel.com/docs/sanctum
- Tailwind CSS: https://tailwindcss.com/docs
- Flutter: https://docs.flutter.dev/
- Spatie Permission: https://spatie.be/docs/laravel-permission

## Appendix
- Database schema: `attendance_system (2).sql`
- Demo import files: `demo_student_data.csv`, `demo_student_data.xlsx`
- Report generator scripts:
  - `npm run generate:report` → builds IEEE-style DOCX from `scripts/generateReport.js`
  - `npm run generate:template` → builds a reusable template DOCX from `scripts/generateReportTemplate.js`

---

## Setup and Installation

### Prerequisites
- `PHP 8+`, Composer, MySQL/MariaDB
- `Node.js` (LTS), npm
- Flutter SDK (for mobile app)

### Steps
1. Copy `.env.example` to `.env` and set database credentials.
2. Install PHP dependencies: `composer install`
3. Install Node dependencies: `npm install`
4. Generate app key: `php artisan key:generate`
5. Migrate and seed (if available): `php artisan migrate --seed`
6. Start dev servers:
   - Backend: `php artisan serve`
   - Frontend: `npm run dev`

### Environment Configuration
- Example `.env` keys:
```
APP_NAME=AttendanceSystem
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=attendance
DB_USERNAME=root
DB_PASSWORD=secret
```

---

## IEEE Formatting Guidance (for generated DOCX)
- Page size `A4` (8.27 x 11.69)
- Margins: Top `1" (1440)`, Bottom `1" (1440)`, Left `1.5" (2160)`, Right `1" (1440)`
- Font: `Times New Roman`, text color `black`
- Title of chapter: `18pt` bold, title case
- Headings/Sub-headings: `18pt`/`16pt` bold, title case
- Body text: `12pt`, 1.5 line spacing, justified, 6pt spacing before/after paragraph
- References: justified, single spacing, 6pt spacing before next reference

---

## Maintenance Notes
- RBAC permissions: ensure roles and permissions are set consistently; see `config/permission.php`.
- Logs and auditing: consider `AttendanceLog` entries for change history; expose summaries in admin views.
- Exports: CSV/PDF generation should validate data ranges and handle empty sets gracefully.