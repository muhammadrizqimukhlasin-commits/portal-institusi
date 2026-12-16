# Sistem Desain Portal Politeknik Negeri Banjarmasin (Poliban)

Dokumen ini merupakan referensi sistem desain dari proyek Stitch **`portal-institusi`** (`Portal Poliban — Sistem Desain`) beserta implementasi visual pada 6 halaman HTML dan tangkapan layar di folder `design/`.

---

## 1. Ringkasan Gaya & Berkas Referensi

Portal Poliban mengusung gaya **futuristik gelap (*dark mode*) yang bersih, resmi, dan presisi**. Permukaan hitam-obsidian dan biru navy tua dipadukan dengan aksen emas metalik serta tipografi geometris modern untuk mencerminkan institusi pendidikan tinggi vokasi yang profesional dan berdaya saing.

| Halaman | Berkas HTML | Tangkapan Layar | Ukuran Kanvas |
| :--- | :--- | :--- | :--- |
| 1. Beranda Portal Poliban | `design/01-beranda.html` | `design/01-beranda.png` | `1280 × 4068 px` |
| 2. Daftar & Detail Berita | `design/02-daftar-dan-detail-berita.html` | `design/02-daftar-dan-detail-berita.png` | `1280 × 1491 px` |
| 3. Login Admin | `design/03-login-admin.html` | `design/03-login-admin.png` | `1280 × 1024 px` |
| 4. Dashboard Admin | `design/04-dashboard-admin.html` | `design/04-dashboard-admin.png` | `1280 × 1024 px` |
| 5. Kelola Berita | `design/05-kelola-berita.html` | `design/05-kelola-berita.png` | `1280 × 1024 px` |
| 6. Kelola Prestasi Mahasiswa | `design/06-kelola-prestasi-mahasiswa.html` | `design/06-kelola-prestasi-mahasiswa.png` | `1280 × 1024 px` |

---

## 2. Warna (*Colors*)

Seluruh 6 layar Stitch menggunakan tema utama **mode gelap (*dark mode*)** dengan permukaan hitam-obsidian (`dark-surface`, `dark-surface-container-lowest`), wadah identitas institusi biru navy tua (`light-primary` / `navy-bg`), dan sorotan utama kuning emas metalik (`gold-accent`). Token mode terang (`light-*`) juga didefinisikan dalam konfigurasi Tailwind sebagai pelengkap.

### A. Warna Identitas & Semantik Inti

| Token Tailwind / Nama | Hex | Penggunaan Utama |
| :--- | :--- | :--- |
| `navy-bg` / `light-primary` | `#06122B` | Latar Top Utility Bar, Hero Slider, Sidebar Admin, Footer, tombol aksi utama (`button-primary`) |
| `on-navy-bg` / `light-on-primary` | `#FFFFFF` | Teks dan ikon di atas latar `navy-bg` / `light-primary` |
| `light-primary-container` / `dark-primary-container` | `#0E234D` | Wadah aksen biru tua, hover tombol utama, border pemisah di area navy |
| `light-on-primary-container` / `dark-on-primary-container` | `#DCE7FF` | Judul sorotan di panel gelap, tautan sekunder di sidebar/navbar/footer |
| `gold-accent` / `dark-secondary` | `#F5C431` | Aksen utama: CTA sekunder (`button-secondary`), menu sidebar aktif, indikator slide, garis aksen atas/bawah, label seksi |
| `on-gold-accent` / `dark-on-secondary` | `#1C1400` | Teks kontras tinggi di atas latar `gold-accent` |
| `dark-secondary-container` | `#D29900` | Wadah aksen emas sekunder pada mode gelap |
| `success` | `#15803D` | Warna status berhasil |
| `success-container` | `#DCFCE7` | Latar badge status `"Terbit"` dan `"Akreditasi Baik Sekali"` / `"Akreditasi Unggul"` |
| `on-success-container` | `#14532D` | Teks di atas `success-container` |
| `warning` | `#B45309` | Warna status peringatan |
| `warning-container` | `#FEF3C7` | Latar badge status `"Draf"` |
| `on-warning-container` | `#78350F` | Teks di atas `warning-container` |
| `light-error` | `#BA1A1A` | Tombol destruktif (`button-destructive`) pada mode terang |
| `light-error-container` | `#FFDAD6` | Latar badge error/arsip |
| `light-on-error-container` | `#93000A` | Teks di atas `light-error-container` |

