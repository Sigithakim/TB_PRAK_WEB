<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of user's tickets.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $tickets = Ticket::whereHas('registration', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with(['registration.event'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);
        
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Display the specified ticket with QR code.
     */
    public function show(Ticket $ticket)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Ensure user can only view their own tickets
        if ($ticket->registration->user_id !== $user->id) {
            abort(403);
        }
        
        return view('tickets.show', compact('ticket'));
    }
}
