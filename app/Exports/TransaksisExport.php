<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransaksisExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Transaksi::with(['booking.user', 'booking.service'])->latest()->get();
    }
    
    public function headings(): array
    {
        return [
            'ID',
            'Kode Transaksi',
            'No. Booking',
            'Pelanggan',
            'Service',
            'Total Harga',
            'Status Pembayaran',
            'Metode',
            'Tanggal Bayar',
            'Dibuat Tanggal',
        ];
    }
    
    public function map($transaksi): array
    {
        return [
            $transaksi->id,
            $transaksi->kode_transaksi,
            '#' . $transaksi->booking_id,
            $transaksi->booking->user->name,
            $transaksi->booking->service->nama_service,
            'Rp ' . number_format($transaksi->total_harga, 0, ',', '.'),
            ucfirst($transaksi->status_pembayaran),
            $transaksi->metode_pembayaran ?? '-',
            $transaksi->tanggal_bayar?->format('d/m/Y H:i') ?? '-',
            $transaksi->created_at->format('d/m/Y H:i'),
        ];
    }
}