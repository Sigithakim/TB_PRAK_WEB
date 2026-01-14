<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    /**
     * Store a new event registration.
     */
    public function store(Request $request, Event $event)
    {
        // Check if event is published
        if ($event->status !== 'published') {
            return back()->with('error', 'This event is not available for registration.');
        }

        // Check if event is full
        if ($event->registrations()->count() >= $event->max_participants) {
            return back()->with('error', 'This event is full.');
        }

        // Check if user already registered
        if ($event->registrations()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'You have already registered for this event.');
        }

        try {
            DB::beginTransaction();

            // Create registration
            $registration = Registration::create([
                'event_id' => $event->id,
                'user_id' => Auth::id(),
                'status' => 'confirmed',
            ]);

            // Generate ticket with QR code
            $ticket = $this->ticketService->createTicket($registration);

            DB::commit();

            return redirect()->route('tickets.show', $ticket)
                ->with('success', 'Successfully registered! Your ticket has been generated.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log the actual error for debugging
            Log::error('Registration failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'event_id' => $event->id,
                'user_id' => Auth::id()
            ]);
            
            return back()->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }
}
