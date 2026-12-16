<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6);
        $status = fake()->randomElement(['draf', 'terbit', 'arsip']);

        return [
            'author_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('####'),
            'category' => fake()->randomElement(['Akademik', 'Prestasi', 'Kerja Sama', 'Kemahasiswaan', 'Beasiswa']),
            'type' => fake()->randomElement(['berita', 'pengumuman']),
            'excerpt' => fake()->paragraph(2),
            'body' => implode("\n\n", fake()->paragraphs(4)),
            'image_path' => null,
            'status' => $status,
            'published_at' => $status === 'terbit' ? now()->subDays(fake()->numberBetween(1, 60)) : null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'terbit',
            'published_at' => now(),
        ]);
    }
}
