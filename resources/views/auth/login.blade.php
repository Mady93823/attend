<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4 sm:space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="block text-xs sm:text-sm font-semibold text-slate-700">
                <i class="fas fa-envelope mr-2 text-slate-500"></i>
                Email Address
            </label>
            <div class="relative">
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       autocomplete="username"
                       class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-lg sm:rounded-xl text-sm sm:text-base text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 hover:bg-white hover:border-slate-300"
                       placeholder="Enter your email address" />
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <i class="fas fa-user text-slate-400 text-sm"></i>
                </div>
            </div>
            @error('email')
                <p class="text-xs sm:text-sm text-red-600 flex items-center mt-2">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="block text-xs sm:text-sm font-semibold text-slate-700">
                <i class="fas fa-lock mr-2 text-slate-500"></i>
                Password
            </label>
            <div class="relative">
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-lg sm:rounded-xl text-sm sm:text-base text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 hover:bg-white hover:border-slate-300"
                       placeholder="Enter your password" />
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-slate-400 text-sm"></i>
                </div>
            </div>
            @error('password')
                <p class="text-xs sm:text-sm text-red-600 flex items-center mt-2">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
            <label for="remember_me" class="flex items-center cursor-pointer group">
                <div class="relative">
                    <input id="remember_me" 
                           type="checkbox" 
                           name="remember" 
                           class="sr-only" />
                    <div class="w-4 h-4 sm:w-5 sm:h-5 bg-slate-200 rounded border-2 border-slate-300 group-hover:border-blue-400 transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-check text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-200"></i>
                    </div>
                </div>
                <span class="ml-2 sm:ml-3 text-xs sm:text-sm text-slate-600 group-hover:text-slate-800 transition-colors duration-200">
                    Remember me
                </span>
            </label>
            
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" 
                   class="text-xs sm:text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors duration-200 hover:underline text-center sm:text-right">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="pt-2">
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg sm:rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 active:scale-95 text-sm sm:text-base">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Sign In to Dashboard
            </button>
        </div>
    </form>

    <!-- Additional Info -->
    <div class="mt-4 sm:mt-6 text-center">
        <p class="text-xs text-slate-500 leading-relaxed px-2 sm:px-0">
            <i class="fas fa-shield-alt mr-1"></i>
            Your login is secured with industry-standard encryption
        </p>
    </div>

    <style>
        /* Custom checkbox styling */
        input[type="checkbox"]:checked + div {
            @apply bg-gradient-to-r from-blue-600 to-indigo-700 border-blue-600;
        }
        input[type="checkbox"]:checked + div i {
            @apply opacity-100;
        }
    </style>
</x-guest-layout>