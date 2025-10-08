<!-- Sidebar -->
<aside class="max-w-62.5 ease-nav-brand z-990 fixed inset-y-0 my-4 ml-4 block w-full -translate-x-full flex-wrap items-center justify-between overflow-y-auto rounded-2xl border-0 bg-white p-0 antialiased shadow-xl transition-transform duration-200 xl:left-0 xl:translate-x-0 xl:bg-transparent" id="sidenav-main">
    <div class="h-19.5">
        <div class="absolute top-0 right-0 hidden p-4 opacity-50 cursor-pointer xl:hidden" sidenav-close>
            <div class="w-4 h-4 bg-slate-400 rounded"></div>
        </div>
        <a class="flex items-center px-8 py-6 m-0 text-sm whitespace-nowrap text-slate-700" href="{{ route('dashboard') }}" target="_blank">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center mr-3 shadow-sm" style="background: linear-gradient(to right, #60a5fa, #2563eb);">
                <div class="w-4 h-4 bg-white rounded"></div>
            </div>
            <span class="font-bold text-lg transition-all duration-200 ease-nav-brand bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Attendance System</span>
        </a>
    </div>

    <hr class="h-px mt-0 mb-4 bg-transparent bg-gradient-to-r from-transparent via-slate-300 to-transparent" />

    <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
        <ul class="flex flex-col pl-0 mb-0 space-y-1">
            <li class="w-full">
                <a class="py-3 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'rounded-xl bg-gradient-to-r from-blue-400 to-blue-600 font-semibold text-white shadow-md' : 'text-slate-700 hover:bg-slate-50 rounded-xl' }}" href="{{ route('dashboard') }}">
                    <div class="shadow-soft-2xl mr-3 flex h-9 w-9 items-center justify-center rounded-xl bg-center stroke-0 text-center" style="{{ request()->routeIs('dashboard') ? 'background: rgba(255, 255, 255, 0.2);' : 'background: linear-gradient(to right, #60a5fa, #2563eb);' }}">
                        <div class="w-3 h-3 bg-white rounded"></div>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft font-medium">Dashboard</span>
                </a>
            </li>
            <li class="w-full">
                <a class="py-3 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-all duration-200 {{ request()->routeIs('attendance.*') ? 'rounded-xl bg-gradient-to-r from-green-500 to-green-600 font-semibold text-white shadow-md' : 'text-slate-700 hover:bg-slate-50 rounded-xl' }}" href="{{ route('attendance.index') }}">
                    <div class="shadow-soft-2xl mr-3 flex h-9 w-9 items-center justify-center rounded-xl bg-center stroke-0 text-center" style="{{ request()->routeIs('attendance.*') ? 'background: rgba(255, 255, 255, 0.2);' : 'background: linear-gradient(to right, #22c55e, #16a34a);' }}">
                        <div class="w-3 h-3 bg-white rounded"></div>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft font-medium">Attendance</span>
                </a>
            </li>
          @hasanyrole(['admin', 'leader'])
            <li class="w-full">
                <a class="py-3 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-all duration-200 {{ request()->routeIs('students.*') ? 'rounded-xl bg-gradient-to-r from-purple-400 to-purple-600 font-semibold text-white shadow-md' : 'text-slate-700 hover:bg-slate-50 rounded-xl' }}" href="{{ route('students.index') }}">
                    <div class="shadow-soft-2xl mr-3 flex h-9 w-9 items-center justify-center rounded-xl bg-center stroke-0 text-center" style="{{ request()->routeIs('students.*') ? 'background: rgba(255, 255, 255, 0.2);' : 'background: linear-gradient(to right, #c084fc, #9333ea);' }}">
                        <div class="w-3 h-3 bg-white rounded"></div>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft font-medium">Students</span>
                </a>
            </li>
            <li class="w-full">
                <a class="py-3 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-all duration-200 {{ request()->routeIs('departments.*') ? 'rounded-xl bg-gradient-to-r from-blue-400 to-blue-600 font-semibold text-white shadow-md' : 'text-slate-700 hover:bg-slate-50 rounded-xl' }}" href="{{ route('departments.index') }}">
                    <div class="shadow-soft-2xl mr-3 flex h-9 w-9 items-center justify-center rounded-xl bg-center stroke-0 text-center" style="{{ request()->routeIs('departments.*') ? 'background: rgba(255, 255, 255, 0.2);' : 'background: linear-gradient(to right, #3b82f6, #2563eb);' }}">
                        <div class="w-3 h-3 bg-white rounded"></div>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft font-medium">Departments</span>
                </a>
            </li>
            <li class="w-full">
                <a class="py-3 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-all duration-200 {{ request()->routeIs('reports.*') ? 'rounded-xl bg-gradient-to-r from-orange-400 to-orange-600 font-semibold text-white shadow-md' : 'text-slate-700 hover:bg-slate-50 rounded-xl' }}" href="{{ route('reports.index') }}">
                    <div class="shadow-soft-2xl mr-3 flex h-9 w-9 items-center justify-center rounded-xl bg-center stroke-0 text-center" style="{{ request()->routeIs('reports.*') ? 'background: rgba(255, 255, 255, 0.2);' : 'background: linear-gradient(to right, #fb923c, #ea580c);' }}">
                        <div class="w-3 h-3 bg-white rounded"></div>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft font-medium">Reports</span>
                </a>
            </li>
          @endhasanyrole
          @hasanyrole(['admin'])
            <li class="w-full">
                <a class="py-3 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-all duration-200 {{ request()->routeIs('logs.index') ? 'rounded-xl bg-gradient-to-r from-red-400 to-red-600 font-semibold text-white shadow-md' : 'text-slate-700 hover:bg-slate-50 rounded-xl' }}" href="{{ route('logs.index') }}">
                    <div class="shadow-soft-2xl mr-3 flex h-9 w-9 items-center justify-center rounded-xl bg-center stroke-0 text-center" style="{{ request()->routeIs('logs.index') ? 'background: rgba(255, 255, 255, 0.2);' : 'background: linear-gradient(to right, #f87171, #dc2626);' }}">
                        <div class="w-3 h-3 bg-white rounded"></div>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft font-medium">Logs</span>
                </a>
            </li>
          @endhasanyrole
        </ul>
      </div>
      
      <div class="mx-4 mb-4">
        <!-- User Profile Section -->
        <div class="flex items-center p-4 bg-gradient-to-r from-slate-50 to-slate-100 rounded-xl border border-slate-200 shadow-sm">
          <div class="w-11 h-11 rounded-xl flex items-center justify-center mr-3 shadow-sm" style="background: linear-gradient(to right, #60a5fa, #2563eb);">
            <span class="text-white text-sm font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
            <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
            <p class="text-xs text-blue-600 font-medium truncate">{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</p>
          </div>
        </div>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
          @csrf
          <button type="submit" class="w-full flex items-center justify-center px-4 py-3 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 hover:border-red-300 transition-all duration-200 shadow-sm">
            <div class="w-3 h-3 bg-red-600 rounded mr-2"></div>
            Sign Out
          </button>
        </form>
      </div>
    </div>
</aside>