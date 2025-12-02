<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PersonnelFactory extends Factory
{
    public function definition()
    {
        $postes = [
            'Médecin',
            'Infirmier',
            'Technicien',
            'Secrétaire',
            'Laborantin',
            'Agent d’accueil'
        ];

        return [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'poste' => $this->faker->randomElement($postes),
            'telephone' => $this->faker->phoneNumber(),
            'salaire_base' => $this->faker->numberBetween(120000, 500000),
        ];
    }
}


