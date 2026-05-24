@extends('layouts.main')
@section('title', 'Detail Booking')
@section('content')

<div class="page-title">Detail Booking</div>

<div class="card" style="max-width:600px;">
    <div style="text-align:center;padding:16px 0 24px;">
        <div style="font-size:0.85rem;color:#666;">Nomor Antrian / ID Booking</div>
        <div style="font-size:2.5rem;font-weight:800;color:#1a3c6e;letter-spacing:2px;">#{{ $booking->id }}</div>
        <span class="badge badge-{{ $booking->status }}" style="font-size:0.9rem;padding:5px 16px;">{{ ucfirst($booking->status) }}</span>
    </div>
    
    <table style="width:100%; font-size:0.9rem;">
        <tr>
            <td style="width:40%; color:#666; padding:8px 0;">Service</td>
            <td style="padding:8px 0;"><strong>{{ $booking->service->nama_service }}</strong></td>
        </tr>
        <tr>
            <td style="color:#666; padding:8px 0;">Tanggal Booking</td>
            <td style="padding:8px 0;">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d F Y') }}</td>
        </tr>
        <tr>
            <td style="color:#666; padding:8px 0;">Jenis Elektronik</td>
            <td style="padding:8px 0;">{{ $booking->jenis_elektronik }}</td>
        </tr>
        <tr>
            <td style="color:#666; padding:8px 0;">Merk</td>
            <td style="padding:8px 0;">{{ $booking->merk }}</td>
        </tr>
        <tr>
            <td style="color:#666; padding:8px 0;">Keluhan</td>
            <td style="padding:8px 0;">{{ $booking->keluhan ?? '-' }}</td>
        </tr>
        <tr>
            <td style="color:#666; padding:8px 0;">Teknisi</td>
            <td style="padding:8px 0;">{{ $booking->teknisi?->name ?? 'Belum ditugaskan' }}</td>
        </tr>
        <tr>
            <td style="color:#666; padding:8px 0;">Harga Service</td>
            <td style="padding:8px 0;"><strong>Rp {{ number_format($booking->service->harga, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td style="color:#666; padding:8px 0;">Estimasi Pengerjaan</td>
            <td style="padding:8px 0;">{{ $booking->service->estimasi_jam }} jam</td>
        </tr>
    </table>

    @if($booking->transaksi)
    <div style="margin-top:16px; padding:14px; background:#f0f9f4; border-radius:6px; border-left:4px solid #198754;">
        <div style="font-size:0.85rem; color:#0a3622; font-weight:700;">Info Pembayaran</div>
        <div style="font-size:0.88rem; margin-top:6px;">
            No. Transaksi: <strong>{{ $booking->transaksi->kode_transaksi ?? '-' }}</strong><br>
            Total Harga: <strong>Rp {{ number_format($booking->transaksi->total_harga ?? $booking->service->harga, 0, ',', '.') }}</strong><br>
            Status: <span class="badge badge-{{ $booking->transaksi->status_pembayaran }}">
                {{ $booking->transaksi->status_pembayaran === 'paid' ? 'Lunas' : 'Belum Bayar' }}
            </span><br>
            @if($booking->transaksi->status_pembayaran === 'paid')
                Metode: {{ $booking->transaksi->metode_pembayaran ?? '-' }}<br>
                Dibayar: {{ $booking->transaksi->tanggal_bayar ? \Carbon\Carbon::parse($booking->transaksi->tanggal_bayar)->format('d/m/Y H:i') : '-' }}
            @endif
        </div>
    </div>
    @else
    <div style="margin-top:16px; padding:14px; background:#fff3cd; border-radius:6px; border-left:4px solid #ffc107;">
        <div style="font-size:0.85rem; color:#856404; font-weight:700;">Info Pembayaran</div>
        <div style="font-size:0.88rem; margin-top:6px;">
            Status: <span class="badge badge-warning">Belum Dibayar</span><br>
            Silakan lakukan pembayaran setelah booking dikonfirmasi.
        </div>
    </div>
    @endif

    <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('user.booking') }}" class="btn btn-warning">Kembali ke Daftar</a>
        
        <!-- TOMBOL PEMBAYARAN - TAMBAHKAN DI SINI -->
        @if($booking->status === 'pending' && $booking->transaksi && $booking->transaksi->status_pembayaran === 'pending')
            <a href="{{ route('user.pembayaran', $booking->id) }}" class="btn btn-success">
                💳 Lakukan Pembayaran
            </a>
        @endif
        
        @if($booking->status === 'completed')
            <a href="{{ route('user.booking.sertifikat', $booking) }}" class="btn btn-success" target="_blank">
                🎉 Lihat Sertifikat
            </a>
        @endif
        
        @if($booking->status === 'pending')
            <form method="POST" action="{{ route('user.booking.cancel', $booking) }}" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                @csrf
                <button type="submit" class="btn btn-danger">Batalkan Booking</button>
            </form>
        @endif
    </div>
</div>

<style>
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
.badge-paid { background: #28a745; color: #fff; }
.badge-warning { background: #ffc107; color: #000; }
</style>

@endsection