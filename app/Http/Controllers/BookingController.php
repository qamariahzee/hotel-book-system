<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Room;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create()
    {
        return redirect()->route('rooms.index'); // Users should start from a room
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'checkin_date' => 'required|date|after_or_equal:today',
            'checkout_date' => 'required|date|after:checkin_date',
            'special_request' => 'nullable|string'
        ]);

        if (auth()->check() && auth()->user()->role === 'admin') {
            return back()->withErrors(['error' => 'Akses ditolak: Akun administrator tidak dapat membuat pesanan dari halaman publik.'])->withInput();
        }

        $room = Room::findOrFail($validated['room_id']);

        // Calculate nights and price
        $checkin = Carbon::parse($validated['checkin_date']);
        $checkout = Carbon::parse($validated['checkout_date']);
        $nights = $checkin->diffInDays($checkout);
        
        if ($nights < 1) {
            return back()->withErrors(['checkout_date' => 'Tanggal check-out harus minimal 1 hari setelah check-in.'])->withInput();
        }

        // Check if room is already booked for these dates
        $isBooked = DB::table('bookings')
            ->join('booking_details', 'bookings.id', '=', 'booking_details.booking_id')
            ->where('booking_details.room_id', $room->id)
            ->where('bookings.status', '!=', 'cancelled')
            ->where('bookings.checkin_date', '<', $checkout->toDateString())
            ->where('bookings.checkout_date', '>', $checkin->toDateString())
            ->exists();

        if ($isBooked) {
            return back()->withErrors(['error' => 'Maaf, kamar ini sudah dibooking pada tanggal tersebut. Silakan pilih tanggal lain.'])->withInput();
        }

        $totalPrice = $room->price_per_night * $nights;
        $bookingCode = 'BOOK-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        // Let's see if the user exists, if not, or guest checkout, wait: project spec says "user_id" is in bookings table.
        // It's possible to create a user or just link to authenticated user. "user_id" is constrained in DB.
        // The spec implies the user MUST be logged in? Or we create a guest user? "Customer actions: View rooms, Make reservation". It doesn't explicitly say "Must register". But bookings table has `user_id`.
        // Let's create an account or get existing user by email to link to user_id.
        $user = \App\Models\User::firstOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'password' => bcrypt(Str::random(12)), // Random password for guest
                'role' => 'customer'
            ]
        );

        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => $user->id,
                'checkin_date' => $validated['checkin_date'],
                'checkout_date' => $validated['checkout_date'],
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            BookingDetail::create([
                'booking_id' => $booking->id,
                'room_id' => $room->id,
                'price' => $room->price_per_night,
                'nights' => $nights,
            ]);
            
            DB::commit();
            
            return redirect()->route('booking.confirmation')->with('booking_id', $booking->id);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'An error occurred while processing your booking.'])->withInput();
        }
    }

    public function confirmation()
    {
        $bookingId = session('booking_id');
        
        if (!$bookingId) {
            return redirect()->route('home');
        }
        
        $booking = Booking::with(['bookingDetails.room', 'user'])->findOrFail($bookingId);
        
        return view('booking.confirmation', compact('booking'));
    }
}
