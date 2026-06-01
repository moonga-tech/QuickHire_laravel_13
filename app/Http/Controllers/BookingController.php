<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TechnicianProfile;
use App\Notifications\BookingReceived;
use App\Notifications\BookingStatusUpdated;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request, TechnicianProfile $technicianProfile)
    {
        $request->validate([
            'description'  => 'required|string|max:1000',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $booking = Booking::create([
            'client_id'     => auth()->id(),
            'technician_id' => $technicianProfile->user_id,
            'description'   => $request->description,
            'scheduled_at'  => $request->scheduled_at,
        ]);

        // Notify technician
        $technicianProfile->user->notify(new BookingReceived($booking->load('client')));

        return back()->with('success', 'Booking request sent successfully!');
    }

    public function index()
    {
        $bookings = auth()->user()->isTechnician()
            ? Booking::where('technician_id', auth()->id())->with('client')->latest()->get()
            : Booking::where('client_id', auth()->id())->with('technician')->latest()->get();

        return view('bookings.index', compact('bookings'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate(['status' => 'required|in:accepted,declined,completed']);

        $booking->update(['status' => $request->status]);

        // Notify client
        $booking->client->notify(new BookingStatusUpdated($booking->load('technician')));

        return back()->with('success', 'Booking updated.');
    }
}