### B. Permukaan & Teks Mode Gelap (Tema Aktif 6 Layar)

| Token Tailwind | Hex | Penggunaan Utama |
| :--- | :--- | :--- |
| `dark-background` / `dark-surface` | `#070A12` | Latar dasar halaman publik & area kerja utama admin |
| `dark-surface-dim` | `#05070D` | Permukaan terdalam |
| `dark-surface-container-lowest` | `#0D1322` | Permukaan kartu, navbar lengket, top admin header, tabel, form panel, modal |
| `dark-surface-container-low` | `#121A2E` | Seksi berselang-seling (mis. Program Studi), header tabel (`thead`), hover baris tabel |
| `dark-surface-container` | `#162038` | Permukaan kontainer tingkat menengah |
| `dark-surface-container-high` | `#1E2A45` | Permukaan kontainer tingkat tinggi |
| `dark-surface-container-highest` | `#273554` | Permukaan kontainer tertinggi |
| `dark-surface-bright` / `dark-surface-variant` | `#1E293B` | Permukaan varian |
| `dark-on-background` / `dark-on-surface` | `#F1F5F9` | Teks utama di atas permukaan gelap |
| `dark-on-surface-variant` | `#CBD5E1` | Teks deskripsi, metadata, placeholder input, ikon sekunder |
| `dark-outline` | `#94A3B8` | Garis tepi kontras tinggi |
| `dark-outline-variant` | `#24324D` | Garis tepi halus `1px` untuk kartu, input, tabel, dan pembatas seksi |
| `dark-primary` | `#93C5FD` | Aksen primer mode gelap |
| `dark-error` | `#FFB4AB` | Teks error mode gelap |
| `dark-error-container` | `#93000A` | Wadah error mode gelap |
| `dark-on-error-container` | `#FFDAD6` | Teks di atas `dark-error-container` |

### C. Permukaan & Teks Mode Terang (Token Pelengkap)

| Token Tailwind | Hex | Penggunaan |
| :--- | :--- | :--- |
| `light-background` / `light-surface` | `#F7F9FC` | Latar utama mode terang |
| `light-surface-container-lowest` | `#FFFFFF` | Permukaan kartu mode terang |
| `light-surface-container-low` | `#EEF2F8` | Header tabel & baris terpilih mode terang |
| `light-surface-container` | `#E6ECF5` | Wadah standar mode terang |
| `light-surface-container-high` | `#DCE4F0` | Wadah tinggi mode terang |
| `light-surface-container-highest` | `#D1DCEB` | Wadah tertinggi mode terang |
| `light-on-background` / `light-on-surface` | `#0F172A` | Teks utama mode terang |
| `light-on-surface-variant` | `#475569` | Teks sekunder mode terang |
| `light-outline` | `#64748B` | Garis tepi mode terang |
| `light-outline-variant` | `#CBD5E1` | Garis pemisah & border kartu/input mode terang |
| `light-secondary` | `#7A5900` | Teks aksen emas gelap di mode terang |
| `light-secondary-container` | `#F5C431` | Badge kategori/status (`Nasional`, `Prestasi`, `Penerimaan Mahasiswa Baru`) |
| `light-on-secondary-container` | `#1C1400` | Teks di atas `light-secondary-container` |

### D. Pola Latar Teknis (`.tech-grid`)

