<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'location',
        'description',
        'hourly_rate',
        'size', // Opsional, sesuai field di DB Anda
        'equipment', // Opsional
        'image', // Untuk gambar utama
    ];

    // --- RELATIONSHIP ---

    /**
     * Studio memiliki banyak Booking.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}