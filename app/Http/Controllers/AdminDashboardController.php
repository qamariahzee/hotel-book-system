<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Room;
use App\Models\Booking;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $recentBookings = Booking::with('user')->latest()->take(5)->get();

        // Chart Data: Booking trends & Revenue over last 7 days
        $trendData = Booking::selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total_price) as revenue')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $dates = [];
        $bookingCounts = [];
        $revenues = [];
        
        // Fill missing days with 0
        for ($i = 6; $i >= 0; $i--) {
            $dateSq = now()->subDays($i)->format('Y-m-d');
            $dates[] = now()->subDays($i)->format('M d');
            
            $dayData = $trendData->firstWhere('date', $dateSq);
            $bookingCounts[] = $dayData ? $dayData->count : 0;
            $revenues[] = $dayData ? $dayData->revenue : 0;
        }

        // Chart Data: Status Distribution
        $statusData = Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
            
        $statusCounts = [
            $statusData['confirmed'] ?? 0,
            $statusData['pending'] ?? 0,
            $statusData['cancelled'] ?? 0
        ];

        return view('admin.dashboard', compact(
            'totalRooms', 'totalBookings', 'pendingBookings', 'recentBookings',
            'dates', 'bookingCounts', 'revenues', 'statusCounts'
        ));
    }
}
