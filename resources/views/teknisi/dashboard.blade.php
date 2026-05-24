@extends('layouts.main')
@section('title', 'Dashboard Teknisi')
@section('content')

<div class="page-title">Dashboard Teknisi</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num">{{ $totalBookings ?? 0 }}</div>
        <div class="stat-label">Total Tugas</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">{{ $pendingBookings ?? 0 }}</div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">{{ $processingBookings ?? 0 }}</div>
        <div class="stat-label">Processing</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">{{ $completedBookings ?? 0 }}</div>
        <div class="stat-label">Completed</div>
    </div>
</div>

<div class="card">
    <div class="card-title">📋 Daftar Tugas Aktif</div>
    @if(isset($bookings) && $bookings->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Merk</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>#{{ $booking->id }}</td>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d/m/Y') }}</td>
                    <td>{{ $booking->jenis_elektronik }}</td>
                    <td>{{ $booking->merk }}</td>
                    <td>{{ $booking->service->nama_service }}</td>
                    <td>
                        <span class="status-badge status-{{ $booking->status }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('teknisi.booking.update-status', $booking->id) }}">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="form-control">
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="processing" {{ $booking->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 20px;">
            {{ $bookings->links() }}
        </div>
    @else
        <p style="color:#888;">Tidak ada tugas aktif saat ini.</p>
    @endif
</div>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}
.stat-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.stat-num {
    font-size: 32px;
    font-weight: bold;
    color: #667eea;
}
.stat-label {
    color: #666;
    margin-top: 8px;
}
.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.status-pending { background: #ffc107; color: #000; }
.status-confirmed { background: #17a2b8; color: #fff; }
.status-processing { background: #007bff; color: #fff; }
.status-completed { background: #28a745; color: #fff; }
.status-cancelled { background: #dc3545; color: #fff; }
</style>

@endsection