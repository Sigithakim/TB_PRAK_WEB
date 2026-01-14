<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParticipantController extends Controller
{
    /**
     * Display a listing of event participants.
     */
    public function index(Event $event)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Ensure admin can only view their own event participants
        if ($event->admin_id !== $user->id) {
            abort(403);
        }
        
        $participants = $event->registrations()->with(['user', 'ticket'])->paginate(20);
        
        return view('admin.events.participants', compact('event', 'participants'));
    }

    /**
     * Validate a ticket via QR code scan.
     */
    public function validateTicket(Request $request, Ticket $ticket)
    {
        $event = $ticket->registration->event;
        
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Ensure admin owns this event
        if ($event->admin_id !== $user->id) {
            abort(403);
        }
        
        // Check if already validated
        if ($ticket->validated_at) {
            return back()->with('error', 'Ticket already validated at ' . $ticket->validated_at->format('Y-m-d H:i:s'));
        }
        
        // Validate ticket
        $ticket->update([
            'validated_at' => now(),
        ]);
        
        return back()->with('success', 'Ticket validated successfully for ' . $ticket->registration->user->name);
    }
}
