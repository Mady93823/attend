<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Laravel') }} - Admin Login</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .bg-gradient-primary {
            background: linear-gradient(310deg, #7928ca 0%, #ff0080 100%);
        }
        .bg-gradient-info {
            background: linear-gradient(310deg, #2152ff 0%, #21d4fd 100%);
        }
        .text-gradient-primary {
            background: linear-gradient(310deg, #7928ca 0%, #ff0080 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .shadow-soft-xl {
            box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
        }
        .shadow-soft-2xl {
            box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
        }
        .min-h-75-screen {
            min-height: 75vh;
        }
        .backdrop-blur-2xl {
            backdrop-filter: blur(40px);
        }
        .backdrop-saturate-200 {
            backdrop-filter: saturate(200%);
        }
    </style>
</head>

<body class="m-0 font-sans antialiased font-normal bg-gray-50 text-start text-base leading-default text-slate-500">
    <div class="container sticky top-0 z-50">
        <div class="flex flex-wrap -mx-3">
            <div class="w-full max-w-full px-3 flex-0">
                <!-- Navbar -->
                <nav class="absolute top-0 left-0 right-0 z-30 flex flex-wrap items-center px-2 sm:px-4 py-2 mx-2 sm:mx-4 lg:mx-6 my-4 shadow-soft-2xl rounded-xl bg-white/80 backdrop-blur-2xl backdrop-saturate-200 lg:flex-nowrap lg:justify-start">
                    <div class="flex items-center justify-between w-full p-0 pl-2 sm:pl-4 lg:pl-6 mx-auto flex-wrap-inherit">
                        <a class="py-2 text-sm sm:text-base mr-2 sm:mr-4 ml-2 sm:ml-4 whitespace-nowrap font-bold text-slate-700 lg:ml-0" href="{{ route('homepage') }}">
                            <i class="fas fa-graduation-cap mr-1 sm:mr-2 text-blue-600"></i>
                            <span class="hidden sm:inline">College Attendance System</span>
                            <span class="sm:hidden">Attendance System</span>
                        </a>
                        <div class="items-center flex-grow overflow-hidden transition-all duration-500 ease-soft lg:flex lg:basis-auto">
                            <ul class="flex flex-col pl-0 mx-auto mb-0 list-none lg:flex-row xl:ml-auto">
                                <li>
                                    <a class="flex items-center px-4 py-2 mr-2 font-normal transition-all duration-250 ease-soft-in-out text-sm text-slate-700 lg:px-2 hover:text-blue-600" href="{{ route('homepage') }}">
                                        <i class="mr-1 fa fa-home opacity-60"></i>
                                        Home
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    
    <main class="mt-0 transition-all duration-200 ease-soft-in-out">
        {{ $slot }}
    </main>
    
    <!-- Footer -->
    <footer class="py-8">
        <div class="container">
            <div class="flex flex-wrap -mx-3">
                <div class="w-full max-w-full px-3 mx-auto text-center">
                    <p class="mb-0 text-slate-400 text-sm">
                        Copyright © {{ date('Y') }} College Attendance Management System. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>