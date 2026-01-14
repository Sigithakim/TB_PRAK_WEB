<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ticket Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold mb-2">{{ $ticket->registration->event->title }}</h3>
                        <p class="text-gray-600">Ticket #{{ $ticket->ticket_number }}</p>
                    </div>
                    
                    <div class="border-t border-b py-4 mb-6 space-y-2">
                        <p><strong>Name:</strong> {{ $ticket->registration->user->name }}</p>
                        <p><strong>Email:</strong> {{ $ticket->registration->user->email }}</p>
                        <p><strong>Event Location:</strong> {{ $ticket->registration->event->location }}</p>
                        <p><strong>Event Date:</strong> {{ $ticket->registration->event->start_date->format('F d, Y') }}</p>
                        <p><strong>Event Time:</strong> {{ $ticket->registration->event->start_date->format('H:i') }} - {{ $ticket->registration->event->end_date->format('H:i') }}</p>
                    </div>
                    
                    <div class="text-center mb-6">
                        <p class="text-sm text-gray-600 mb-4">Show this QR code at the event entrance</p>
                        @if($ticket->qr_code_path)
                            <img src="{{ asset('storage/' . $ticket->qr_code_path) }}" 
                                 alt="QR Code" 
                                 class="mx-auto border-4 border-gray-300 rounded-lg"
                                 style="width: 300px; height: 300px;">
                        @else
                            <p class="text-red-500">QR Code not available</p>
                        @endif
                    </div>
                    
                    <div class="text-center">
                        @if($ticket->validated_at)
                            <p class="bg-green-100 text-green-800 px-4 py-2 rounded">
                                ✓ Validated on {{ $ticket->validated_at->format('M d, Y H:i') }}
                            </p>
                        @else
                            <p class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded">
                                Not Yet Validated
                            </p>
                        @endif
                    </div>
                    
                    <div class="mt-6 text-center">
                        <a href="{{ route('tickets.index') }}" class="text-blue-500 underline">
                            ← Back to My Tickets
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
