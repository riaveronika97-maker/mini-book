<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'tariff_category_id',
        'status',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    /**
     * Relasi ke TariffCategory (setiap slot memiliki satu kategori tarif).
     */
    public function tariffCategory()
    {
        return $this->belongsTo(TariffCategory::class);
    }

    /**
     * Relasi ke BookingSlot (tabel pivot).
     */
    public function bookingSlots()
    {
        return $this->hasMany(BookingSlot::class);
    }

    /**
     * Relasi many-to-many ke Booking melalui tabel pivot booking_slots.
     */
    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_slots', 'slot_id', 'booking_id');
    }

    /**
     * Scope untuk menyaring slot yang tersedia (status 'available').
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope untuk menyaring slot berdasarkan tanggal tertentu.
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }
}
