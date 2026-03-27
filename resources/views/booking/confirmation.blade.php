@extends('layouts.public')

@section('title', 'Konfirmasi Reservasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="bg-success text-white text-center py-5">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="80" height="80" class="mb-3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h2 class="fw-bold mb-0">Pemesanan Berhasil!</h2>
                    <p class="mb-0 mt-2 text-white-50">Reservasi Anda telah kami terima.</p>
                </div>
                
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-4 border-bottom">
                        <div>
                            <p class="text-muted small mb-1">Kode Pemesanan</p>
                            <h4 class="fw-bold text-primary mb-0">{{ $booking->booking_code }}</h4>
                        </div>
                        <div class="text-end">
                            <p class="text-muted small mb-1">Status</p>
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold text-uppercase">{{ $booking->status }}</span>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-4">Detail Reservasi</h5>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Nama Tamu</p>
                            <p class="fw-semibold">{{ $booking->user->name }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Email</p>
                            <p class="fw-semibold">{{ $booking->user->email }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Check-in</p>
                            <p class="fw-semibold">{{ $booking->checkin_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Check-out</p>
                            <p class="fw-semibold">{{ $booking->checkout_date->format('d M Y') }}</p>
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-borderless align-middle rounded-3 overflow-hidden" style="background-color: var(--light-bg);">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3 px-4">Kamar</th>
                                    <th class="py-3 text-center">Malam</th>
                                    <th class="py-3 text-end px-4">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($booking->bookingDetails as $detail)
                                <tr>
                                    <td class="py-3 px-4 fw-semibold">{{ $detail->room->name }}</td>
                                    <td class="py-3 text-center">{{ $detail->nights }}</td>
                                    <td class="py-3 text-end px-4">Rp {{ number_format($detail->price * $detail->nights, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-top">
                                <tr>
                                    <th colspan="2" class="py-4 px-4 text-end fs-5">Total Harga</th>
                                    <th class="py-4 text-end px-4 text-primary fs-4 fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="text-center mt-5">
                        <a href="{{ route('home') }}" class="btn btn-outline-primary px-4 py-2">Kembali ke Beranda</a>
                        <a href="{{ route('rooms.index') }}" class="btn btn-primary px-4 py-2 ms-2">Pesan Kamar Lain</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
