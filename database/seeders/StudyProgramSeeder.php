<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'slug' => 'd4-teknik-informatika',
                'name' => 'D4 Teknik Informatika',
                'department' => 'Jurusan Teknik Elektro',
                'level' => 'D4',
                'degree' => 'S.Tr.Kom',
                'duration' => '8 Semester',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Pengembangan perangkat lunak enterprise, komputasi awan, dan kecerdasan buatan terapan.',
                'icon' => 'terminal',
            ],
            [
                'slug' => 'd3-teknik-sipil',
                'name' => 'D3 Teknik Sipil',
                'department' => 'Jurusan Teknik Sipil & Kebumian',
                'level' => 'D3',
                'degree' => 'A.Md.T',
                'duration' => '6 Semester',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Perancangan konstruksi bangunan gedung, jalan raya, dan manajemen proyek infrastruktur.',
                'icon' => 'engineering',
            ],
            [
                'slug' => 'd4-akuntansi-lembaga-keuangan-syariah',
                'name' => 'D4 Akuntansi Lembaga Keuangan Syariah',
                'department' => 'Jurusan Akuntansi',
                'level' => 'D4',
                'degree' => 'S.Tr.Ak',
                'duration' => '8 Semester',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Audit keuangan, perpajakan digital, dan tata kelola perbankan syariah modern.',
                'icon' => 'account_balance',
            ],
            [
                'slug' => 'd3-teknik-mesin',
                'name' => 'D3 Teknik Mesin',
                'department' => 'Jurusan Teknik Mesin',
                'level' => 'D3',
                'degree' => 'A.Md.T',
                'duration' => '6 Semester',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Perawatan mesin industri, manufaktur CNC, dan sistem otomasi alat berat.',
                'icon' => 'precision_manufacturing',
            ],
            [
                'slug' => 'd4-bisnis-digital',
                'name' => 'D4 Bisnis Digital',
                'department' => 'Jurusan Administrasi Bisnis',
                'level' => 'D4',
                'degree' => 'S.Tr.Bns',
                'duration' => '8 Semester',
                'accreditation' => 'Prodi Unggulan',
                'description' => 'Strategi pemasaran digital, analitika e-commerce, dan kewirausahaan berbasis teknologi.',
                'icon' => 'storefront',
            ],
            [
                'slug' => 'd3-teknik-listrik',
                'name' => 'D3 Teknik Listrik',
                'department' => 'Jurusan Teknik Elektro',
                'level' => 'D3',
                'degree' => 'A.Md.T',
                'duration' => '6 Semester',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Instalasi tenaga listrik industri, sistem kendali PLC, dan pembangkit energi terbarukan.',
                'icon' => 'bolt',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                [...$program, 'is_active' => true]
            );
        }
    }
}