Digunakan pada **Hero Slider**, **halaman Login Admin**, dan **Admin Sidebar** di atas latar `bg-light-primary` (`#06122B`):
- **Login Admin:** garis kisi `rgba(245, 196, 49, 0.08)` ukuran `36px × 36px`.
- **Dashboard & Kelola Admin (Sidebar):** garis kisi `rgba(245, 196, 49, 0.06)` ukuran `28px × 28px`.

---

## 3. Font & Tipografi (*Typography*)

Menggunakan Google Fonts dengan 3 keluarga huruf utama plus ikon **Material Symbols Outlined**:

| Peran Token | Font Family | Karakteristik & Penggunaan |
| :--- | :--- | :--- |
| `font-display`, `font-headline` | `"Sora", sans-serif` | Judul utama hero, heading seksi, judul halaman & modal (bobot `500`, `600`, `700`) |
| `font-title`, `font-body`, `font-label` | `"Instrument Sans", sans-serif` | Subjudul, paragraf artikel, label formulir, tombol, navigasi, sel tabel (bobot `400`, `500`, `600`, `700`) |
| `font-mono` | `"Red Hat Mono", monospace` | Angka tabular, kode NIM/NIP, metadata tanggal bila menggunakan monospace (bobot `500`) |
| Ikon | `Material Symbols Outlined` | Ikon UI (`wght 100..700`, `1em`, `vertical-align: middle`) |

### Skala Ukuran & Token Tipografi (`data-design-text-token`)

| Token | Font Family | Ukuran | Line Height | Letter Spacing | Bobot |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Sora | `48px` | `56px` | `-0.75px` | `600` |
| `display-lg-mobile` | Sora | `32px` | `40px` | `-0.5px` | `600` |
| `display-md` | Sora | `36px` | `44px` | `-0.5px` | `600` |
| `display-md-mobile` | Sora | `28px` | `36px` | `-0.25px` | `600` |
| `headline-lg` | Sora | `32px` | `40px` | `-0.4px` | `600` |
| `headline-md` | Sora | `24px` | `32px` | `-0.2px` | `600` |
| `headline-sm` | Sora | `20px` | `28px` | `0px` | `600` |
| `title-lg` | Instrument Sans | `18px` | `26px` | `0px` | `600` |
| `title-md` | Instrument Sans | `16px` | `24px` | `0px` | `600` |
| `body-lg` | Instrument Sans | `16px` | `26px` | `0px` | `400` |
| `body-md` | Instrument Sans | `14px` | `22px` | `0px` | `400` |
| `body-sm` | Instrument Sans | `12px` | `18px` | `0.1px` | `400` |
| `label-lg` | Instrument Sans | `14px` | `20px` | `0.1px` | `600` |
| `label-md` | Instrument Sans | `12px` | `16px` | `0.2px` | `600` |
| `label-sm` | Instrument Sans | `11px` | `16px` | `0.3px` | `600` |
| `mono-md` | Red Hat Mono | `13px` | `18px` | `0px` | `500` |

> **Catatan keterbacaan:** Angka statistik KPI dan tanggal tabel menggunakan kelas utilitas `tabular-nums`.

---

## 4. Jarak, Tata Letak, Bentuk & Gerakan

### A. Skala Spasi (`spacing`)

Mengikuti kelipatan `4px` dan `8px`:

| Token | Nilai | Penggunaan Umum |
| :--- | :--- | :--- |
| `xs` | `4px` | Jarak internal badge (`py-xs`), celah label-input (`gap-xs`), padding utilitas atas |
| `sm` | `8px` | Padding vertikal tombol/input (`py-sm`), padding horizontal badge (`px-sm`), jarak ikon-teks (`gap-sm`) |
| `md` | `16px` | Padding horizontal input/tabel (`px-md`), jarak antar elemen form (`gap-md`), padding navbar (`py-md`) |
| `lg` | `24px` | Padding kartu (`p-lg`), padding horizontal wadah (`px-lg`), jarak kolom grid (`gap-lg`), tombol horizontal (`px-lg`) |
| `xl` | `32px` | Padding area kerja admin & form panel (`p-xl`, `px-xl`), jarak antar seksi konten (`gap-xl`) |
| `2xl` | `48px` | Padding vertikal hero slide (`py-2xl`), jarak antar kolom lebar (`gap-2xl`), padding atas footer (`pt-2xl`) |
| `3xl` | `64px` | Spasi vertikal ekstra besar |
| `section` | `72px` | Padding vertikal setiap seksi utama beranda (`py-section`) |

