<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Attendance Management System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    
    <!-- FontAwesome - Multiple CDN sources for reliability -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.0/css/all.css" crossorigin="anonymous">
    
    <style>
        /* Critical FontAwesome Fixes - Based on official troubleshooting */
        
        /* Prevent Tailwind and global font-family overrides from breaking icons */
         * {
             /* Reset any global font overrides that might affect FontAwesome */
         }
         
         /* Override Tailwind's font-family inheritance for FontAwesome */
         .font-sans .fa, .font-sans .fas, .font-sans .fa-solid,
         .font-sans [class^="fa-"], .font-sans [class*=" fa-"] {
             font-family: "Font Awesome 6 Free" !important;
         }
        
        /* FontAwesome Core Styles - Must have font-weight 900 */
        .fa, .fas, .fa-solid, .fab, .far, .fal, .fad,
        [class^="fa-"], [class*=" fa-"],
        i[class^="fa-"], i[class*=" fa-"] {
            font-family: "Font Awesome 6 Free", "Font Awesome 6 Pro", "Font Awesome 5 Free", "FontAwesome" !important;
            font-weight: 900 !important;
            font-style: normal !important;
            display: inline-block !important;
            text-rendering: auto !important;
            -webkit-font-smoothing: antialiased !important;
            -moz-osx-font-smoothing: grayscale !important;
            line-height: 1 !important;
            font-variant: normal !important;
            text-transform: none !important;
            speak: never !important;
            text-decoration: none !important;
        }
        
        /* Brand icons need font-weight 400 */
        .fab, i.fab {
            font-weight: 400 !important;
        }
        
        /* Regular icons need font-weight 400 */
        .far, i.far {
            font-weight: 400 !important;
        }
        
        /* Solid icons explicitly need font-weight 900 */
        .fas, .fa-solid, i.fas, i.fa-solid {
            font-weight: 900 !important;
        }
        
        /* Fix for flexbox and grid containers */
        .flex .fa, .flex .fas, .flex .fa-solid, .flex [class^="fa-"], .flex [class*=" fa-"],
        .grid .fa, .grid .fas, .grid .fa-solid, .grid [class^="fa-"], .grid [class*=" fa-"] {
            flex-shrink: 0 !important;
        }
        
        /* Ensure icons display in all contexts */
        .fa:before, .fas:before, .fa-solid:before, [class^="fa-"]:before, [class*=" fa-"]:before {
            font-family: "Font Awesome 6 Free" !important;
            font-weight: inherit !important;
        }
        
        /* Specific Unicode content for critical icons */
        .fa-circle-check:before, .fas.fa-circle-check:before { content: "\f058" !important; }
        .fa-circle-xmark:before, .fas.fa-circle-xmark:before { content: "\f057" !important; }
        .fa-percent:before, .fas.fa-percent:before { content: "\f295" !important; }
        .fa-calendar-check:before, .fas.fa-calendar-check:before { content: "\f274" !important; }
        .fa-plus:before, .fas.fa-plus:before { content: "\f067" !important; }
        .fa-filter:before, .fas.fa-filter:before { content: "\f0b0" !important; }
        .fa-calendar:before, .fas.fa-calendar:before { content: "\f073" !important; }
        .fa-building:before, .fas.fa-building:before { content: "\f1ad" !important; }
        .fa-chevron-down:before, .fas.fa-chevron-down:before { content: "\f078" !important; }
        .fa-search:before, .fas.fa-search:before { content: "\f002" !important; }
        .fa-table:before, .fas.fa-table:before { content: "\f0ce" !important; }
        .fa-bolt:before, .fas.fa-bolt:before { content: "\f0e7" !important; }
        .fa-user-check:before, .fas.fa-user-check:before { content: "\f4fc" !important; }
        .fa-chart-bar:before, .fas.fa-chart-bar:before { content: "\f080" !important; }
        .fa-download:before, .fas.fa-download:before { content: "\f019" !important; }
        .fa-hashtag:before, .fas.fa-hashtag:before { content: "\f292" !important; }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="m-0 font-sans antialiased font-normal text-base leading-default bg-gray-50 text-slate-500">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('layouts.sidebar')
        
        <!-- Main Content Area -->
        <main class="ease-soft-in-out xl:ml-68.5 relative h-full max-h-screen transition-all duration-200">
            <!-- Top Navigation -->
            @include('layouts.topbar')
            
            <!-- Page Content -->
            <div class="w-full px-6 py-6 mx-auto max-w-full">
                <!-- Page Heading -->
                @hasSection('header')
                    <div class="mb-8">
                        <div class="relative flex flex-col min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border border-0">
                            <div class="flex-auto px-8 py-6">
                                @yield('header')
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Main Content -->
                <div class="space-y-8">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
    
    <!-- Modern Chatbot Widget -->
    @php
        $chatbotEnabled = App\Models\Setting::first()->chatbot_enabled ?? false;
    @endphp
    <x-modern-chatbot :enabled="$chatbotEnabled" />
</body>
</html>