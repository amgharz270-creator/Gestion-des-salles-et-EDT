<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    use HasFactory;
    protected $fillable = [
        'salle_id','module_id','enseignant_id',
        'date','heure_debut','heure_fin','jour_semaine'
    ];

    public function salle()      { return $this->belongsTo(Salle::class); }
    public function module()     { return $this->belongsTo(Module::class); }
    public function enseignant() { return $this->belongsTo(Enseignant::class); }

    /* scope باش نتحقق من التداخل */
    public function scopeOverlaps($q,$salle,$date,$debut,$fin,$ignoreId=null)
    {
        return $q->where('salle_id',$salle)
                 ->where('date',$date)
                 ->where(function($q)use($debut,$fin){
                     $q->whereBetween('heure_debut',[$debut,$fin])
                       ->orWhereBetween('heure_fin',  [$debut,$fin])
                       ->orWhereRaw('? BETWEEN heure_debut AND heure_fin',[$debut])
                       ->orWhereRaw('? BETWEEN heure_debut AND heure_fin',[$fin]);
                 })
                 ->when($ignoreId,fn($q,$id)=>$q->where('id','!=',$id));
    }
}
