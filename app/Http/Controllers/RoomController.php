<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Models\Room;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::latest();

        // If user provided dates, filter out rooms that are booked in that period
        if ($request->filled(['checkin', 'checkout'])) {
            $checkin = Carbon::parse($request->checkin)->toDateString();
            $checkout = Carbon::parse($request->checkout)->toDateString();

            $query->whereDoesntHave('bookingDetails.booking', function($q) use ($checkin, $checkout) {
                $q->where('status', '!=', 'cancelled')
                  ->where('checkin_date', '<', $checkout)
                  ->where('checkout_date', '>', $checkin);
            });
        }

        $rooms = $query->paginate(10)->withQueryString();
        return view('rooms.index', compact('rooms'));
    }

    public function show($id)
    {
        $room = Room::findOrFail($id);
        
        // Get upcoming booked dates for this room
        $bookedDates = \App\Models\Booking::whereHas('bookingDetails', function($q) use($room) {
                $q->where('room_id', $room->id);
            })
            ->where('status', '!=', 'cancelled')
            ->where('checkout_date', '>=', now()->toDateString())
            ->orderBy('checkin_date', 'asc')
            ->get(['checkin_date', 'checkout_date']);

        return view('rooms.show', compact('room', 'bookedDates'));
    }
}
