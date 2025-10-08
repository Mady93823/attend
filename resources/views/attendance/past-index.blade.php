<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Past Attendance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold mb-6">Select Date to Edit</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @forelse ($dates as $date)
                            <a href="{{ route('attendance.past.edit', $date) }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                                <div class="flex items-center">
                                    <svg class="h-8 w-8 text-gray-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900">{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</h3>
                                        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($date)->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="col-span-3 p-6 bg-gray-50 border border-gray-200 rounded-lg">
                                <p class="text-center text-gray-500">No attendance records found</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>