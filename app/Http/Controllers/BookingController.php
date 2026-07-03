<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Display all bookings for a specific event.
     */
    public function index(Event $event): AnonymousResourceCollection
    {
        $bookings = $event->bookings()
            ->orderBy('created_at', 'desc')
            ->get();

        return BookingResource::collection($bookings);
    }

    /**
     * Store a new booking with concurrency-safe ticket handling.
     *
     * Uses pessimistic locking (lockForUpdate) inside a database transaction
     * to prevent race conditions and overselling of tickets.
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $booking = DB::transaction(function () use ($request) {
            // Lock the event row to prevent concurrent modifications
            $event = Event::lockForUpdate()->findOrFail($request->event_id);

            // Double-check available tickets inside the lock
            if ($event->available_tickets < $request->ticket_quantity) {
                throw new \Exception('Not enough tickets available. Only ' . $event->available_tickets . ' tickets remaining.');
            }

            // Decrement available tickets
            $event->decrement('available_tickets', $request->ticket_quantity);

            // Create the booking
            $booking = Booking::create([
                'event_id' => $request->event_id,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'ticket_quantity' => $request->ticket_quantity,
                'status' => 'pending',
            ]);

            return $booking;
        });

        return (new BookingResource($booking->load('event')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Update the status of a booking.
     *
     * When cancelling: restores tickets back to the event.
     * When un-cancelling: deducts tickets from the event again.
     */
    public function updateStatus(Request $request, Booking $booking): BookingResource
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $booking->status;

        // No change needed
        if ($oldStatus === $newStatus) {
            return new BookingResource($booking->load('event'));
        }

        DB::transaction(function () use ($booking, $oldStatus, $newStatus) {
            $event = Event::lockForUpdate()->findOrFail($booking->event_id);

            // Cancelling a non-cancelled booking → restore tickets
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                $event->increment('available_tickets', $booking->ticket_quantity);
            }

            // Un-cancelling a cancelled booking → deduct tickets again
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                if ($event->available_tickets < $booking->ticket_quantity) {
                    throw new \Exception('Not enough tickets available to restore this booking.');
                }
                $event->decrement('available_tickets', $booking->ticket_quantity);
            }

            $booking->update(['status' => $newStatus]);
        });

        return new BookingResource($booking->load('event'));
    }
}
