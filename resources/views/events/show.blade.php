<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $event->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($event->banner_image)
                        <img src="{{ asset('storage/' . $event->banner_image) }}" 
                             alt="{{ $event->title }}" 
                             class="w-full h-64 object-cover rounded-lg mb-6">
                    @endif
                    
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold mb-4">{{ $event->title }}</h3>
                        <p class="text-gray-700 mb-4">{{ $event->description }}</p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-gray-600"><strong>Location:</strong></p>
                            <p>{{ $event->location }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600"><strong>Date:</strong></p>
                            <p>{{ $event->start_date->format('F d, Y H:i') }} - {{ $event->end_date->format('F d, Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600"><strong>Available Spots:</strong></p>
                            <p>{{ $event->max_participants - $event->registrations->count() }} / {{ $event->max_participants }}</p>
                        </div>
                    </div>
                    
                    @if(!$event->registrations()->where('user_id', auth()->id())->exists())
                        @if($event->registrations->count() < $event->max_participants)
                            <form action="{{ route('events.register', $event) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600">
                                    Register for this Event
                                </button>
                            </form>
                        @else
                            <p class="text-red-500 font-semibold">This event is full.</p>
                        @endif
                    @else
                        <p class="text-blue-500 font-semibold">You are already registered for this event!</p>
                        <a href="{{ route('tickets.index') }}" class="inline-block mt-2 text-blue-600 underline">
                            View My Tickets
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
