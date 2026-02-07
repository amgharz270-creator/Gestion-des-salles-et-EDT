<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enseignant extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
    ];

    // علاقة: أستاذ ممكن يكون عندو عدة حجوزات
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}