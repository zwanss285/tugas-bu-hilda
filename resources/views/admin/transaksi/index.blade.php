@extends('layouts.main')
@section('title', 'Transaksi')
@section('content')

<div class="page-title">Data Transaksi</div>

<div class="card">
    @if(isset($transaksis) && $transaksis->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>ID Booking</th>
                    <th>Pelanggan</th>
                    <th>Service</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Metode</th>
                    <th>Tanggal Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $t)
                <tr>
                    <td><strong>{{ $t->kode_transaksi }}</strong></td>
                    <td>#{{ $t->booking_id }}</td>
                    <td>{{ $t->booking->user->name ?? '-' }}</td>
                    <td>{{ $t->booking->service->nama_service ?? '-' }}</td>
                    <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-{{ $t->status_pembayaran }}">
                            {{ ucfirst($t->status_pembayaran) }}
                        </span>
                    </td>
                    <td>{{ $t->metode_pembayaran ?? '-' }}</td>
                    <td>{{ $t->tanggal_bayar ? \Carbon\Carbon::parse($t->tanggal_bayar)->format('d/m/Y H:i') : '-' }}</td>
                    <td>
                        @if($t->status_pembayaran == 'pending')
                        <form method="POST" action="{{ route('admin.transaksi.lunas', $t) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Tandai transaksi ini sebagai lunas?')">
                                Bayar
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="color:#888; text-align: center; padding: 40px;">
        Belum ada transaksi. Transaksi akan dibuat otomatis saat booking selesai.
    </p>
    @endif
</div>

<style>
.badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.badge-pending {
    background: #ffc107;
    color: #000;
}
.badge-paid {
    background: #28a745;
    color: #fff;
}
.badge-failed {
    background: #dc3545;
    color: #fff;
}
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
.btn-sm {
    padding: 4px 12px;
    font-size: 12px;
}
</style>

@endsection