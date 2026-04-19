<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'studio_id',
        'date',
        'start_datetime',
        'end_datetime',
        'duration_hours',
        'total_price',
        'status', // Pending, Confirmed, Cancelled
    ];

    /**
     * The attributes that should be cast to native types.
     * Memastikan kolom tanggal/waktu diubah menjadi objek Carbon.
     */
    protected $casts = [
        'date' => 'date',
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
    ];

    // --- RELATIONSHIP ---

    /**
     * Booking milik satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Booking milik satu Studio.
     */
    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }
}