<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Laboratorium Terpadu & Bengkel Praktik',
                'icon' => 'science',
                'location' => 'Gedung Laboratorium Terpadu',
                'description' => 'Laboratorium komputer, elektronika, energi terbarukan, dan bengkel manufaktur untuk praktik mahasiswa.',
                'image_path' => 'images/fasilitas_lab.jpg',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'icon' => 'local_library',
                'location' => 'Gedung Perpustakaan',
                'description' => 'Koleksi buku vokasi, jurnal nasional, dan akses repositori digital yang dapat diakses kapan saja.',
                'image_path' => null,
            ],
            [
                'name' => 'Kampus Terintegrasi',
                'icon' => 'wifi',
                'location' => 'Seluruh area kampus',
                'description' => 'Jaringan internet kampus, ruang kelas multimedia, dan sistem informasi akademik terpadu.',
                'image_path' => null,
            ],
            [
                'name' => 'Gedung Serbaguna',
                'icon' => 'apartment',
                'location' => 'Auditorium Utama',
                'description' => 'Ruang auditorium untuk kuliah umum, wisuda, seminar nasional, dan kegiatan kemahasiswaan.',
                'image_path' => null,
            ],
            [
                'name' => 'Inkubator Bisnis & Career Center',
                'icon' => 'handshake',
                'location' => 'Gedung Administrasi',
                'description' => 'Pendampingan kewirausahaan mahasiswa, layanan karier, dan penghubung dengan mitra industri.',
                'image_path' => null,
            ],
            [
                'name' => 'Area Olahraga & Kegiatan Mahasiswa',
                'icon' => 'sports_soccer',
                'location' => 'Kompleks Kemahasiswaan',
                'description' => 'Lapangan olahraga, ruang organisasi mahasiswa, dan area kegiatan seni serta pengembangan bakat.',
                'image_path' => null,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['name' => $facility['name']],
                [...$facility, 'is_active' => true]
            );
        }
    }
}