### B. Pola Tata Letak (*Layout*)

1. **Halaman Publik (`01-beranda`, `02-daftar-dan-detail-berita`):**
   - Wadah terpusat maksimum `1280px` (`max-w-7xl mx-auto px-lg`).
   - Grid `12` kolom (`grid-cols-12`):
     - **Hero Slider:** teks `col-span-7`, visual `col-span-5` (`min-h-[480px]`, `gap-xl`).
     - **Sambutan Pimpinan:** foto `col-span-4`, sambutan `col-span-8` (`gap-2xl`).
     - **Berita & Pengumuman (Beranda):** berita `col-span-8` (grid internal 2 kolom), pengumuman `col-span-4` (`gap-xl`).
     - **Program Studi:** grid `3` kolom (`grid-cols-3 gap-lg`).
     - **Fasilitas & Prestasi Mahasiswa:** masing-masing `col-span-6` (`gap-2xl`).
     - **Testimoni:** grid `3` kolom (`grid-cols-3 gap-lg`).
     - **Daftar & Detail Berita:** artikel detail `col-span-8`, daftar berita sidebar `col-span-4` (`gap-xl`).
2. **Halaman Login Admin (`03-login-admin`):**
   - Latar penuh `min-h-screen bg-light-primary tech-grid`, garis aksen atas `h-1 bg-gold-accent`.
   - Kartu login terpusat `max-w-md w-full rounded-lg p-xl border border-gold-accent/40 border-t-4 border-t-gold-accent shadow-xl`.
3. **Panel Admin (`04-dashboard-admin`, `05-kelola-berita`, `06-kelola-prestasi-mahasiswa`):**
   - Tata letak flex 2 kolom:
     - **Sidebar kiri tetap:** lebar `256px` (`w-64 min-h-screen shrink-0`), latar `bg-light-primary tech-grid`, garis kanan `border-r-2 border-gold-accent/40`.
     - **Area kerja kanan fleksibel:** `flex-1 flex flex-col min-w-0`, header atas `px-xl py-md`, konten utama `p-xl flex flex-col gap-xl`.
   - **Dashboard Admin:** baris KPI `grid-cols-4 gap-lg`, baris tabel terbaru `grid-cols-12 gap-xl` (Berita `col-span-7`, Prestasi `col-span-5`).
   - **Kelola Berita & Kelola Prestasi:** `grid-cols-12 gap-xl` — tabel data di kiri (`col-span-7`) dan panel form di kanan (`col-span-5`).

### C. Radius Sudut (*Shapes / borderRadius*)

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `rounded-sm` | `4px` | Sudut kecil / elemen mikro |
| `rounded` (`DEFAULT`) | `8px` | Tombol, input formulir, item menu sidebar, kotak ikon kecil |
| `rounded-md` | `12px` | Kartu berita, kartu prodi, kartu KPI, kontainer tabel, panel form |
| `rounded-lg` | `16px` | Kartu login admin, panel hero / gambar fitur besar |
| `rounded-xl` | `20px` | Kontainer besar opsional |
| `rounded-full` | `9999px` | Badge status/kategori, avatar inisial (`HP`), indikator titik slider |

### D. Elevasi & Transisi (*Elevation & Motion*)

