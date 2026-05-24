@extends('layouts.main')
@section('title', 'Pembayaran')
@section('content')

<div class="page-title">Konfirmasi Pembayaran</div>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <div style="text-align: center; padding: 20px;">
        <div style="font-size: 48px;">💳</div>
        <h3>Pembayaran Booking</h3>
        <p style="color: #666;">Silakan lakukan pembayaran sesuai dengan total harga</p>
    </div>

    <table style="width: 100%; margin: 20px 0;">
        <tr>
            <td style="padding: 8px 0; color: #666;">No. Booking</td>
            <td style="padding: 8px 0; text-align: right;"><strong>#{{ $booking->id }}</strong></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #666;">Service</td>
            <td style="padding: 8px 0; text-align: right;"><strong>{{ $booking->service->nama_service }}</strong></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #666;">Total Harga</td>
            <td style="padding: 8px 0; text-align: right;">
                <strong style="color: #198754; font-size: 1.2rem;">
                    Rp {{ number_format($transaksi->total_harga ?? $booking->service->harga, 0, ',', '.') }}
                </strong>
            </td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #666;">Kode Transaksi</td>
            <td style="padding: 8px 0; text-align: right;">
                <code>{{ $transaksi->kode_transaksi ?? '-' }}</code>
            </td>
        </tr>
    </table>

    <div style="background: #f8f9fa; padding: 16px; border-radius: 12px; margin: 20px 0;">
        <div style="font-weight: 700; margin-bottom: 12px;">Pilih Metode Pembayaran (Dummy)</div>
        
        <form method="POST" action="{{ route('user.pembayaran.proses', $booking->id) }}">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <label style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                    <input type="radio" name="metode" value="cash" required>
                    <span style="font-size: 20px;">💵</span>
                    <span>Cash (Bayar di Tempat)</span>
                </label>
                
                <label style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                    <input type="radio" name="metode" value="transfer">
                    <span style="font-size: 20px;">🏦</span>
                    <span>Transfer Bank (BCA/Mandiri/BRI)</span>
                </label>
                
                <label style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                    <input type="radio" name="metode" value="qris">
                    <span style="font-size: 20px;">📱</span>
                    <span>QRIS (Scan QR Code)</span>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                Konfirmasi Pembayaran
            </button>
        </form>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('user.booking.show', $booking->id) }}" class="btn btn-warning">Kembali</a>
    </div>
</div>

<style>
    input[type="radio"]:checked + span + span {
        color: #198754;
        font-weight: 600;
    }
</style>

@endsection