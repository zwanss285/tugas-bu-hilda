<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'teknisi_id',
        'tanggal_booking',
        'jenis_elektronik',
        'merk',
        'keluhan',
        'status'
    ];

    protected $casts = [
        'tanggal_booking' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Ganti relasi mekanik menjadi teknisi
    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function transaksi()
    {
        return $this->hasOne(Transaksi::class);
    }
}