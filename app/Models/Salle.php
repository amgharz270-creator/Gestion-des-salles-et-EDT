<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    public function getEquipementsArrayAttribute(){
    return json_decode($this->equipements, true) ?? [];
}
    /**
     * Attributs remplissables
     */
    protected $fillable = [
        'nom',
        'capacite',
        'type',
        'etage',
        'equipements',
        'disponible',
    ];

    /**
     * Cast des champs
     */
    protected $casts = [
        'equipements' => 'array',
        'disponible'  => 'boolean',
    ];
}
