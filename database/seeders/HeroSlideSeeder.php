<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'badge' => 'PENERIMAAN MAHASISWA BARU 2026/2027',
                'title' => 'Mencetak Tenaga Vokasi Profesional untuk Masa Depan Industri',
                'description' => 'Politeknik Negeri Banjarmasin menghadirkan kurikulum berbasis praktik industri 70% dengan dukungan laboratorium terpadu dan mitra kerja nasional.',
                'image_path' => 'images/hero_kampus.jpg',
                'primary_label' => 'Jelajahi Program Studi',
                'primary_url' => '/program-studi',
                'secondary_label' => 'Baca Berita Kampus',
                'secondary_url' => '/berita',
                'sort_order' => 1,
            ],
            [
                'badge' => 'PRESTASI NASIONAL 2026',
                'title' => 'Tim Robotik Poliban Raih Medali Emas Kontes Robot Indonesia',
                'description' => 'Inovasi robot otonom karya mahasiswa Jurusan Teknik Elektro kembali mengharumkan nama Kalimantan Selatan di tingkat nasional.',
                'image_path' => 'images/berita_robotik.jpg',
                'primary_label' => 'Lihat Prestasi Mahasiswa',
                'primary_url' => '/#prestasi',
                'secondary_label' => null,
                'secondary_url' => null,
                'sort_order' => 2,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(
                ['title' => $slide['title']],
                [...$slide, 'is_active' => true]
            );
        }
    }
}
