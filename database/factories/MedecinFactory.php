<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Specialite;
use App\Models\Personnel;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Medecin>
 */
class MedecinFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
    {
        $personnelMedecin = Personnel::where('poste', 'Médecin')
    ->inRandomOrder()
    ->first();

return [
    'nom' => $this->faker->lastName(),
    'prenom' => $this->faker->firstName(),
    'specialite_id' => Specialite::inRandomOrder()->first()?->id ?? Specialite::factory(),
    'personnel_id' => $personnelMedecin?->id ?? Personnel::factory()->state([
        'poste' => 'Médecin'
    ]),
    'telephone' => $this->faker->phoneNumber(),
    'email' => $this->faker->unique()->safeEmail(),
];

    }

}
