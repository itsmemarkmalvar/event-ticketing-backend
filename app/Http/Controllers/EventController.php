<?php

namespace App\Http\Controllers;

use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventController extends Controller
{
    /**
     * Display a listing of all events.
     */
    public function index(): AnonymousResourceCollection
    {
        $events = Event::withCount('bookings')
            ->orderBy('date', 'asc')
            ->get();

        return EventResource::collection($events);
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date|after_or_equal:today',
            'total_capacity' => 'required|integer|min:1',
        ]);

        $event = Event::create([
            'title' => $validated['title'],
            'date' => $validated['date'],
            'total_capacity' => $validated['total_capacity'],
            'available_tickets' => $validated['total_capacity'],
        ]);

        return (new EventResource($event))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event): EventResource
    {
        $event->loadCount('bookings');

        return new EventResource($event);
    }

    /**
     * Update the specified event.
     */
    public function update(Request $request, Event $event): EventResource
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'date' => 'sometimes|required|date',
            'total_capacity' => 'sometimes|required|integer|min:1',
        ]);

        // If total_capacity is being updated, adjust available_tickets accordingly
        if (isset($validated['total_capacity'])) {
            $bookedTickets = $event->total_capacity - $event->available_tickets;
            $validated['available_tickets'] = $validated['total_capacity'] - $bookedTickets;

            if ($validated['available_tickets'] < 0) {
                return response()->json([
                    'message' => 'New capacity cannot be less than the number of already booked tickets.',
                ], 422);
            }
        }

        $event->update($validated);

        return new EventResource($event);
    }

    /**
     * Remove the specified event.
     */
    public function destroy(Event $event): JsonResponse
    {
        $event->delete();

        return response()->json([
            'message' => 'Event deleted successfully.',
        ]);
    }
}
