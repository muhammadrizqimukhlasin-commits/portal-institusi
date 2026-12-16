<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'sambutan-pimpinan'],
            [
                'title' => 'Sambutan Direktur',
                'subtitle' => 'Direktur Politeknik Negeri Banjarmasin',
                'excerpt' => 'Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai perguruan tinggi vokasi terkemuka di Kalimantan Selatan, kami terus memperkuat sinergi bersama dunia usaha dan industri agar setiap lulusan siap berkarya dan berinovasi.',
                'body' => 'Dengan dukungan lima jurusan unggulan, sertifikasi kompetensi bertaraf nasional, serta fasilitas laboratorium modern, Poliban berkomitmen melahirkan insan vokasi yang berintegritas dan berdaya saing global.',
                'image_path' => 'images/sambutan_direktur.jpg',
                'person_name' => 'Joni Riadi, S.S.T., M.T.',
                'person_position' => 'Direktur Politeknik Negeri Banjarmasin',
                'is_published' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'visi'],
            [
                'title' => 'Visi',
                'subtitle' => 'Arah institusi Politeknik Negeri Banjarmasin',
                'excerpt' => null,
                'body' => 'Menjadi perguruan tinggi vokasi unggul, adaptif, dan berdaya saing global yang berkontribusi pada pembangunan daerah dan nasional.',
                'image_path' => null,
                'person_name' => null,
                'person_position' => null,
                'is_published' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'misi'],
            [
                'title' => 'Misi',
                'subtitle' => 'Langkah strategis Politeknik Negeri Banjarmasin',
                'excerpt' => null,
                'body' => implode("\n", [
                    'Menyelenggarakan pendidikan vokasi berbasis kompetensi dan praktik industri.',
                    'Mengembangkan riset terapan dan inovasi yang bermanfaat bagi masyarakat.',
                    'Memperkuat kemitraan strategis dengan dunia usaha dan dunia industri.',
                    'Meningkatkan kompetensi dosen, tenaga kependidikan, dan mahasiswa secara berkelanjutan.',
                    'Menyelenggarakan tata kelola institusi yang transparan, akuntabel, dan melayani.',
                ]),
                'image_path' => null,
                'person_name' => null,
                'person_position' => null,
                'is_published' => true,
            ]
        );
    }
}
