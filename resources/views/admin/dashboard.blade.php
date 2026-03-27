@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 py-4 text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2">Total Bookings</h5>
                <h2 class="fw-bold mb-0 text-primary">{{ $totalBookings }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 py-4 text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2">Total Rooms</h5>
                <h2 class="fw-bold mb-0 text-success">{{ $totalRooms }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 py-4 text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2">Pending Bookings</h5>
                <h2 class="fw-bold mb-0 text-warning">{{ $pendingBookings }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0">Booking & Revenue Trends (Last 7 Days)</h5>
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0">Bookings by Status</h5>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="width: 100%; max-width: 250px;">
                    <canvas id="statusChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings Table -->
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="fw-bold mb-0">Recent Bookings</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Code</th>
                        <th class="py-3">Guest</th>
                        <th class="py-3">Check In</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-end px-4">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                        <tr>
                            <td class="px-4 py-3 fw-semibold">{{ $booking->booking_code }}</td>
                            <td class="py-3">{{ $booking->user->name }}</td>
                            <td class="py-3">{{ $booking->checkin_date->format('M d, Y') }}</td>
                            <td class="py-3 text-center">
                                @if($booking->status === 'confirmed')
                                    <span class="badge bg-success text-white rounded-pill px-3 py-2">Confirmed</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="badge bg-danger text-white rounded-pill px-3 py-2">Cancelled</span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Pending</span>
                                @endif
                            </td>
                            <td class="py-3 text-end px-4 fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No recent bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@stack('scripts')
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Trend Chart (Line & Bar)
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dates) !!},
                datasets: [
                    {
                        label: 'Pendapatan (Rp)',
                        data: {!! json_encode($revenues) !!},
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        type: 'bar',
                        label: 'Bookings Count',
                        data: {!! json_encode($bookingCounts) !!},
                        backgroundColor: '#3b82f6',
                        borderRadius: 4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: { display: true, text: 'Revenue' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: { display: true, text: 'Bookings' },
                        grid: { display: false }
                    }
                }
            }
        });

        // Status Chart (Doughnut)
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Confirmed', 'Pending', 'Cancelled'],
                datasets: [{
                    data: {!! json_encode($statusCounts) !!},
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>
@endpush
