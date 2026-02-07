<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semestre extends Model
{
    protected $fillable = ['nom', 'filiere'];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }
}