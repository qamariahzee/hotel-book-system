@extends('layouts.public')

@section('title', 'Dasbor Pelanggan')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-4 mb-4 mb-md-0">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="40" height="40">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                    <h4 class="fw-bold">{{ auth()->user()->name }}</h4>
                    <p class="text-muted mb-0">{{ auth()->user()->email }}</p>
                    <div class="d-grid gap-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-light w-100 text-danger fw-semibold">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-4" style="color: var(--dark-blue);">Selamat Datang kembali!</h3>
                    <p class="text-muted">Ini adalah dasbor Anda. Anda dapat melihat riwayat pemesanan dan mengelola profil Anda di sini.</p>
                    
                    <h5 class="fw-bold mt-5 mb-3">Pesanan Terakhir Anda</h5>
                    @php
                        $bookings = auth()->user()->bookings()->with('bookingDetails.room')->latest()->take(5)->get();
                    @endphp
                    
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Check-in</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                    <tr>
                                        <td class="fw-semibold text-primary">{{ $booking->booking_code }}</td>
                                        <td>{{ $booking->checkin_date->format('d M Y') }}</td>
                                        <td>
                                            @if($booking->status === 'confirmed')
                                                <span class="badge bg-success">Dikonfirmasi</span>
                                            @elseif($booking->status === 'cancelled')
                                                <span class="badge bg-danger">Dibatalkan</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Tertunda</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-light text-center py-4 text-muted">
                            Belum ada riwayat pemesanan. <a href="{{ route('rooms.index') }}" class="fw-semibold">Pesan kamar sekarang</a>!
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