- **Elevasi:** Mengandalkan perbedaan lapis tonal (`#070A12` → `#0D1322` → `#121A2E`) dan garis tepi `1px` `border-dark-outline-variant` (`#24324D`) alih-alih bayangan berat; navbar lengket solid (`sticky top-0 z-40`, tanpa `backdrop-blur`). Kartu login memakai `shadow-xl` dan border aksen emas atas `border-t-4 border-t-gold-accent`.
- **Transisi:**
  - `duration-state-change`: `150ms` (`ease-out`) untuk hover tombol, tautan navigasi, border kartu, dan baris tabel.
  - `duration-surface-enter`: `250ms` (`cubic-bezier(0.2, 0, 0, 1)`) untuk kemunculan panel/slide.
  - `duration-surface-exit`: `150ms` (`cubic-bezier(0.3, 0, 1, 1)`) untuk penutupan permukaan.

---

## 5. Komponen (*Components*)

Daftar komponen kanonik yang teridentifikasi melalui atribut `data-component-id` dan penanda `<!-- COMPONENT: ... -->` pada 6 halaman Stitch:

### A. Badge (`badge`)

| Varian (`data-component-variant`) | Kelas Inti | Contoh Penggunaan |
| :--- | :--- | :--- |
| `status` (`badge-status`) | `inline-flex items-center px-sm py-xs rounded-full bg-light-secondary-container text-light-on-secondary-container` | Kategori `"Prestasi"`, `"Kerja Sama"`, `"Nasional"`, `"Penerimaan Mahasiswa Baru"` |
| `success` (`badge-success`) | `inline-flex items-center px-sm py-xs rounded-full bg-success-container text-on-success-container` | Status `"Terbit"`, `"Akreditasi Baik Sekali"`, `"Akreditasi Unggul"` |
| `warning` (`badge-warning`) | `inline-flex items-center px-sm py-xs rounded-full bg-warning-container text-on-warning-container` | Status `"Draf"`, `"Prodi Unggulan"` |
| `error` (`badge-error`) | `inline-flex items-center px-sm py-xs rounded-full bg-light-error-container text-light-on-error-container` | Status `"Arsip"` (tersedia di sistem desain) |
| `numeric` / `dot` | `rounded-full` (`min-w-[20px] h-5` / `w-2.5 h-2.5 bg-gold-accent`) | Penghitung / penanda aktivitas |

### B. Button (`button`)

| Varian (`data-component-variant`) | Kelas Inti | Contoh Penggunaan |
| :--- | :--- | :--- |
| `primary` (`button-primary`) | `px-lg py-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:ring-2 focus-visible:ring-gold-accent` | `"Masuk ke Dasbor"`, `"Simpan Berita"`, `"Simpan Prestasi"` |
| `secondary` (`button-secondary`) | `px-lg py-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg hover:opacity-90` | `"Pendaftaran SPMB"`, `"Jelajahi Program Studi"` |
| `tertiary` (`button-tertiary`) | `px-lg py-sm rounded border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-surface font-label text-label-lg` (atau varian terang) | `"Lihat Semua Berita"`, `"Baca Berita Kampus"`, `"Batal"`, `"Reset"` |
| `with-icon` (`button-with-icon`) | Tombol `primary` dengan ikon Material Symbol di kiri (`gap-xs` / `gap-sm`) | `"+ Tambah Berita"`, `"+ Berita Baru"`, `"+ Tambah Prestasi"` |
| `icon` (`button-icon`) | `inline-flex items-center justify-center w-8/9 h-8/9 rounded border border-dark-outline-variant` | Tombol ikon Edit (`edit`) & Hapus (`delete`) pada baris tabel admin, kontrol prev/next slider |

### C. Card (`card`)

