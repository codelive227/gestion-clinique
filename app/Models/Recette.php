<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recette extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'montant',
        'date',
        'patient_id',
        'personnel_id',
    ];

    // Relation vers patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Relation vers personnel
    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
