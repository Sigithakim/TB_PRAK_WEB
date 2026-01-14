<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Banner -->
            <div class="relative overflow-hidden rounded-xl shadow-2xl mb-8 bg-gradient-to-r from-indigo-900 to-purple-900 border border-indigo-800">
                <div class="absolute inset-0 bg-black opacity-20"></div>
                <div class="relative p-8 text-white">
                    <h1 class="text-4xl font-extrabold mb-3 drop-shadow-lg">👋 Welcome back, {{ auth()->user()->name }}!</h1>
                    <p class="text-lg text-indigo-100 drop-shadow">Manage your events and participants from here</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Available Events -->
                <div class="bg-slate-800 border border-slate-700 rounded-xl shadow-xl p-6 hover:border-indigo-600 transition transform hover:scale-105 duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm font-medium mb-1">Available Events</p>
                            <p class="text-5xl font-extrabold text-white">{{ \App\Models\Event::where('status', 'published')->count() }}</p>
                        </div>
                        <div class="bg-indigo-600 rounded-xl p-4">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 h-2 bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-600 rounded-full" style="width: 75%"></div>
                    </div>
                </div>

                <!-- My Registrations -->
                <div class="bg-slate-800 border border-slate-700 rounded-xl shadow-xl p-6 hover:border-green-600 transition transform hover:scale-105 duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm font-medium mb-1">My Registrations</p>
                            <p class="text-5xl font-extrabold text-white">{{ auth()->user()->registrations()->count() }}</p>
                        </div>
                        <div class="bg-green-600 rounded-xl p-4">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 h-2 bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-green-600 rounded-full" style="width: 50%"></div>
                    </div>
                </div>

                <!-- My Tickets -->
                <div class="bg-slate-800 border border-slate-700 rounded-xl shadow-xl p-6 hover:border-purple-600 transition transform hover:scale-105 duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm font-medium mb-1">My Tickets</p>
                            <p class="text-5xl font-extrabold text-white">{{ \App\Models\Ticket::whereHas('registration', function($q) { $q->where('user_id', auth()->id()); })->count() }}</p>
                        </div>
                        <div class="bg-purple-600 rounded-xl p-4">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 h-2 bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-purple-600 rounded-full" style="width: 67%"></div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-slate-800 border border-slate-700 rounded-xl shadow-xl p-8 mb-8">
                <h3 class="text-2xl font-bold mb-6 text-white">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="{{ route('events.index') }}" class="group flex items-center p-6 bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-lg transform hover:scale-105 transition duration-200">
                        <div class="bg-white/20 rounded-xl p-4 mr-5">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <div class="text-white">
                            <p class="text-xl font-bold">Browse Events</p>
                            <p class="text-indigo-200 mt-1">Discover exciting events</p>
                        </div>
                    </a>

                    <a href="{{ route('tickets.index') }}" class="group flex items-center p-6 bg-purple-600 rounded-xl hover:bg-purple-700 shadow-lg transform hover:scale-105 transition duration-200">
                        <div class="bg-white/20 rounded-xl p-4 mr-5">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                            </svg>
                        </div>
                        <div class="text-white">
                            <p class="text-xl font-bold">My Tickets</p>
                            <p class="text-purple-200 mt-1">View your event tickets</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Upcoming Events -->
            @php
                $upcomingEvents = \App\Models\Event::where('status', 'published')
                    ->where('start_date', '>', now())
                    ->orderBy('start_date', 'asc')
                    ->take(3)
                    ->get();
            @endphp

            @if($upcomingEvents->count() > 0)
                <div class="bg-slate-800 border border-slate-700 rounded-xl shadow-xl p-8">
                    <h3 class="text-2xl font-bold mb-6 text-white">Upcoming Events</h3>
                    <div class="space-y-4">
                        @foreach($upcomingEvents as $event)
                            <div class="group bg-slate-700 hover:bg-slate-600 border border-slate-600 rounded-xl p-6 transition duration-200 transform hover:scale-[1.02]">
                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                    <div class="flex-1">
                                        <h4 class="text-xl font-bold text-white mb-2 group-hover:text-indigo-400 transition">{{ $event->title }}</h4>
                                        <p class="text-slate-300 mb-3 line-clamp-2">{{ Str::limit($event->description, 120) }}</p>
                                        <div class="flex flex-wrap gap-3">
                                            <div class="flex items-center bg-slate-600 px-3 py-1.5 rounded-lg border border-slate-500">
                                                <svg class="w-4 h-4 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                <span class="text-slate-200 text-sm font-medium">{{ $event->start_date->format('M d, Y') }}</span>
                                            </div>
                                            <div class="flex items-center bg-slate-600 px-3 py-1.5 rounded-lg border border-slate-500">
                                                <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                                <span class="text-slate-200 text-sm font-medium">{{ $event->location }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="{{ route('events.show', $event) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transform hover:scale-105 transition duration-200 shadow-lg whitespace-nowrap">
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 text-center">
                        <a href="{{ route('events.index') }}" class="inline-flex items-center text-indigo-400 hover:text-indigo-300 font-semibold text-lg group transition">
                            View All Events
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
