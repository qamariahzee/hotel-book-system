<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;

class AdminBookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('user')->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Booking status updated successfully.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        // Delete related details first to avoid constraint violation (since cascade is not enforced in migrations)
        $booking->bookingDetails()->delete();
        $booking->delete();

        return redirect()->back()->with('success', 'Booking deleted successfully.');
    }

    public function exportPdf(Request $request)
    {
        $query = Booking::with(['user', 'bookingDetails.room'])->orderBy('checkin_date', 'asc');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('checkin_date', [$request->start_date, $request->end_date]);
            $period = \Carbon\Carbon::parse($request->start_date)->translatedFormat('d F Y') . ' - ' . \Carbon\Carbon::parse($request->end_date)->translatedFormat('d F Y');
        } else {
            $period = 'Semua Waktu';
        }

        $bookings = $query->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.bookings.pdf', compact('bookings', 'period'));
        
        // Setup paper size and orientation
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Laporan_Pemesanan_Hotel_' . now()->format('Ymd') . '.pdf');
    }
}
