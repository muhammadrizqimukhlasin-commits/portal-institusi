<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'quote' => 'Porsi praktikum di laboratorium jaringan dan proyek akhir berbasis kasus nyata membuat saya langsung siap bekerja sebagai Cloud Engineer setelah lulus.',
                'name' => 'Nadia Putri Lestari, S.Tr.Kom',
                'role' => 'Alumni D4 Teknik Informatika 2024',
                'sort_order' => 1,
            ],
            [
                'quote' => 'Lulusan Poliban memiliki etos kerja lapangan yang kuat dan pemahaman keselamatan kerja yang baik saat menjalani program magang di site kami.',
                'name' => 'Ir. Hendra Wijaya',
                'role' => 'HR Manager PT Borneo Energi Nusantara',
                'sort_order' => 2,
            ],
            [
                'quote' => 'Sertifikasi kompetensi akuntansi syariah yang difasilitasi kampus menjadi nilai tambah besar saat saya mengikuti seleksi pegawai bank daerah.',
                'name' => 'Bagus Pratama, S.Tr.Ak',
                'role' => 'Alumni D4 Akuntansi Syariah 2025',
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                [...$testimonial, 'is_active' => true]
            );
        }
    }
}
