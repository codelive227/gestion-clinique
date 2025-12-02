<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'poste',
        'telephone',
        'salaire_base'
    ];

    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

    public function medecin()
    {
        return $this->hasOne(Medecin::class);
    }
}
