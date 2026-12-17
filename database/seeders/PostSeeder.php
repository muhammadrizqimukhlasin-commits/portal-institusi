<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()
            ->where('email', Str::lower(trim((string) config('portal.admin.email'))))
            ->where('role', 'admin')
            ->first();

        if ($author === null) {
            throw new RuntimeException('Admin user belum tersedia. Jalankan AdminUserSeeder terlebih dahulu.');
        }

        $posts = [
            [
                'slug' => 'jadwal-pengisian-krs-semester-genap-ta-2026-2027',
                'title' => 'Jadwal Pengisian KRS Semester Genap TA 2026/2027',
                'category' => 'Akademik',
                'type' => 'pengumuman',
                'date' => '2026-12-16',
                'image_path' => 'images/hero_kampus.jpg',
                'excerpt' => 'Pengisian KRS Semester Genap TA 2026/2027 dibuka mulai 5 Januari 2027 melalui SIMAK Poliban.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Seluruh mahasiswa Politeknik Negeri Banjarmasin diinformasikan bahwa pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 akan dibuka mulai 5 Januari 2027 pukul 08.00 WITA melalui SIMAK Poliban.'],
                    ['type' => 'paragraph', 'text' => 'Mahasiswa diimbau menyelesaikan konsultasi akademik dengan dosen pembimbing sebelum melakukan pengisian KRS. Pastikan seluruh beban studi dan prasyarat mata kuliah telah sesuai dengan kurikulum program studi.'],
                    ['type' => 'quote', 'text' => 'Batas akhir pengisian KRS adalah 16 Januari 2027. Keterlambatan pengisian dapat memengaruhi status registrasi semester mahasiswa.'],
                    ['type' => 'paragraph', 'text' => 'Apabila mengalami kendala teknis pada SIMAK, mahasiswa dapat menghubungi helpdesk akademik program studi masing-masing pada hari kerja.'],
                ],
            ],
            [
                'slug' => 'tim-robotik-poliban-raih-juara-1-kontes-robot-indonesia',
                'title' => 'Tim Robotik Poliban Raih Juara 1 Kontes Robot Indonesia Regional Kalimantan',
                'category' => 'Prestasi',
                'type' => 'berita',
                'date' => '2026-12-14',
                'image_path' => 'images/berita_robotik.jpg',
                'excerpt' => 'Mahasiswa Teknik Elektro ungguli 32 tim politeknik nasional pada kategori Robot Pemadam Api Otonom.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Banjarmasin — Tim Robotik Politeknik Negeri Banjarmasin (Poliban) kembali menorehkan prestasi membanggakan dengan meraih Juara 1 pada ajang Kontes Robot Indonesia (KRI) 2026 kategori Robot Pemadam Api Otonom. Kompetisi ini diikuti oleh 32 perguruan tinggi vokasi dan teknik dari seluruh Indonesia.'],
                    ['type' => 'paragraph', 'text' => 'Robot rancangan mahasiswa Program Studi D3 Teknik Elektronika dan D4 Teknik Informatika tersebut mampu bernavigasi di ruang berhalangan secara penuh otomatis menggunakan sensor LiDAR serta pemrosesan visi komputer berlatensi rendah.'],
                    ['type' => 'quote', 'text' => 'Keberhasilan ini merupakan buah dari latihan intensif selama enam bulan di Laboratorium Terpadu Poliban serta dukungan penuh dosen pembimbing, ujar Ketua Tim Robotik, Rahmat Hidayat.'],
                    ['type' => 'paragraph', 'text' => 'Selanjutnya, tim akan mewakili wilayah Kalimantan pada putaran final nasional yang dijadwalkan berlangsung pada awal tahun mendatang.'],
                ],
            ],
            [
                'slug' => 'pembukaan-seleksi-beasiswa-kip-kuliah-unggulan-daerah',
                'title' => 'Pembukaan Seleksi Beasiswa KIP-Kuliah & Unggulan Daerah',
                'category' => 'Beasiswa',
                'type' => 'pengumuman',
                'date' => '2026-12-12',
                'image_path' => 'images/prestasi_mahasiswa.jpg',
                'excerpt' => 'Pendaftaran seleksi beasiswa KIP-Kuliah dan Beasiswa Unggulan Daerah dibuka hingga 20 Januari 2027.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Politeknik Negeri Banjarmasin membuka pendaftaran seleksi Beasiswa KIP-Kuliah dan Beasiswa Unggulan Daerah bagi mahasiswa aktif yang memenuhi persyaratan akademik dan ekonomi.'],
                    ['type' => 'paragraph', 'text' => 'Pendaftaran dilakukan secara daring melalui portal kemahasiswaan dengan melampirkan dokumen pendukung, meliputi kartu keluarga, penghasilan orang tua, serta surat keterangan aktif kuliah.'],
                    ['type' => 'quote', 'text' => 'Pastikan seluruh dokumen diunggah dalam format yang jelas dan dapat dibaca. Berkas yang tidak lengkap tidak akan diproses pada tahap verifikasi.'],
                    ['type' => 'paragraph', 'text' => 'Batas akhir pendaftaran adalah 20 Januari 2027. Informasi lebih lanjut dapat diperoleh di kantor Bagian Kemahasiswaan pada jam kerja.'],
                ],
            ],
            [
                'slug' => 'poliban-teken-mou-magang-industri-dengan-12-perusahaan-pertambangan',
                'title' => 'Poliban Teken MoU Magang Industri dengan 12 Perusahaan Pertambangan',
                'category' => 'Kerja Sama',
                'type' => 'berita',
                'date' => '2026-12-11',
                'image_path' => 'images/berita_mou.jpg',
                'excerpt' => 'Kolaborasi ini membuka jalur magang bersertifikat dan rekrutmen langsung bagi lulusan Diploma 3 dan Sarjana Terapan.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Banjarmasin — Politeknik Negeri Banjarmasin resmi menandatangani nota kesepahaman (MoU) bersama 12 mitra industri sektor pertambangan dan energi di Kalimantan Selatan guna memperluas program magang bersertifikat.'],
                    ['type' => 'paragraph', 'text' => 'Kerja sama ini mencakup penyusunan kurikulum bersama, pelaksanaan magang mahasiswa, sertifikasi kompetensi, hingga jalur rekrutmen lulusan Diploma 3 dan Sarjana Terapan.'],
                    ['type' => 'quote', 'text' => 'Kemitraan dengan industri merupakan kunci pendidikan vokasi. Mahasiswa tidak hanya belajar di laboratorium, tetapi juga menghadapi tantangan nyata di lapangan kerja.'],
                    ['type' => 'paragraph', 'text' => 'Pada tahap awal, sebanyak 120 mahasiswa dari berbagai program studi akan ditempatkan di lokasi mitra untuk menjalani magang selama satu semester.'],
                ],
            ],
            [
                'slug' => 'edaran-gladi-bersih-pengambilan-toga-wisuda-ke-38',
                'title' => 'Edaran Gladi Bersih & Pengambilan Toga Wisuda ke-38',
                'category' => 'Wisuda',
                'type' => 'pengumuman',
                'date' => '2026-12-08',
                'image_path' => 'images/hero_kampus.jpg',
                'excerpt' => 'Calon wisudawan dijadwalkan mengikuti gladi bersih dan pengambilan toga pada 18 Desember 2026.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Panitia Wisuda ke-38 Politeknik Negeri Banjarmasin mengundang seluruh calon wisudawan untuk mengikuti gladi bersih dan pengambilan toga yang dilaksanakan pada 18 Desember 2026 di Gedung Serbaguna Kampus.'],
                    ['type' => 'paragraph', 'text' => 'Calon wisudawan wajib membawa bukti bebas pustaka, bukti lunas administrasi, dan kartu identitas mahasiswa saat pengambilan toga.'],
                    ['type' => 'quote', 'text' => 'Mohon hadir tepat waktu sesuai jadwal yang ditentukan oleh masing-masing jurusan.'],
                    ['type' => 'paragraph', 'text' => 'Informasi teknis mengenai urutan prosesi dan ketentuan pakaian wisuda akan disampaikan melalui koordinator program studi masing-masing.'],
                ],
            ],
            [
                'slug' => 'peresmian-gedung-laboratorium-terpadu-energi-terbarukan',
                'title' => 'Peresmian Gedung Laboratorium Terpadu Energi Terbarukan',
                'category' => 'Akademik',
                'type' => 'berita',
                'date' => '2026-12-07',
                'image_path' => 'images/fasilitas_lab.jpg',
                'excerpt' => 'Fasilitas baru pendukung riset panel surya, sistem penyimpanan energi, dan efisiensi daya.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Politeknik Negeri Banjarmasin meresmikan Gedung Laboratorium Terpadu Energi Terbarukan sebagai pusat pembelajaran dan riset terapan bagi mahasiswa Jurusan Teknik Elektro dan Teknik Mesin.'],
                    ['type' => 'paragraph', 'text' => 'Laboratorium ini dilengkapi sistem panel surya atap, trainer pembangkit listrik mikrohidro, bank baterai penyimpanan energi, serta perangkat pemantauan konsumsi daya berbasis IoT.'],
                    ['type' => 'quote', 'text' => 'Fasilitas ini akan digunakan untuk praktikum, proyek akhir mahasiswa, dan kolaborasi riset bersama mitra industri energi.'],
                    ['type' => 'paragraph', 'text' => 'Ke depan, laboratorium juga direncanakan menjadi lokasi pelatihan sertifikasi kompetensi bidang energi terbarukan bagi mahasiswa dan masyarakat umum.'],
                ],
            ],
            [
                'slug' => 'poliban-career-expo-2026-45-mitra-industri-membuka-lowongan',
                'title' => 'Poliban Career Expo 2026: 45 Mitra Industri Membuka Lowongan',
                'category' => 'Karir',
                'type' => 'pengumuman',
                'date' => '2026-12-03',
                'image_path' => 'images/berita_mou.jpg',
                'excerpt' => 'Career Expo 2026 menghadirkan 45 mitra industri dengan lowongan kerja, magang, dan konsultasi karier.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Poliban Career Expo 2026 kembali hadir dengan mengusung tema Siap Kerja, Siap Berkarya. Acara ini diikuti oleh 45 mitra industri dari sektor pertambangan, manufaktur, energi, konstruksi, perbankan, dan teknologi informasi.'],
                    ['type' => 'paragraph', 'text' => 'Pengunjung dapat mengikuti walk-in interview, konsultasi karier, review CV, serta sesi sharing alumni mengenai dunia kerja vokasi.'],
                    ['type' => 'quote', 'text' => 'Siapkan CV terbaru dan portofolio proyek terbaik Anda untuk memanfaatkan kesempatan rekrutmen langsung dari mitra industri.'],
                    ['type' => 'paragraph', 'text' => 'Kegiatan berlangsung di Gedung Serbaguna Poliban dan terbuka bagi mahasiswa tingkat akhir serta alumni.'],
                ],
            ],
            [
                'slug' => 'poliban-gelar-pelatihan-sertifikasi-kompetensi-bnsp-bagi-450-mahasiswa',
                'title' => 'Poliban Gelar Pelatihan Sertifikasi Kompetensi BNSP bagi 450 Mahasiswa',
                'category' => 'Kemahasiswaan',
                'type' => 'berita',
                'date' => '2026-12-02',
                'image_path' => 'images/prestasi_mahasiswa.jpg',
                'excerpt' => 'Pelatihan sertifikasi BNSP membekali mahasiswa dengan keterampilan kerja dan sertifikat kompetensi resmi.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Sebanyak 450 mahasiswa Politeknik Negeri Banjarmasin mengikuti pelatihan sertifikasi kompetensi yang diselenggarakan bekerja sama dengan Lembaga Sertifikasi Profesi (LSP) berlisensi BNSP.'],
                    ['type' => 'paragraph', 'text' => 'Skema sertifikasi yang tersedia meliputi bidang jaringan komputer, pemrograman, desain grafis, konstruksi bangunan, akuntansi, dan instalasi listrik industri.'],
                    ['type' => 'quote', 'text' => 'Sertifikat kompetensi menjadi nilai tambah bagi lulusan vokasi dalam menghadapi seleksi kerja dan pengakuan keahlian di dunia industri.'],
                    ['type' => 'paragraph', 'text' => 'Rangkaian pelatihan dilaksanakan di laboratorium dan bengkel masing-masing jurusan, kemudian dilanjutkan dengan uji kompetensi oleh asesor BNSP.'],
                ],
            ],
        ];

        foreach ($posts as $post) {
            $body = [];

            foreach ($post['content'] as $block) {
                $body[] = $block['type'] === 'quote'
                    ? '“'.$block['text'].'”'
                    : $block['text'];
            }

            Post::updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'author_id' => $author->id,
                    'title' => $post['title'],
                    'category' => $post['category'],
                    'type' => $post['type'],
                    'excerpt' => $post['excerpt'],
                    'body' => implode("\n\n", $body),
                    'image_path' => $post['image_path'],
                    'status' => 'terbit',
                    'published_at' => Carbon::parse($post['date'])->setTime(8, 0),
                ]
            );
        }
    }
}
