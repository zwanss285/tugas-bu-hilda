@extends('layouts.main')
@section('title', 'Pesanan Saya')
@section('content')

<div class="page-title">Booking Saya</div>

<div style="margin-bottom:16px;">
    <a href="{{ route('user.booking.create') }}" class="btn btn-primary">+ Booking Baru</a>
</div>

<div class="card">
    @if($bookings->isEmpty())
        <p style="color:#888; text-align:center; padding:40px;">Belum ada booking. Silakan buat booking baru.</p>
    @else
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Antrian</th>
                    <th>Service</th>
                    <th>Tanggal Booking</th>
                    <th>Jenis Elektronik</th>
                    <th>Merk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $b)
                <tr>
                    <td><strong>#{{ $b->id }}</strong></td>
                    <td>{{ $b->service->nama_service }}</td>
                    <td>{{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d/m/Y') }}</td>
                    <td>{{ $b->jenis_elektronik }}</td>
                    <td>{{ $b->merk }}</td>
                    <td>
                        <span class="badge badge-{{ $b->status }}">
                            {{ ucfirst($b->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('user.booking.show', $b->id) }}" class="btn btn-primary btn-sm">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 20px;">
        {{ $bookings->links() }}
    </div>
    @endif
</div>

<style>
.table {
    width: 100%;
    border-collapse: collapse;
}
.table th,
.table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
.table th {
    background: #f8f9fa;
    font-weight: 600;
}
.badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.badge-pending { background: #ffc107; color: #000; }
.badge-confirmed { background: #17a2b8; color: #fff; }
.badge-processing { background: #007bff; color: #fff; }
.badge-completed { background: #28a745; color: #fff; }
.badge-cancelled { background: #dc3545; color: #fff; }
.btn-sm {
    padding: 4px 12px;
    font-size: 12px;
}
</style>

@endsection