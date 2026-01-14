<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function show(Event $event)
    {
        // Load relationships
        $event->load(['media', 'speakers', 'facilities', 'rundowns']);

        return view('user.events.show', compact('event'));
    }
}
