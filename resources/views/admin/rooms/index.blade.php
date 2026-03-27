@extends('layouts.admin')

@section('title', 'Manage Rooms')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Daftar Kamar</h5>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20" height="20">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Tambah Kamar Baru
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Gambar</th>
                        <th class="py-3">Nama Kamar</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3">Kapasitas</th>
                        <th class="py-3">Harga / Malam</th>
                        <th class="py-3 text-end px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rooms as $room)
                    <tr>
                        <td class="px-4 py-3">
                            @if($room->image)
                                <img src="{{ Str::startsWith($room->image, 'http') ? $room->image : asset('storage/'.$room->image) }}" alt="Room Image" class="rounded object-fit-cover" width="60" height="60">
                            @else
                                <div class="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center text-secondary" style="width: 60px; height: 60px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                </div>
                            @endif
                        </td>
                        <td class="py-3 fw-semibold">{{ $room->name }}</td>
                        <td class="py-3 text-center">
                            @if($room->is_occupied)
                                <span class="badge bg-danger rounded-pill px-3 py-2 w-100">Ditempati</span>
                            @else
                                <span class="badge bg-success rounded-pill px-3 py-2 w-100">Kosong</span>
                            @endif
                        </td>
                        <td class="py-3">{{ $room->capacity }} Tamu</td>
                        <td class="py-3">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</td>
                        <td class="py-3 text-end px-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-5 text-center text-muted">Belum ada kamar. Mulai tambahkan kamar pertama Anda!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($rooms->hasPages())
    <div class="card-footer bg-white border-top py-3">
        {{ $rooms->links() }}
    </div>
    @endif
</div>
@endsection
