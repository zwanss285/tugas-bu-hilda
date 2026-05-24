<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'telepon',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Helper methods untuk cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function tugasTeknisi()
    {
        return $this->hasMany(Booking::class, 'teknisi_id');
    }

    public function isTeknisi()
    {
        return $this->role === 'teknisi';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    // Relasi ke bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id');
    }
}