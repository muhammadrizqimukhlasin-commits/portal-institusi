<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucwords(fake()->unique()->words(3, true)),
            'icon' => fake()->randomElement(['science', 'local_library', 'wifi', 'apartment', 'handshake', 'sports_soccer']),
            'location' => fake()->randomElement(['Gedung Utama', 'Gedung Laboratorium Terpadu', 'Kompleks Kemahasiswaan']),
            'description' => fake()->paragraph(2),
            'image_path' => null,
            'is_active' => true,
        ];
    }
}
