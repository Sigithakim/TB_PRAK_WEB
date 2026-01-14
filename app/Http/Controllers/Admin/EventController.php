<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of admin's events.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $events = Event::where('admin_id', $user->id)
            ->with('registrations')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_participants' => 'required|integer|min:1',
            'status' => 'required|in:draft,published,cancelled',
            'banner_image' => 'nullable|image|max:2048',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $validated['admin_id'] = $user->id;

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $request->file('banner_image')
                ->store('events/banners', 'public');
        }

        $event = Event::create($validated);

        // Handle additional media uploads
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $path = $file->store('events/media', 'public');
                
                EventMedia::create([
                    'event_id' => $event->id,
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                ]);
            }
        }

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Ensure admin can only view their own events
        if ($event->admin_id !== $user->id) {
            abort(403);
        }
        
        $event->load(['registrations.user', 'media']);
        
        return view('admin.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Ensure admin can only edit their own events
        if ($event->admin_id !== $user->id) {
            abort(403);
        }
        
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified event.
     */
    public function update(Request $request, Event $event)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Ensure admin can only update their own events
        if ($event->admin_id !== $user->id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_participants' => 'required|integer|min:1',
            'status' => 'required|in:draft,published,cancelled',
            'banner_image' => 'nullable|image|max:2048',
        ]);

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            // Delete old image
            if ($event->banner_image) {
                Storage::disk('public')->delete($event->banner_image);
            }
            
            $validated['banner_image'] = $request->file('banner_image')
                ->store('events/banners', 'public');
        }

        $event->update($validated);

        return redirect()->route('admin.events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified event.
     */
    public function destroy(Event $event)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Ensure admin can only delete their own events
        if ($event->admin_id !== $user->id) {
            abort(403);
        }
        
        // Delete associated media files
        if ($event->banner_image) {
            Storage::disk('public')->delete($event->banner_image);
        }
        
        foreach ($event->media as $media) {
            Storage::disk('public')->delete($media->file_path);
        }
        
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
    }
}
