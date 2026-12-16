<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            PageSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            HeroSlideSeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            PostSeeder::class,
            AchievementSeeder::class,
        ]);
    }
}
