@extends('layouts.public')

@section('title', 'Selamat Datang')

@section('content')
<!-- Hero Section -->
<section class="hero text-white position-relative" style="background: url('{{ asset('images/hotel_hero.png') }}') center/cover; padding: 120px 0;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.5);"></div>
    <div class="container position-relative text-center">
        <h1 class="display-3 fw-bold mb-3">Nikmati Kemewahan & Kenyamanan</h1>
        <p class="lead mb-4">Pengalaman menginap sempurna Anda dimulai di sini. Pesan liburan Anda berikutnya bersama kami.</p>
        <a href="{{ route('rooms.index') }}" class="btn btn-primary btn-lg px-5 py-3">Pesan Kamar</a>
    </div>
</section>

<!-- About Section -->
<section class="py-5 bg-white">
    <div class="container my-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="{{ asset('images/hotel_about.png') }}" alt="Tentang Hotel" class="img-fluid rounded shadow-sm">
            </div>
            <div class="col-md-6 px-md-5 mt-4 mt-md-0">
                <h2 class="fw-bold mb-3" style="color: var(--dark-blue);">Tentang Kami</h2>
                <p class="text-muted">Selamat datang di hotel mewah kami yang terletak di jantung kota. Kami menawarkan fasilitas kelas dunia, layanan luar biasa, dan pemandangan menakjubkan untuk menjadikan masa menginap Anda tak terlupakan. Baik Anda berada di sini untuk bisnis atau rekreasi, tim kami berdedikasi untuk memberikan pengalaman terbaik untuk Anda.</p>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section class="py-5" style="background-color: var(--light-bg);">
    <div class="container my-5 text-center">
        <h2 class="fw-bold mb-5" style="color: var(--dark-blue);">Fasilitas Kami</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 py-4">
                    <div class="card-body">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="48" height="48" class="text-primary mb-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.75M5.25 9h3.75m-3.75 3h3.75m-3.75 3h3.75m-3.75 3h3.75M18.75 9h-3.75m3.75 3h-3.75m3.75 3h-3.75m3.75 3h-3.75m-3.75 3h-3.75M18.75 3.75h-13.5c-.621 0-1.125.504-1.125 1.125V21h15.75V4.875c0-.621-.504-1.125-1.125-1.125z" />
                        </svg>
                        <h5 class="fw-semibold">Pusat Kota</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 py-4">
                    <div class="card-body">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="48" height="48" class="text-primary mb-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" />
                        </svg>
                        <h5 class="fw-semibold">Wi-Fi Gratis</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 py-4">
                    <div class="card-body">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="48" height="48" class="text-primary mb-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <h5 class="fw-semibold">Lokasi Strategis</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 py-4">
                    <div class="card-body">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="48" height="48" class="text-primary mb-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                        </svg>
                        <h5 class="fw-semibold">Layanan Bintang 5</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5 bg-white">
    <div class="container my-5 text-center">
        <h2 class="fw-bold mb-4" style="color: var(--dark-blue);">Hubungi Kami</h2>
        <p class="text-muted mb-4">Ada pertanyaan? Kami siap membantu Anda.</p>
        <div class="d-flex justify-content-center gap-4 text-muted">
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.864-1.04l-3.328-.475a1.125 1.125 0 00-1.286.72l-.47 1.25a1.125 1.125 0 01-1.464.674l-6.83-4.098a1.125 1.125 0 01-.674-1.464l1.25-.47a1.125 1.125 0 00.72-1.286l-.475-3.328a1.125 1.125 0 00-1.04-.864H4.5a2.25 2.25 0 00-2.25 2.25z" />
                </svg>
                +62 812 3456 7890
            </div>
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
                info@hotelreservation.com
            </div>
        </div>
    </div>
</section>
@endsection