| Varian (`data-component-variant`) | Kelas Inti | Penggunaan |
| :--- | :--- | :--- |
| `elevated` (`card-elevated`) | `bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col gap-sm` | Kartu KPI Dashboard Admin (`148`, `64`, `12`, `42.850`), kartu Testimoni, blok Pengumuman |
| `action` (`card-action`) | `bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col justify-between gap-md` | Kartu Program Studi dengan badge akreditasi, deskripsi singkat, dan footer `"Detail Prodi"` |
| `interactive` (`card-interactive`) | `group bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden hover:border-gold-accent transition-colors` | Kartu Berita Terbaru di Beranda dan daftar berita di sidebar halaman Detail Berita |

### D. Input Field (`input-field`)

| Varian | Struktur & Kelas Inti | Penggunaan |
| :--- | :--- | :--- |
| `text` / `password` / `select` / `textarea` (`input-field-text`) | `<label class="flex flex-col gap-xs w-full">` + label `text-label-md` + input `px-md py-sm rounded border border-dark-outline-variant bg-dark-surface-container-lowest text-body-md text-dark-on-surface focus:ring-2 focus:ring-gold-accent` | Form Login, Form Kelola Berita, Form Kelola Prestasi Mahasiswa |
| `with-icon` (`input-field-icon`) | Input teks dengan ikon `material-symbols-outlined` posisi `absolute left-3` dan padding `pl-10 pr-md` | Kolom pencarian (`"Cari judul berita..."`, `"Cari berita..."`, `"Cari mahasiswa atau lomba..."`) & Email Institusi |

### E. Table (`table`)

| Varian | Struktur & Kelas Inti | Penggunaan |
| :--- | :--- | :--- |
| `standard` (`table-standard`) | Wadah `bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden`, `thead` berlatar `bg-dark-surface-container-low border-b border-dark-outline-variant`, baris `divide-y divide-dark-outline-variant hover:bg-dark-surface-container-low` | Tabel ringkas Berita Terbaru di Dashboard Admin |
| `interactive` (`table-interactive`) | Sama dengan `standard` ditambah kolom aksi (tombol edit & hapus) serta `aria-sort` pada header kolom | Tabel Kelola Berita & Tabel Kelola Prestasi Mahasiswa |

### F. Komponen Struktural Halaman

1. **Top Utility Bar (Publik):** Bilah informasi kontak telepon & email (`(0511) 3305052`, `humas@poliban.ac.id`) serta tautan cepat `Sistem Informasi` dan `Portal Admin` (`bg-light-primary py-xs`).
2. **Primary Navbar (Publik):** Header lengket (`sticky top-0 z-40`), logo ikon `school` berbingkai emas + nama institusi, 6 menu navigasi horizontal (`Beranda`, `Profil`, `Program Studi`, `Berita`, `Fasilitas`, `Prestasi`), dan tombol CTA `Pendaftaran SPMB`.
3. **Hero Slider (Beranda):** 2 slide dengan latar `bg-light-primary tech-grid`, garis aksen bawah `border-b-2 border-gold-accent`, kontrol dot indikator dan tombol panah kiri/kanan.
4. **Admin Sidebar (Admin):** Bilah sisi tetap `w-64` dengan branding `Admin Poliban`, 5 menu utama (`Dashboard`, `Kelola Berita`, `Kelola Prestasi`, `Pengumuman`, `Program Studi`) di mana item aktif memakai `bg-gold-accent text-on-gold-accent`, serta tautan bawah `Lihat Portal Publik` dan `Keluar`.
5. **Top Admin Header (Admin):** Judul halaman + deskripsi singkat di kiri; tombol aksi utama (`+ Tambah Berita` / `+ Berita Baru` / `+ Tambah Prestasi`) dan profil pengguna avatar `HP` (`Humas Poliban — Administrator`) di kanan.
6. **Footer Publik:** Latar `bg-light-primary` dengan garis atas `border-t-4 border-gold-accent`, memuat alamat kampus, kolom tautan `Sistem Informasi Akademik & Layanan` (SIMAK Poliban, E-Learning Vokasi, Perpustakaan Digital, SISTER Kemendikbud, Tracer Study Alumni, Jurnal & LPPM), serta `Tautan Cepat Portal`.
