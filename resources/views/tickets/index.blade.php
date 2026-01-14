<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Tickets') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($tickets->count() > 0)
                        <div class="space-y-4">
                            @foreach($tickets as $ticket)
                                <div class="border rounded-lg p-4 flex justify-between items-center">
                                    <div>
                                        <h3 class="text-lg font-semibold">{{ $ticket->registration->event->title }}</h3>
                                        <p class="text-sm text-gray-600">Ticket #{{ $ticket->ticket_number }}</p>
                                        <p class="text-sm text-gray-600">
                                            Event Date: {{ $ticket->registration->event->start_date->format('M d, Y H:i') }}
                                        </p>
                                        <p class="text-sm">
                                            <span class="px-2 py-1 rounded {{ $ticket->validated_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ $ticket->validated_at ? 'Validated' : 'Not Validated' }}
                                            </span>
                                        </p>
                                    </div>
                                    <div>
                                        <a href="{{ route('tickets.show', $ticket) }}" 
                                           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                            View Ticket
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-6">
                            {{ $tickets->links() }}
                        </div>
                    @else
                        <p class="text-gray-500">You don't have any tickets yet. 
                            <a href="{{ route('events.index') }}" class="text-blue-500 underline">Browse events</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
