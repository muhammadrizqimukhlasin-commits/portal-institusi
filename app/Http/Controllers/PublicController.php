<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home(): View
    {
        $posts = $this->formattedPosts();

        return view('pages.home', [
            'heroSlides' => $this->heroSlides(),
            'leader' => $this->leader(),
            'latestNews' => $posts->where('type', 'berita')->take(2)->values()->all(),
            'announcements' => $posts->where('type', 'pengumuman')->take(4)->values()->all(),
            'studyPrograms' => $this->studyProgramList(),
            'facilities' => $this->facilityList(),
            'achievements' => $this->achievements(),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profile(): View
    {
        return view('pages.profile', [
            'leader' => $this->leader(),
            'vision' => 'Menjadi perguruan tinggi vokasi unggul, adaptif, dan berdaya saing global yang berkontribusi pada pembangunan daerah dan nasional.',
            'missions' => [
                'Menyelenggarakan pendidikan vokasi berbasis kompetensi dan praktik industri.',
                'Mengembangkan riset terapan dan inovasi yang bermanfaat bagi masyarakat.',
                'Memperkuat kemitraan strategis dengan dunia usaha dan dunia industri.',
                'Meningkatkan kompetensi dosen, tenaga kependidikan, dan mahasiswa secara berkelanjutan.',
                'Menyelenggarakan tata kelola institusi yang transparan, akuntabel, dan melayani.',
            ],
        ]);
    }

    public function studyPrograms(): View
    {
        return view('pages.study-programs', [
            'studyPrograms' => $this->studyProgramList(),
        ]);
    }

    public function facilities(): View
    {
        return view('pages.facilities', [
            'facilities' => $this->facilityList(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $posts = collect($this->posts());

        if ($query !== '') {
            $needle = Str::lower($query);

            $posts = $posts->filter(function (array $post) use ($needle): bool {
                return Str::contains(Str::lower($post['title']), $needle)
                    || Str::contains(Str::lower($post['category']), $needle)
                    || Str::contains(Str::lower($post['excerpt']), $needle);
            });
        }

        $posts = $posts
            ->sortByDesc('date')
            ->map(fn (array $post): array => $this->formatPost($post))
            ->values();

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 6;

        $paginator = new LengthAwarePaginator(
            $posts->forPage($currentPage, $perPage)->values()->all(),
            $posts->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url()]
        );

        $paginator->withQueryString();

        return view('pages.news.index', [
            'posts' => $paginator,
            'query' => $query,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $rawPosts = collect($this->posts())->sortByDesc('date')->values();
        $rawPost = $rawPosts->firstWhere('slug', $slug);

        abort_if($rawPost === null, 404);

        $post = $this->formatPost($rawPost);

        $related = $rawPosts
            ->where('slug', '!=', $slug)
            ->sortByDesc(fn (array $item): bool => $item['category'] === $post['category'])
            ->take(4)
            ->map(fn (array $item): array => $this->formatPost($item))
            ->values()
            ->all();

        return view('pages.news.show', [
            'post' => $post,
            'relatedPosts' => $related,
        ]);
    }

    private function formattedPosts(): Collection
    {
        return collect($this->posts())
            ->sortByDesc('date')
            ->map(fn (array $post): array => $this->formatPost($post))
            ->values();
    }

    private function formatPost(array $post): array
    {
        $date = Carbon::parse($post['date'])->locale('id');

        $post['date_formatted'] = $date->translatedFormat('d F Y');
        $post['date_short'] = $date->translatedFormat('d M Y');

        return $post;
    }

    private function heroSlides(): array
    {
        return [
            [
                'badge' => 'PENERIMAAN MAHASISWA BARU 2026/2027',
                'title' => 'Mencetak Tenaga Vokasi Profesional untuk Masa Depan Industri',
                'description' => 'Politeknik Negeri Banjarmasin menghadirkan kurikulum berbasis praktik industri 70% dengan dukungan laboratorium terpadu dan mitra kerja nasional.',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Gedung Kampus Politeknik Negeri Banjarmasin',
                'primary_label' => 'Jelajahi Program Studi',
                'primary_url' => route('study-programs'),
                'secondary_label' => 'Baca Berita Kampus',
                'secondary_url' => route('news.index'),
            ],
            [
                'badge' => 'PRESTASI NASIONAL 2026',
                'title' => 'Tim Robotik Poliban Raih Medali Emas Kontes Robot Indonesia',
                'description' => 'Inovasi robot otonom karya mahasiswa Jurusan Teknik Elektro kembali mengharumkan nama Kalimantan Selatan di tingkat nasional.',
                'image' => 'images/berita_robotik.jpg',
                'image_alt' => 'Tim Robotik Poliban di Laboratorium',
                'primary_label' => 'Lihat Prestasi Mahasiswa',
                'primary_url' => route('home').'#prestasi',
                'secondary_label' => null,
                'secondary_url' => null,
            ],
        ];
    }

    private function leader(): array
    {
        return [
            'name' => 'Joni Riadi, S.S.T., M.T.',
            'position' => 'Direktur Politeknik Negeri Banjarmasin',
            'image' => 'images/sambutan_direktur.jpg',
            'image_alt' => 'Direktur Politeknik Negeri Banjarmasin',
            'label' => 'Sambutan Direktur',
            'title' => 'Membangun Ekosistem Pendidikan Vokasi yang Adaptif dan Berdampak',
            'quote' => 'Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai perguruan tinggi vokasi terkemuka di Kalimantan Selatan, kami terus memperkuat sinergi bersama dunia usaha dan industri agar setiap lulusan siap berkarya dan berinovasi.',
            'message' => 'Dengan dukungan lima jurusan unggulan, sertifikasi kompetensi bertaraf nasional, serta fasilitas laboratorium modern, Poliban berkomitmen melahirkan insan vokasi yang berintegritas dan berdaya saing global.',
            'stats' => [
                ['value' => '5.420+', 'label' => 'Mahasiswa Aktif'],
                ['value' => '18', 'label' => 'Program Studi'],
            ],
        ];
    }

    private function posts(): array
    {
        return [
            [
                'slug' => 'jadwal-pengisian-krs-semester-genap-ta-2026-2027',
                'title' => 'Jadwal Pengisian KRS Semester Genap TA 2026/2027',
                'category' => 'Akademik',
                'type' => 'pengumuman',
                'badge_variant' => 'warning',
                'date' => '2026-12-16',
                'author' => 'Bagian Akademik',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Gedung kampus Politeknik Negeri Banjarmasin',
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
                'badge_variant' => 'status',
                'date' => '2026-12-14',
                'author' => 'Humas Poliban',
                'image' => 'images/berita_robotik.jpg',
                'image_alt' => 'Tim Robotik Poliban di Laboratorium',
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
                'badge_variant' => 'success',
                'date' => '2026-12-12',
                'author' => 'Bagian Kemahasiswaan',
                'image' => 'images/prestasi_mahasiswa.jpg',
                'image_alt' => 'Mahasiswa Poliban berprestasi',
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
                'badge_variant' => 'status',
                'date' => '2026-12-11',
                'author' => 'Humas Poliban',
                'image' => 'images/berita_mou.jpg',
                'image_alt' => 'Penandatanganan kerja sama industri',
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
                'badge_variant' => 'status',
                'date' => '2026-12-08',
                'author' => 'Panitia Wisuda',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Gedung kampus Politeknik Negeri Banjarmasin',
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
                'badge_variant' => 'success',
                'date' => '2026-12-07',
                'author' => 'Humas Poliban',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Laboratorium Terpadu Politeknik Negeri Banjarmasin',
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
                'badge_variant' => 'status',
                'date' => '2026-12-03',
                'author' => 'Career Center Poliban',
                'image' => 'images/berita_mou.jpg',
                'image_alt' => 'Penandatanganan kerja sama industri',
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
                'badge_variant' => 'status',
                'date' => '2026-12-02',
                'author' => 'Humas Poliban',
                'image' => 'images/prestasi_mahasiswa.jpg',
                'image_alt' => 'Mahasiswa Poliban mengikuti pelatihan kompetensi',
                'excerpt' => 'Pelatihan sertifikasi BNSP membekali mahasiswa dengan keterampilan kerja dan sertifikat kompetensi resmi.',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Sebanyak 450 mahasiswa Politeknik Negeri Banjarmasin mengikuti pelatihan sertifikasi kompetensi yang diselenggarakan bekerja sama dengan Lembaga Sertifikasi Profesi (LSP) berlisensi BNSP.'],
                    ['type' => 'paragraph', 'text' => 'Skema sertifikasi yang tersedia meliputi bidang jaringan komputer, pemrograman, desain grafis, konstruksi bangunan, akuntansi, dan instalasi listrik industri.'],
                    ['type' => 'quote', 'text' => 'Sertifikat kompetensi menjadi nilai tambah bagi lulusan vokasi dalam menghadapi seleksi kerja dan pengakuan keahlian di dunia industri.'],
                    ['type' => 'paragraph', 'text' => 'Rangkaian pelatihan dilaksanakan di laboratorium dan bengkel masing-masing jurusan, kemudian dilanjutkan dengan uji kompetensi oleh asesor BNSP.'],
                ],
            ],
        ];
    }

    private function studyProgramList(): array
    {
        return [
            [
                'slug' => 'd4-teknik-informatika',
                'name' => 'D4 Teknik Informatika',
                'department' => 'Jurusan Teknik Elektro',
                'accreditation' => 'Akreditasi Baik Sekali',
                'badge_variant' => 'success',
                'icon' => 'terminal',
                'description' => 'Pengembangan perangkat lunak enterprise, komputasi awan, dan kecerdasan buatan terapan.',
                'duration' => '8 Semester',
                'degree' => 'S.Tr.Kom',
            ],
            [
                'slug' => 'd3-teknik-sipil',
                'name' => 'D3 Teknik Sipil',
                'department' => 'Jurusan Teknik Sipil & Kebumian',
                'accreditation' => 'Akreditasi Unggul',
                'badge_variant' => 'success',
                'icon' => 'engineering',
                'description' => 'Perancangan konstruksi bangunan gedung, jalan raya, dan manajemen proyek infrastruktur.',
                'duration' => '6 Semester',
                'degree' => 'A.Md.T',
            ],
            [
                'slug' => 'd4-akuntansi-lembaga-keuangan-syariah',
                'name' => 'D4 Akuntansi Lembaga Keuangan Syariah',
                'department' => 'Jurusan Akuntansi',
                'accreditation' => 'Akreditasi Baik Sekali',
                'badge_variant' => 'success',
                'icon' => 'account_balance',
                'description' => 'Audit keuangan, perpajakan digital, dan tata kelola perbankan syariah modern.',
                'duration' => '8 Semester',
                'degree' => 'S.Tr.Ak',
            ],
            [
                'slug' => 'd3-teknik-mesin',
                'name' => 'D3 Teknik Mesin',
                'department' => 'Jurusan Teknik Mesin',
                'accreditation' => 'Akreditasi Baik Sekali',
                'badge_variant' => 'success',
                'icon' => 'precision_manufacturing',
                'description' => 'Perawatan mesin industri, manufaktur CNC, dan sistem otomasi alat berat.',
                'duration' => '6 Semester',
                'degree' => 'A.Md.T',
            ],
            [
                'slug' => 'd4-bisnis-digital',
                'name' => 'D4 Bisnis Digital',
                'department' => 'Jurusan Administrasi Bisnis',
                'accreditation' => 'Prodi Unggulan',
                'badge_variant' => 'status',
                'icon' => 'storefront',
                'description' => 'Strategi pemasaran digital, analitika e-commerce, dan kewirausahaan berbasis teknologi.',
                'duration' => '8 Semester',
                'degree' => 'S.Tr.Bns',
            ],
            [
                'slug' => 'd3-teknik-listrik',
                'name' => 'D3 Teknik Listrik',
                'department' => 'Jurusan Teknik Elektro',
                'accreditation' => 'Akreditasi Baik Sekali',
                'badge_variant' => 'success',
                'icon' => 'bolt',
                'description' => 'Instalasi tenaga listrik industri, sistem kendali PLC, dan pembangkit energi terbarukan.',
                'duration' => '6 Semester',
                'degree' => 'A.Md.T',
            ],
        ];
    }

    private function facilityList(): array
    {
        return [
            [
                'name' => 'Laboratorium Terpadu & Bengkel Praktik',
                'icon' => 'science',
                'location' => 'Gedung Laboratorium Terpadu',
                'description' => 'Laboratorium komputer, elektronika, energi terbarukan, dan bengkel manufaktur untuk praktik mahasiswa.',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'icon' => 'local_library',
                'location' => 'Gedung Perpustakaan',
                'description' => 'Koleksi buku vokasi, jurnal nasional, dan akses repositori digital yang dapat diakses kapan saja.',
            ],
            [
                'name' => 'Kampus Terintegrasi',
                'icon' => 'wifi',
                'location' => 'Seluruh area kampus',
                'description' => 'Jaringan internet kampus, ruang kelas multimedia, dan sistem informasi akademik terpadu.',
            ],
            [
                'name' => 'Gedung Serbaguna',
                'icon' => 'apartment',
                'location' => 'Auditorium Utama',
                'description' => 'Ruang auditorium untuk kuliah umum, wisuda, seminar nasional, dan kegiatan kemahasiswaan.',
            ],
            [
                'name' => 'Inkubator Bisnis & Career Center',
                'icon' => 'handshake',
                'location' => 'Gedung Administrasi',
                'description' => 'Pendampingan kewirausahaan mahasiswa, layanan karier, dan penghubung dengan mitra industri.',
            ],
            [
                'name' => 'Area Olahraga & Kegiatan Mahasiswa',
                'icon' => 'sports_soccer',
                'location' => 'Kompleks Kemahasiswaan',
                'description' => 'Lapangan olahraga, ruang organisasi mahasiswa, dan area kegiatan seni serta pengembangan bakat.',
            ],
        ];
    }

    private function achievements(): array
    {
        return [
            [
                'title' => 'KMIPN VI — Keamanan Siber',
                'rank' => 'Juara 1',
                'year' => '2026',
                'student' => 'Ahmad Fauzan & Tim',
                'program' => 'D4 Teknik Informatika',
                'level' => 'Nasional',
                'badge_variant' => 'status',
            ],
            [
                'title' => 'Kontes Jembatan Indonesia',
                'rank' => 'Medali Emas',
                'year' => '2026',
                'student' => 'Siti Rahmawati & Tim',
                'program' => 'D3 Teknik Sipil',
                'level' => 'Nasional',
                'badge_variant' => 'status',
            ],
            [
                'title' => 'ASEAN Skills Competition',
                'rank' => 'Best Innovation Award',
                'year' => '2026',
                'student' => 'Muhammad Rizky',
                'program' => 'D3 Teknik Listrik',
                'level' => 'Internasional',
                'badge_variant' => 'neutral',
            ],
        ];
    }

    private function testimonials(): array
    {
        return [
            [
                'quote' => 'Porsi praktikum di laboratorium jaringan dan proyek akhir berbasis kasus nyata membuat saya langsung siap bekerja sebagai Cloud Engineer setelah lulus.',
                'name' => 'Nadia Putri Lestari, S.Tr.Kom',
                'role' => 'Alumni D4 Teknik Informatika 2024',
            ],
            [
                'quote' => 'Lulusan Poliban memiliki etos kerja lapangan yang kuat dan pemahaman keselamatan kerja yang baik saat menjalani program magang di site kami.',
                'name' => 'Ir. Hendra Wijaya',
                'role' => 'HR Manager PT Borneo Energi Nusantara',
            ],
            [
                'quote' => 'Sertifikasi kompetensi akuntansi syariah yang difasilitasi kampus menjadi nilai tambah besar saat saya mengikuti seleksi pegawai bank daerah.',
                'name' => 'Bagus Pratama, S.Tr.Ak',
                'role' => 'Alumni D4 Akuntansi Syariah 2025',
            ],
        ];
    }
}
