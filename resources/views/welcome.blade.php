@extends('layouts.app')
@section('content')

<section class="hero-section" id="beranda">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge hero-badge px-3 py-2 mb-3">Sistem Informasi Resmi</span>
                <h1 class="fw-bold mb-3">
                    Selamat Datang di<br />
                    <span class="hero-accent">Dayah Budi</span>
                </h1>
                <p class="hero-sub fs-5 mb-4">
                    Lembaga pendidikan Islam terpercaya di Pidie Jaya – Aceh yang memadukan ilmu agama dan pengetahuan umum dalam lingkungan yang kondusif dan penuh berkah.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="#sejarah" class="btn-hero-primary">
                        <i class="bi bi-journal-text me-2"></i>Profil Dayah
                    </a>
                    <a href="#berita" class="btn-hero-outline">
                        <i class="bi bi-newspaper me-2"></i>Baca Berita
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4">
                    <div class="stat-box">
                        <div class="stat-num">500+</div>
                        <div class="stat-label">Santri Aktif</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-num">40+</div>
                        <div class="stat-label">Tenaga Pendidik</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-num">1972</div>
                        <div class="stat-label">Tahun Berdiri</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div class="hero-logo-ring">
                    <img src="logo.png" alt="Logo Dayah Budi" />
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sejarah-section" id="sejarah">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="sejarah-img-wrap">
                    @if($profil && $profil->foto)
                    <img src="{{ asset('storage/' . $profil->foto) }}" alt="{{ $profil->judul }}" style="width:100%; height:auto; border-radius:15px; object-fit:cover;" />
                    @else
                    <img src="{{ asset('logo.png') }}" alt="Logo Dayah Budi" />
                    @endif

                    <div class="sejarah-img-year">Est. 1972</div>
                </div>
            </div>
            <div class="col-lg-7">
                <p class="section-label">Tentang Kami</p>
                <div class="section-divider"></div>

                <h2 class="fw-bold mb-4">{{ $profil->judul ?? 'Sejarah Dayah Budi' }}</h2>

                <div class="mb-4" style="color:var(--abu); line-height:1.85;">
                    @if($profil)
                    {!! $profil->deskripsi !!}
                    @else
                    <p>Data profil belum diisi di dashboard admin.</p>
                    @endif
                </div>

                @if($profil)
                <a href="#kontak" class="btn btn-success px-4 py-2" style="border-radius:8px; font-weight:600;">
                    Hubungi Kami
                </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="fasilitas-section" id="fasilitas">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-label">Sarana & Prasarana</p>
            <div class="section-divider mx-auto"></div>
            <h2 class="fw-bold" style="color:var(--gelap);">Fasilitas Dayah</h2>
            <p style="color:var(--abu);max-width:500px;margin:10px auto 0;">Kami menyediakan fasilitas lengkap dan modern untuk mendukung proses belajar-mengajar yang optimal.</p>
        </div>

        <div class="row g-4">
            @foreach($fasilitas as $item)
            <div class="col-md-6 col-lg-4">
                <div class="fasilitas-card h-100">
                    <div class="fasilitas-icon" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        {{-- Cek apakah kolom foto berisi nama icon --}}
                        @if($item->foto)
                        @svg($item->foto, 'w-6 h-6')
                        @else
                        <i class="bi bi-building"></i>
                        @endif
                    </div>
                    <h5 class="fw-bold mb-2" style="color:var(--gelap);">{{ $item->nama_fasilitas }}</h5>
                    <p style="color:var(--abu);font-size:0.9rem;margin:0;">
                        {{ $item->deskripsi }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="berita-section" id="berita">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between mb-5 gap-3">
            <div>
                <p class="section-label">Informasi Terkini</p>
                <div class="section-divider"></div>
                <h2 class="fw-bold mb-0" style="color:var(--gelap);">Berita & Kegiatan</h2>
            </div>
            <a href="#" class="btn-baca">Semua Berita <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            @foreach($beritas as $berita)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm position-relative" style="border-radius: 12px; overflow: hidden;">

                    <div class="position-absolute top-0 start-0 m-3" style="z-index: 2;">
                        <span class="badge bg-white text-dark shadow-sm px-3 py-2" style="border-radius: 8px;">
                            <i class="bi bi-calendar3 me-1 text-success"></i>
                            {{ $berita->created_at->format('d M Y') }}
                        </span>
                    </div>

                    <div class="berita-img-container" style="height: 220px; overflow: hidden;">
                        @if($berita->foto)
                        <img src="{{ asset('storage/' . $berita->foto) }}"
                            style="width: 100%; height: 100%; object-fit: cover;"
                            alt="{{ $berita->judul }}">
                        @else
                        <div class="h-100 d-flex align-items-center justify-content-center bg-light">
                            <i class="bi bi-image text-muted" style="font-size: 2.5rem;"></i>
                        </div>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: var(--gelap); line-height: 1.4;">
                            {{ $berita->judul }}
                        </h5>

                        <p class="text-muted small mb-4" style="line-height: 1.6;">
                            {{ Str::limit(strip_tags($berita->isi), 110) }}
                        </p>

                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <a href="{{ route('berita.show', $berita->slug) }}"
                                class="text-success text-decoration-none fw-bold small d-flex align-items-center gap-2">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="pengumuman-section" id="pengumuman">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-label">Info Penting</p>
            <div class="section-divider mx-auto"></div>
            <h2 class="fw-bold" style="color:var(--gelap);">Pengumuman Resmi</h2>
            <p style="color:var(--abu);max-width:480px;margin:10px auto 0;">Pantau terus pengumuman resmi dari pihak dayah untuk santri dan wali santri.</p>
        </div>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-4">
                <div class="pengumuman-side text-white">
                    <i class="bi bi-megaphone-fill mb-3" style="font-size:2.5rem;opacity:0.8;"></i>
                    <h4 class="fw-bold text-white mb-3">Informasi Akademik & Kegiatan</h4>
                    <p style="color:rgba(255,255,255,0.75);line-height:1.8;font-size:0.92rem;">Dapatkan informasi terbaru mengenai jadwal, kebijakan, dan berita penting lainnya langsung dari sistem informasi Dayah Budi.</p>
                    <a href="#" class="btn mt-4 d-inline-flex align-items-center gap-2" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.3);padding:10px 22px;border-radius:8px;font-weight:600;font-size:0.88rem;">
                        Semua Pengumuman <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-8">
                @forelse($pengumumans as $item)
                <div class="pengumuman-item @if($loop->last) mb-0 @endif">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h6 class="fw-bold">{{ $item->judul }}</h6>
                        <span class="pengumuman-badge">
                            {{ \Carbon\Carbon::parse($item->tanggal_tampil)->format('d M') }}
                        </span>
                    </div>
                    <p>{{ $item->isi_pengumuman }}</p>
                </div>
                @empty
                <div class="text-center p-5 bg-light" style="border-radius:12px; border: 2px dashed #ddd;">
                    <i class="bi bi-info-circle text-muted" style="font-size: 2rem;"></i>
                    <p class="mt-2 text-muted">Belum ada pengumuman aktif saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>


<a href="#beranda" class="back-top" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></a>

@endsection