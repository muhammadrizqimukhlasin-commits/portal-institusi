<footer id="sistem-informasi" class="scroll-mt-24 bg-light-primary text-light-on-primary pt-2xl pb-lg border-t-4 border-gold-accent">
    <div class="max-w-7xl mx-auto px-md sm:px-lg grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-xl pb-xl border-b border-light-primary-container">
        <div class="lg:col-span-4 flex flex-col gap-md">
            <a href="{{ route('home') }}" class="flex items-center gap-sm">
                <span class="w-10 h-10 shrink-0 rounded bg-light-primary-container flex items-center justify-center border border-gold-accent">
                    <span class="material-symbols-outlined text-headline-sm text-gold-accent" aria-hidden="true">school</span>
                </span>
                <span class="font-title text-title-lg text-light-on-primary">Politeknik Negeri Banjarmasin</span>
            </a>
            <p class="font-body text-body-md text-light-on-primary-container text-pretty">
                Jl. Brigjen H. Hasan Basri, Kayutangi, Banjarmasin Utara, Kalimantan Selatan 70123.
            </p>
            <p class="font-body text-body-sm text-light-on-primary-container tabular-nums">
                Telp: (0511) 3305052 &bull; Email: humas@poliban.ac.id
            </p>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-sm">
            <h3 class="font-title text-title-md text-gold-accent mb-xs">Sistem Informasi Akademik &amp; Layanan</h3>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-sm font-body text-body-md text-light-on-primary-container">
                <li><a href="{{ route('home') }}#sistem-informasi" class="hover:text-gold-accent transition-colors duration-150">SIMAK Poliban</a></li>
                <li><a href="{{ route('home') }}#sistem-informasi" class="hover:text-gold-accent transition-colors duration-150">E-Learning Vokasi</a></li>
                <li><a href="{{ route('home') }}#sistem-informasi" class="hover:text-gold-accent transition-colors duration-150">Perpustakaan Digital</a></li>
                <li><a href="{{ route('home') }}#sistem-informasi" class="hover:text-gold-accent transition-colors duration-150">SISTER Kemendikbud</a></li>
                <li><a href="{{ route('home') }}#sistem-informasi" class="hover:text-gold-accent transition-colors duration-150">Tracer Study Alumni</a></li>
                <li><a href="{{ route('home') }}#sistem-informasi" class="hover:text-gold-accent transition-colors duration-150">Jurnal &amp; LPPM</a></li>
            </ul>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-sm">
            <h3 class="font-title text-title-md text-gold-accent mb-xs">Tautan Cepat Portal</h3>
            <ul class="flex flex-col gap-xs font-body text-body-md text-light-on-primary-container">
                <li><a href="{{ route('home') }}" class="hover:text-gold-accent transition-colors duration-150">Beranda Portal Poliban</a></li>
                <li><a href="{{ route('profile') }}" class="hover:text-gold-accent transition-colors duration-150">Profil &amp; Visi Misi</a></li>
                <li><a href="{{ route('study-programs') }}" class="hover:text-gold-accent transition-colors duration-150">Informasi Program Studi</a></li>
                <li><a href="{{ route('news.index') }}" class="hover:text-gold-accent transition-colors duration-150">Daftar &amp; Arsip Berita</a></li>
                <li><a href="{{ route('facilities') }}" class="hover:text-gold-accent transition-colors duration-150">Fasilitas Kampus</a></li>
            </ul>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-md sm:px-lg pt-lg flex flex-col sm:flex-row gap-sm sm:items-center sm:justify-between font-body text-body-sm text-light-on-primary-container">
        <span>&copy; 2026 Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi.</span>
        <span>Portal Resmi Perguruan Tinggi Vokasi</span>
    </div>
</footer>
