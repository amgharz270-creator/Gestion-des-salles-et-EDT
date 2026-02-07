<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    protected $fillable = [
        'intitule',
        'semestre_id',
        'prof',
        'volume_horaire',
    ];

    // علاقة: كل وحدة تابعة لسمستر
    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class);
    }

    // علاقة: وحدة ممكن تكون فـ عدة حجوزات
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}