@extends('layouts.admin-app')

@section('slot')
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ $event->title }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.events.edit', $event) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    Edit Event
                </a>
                <a href="{{ route('admin.events.participants', $event) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    View Participants
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Event Banner -->
            @if($event->banner_image)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->title }}" class="w-full h-64 object-cover">
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Event Details -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Event Details</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-700 font-semibold">Description</p>
                                    <p class="text-gray-900">{{ $event->description }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-700 font-semibold">Location</p>
                                    <p class="text-gray-900">{{ $event->location }}</p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-700 font-semibold">Start Date</p>
                                        <p class="text-gray-900">{{ $event->start_date->format('F d, Y H:i') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-700 font-semibold">End Date</p>
                                        <p class="text-gray-900">{{ $event->end_date->format('F d, Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Participants List -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Recent Participants</h3>
                            @if($event->registrations->count() > 0)
                                <div class="space-y-2">
                                    @foreach($event->registrations->take(5) as $registration)
                                        <div class="flex items-center justify-between py-2 border-b">
                                            <div>
                                                <p class="font-medium">{{ $registration->user->name }}</p>
                                                <p class="text-sm text-gray-500">{{ $registration->user->email }}</p>
                                            </div>
                                            <span class="px-2 py-1 text-xs rounded {{ $registration->ticket && $registration->ticket->validated_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ $registration->ticket && $registration->ticket->validated_at ? 'Checked In' : 'Pending' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                                @if($event->registrations->count() > 5)
                                    <div class="mt-4">
                                        <a href="{{ route('admin.events.participants', $event) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                            View all {{ $event->registrations->count() }} participants →
                                        </a>
                                    </div>
                                @endif
                            @else
                                <p class="text-gray-500 text-sm">No participants yet.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Stats Card -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Statistics</h3>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm text-gray-700 font-semibold">Status</p>
                                    <span class="px-2 py-1 inline-flex text-xs font-semibold rounded-full 
                                        {{ $event->status === 'published' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $event->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $event->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-700 font-semibold">Participants</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $event->registrations->count() }} / {{ $event->max_participants }}</p>
                                    @php
                                        $percentage = ($event->registrations->count() / $event->max_participants) * 100;
                                    @endphp
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="--progress-width: {{ $percentage }}%; width: var(--progress-width)"></div>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-700 font-semibold">Checked In</p>
                                    <p class="text-xl font-bold text-green-600">
                                        {{ $event->registrations->filter(fn($r) => $r->ticket && $r->ticket->validated_at)->count() }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-700 font-semibold">Available Spots</p>
                                    <p class="text-xl font-bold text-gray-900">{{ $event->max_participants - $event->registrations->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions Card -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Actions</h3>
                            <div class="space-y-2">
                                <a href="{{ route('admin.events.edit', $event) }}" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center px-4 py-2 rounded-md">
                                    Edit Event
                                </a>
                                <a href="{{ route('admin.events.participants', $event) }}" class="block w-full bg-green-600 hover:bg-green-700 text-white text-center px-4 py-2 rounded-md">
                                    Manage Participants
                                </a>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="block w-full bg-red-600 hover:bg-red-700 text-white text-center px-4 py-2 rounded-md">
                                        Delete Event
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
