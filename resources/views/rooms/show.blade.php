@extends('layouts.public')

@section('title', $room->name)

@section('content')
<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-7">
            <!-- Room Image Gallery Area -->
            <div class="rounded-4 overflow-hidden shadow-sm mb-4">
                <img src="{{ $room->image ? (Str::startsWith($room->image, 'http') ? $room->image : asset('storage/'.$room->image)) : 'https://placehold.co/1200x800?text=Hotel+Room' }}" class="img-fluid w-100" alt="{{ $room->name }}" style="max-height: 500px; object-fit: cover;">
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold mb-0" style="color: var(--dark-blue);">{{ $room->name }}</h1>
                <div class="text-end">
                    <h3 class="fw-bold text-primary mb-0">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</h3>
                    <span class="text-muted small">per malam</span>
                </div>
            </div>

            <div class="d-flex gap-4 mb-4 text-muted">
                <div class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24" class="text-primary">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>Hingga {{ $room->capacity }} Tamu</span>
                </div>
                <!-- Generic Facilities list per spec -->
                <div class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24" class="text-primary">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" />
                    </svg>
                    <span>Wi-Fi Gratis</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24" class="text-primary">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                    </svg>
                    <span>Layanan Kamar</span>
                </div>
            </div>

            <h4 class="fw-bold mt-5 mb-3">Deskripsi Kamar</h4>
            <p class="text-muted lh-lg mb-4">{{ $room->description }}</p>

            @if(count($bookedDates) > 0)
                <h5 class="fw-bold mt-5 mb-3 text-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24" class="me-2 d-inline-block" style="vertical-align: text-bottom;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Jadwal Penuh
                </h5>
                <p class="text-muted mb-3">Kamar ini sudah dipesan pada rentang tanggal berikut:</p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach($bookedDates as $date)
                        <span class="badge bg-danger rounded-pill px-3 py-2 fw-normal" style="font-size: 0.9rem;">
                            {{ \Carbon\Carbon::parse($date->checkin_date)->format('d M Y') }}&nbsp; &mdash; &nbsp;{{ \Carbon\Carbon::parse($date->checkout_date)->format('d M Y') }}
                        </span>
                    @endforeach
                </div>
                <div class="alert alert-warning small rounded-3 border-0">
                    <strong>Perhatian:</strong> Silakan pilih tanggal Check-in dan Check-out selain tanggal di atas saat melakukan reservasi. Sistem kami akan secara otomatis menolak pesanan jika terjadi bentrok jadwal.
                </div>
            @else
                <div class="alert alert-success small rounded-3 border-0 mt-5">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20" height="20" class="me-2 d-inline-block" style="vertical-align: text-bottom;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <strong>Tersedia:</strong> Kamar ini saat ini masih tersedia untuk seluruh rencana tanggal Anda. Pesan sekarang sebelum kehabisan!
                </div>
            @endif
        </div>
        
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 sticky-top" style="top: 100px; z-index: 10;">
                <div class="card-body p-4 p-md-5">
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <div class="text-center py-4">
                            <div class="mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="60" height="60" class="text-warning mx-auto">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <h4 class="fw-bold text-dark">Akses Terbatas</h4>
                            <p class="text-muted">Akun Administrator tidak diizinkan untuk membuat pesanan kamar dari halaman publik.</p>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary mt-3 w-100">Kembali ke Dashboard Admin</a>
                        </div>
                    @else
                        <h3 class="fw-bold mb-4" style="color: var(--dark-blue);">Pesan Kamar Ini</h3>
                        
                        @if($errors->any())
                            <div class="alert alert-danger rounded-3">
                                <ul class="mb-0 small">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                            
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold small">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control form-control-lg bg-light" required value="{{ old('name', auth()->user()->name ?? '') }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold small">Alamat Email</label>
                                <input type="email" name="email" class="form-control form-control-lg bg-light" required value="{{ old('email', auth()->user()->email ?? '') }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold small">Nomor Telepon</label>
                                <input type="tel" name="phone" class="form-control form-control-lg bg-light" required value="{{ old('phone') }}">
                            </div>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label text-muted fw-semibold small">Tanggal Check-in</label>
                                    <input type="date" name="checkin_date" class="form-control form-control-lg bg-light" required min="{{ date('Y-m-d') }}" value="{{ old('checkin_date', request('checkin')) }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-muted fw-semibold small">Tanggal Check-out</label>
                                    <input type="date" name="checkout_date" class="form-control form-control-lg bg-light" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('checkout_date', request('checkout')) }}">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted fw-semibold small">Permintaan Khusus</label>
                                <textarea name="special_request" class="form-control form-control-lg bg-light" rows="3">{{ old('special_request') }}</textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold">Konfirmasi Reservasi</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
