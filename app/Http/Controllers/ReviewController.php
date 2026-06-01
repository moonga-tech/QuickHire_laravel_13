<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use App\Notifications\ReviewReceived;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        abort_if($booking->client_id !== auth()->id(), 403);
        abort_if($booking->status !== 'completed', 403);
        abort_if($booking->review()->exists(), 403);

        $review = Review::create([
            'booking_id'    => $booking->id,
            'client_id'     => auth()->id(),
            'technician_id' => $booking->technician_id,
            'rating'        => $request->rating,
            'comment'       => $request->comment,
        ]);

        // Notify technician
        $booking->technician->notify(new ReviewReceived($review->load('client')));

        return back()->with('success', 'Review submitted!');
    }
}
