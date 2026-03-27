@extends('layouts.admin')

@section('title', 'Kelola Pemesanan')

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Semua Pemesanan</h5>
        <form action="{{ route('admin.bookings.exportPdf') }}" method="GET" class="d-flex flex-nowrap gap-2 align-items-center m-0">
            <input type="date" name="start_date" class="form-control form-control-sm" placeholder="Mulai" style="max-width: 140px;">
            <span class="text-muted small mb-0">s/d</span>
            <input type="date" name="end_date" class="form-control form-control-sm" placeholder="Selesai" style="max-width: 140px;">
            <button type="submit" class="btn btn-sm btn-danger d-flex align-items-center text-nowrap gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-pdf" viewBox="0 0 16 16">
                  <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                  <path d="M4.603 14.087a.81.81 0 0 1-.438-.42c-.195-.388-.13-.776.08-1.102.198-.307.526-.568.897-.787a7.68 7.68 0 0 1 1.482-.645 19.697 19.697 0 0 0 1.062-2.227 7.269 7.269 0 0 1-.43-1.295c-.086-.4-.119-.796-.046-1.136.075-.354.274-.672.65-.823.192-.077.4-.12.602-.077a.7.7 0 0 1 .477.365c.088.164.12.356.127.538.007.188-.012.396-.047.614-.084.51-.27 1.134-.52 1.794a10.954 10.954 0 0 0 .98 1.686 5.753 5.753 0 0 1 1.334.05c.364.066.734.195.96.465.12.144.193.32.2.518.007.192-.047.382-.138.563a1.04 1.04 0 0 1-.354.416.856.856 0 0 1-.51.138c-.331-.014-.654-.196-.933-.417a5.712 5.712 0 0 1-.911-.95 11.651 11.651 0 0 0-1.997.406 11.307 11.307 0 0 1-1.02 1.51c-.292.35-.609.656-.927.787a.793.793 0 0 1-.58.029zm1.379-1.901c-.166.076-.32.156-.459.238-.328.194-.541.383-.647.547-.094.145-.096.25-.04.361.01.022.02.036.026.044a.266.266 0 0 0 .035-.012c.137-.056.355-.235.635-.572a8.18 8.18 0 0 0 .45-.606zm1.64-1.33a12.71 12.71 0 0 1 1.01-.193 11.744 11.744 0 0 1-.51-.858 20.801 20.801 0 0 1-.5 1.05zm2.446.45c.15.163.296.3.435.41.24.19.407.253.498.256a.107.107 0 0 0 .07-.015.307.307 0 0 0 .094-.125.436.436 0 0 0 .059-.2.095.095 0 0 0-.026-.063c-.052-.062-.2-.152-.518-.209a3.876 3.876 0 0 0-.612-.053zM8.078 7.8a6.7 6.7 0 0 0 .2-.828c.031-.188.043-.343.038-.465a.613.613 0 0 0-.032-.198.517.517 0 0 0-.145.04c-.087.035-.158.106-.196.283-.04.192-.03.469.046.822.024.111.054.227.09.346z"/>
                </svg>
                Export PDF
            </button>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="bookingsTable">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Kode Pemesanan</th>
                        <th class="py-3">Nama Tamu</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Total Harga</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-end px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td class="px-4 py-3 fw-semibold text-primary">{{ $booking->booking_code }}</td>
                        <td class="py-3">
                            <div class="fw-semibold">{{ $booking->user->name }}</div>
                            <div class="text-muted small">{{ $booking->user->email }}</div>
                        </td>
                        <td class="py-3">
                            <div><span class="text-muted small">In:</span> {{ $booking->checkin_date->format('M d, Y') }}</div>
                            <div><span class="text-muted small">Out:</span> {{ $booking->checkout_date->format('M d, Y') }}</div>
                        </td>
                        <td class="py-3 fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="py-3 text-center">
                            @if($booking->status === 'confirmed')
                                <span class="badge bg-success text-white rounded-pill px-3 py-2 w-100">Confirmed</span>
                            @elseif($booking->status === 'cancelled')
                                <span class="badge bg-danger text-white rounded-pill px-3 py-2 w-100">Cancelled</span>
                            @else
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 w-100">Pending</span>
                            @endif
                        </td>
                        <td class="py-3 text-end px-4">
                            <div class="d-flex justify-content-end gap-2">
                                <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                        <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Tertunda</option>
                                        <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Konfirmasi</option>
                                        <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                </form>
                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pemesanan ini sepenuhnya?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#bookingsTable').DataTable({
            "order": [[ 0, "desc" ]], // Order by booking code descending by default
            "pageLength": 10,
            "language": {
                "search": "Cari Pemesanan:",
                "lengthMenu": "Tampilkan _MENU_ entri",
                "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                "infoEmpty": "Menampilkan 0 hingga 0 dari 0 entri",
                "infoFiltered": "(disaring dari _MAX_ total entri)",
                "paginate": {
                    "first": "Awal",
                    "last": "Akhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
</script>
@endpush
