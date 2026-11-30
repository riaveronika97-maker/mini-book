<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingSlot extends Model
{
    use HasFactory;

    protected $table = 'booking_slots';

    protected $fillable = [
        'booking_id',
        'slot_id',
        'price_snapshot',
    ];

    protected $casts = [
        'price_snapshot' => 'decimal:2',
    ];

    /**
     * Relasi ke model Booking.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Relasi ke model Slot.
     */
    public function slot()
    {
        return $this->belongsTo(Slot::class);
    }
}
