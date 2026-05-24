<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_service',
        'deskripsi',
        'harga',
        'estimasi_jam',
        'foto',
        'aktif'
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'harga' => 'decimal:0',
        'estimasi_jam' => 'decimal:1'
    ];
}