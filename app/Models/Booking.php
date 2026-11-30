<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'customer_name',
        'team_name',
        'whatsapp',
        'is_student',
        'total_amount',
        'status',
        'payment_proof',
        'admin_notes',
        'expires_at',
    ];

    protected $casts = [
        'is_student' => 'boolean',
        'total_amount' => 'decimal:2',
        'expires_at' => 'datetime',
    ];

    /**
     * Relasi ke BookingSlot (tabel pivot relasi ke slot).
     */
    public function bookingSlots()
    {
        return $this->hasMany(BookingSlot::class);
    }

    /**
     * Relasi many-to-many ke Slot melalui tabel pivot booking_slots.
     */
    public function slots()
    {
        return $this->belongsToMany(Slot::class, 'booking_slots', 'booking_id', 'slot_id');
    }

    /**
     * Relasi ke BookingStatusHistory (rekam jejak perubahan status).
     */
    public function statusHistories()
    {
        return $this->hasMany(BookingStatusHistory::class);
    }

    /**
     * Scope untuk menyaring booking berdasarkan status tertentu.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk booking yang sedang menunggu verifikasi.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'Menunggu Verifikasi');
    }

    /**
     * Scope untuk booking yang disetujui / lunas.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'Disetujui/Lunas');
    }

    /**
     * Accessor untuk mengecek apakah booking sudah expired (lewat 24 jam dan masih menunggu verifikasi).
     */
    public function getIsExpiredAttribute(): bool
    {
        if ($this->status === 'Menunggu Verifikasi' && $this->expires_at) {
            return now()->greaterThan($this->expires_at);
        }
        return false;
    }
}
