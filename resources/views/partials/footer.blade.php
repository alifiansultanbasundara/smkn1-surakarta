@php
    $alamatPublik = ($pengaturanGlobal['alamat'] ?? null) && ! str_contains((string) $pengaturanGlobal['alamat'], '[VERIFIKASI]')
        ? $pengaturanGlobal['alamat']
        : 'Surakarta, Jawa Tengah';
    $teleponPublik = ($pengaturanGlobal['telepon'] ?? null) && ! str_contains((string) $pengaturanGlobal['telepon'], '[VERIFIKASI]')
        ? $pengaturanGlobal['telepon']
        : 'Belum dipublikasikan';
    $emailPublik = ($pengaturanGlobal['email'] ?? null) && ! str_contains((string) $pengaturanGlobal['email'], '[VERIFIKASI]')
        ? $pengaturanGlobal['email']
        : 'Belum dipublikasikan';
@endphp

<footer class="bg-brand text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMK N 1 Surakarta" height="44" style="width: auto; height: 44px; object-fit: contain;">
                    <div>
                        <div class="fw-bold fs-5">SMK N 1 Surakarta</div>
                        <div class="small text-white-50">Sekolah Menengah Kejuruan Negeri</div>
                    </div>
                </div>
                <p class="small text-white-50 mb-0">
                    Membangun generasi vokasi yang terampil, berkarakter, dan siap bersaing di dunia kerja maupun berwirausaha.
                </p>
            </div>

            <div class="col-sm-6 col-lg-3">
                <h2 class="h6 fw-bold text-accent mb-3">Tautan Cepat</h2>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li><a href="{{ route('public.beranda') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                    @if(Route::has('public.profil'))
                        <li><a href="{{ route('public.profil') }}" class="text-white-50 text-decoration-none">Profil Sekolah</a></li>
                    @endif
                    @if(Route::has('public.jurusan'))
                        <li><a href="{{ route('public.jurusan') }}" class="text-white-50 text-decoration-none">Kompetensi Keahlian</a></li>
                    @endif
                    @if(Route::has('public.ekskul'))
                        <li><a href="{{ route('public.ekskul') }}" class="text-white-50 text-decoration-none">Ekstrakurikuler</a></li>
                    @endif
                    @if(Route::has('public.bkk'))
                        <li><a href="{{ route('public.bkk') }}" class="text-white-50 text-decoration-none">BKK &amp; Mitra Industri</a></li>
                    @endif
                </ul>
            </div>

            <div class="col-sm-6 col-lg-4">
                <h2 class="h6 fw-bold text-accent mb-3">Kontak Sekolah</h2>
                <ul class="list-unstyled small text-white-50 d-grid gap-2 mb-0">
                    <li><i class="bi bi-geo-alt me-2 text-accent" aria-hidden="true"></i>{{ $alamatPublik }}</li>
                    <li><i class="bi bi-telephone me-2 text-accent" aria-hidden="true"></i>{{ $teleponPublik }}</li>
                    <li><i class="bi bi-envelope me-2 text-accent" aria-hidden="true"></i>{{ $emailPublik }}</li>
                </ul>
            </div>
        </div>

        <hr class="border-light opacity-25 my-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-white-50 gap-2">
            <div>&copy; {{ date('Y') }} SMK N 1 Surakarta. Hak cipta dilindungi.</div>
            <div>Portal Sekolah &amp; Manajemen Akademik</div>
        </div>
    </div>
</footer>
