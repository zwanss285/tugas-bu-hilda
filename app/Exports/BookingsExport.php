<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BookingsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $status;
    
    public function __construct($status = null)
    {
        $this->status = $status;
    }
    
    public function collection()
    {
        $query = Booking::with(['user', 'service', 'teknisi']);
        
        if ($this->status && $this->status != 'all') {
            $query->where('status', $this->status);
        }
        
        return $query->latest()->get();
    }
    
    public function headings(): array
    {
        return [
            'ID',
            'No. Antrian',
            'Pelanggan',
            'Service',
            'Jenis Elektronik',
            'Merk',
            'Tanggal Booking',
            'Status',
            'Teknisi',
            'Total Harga',
            'Dibuat Tanggal',
        ];
    }
    
    public function map($booking): array
    {
        return [
            $booking->id,
            '#' . $booking->id,
            $booking->user->name,
            $booking->service->nama_service,
            $booking->jenis_elektronik,
            $booking->merk,
            $booking->tanggal_booking->format('d/m/Y'),
            ucfirst($booking->status),
            $booking->teknisi?->name ?? '-',
            'Rp ' . number_format($booking->service->harga, 0, ',', '.'),
            $booking->created_at->format('d/m/Y H:i'),
        ];
    }
}