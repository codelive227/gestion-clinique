<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    protected $fillable = [
        'description',
        'montant',
        'date',
        'type',
        'personnel_id',
        'fournisseur_id'
    ];

    // Relation avec le personnel
    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }

    // Relation avec le fournisseur
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    protected $casts = [
    'date' => 'date',
];

}
