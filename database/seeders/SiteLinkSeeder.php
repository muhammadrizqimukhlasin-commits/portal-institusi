<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['label' => 'SIMAK Poliban', 'url' => '#', 'sort_order' => 1],
            ['label' => 'E-Learning Vokasi', 'url' => '#', 'sort_order' => 2],
            ['label' => 'Perpustakaan Digital', 'url' => '#', 'sort_order' => 3],
            ['label' => 'SISTER Kemendikbud', 'url' => '#', 'sort_order' => 4],
            ['label' => 'Tracer Study Alumni', 'url' => '#', 'sort_order' => 5],
            ['label' => 'Jurnal & LPPM', 'url' => '#', 'sort_order' => 6],
        ];

        foreach ($links as $link) {
            SiteLink::updateOrCreate(
                ['label' => $link['label']],
                [...$link, 'section' => 'Sistem Informasi', 'is_active' => true]
            );
        }
    }
}
