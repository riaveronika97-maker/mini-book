<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'booking_status_histories';

    protected $fillable = [
        'booking_id',
        'user_id',
        'from_status',
        'to_status',
        'notes',
    ];

    /**
     * Relasi ke model Booking.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Relasi ke model User (admin/owner yang melakukan aksi).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
