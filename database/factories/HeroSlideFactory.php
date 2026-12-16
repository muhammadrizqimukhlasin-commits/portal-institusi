<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    protected $model = HeroSlide::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'badge' => strtoupper(fake()->words(3, true)),
            'title' => fake()->sentence(8),
            'description' => fake()->paragraph(2),
            'image_path' => null,
            'primary_label' => 'Selengkapnya',
            'primary_url' => '/',
            'secondary_label' => null,
            'secondary_url' => null,
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
