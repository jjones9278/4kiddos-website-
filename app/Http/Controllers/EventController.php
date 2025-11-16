<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class EventController extends Controller
{
    public function index()
    {
        return view('events.index');
    }

    public function show(Event $event)
    {
        // Check if event is published
        if ($event->status !== 'published') {
            abort_if(!auth()->user() || auth()->user()->id !== $event->organizer_id, 404);
        }
        
        // Load relationships
        $event->load(['category', 'organizer', 'tickets']);

        // Get similar events for sidebar (3 items)
        $sidebarSimilarEvents = Event::where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->where('status', 'published')
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(3)
            ->get();
        
        // Get similar events - same category, different event, upcoming dates, limit to 4
        $similarEvents = Event::where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->where('status', 'published')
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(4)
            ->get();
        
        return view('events.show', compact('event', 'similarEvents', 'sidebarSimilarEvents'));
    }
}