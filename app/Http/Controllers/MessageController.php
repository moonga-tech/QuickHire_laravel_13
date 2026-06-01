<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Message;
use App\Notifications\NewMessage;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function show(Booking $booking)
    {
        // Only client or technician of this booking can view
        abort_if(
            auth()->id() !== $booking->client_id && auth()->id() !== $booking->technician_id,
            403
        );

        // Mark received messages as read
        $booking->messages()
            ->where('receiver_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $booking->messages()->with('sender')->oldest()->get();

        return view('messages.show', compact('booking', 'messages'));
    }

    public function store(Request $request, Booking $booking)
    {
        abort_if(
            auth()->id() !== $booking->client_id && auth()->id() !== $booking->technician_id,
            403
        );

        $request->validate(['body' => 'required|string|max:1000']);

        $receiver_id = auth()->id() === $booking->client_id
            ? $booking->technician_id
            : $booking->client_id;

        $message = Message::create([
            'booking_id'  => $booking->id,
            'sender_id'   => auth()->id(),
            'receiver_id' => $receiver_id,
            'body'        => $request->body,
        ]);

        // Notify receiver
        $message->receiver->notify(new NewMessage($message->load('sender', 'booking')));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);
        }

        return back();
    }

    public function getMessages(Booking $booking)
    {
        abort_if(
            auth()->id() !== $booking->client_id && auth()->id() !== $booking->technician_id,
            403
        );

        // Mark received messages as read
        $booking->messages()
            ->where('receiver_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $booking->messages()
            ->with('sender')
            ->latest()
            ->get()
            ->reverse()
            ->values();

        return response()->json($messages);
    }
}
