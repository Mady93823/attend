<!-- Top Navigation -->
<nav class="relative flex flex-wrap items-center justify-between px-0 py-4 mx-6 transition-all shadow-none duration-250 ease-soft-in rounded-2xl lg:flex-nowrap lg:justify-start" navbar-main navbar-scroll="true">
    <div class="flex items-center justify-between w-full px-6 py-2 mx-auto flex-wrap-inherit">
        <nav>
            <!-- breadcrumb -->
            <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
                <li class="leading-normal text-sm">
                    <a class="opacity-50 text-slate-700" href="{{ route('dashboard') }}">Pages</a>
                </li>
                <li class="text-sm pl-2 capitalize leading-normal text-slate-700 before:float-left before:pr-2 before:text-gray-600 before:content-['/']" aria-current="page">
                    @if(request()->routeIs('dashboard'))
                        Dashboard
                    @elseif(request()->routeIs('attendance.*'))
                        Attendance
                    @elseif(request()->routeIs('students.*'))
                        Students
                    @elseif(request()->routeIs('departments.*'))
                        Departments
                    @elseif(request()->routeIs('reports.*'))
                        Reports
                    @elseif(request()->routeIs('logs.*'))
                        Logs
                    @elseif(request()->routeIs('settings.*'))
                        Settings
                    @else
                        {{ ucfirst(request()->segment(1) ?? 'Dashboard') }}
                    @endif
                </li>
            </ol>
            <h6 class="mb-0 font-bold capitalize text-slate-700 text-lg">
                @if(request()->routeIs('dashboard'))
                    Dashboard
                @elseif(request()->routeIs('attendance.*'))
                    Attendance
                @elseif(request()->routeIs('students.*'))
                    Students
                @elseif(request()->routeIs('departments.*'))
                    Departments
                @elseif(request()->routeIs('reports.*'))
                    Reports
                @elseif(request()->routeIs('logs.*'))
                    Logs
                @elseif(request()->routeIs('settings.*'))
                    Settings
                @else
                    {{ ucfirst(request()->segment(1) ?? 'Dashboard') }}
                @endif
            </h6>
        </nav>

        <div class="flex items-center mt-0 grow sm:mt-0 sm:mr-6 md:mr-0 lg:flex lg:basis-auto">
            <div class="flex items-center md:ml-auto md:pr-6">
                <div class="relative flex flex-wrap items-stretch w-full transition-all rounded-xl ease-soft max-w-xs">
                    <span class="text-sm ease-soft leading-5.6 absolute z-50 -ml-px flex h-full items-center whitespace-nowrap rounded-xl rounded-tr-none rounded-br-none border border-r-0 border-transparent bg-transparent py-3 px-4 text-center font-normal text-slate-500 transition-all">
                        <div class="w-3 h-3 bg-slate-500 rounded"></div>
                    </span>
                    <input type="text" class="pl-12 text-sm focus:shadow-soft-primary-outline ease-soft w-full leading-5.6 relative -ml-px block min-w-0 flex-auto rounded-xl border border-solid border-gray-200 bg-white bg-clip-padding py-3 pr-4 text-gray-700 transition-all placeholder:text-gray-500 focus:border-blue-300 focus:outline-none focus:transition-shadow shadow-sm" placeholder="Search..." />
                </div>
            </div>
            <ul class="flex flex-row justify-end pl-0 mb-0 list-none md-max:w-full items-center space-x-2">
                <!-- Mobile menu toggle -->
                <li class="flex items-center xl:hidden">
                    <a href="javascript:;" class="flex items-center justify-center w-10 h-10 text-slate-500 hover:text-slate-700 transition-all ease-nav-brand rounded-lg hover:bg-slate-100" sidenav-trigger>
                        <div class="w-5 overflow-hidden">
                            <div class="ease-soft mb-1 relative block h-0.5 rounded-sm bg-slate-500 transition-all"></div>
                            <div class="ease-soft mb-1 relative block h-0.5 rounded-sm bg-slate-500 transition-all"></div>
                            <div class="ease-soft relative block h-0.5 rounded-sm bg-slate-500 transition-all"></div>
                        </div>
                    </a>
                </li>
                <!-- Settings -->
                <li class="flex items-center">
                    <a href="javascript:;" class="flex items-center justify-center w-10 h-10 text-slate-500 hover:text-slate-700 transition-all ease-nav-brand rounded-lg hover:bg-slate-100">
                        <div fixed-plugin-button-nav class="cursor-pointer w-4 h-4 bg-slate-500 rounded"></div>
                    </a>
                </li>
                <!-- Notifications -->
                <li class="flex items-center dropdown relative">
                    <a href="javascript:;" class="dropdown-toggle flex items-center justify-center w-10 h-10 text-slate-500 hover:text-slate-700 transition-all ease-nav-brand rounded-lg hover:bg-slate-100" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="w-4 h-4 bg-slate-500 rounded cursor-pointer"></div>
                    </a>
                </li>

                <!-- User Profile Dropdown -->
                <li class="flex items-center dropdown relative ml-4">
                    <a href="javascript:;" class="dropdown-toggle flex items-center px-3 py-2 text-sm text-slate-700 hover:text-slate-900 transition-all ease-nav-brand rounded-xl hover:bg-slate-50" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="w-9 h-9 bg-gradient-to-r from-blue-400 to-blue-600 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                            <span class="text-white text-sm font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                        <div class="hidden sm:block text-left">
                            <div class="text-sm font-semibold text-slate-700">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-slate-500">{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</div>
                        </div>
                        <div class="w-2 h-2 bg-slate-400 rounded ml-2"></div>
                    </a>
                    <ul class="dropdown-menu transform-dropdown-show dropdown-menu-end px-2 py-3 mt-2 -mr-4 bg-white border-0 shadow-soft-3xl rounded-xl min-w-48" aria-labelledby="dropdownMenuButton">
                        <li>
                            <a class="dropdown-item rounded-lg px-4 py-3 hover:bg-slate-50 transition-colors" href="{{ route('profile.edit') }}">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-slate-500 rounded mr-3"></div>
                                    <span class="text-sm font-medium text-slate-700">Profile Settings</span>
                                </div>
                            </a>
                        </li>
                        <li class="border-t border-slate-100 mt-2 pt-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-lg px-4 py-3 hover:bg-red-50 transition-colors w-full text-left">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-red-500 rounded mr-3"></div>
                                        <span class="text-sm font-medium text-red-600">Sign Out</span>
                                    </div>
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>