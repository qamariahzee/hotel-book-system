@extends('layouts.public')

@section('title', 'Kamar Kami')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: var(--dark-blue);">Kamar & Suite Kami</h1>
        <p class="text-muted">Temukan ruang sempurna untuk masa menginap Anda</p>
    </div>

    <!-- Filter Form -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="{{ route('rooms.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label text-muted fw-semibold small">Tanggal Check-in</label>
                        <input type="date" name="checkin" class="form-control form-control-lg bg-light" required min="{{ date('Y-m-d') }}" value="{{ request('checkin') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted fw-semibold small">Tanggal Check-out</label>
                        <input type="date" name="checkout" class="form-control form-control-lg bg-light" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ request('checkout') }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Cari Kamar Kosong</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(request()->filled(['checkin', 'checkout']))
        <div class="alert alert-info border-0 rounded-3 mb-4 text-center">
            Pencarian kamar yang tersedia untuk tanggal <strong>{{ \Carbon\Carbon::parse(request('checkin'))->format('d M Y') }}</strong> hingga <strong>{{ \Carbon\Carbon::parse(request('checkout'))->format('d M Y') }}</strong>.
            <a href="{{ route('rooms.index') }}" class="ms-2 fw-semibold text-decoration-none">Reset Pencarian</a>
        </div>
    @endif

    <div class="row g-4">
        @forelse($rooms as $room)
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm overflow-hidden rounded-3">
                <img src="{{ $room->image ? (Str::startsWith($room->image, 'http') ? $room->image : asset('storage/'.$room->image)) : 'https://placehold.co/800x600?text=Hotel+Room' }}" class="card-img-top" alt="{{ $room->name }}" style="height: 250px; object-fit: cover;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h4 class="card-title fw-bold mb-0">{{ $room->name }}</h4>
                        <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">Rp {{ number_format($room->price_per_night, 0, ',', '.') }} / malam</span>
                    </div>
                    
                    <div class="text-muted small mb-3 d-flex align-items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="18" height="18">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        Hingga {{ $room->capacity }} Tamu
                    </div>
                    
                    <p class="card-text text-muted mb-4">{{ Str::limit($room->description, 100) }}</p>
                    
                    <a href="{{ route('rooms.show', ['id' => $room->id, 'checkin' => request('checkin'), 'checkout' => request('checkout')]) }}" class="btn btn-outline-primary w-100 py-2 fw-semibold">Lihat Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="display-1 text-muted mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="80" height="80" class="mx-auto">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 16.318A4.486 4.486 0 0012.016 15a4.486 4.486 0 00-3.198 1.318M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm3.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75z" />
                </svg>
            </div>
            <h4 class="text-muted fw-bold">Waduh, Maaf...</h4>
            <p class="text-muted">Tidak ada kamar yang tersedia untuk tanggal yang Anda pilih. Silakan sesuaikan tanggal atau pilih waktu yang berbeda.</p>
            <a href="{{ route('rooms.index') }}" class="btn btn-primary mt-3 px-4">Kembali Lihat Semua</a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $rooms->links() }}
    </div>
</div>
@endsection
