<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TariffCategory extends Model
{
    use HasFactory;

    protected $table = 'tariff_categories';

    protected $fillable = [
        'name',
        'slug',
        'start_time',
        'end_time',
        'regular_price',
        'student_price',
    ];

    protected $casts = [
        'regular_price' => 'decimal:2',
        'student_price' => 'decimal:2',
    ];

    /**
     * Relasi ke model Slot (satu kategori tarif memiliki banyak slot).
     */
    public function slots()
    {
        return $this->hasMany(Slot::class);
    }
}
