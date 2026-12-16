
# PRD Portal Institusi Politeknik Negeri Banjarmasin

## 1. Latar belakang dan tujuan
Portal profil resmi Politeknik Negeri Banjarmasin sebagai pusat informasi bagi mahasiswa, calon mahasiswa, dan masyarakat, yang kontennya dikelola oleh admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, dan mitra.
- Editor: mengelola berita dan pengumuman.
- Admin: mengelola seluruh konten dan pengguna.

## 3. Fitur publik
- Beranda (hero slider, sambutan pimpinan, berita, pengumuman, dan testimoni).
- Profil institusi (visi dan misi).
- Program studi.
- Fasilitas kampus.
- Detail dan pencarian berita.
- Footer berisi tautan sistem informasi.
- Informasi prestasi mahasiswa.

## 4. Fitur admin
- Login.
- Dashboard.
- CRUD hero slider.
- CRUD sambutan pimpinan.
- CRUD visi dan misi.
- CRUD berita dan pengumuman.
- CRUD program studi.
- CRUD fasilitas.
- CRUD testimoni.
- CRUD tautan.
- CRUD pengguna.
- CRUD prestasi mahasiswa.

## 5. Hak akses
- Admin: dapat mengakses seluruh modul.
- Editor: hanya dapat mengelola berita dan pengumuman.

## 6. Data
- users
- posts
- pages
- study_programs
- facilities
- hero_slides
- testimonials
- site_links
- achievements

## 7. Kebutuhan non-fungsional
- Tampilan responsif.
- Validasi data di server.
- Perlindungan CSRF.
- Hash password.
- Paginasi.
- Slug unik.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, dan MySQL untuk database lokal.

Kode harus portabel ke PostgreSQL dengan menggunakan Eloquent dan menghindari SQL khusus MySQL.

## 9. Di luar lingkup
- PMB online.
- SIAKAD.
- Sistem pembayaran.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik.
- Editor mendapat respons 403 saat membuka manajemen pengguna.
- Tampilan rapi pada lebar layar 360 px dan 1366 px.
- Admin dapat menambah, mengubah, dan menghapus data prestasi mahasiswa.
- Data prestasi mahasiswa tampil pada halaman publik.
