<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of published events.
     */
    public function index()
    {
        $events = Event::where('status', 'published')
            ->orderBy('start_date', 'asc')
            ->paginate(12);
        
        return view('events.index', compact('events'));
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        // Only show published events to users
        if ($event->status !== 'published') {
            abort(404);
        }
        
        return view('events.show', compact('event'));
    }
}
