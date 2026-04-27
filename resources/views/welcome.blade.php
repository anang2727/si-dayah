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
                    <img src="logo.png" alt="Logo Dayah Budi" />
                    <div class="sejarah-img-year">Est. 1972</div>
                </div>
            </div>
            <div class="col-lg-7">
                <p class="section-label">Tentang Kami</p>
                <div class="section-divider"></div>
                <h2 class="fw-bold mb-4">Sejarah Dayah Budi</h2>
                <p class="mb-4" style="color:var(--abu);line-height:1.85;">
                    Dayah Budi atau <strong style="color:var(--teks);">Babul Ulum Diniyah Islamiyah (B.U.D.I)</strong> didirikan pada tahun 1972 oleh <strong style="color:var(--teks);">Tgk. H. Muhammad Budi Al-Khairi</strong>, seorang ulama karismatik yang memiliki visi besar untuk kemajuan pendidikan Islam di Aceh. Berlokasi di Tanjong Bungong, Pidie Jaya, lembaga ini berawal dari sebuah balai pengajian sederhana yang kini telah berkembang menjadi salah satu lembaga pendidikan Islam terkemuka di Aceh.
                </p>
                <p class="mb-5" style="color:var(--abu);line-height:1.85;">
                    Di bawah naungan <strong style="color:var(--teks);">Yayasan Pendidikan Islam</strong>, Dayah Budi telah melahirkan ribuan alumni yang tersebar di seluruh penjuru Indonesia dan mancanegara, berkontribusi nyata di berbagai bidang kehidupan masyarakat, pemerintahan, dan keagamaan.
                </p>
                <div class="row g-2">
                    <div class="col-12">
                        <div class="timeline-item">
                            <div class="timeline-year">1972</div>
                            <p class="mb-0 small" style="color:var(--teks);">Pendirian balai pengajian oleh Tgk. H. Muhammad Budi Al-Khairi dengan 30 santri perdana di Tanjong Bungong.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="timeline-item">
                            <div class="timeline-year">1985</div>
                            <p class="mb-0 small" style="color:var(--teks);">Resmi menjadi Dayah Modern B.U.D.I dengan kurikulum terpadu agama dan umum di bawah Yayasan Pendidikan Islam.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="timeline-item">
                            <div class="timeline-year">2003</div>
                            <p class="mb-0 small" style="color:var(--teks);">Pembangunan gedung asrama dan masjid representatif, memperluas kapasitas santri hingga lebih dari 300 orang.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="timeline-item">
                            <div class="timeline-year">2020</div>
                            <p class="mb-0 small" style="color:var(--teks);">Digitalisasi sistem informasi dan administrasi dayah untuk mendukung layanan santri dan wali santri secara modern.</p>
                        </div>
                    </div>
                </div>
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
            <div class="col-md-6 col-lg-4">
                <div class="fasilitas-card">
                    <div class="fasilitas-icon"><i class="bi bi-book-fill"></i></div>
                    <h5 class="fw-bold mb-2" style="color:var(--gelap);">Perpustakaan</h5>
                    <p style="color:var(--abu);font-size:0.9rem;margin:0;">Koleksi lebih dari 15.000 judul buku islami, sains, dan pengetahuan umum yang bisa diakses seluruh santri.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fasilitas-card">
                    <div class="fasilitas-icon"><i class="bi bi-house-heart-fill"></i></div>
                    <h5 class="fw-bold mb-2" style="color:var(--gelap);">Asrama Santri</h5>
                    <p style="color:var(--abu);font-size:0.9rem;margin:0;">Asrama putra dan putri yang terpisah, bersih, nyaman, dan dilengkapi fasilitas sanitasi yang memadai.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fasilitas-card">
                    <div class="fasilitas-icon"><i class="bi bi-wifi"></i></div>
                    <h5 class="fw-bold mb-2" style="color:var(--gelap);">Lab Komputer & Internet</h5>
                    <p style="color:var(--abu);font-size:0.9rem;margin:0;">Laboratorium komputer modern dengan akses internet terpantau untuk mendukung literasi digital santri.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fasilitas-card">
                    <div class="fasilitas-icon"><i class="bi bi-building-fill-check"></i></div>
                    <h5 class="fw-bold mb-2" style="color:var(--gelap);">Masjid Jami'</h5>
                    <p style="color:var(--abu);font-size:0.9rem;margin:0;">Masjid berkapasitas 1.000 jamaah sebagai pusat ibadah, kajian ilmu, dan kegiatan keagamaan harian.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fasilitas-card">
                    <div class="fasilitas-icon"><i class="bi bi-heart-pulse-fill"></i></div>
                    <h5 class="fw-bold mb-2" style="color:var(--gelap);">Klinik Kesehatan</h5>
                    <p style="color:var(--abu);font-size:0.9rem;margin:0;">Klinik dengan tenaga medis profesional siap melayani kebutuhan kesehatan seluruh warga dayah.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fasilitas-card">
                    <div class="fasilitas-icon"><i class="bi bi-trophy-fill"></i></div>
                    <h5 class="fw-bold mb-2" style="color:var(--gelap);">Lapangan Olahraga</h5>
                    <p style="color:var(--abu);font-size:0.9rem;margin:0;">Fasilitas olahraga lengkap meliputi lapangan futsal, voli, badminton, dan area jogging track.</p>
                </div>
            </div>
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
                    <h4 class="fw-bold text-white mb-3">Tetap Update dengan Informasi Dayah</h4>
                    <p style="color:rgba(255,255,255,0.75);line-height:1.8;font-size:0.92rem;">Semua pengumuman resmi terkait jadwal ujian, penerimaan santri baru, libur, dan kegiatan dayah dapat ditemukan di sini.</p>
                    <a href="#" class="btn mt-4 d-inline-flex align-items-center gap-2" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.3);padding:10px 22px;border-radius:8px;font-weight:600;font-size:0.88rem;">
                        Semua Pengumuman <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="pengumuman-item">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h6 class="fw-bold">Jadwal Ujian Akhir Semester Ganjil 2024/2025</h6>
                        <span class="pengumuman-badge">22 Apr</span>
                    </div>
                    <p>Ujian akhir semester dilaksanakan mulai 5–15 Mei 2025. Santri wajib hadir 15 menit sebelum ujian dimulai.</p>
                </div>
                <div class="pengumuman-item">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h6 class="fw-bold">Penerimaan Santri Baru Tahun Ajaran 2025/2026</h6>
                        <span class="pengumuman-badge">18 Apr</span>
                    </div>
                    <p>Pendaftaran santri baru dibuka mulai 1 Mei 2025. Kuota terbatas. Segera lengkapi berkas pendaftaran.</p>
                </div>
                <div class="pengumuman-item">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h6 class="fw-bold">Libur Hari Raya Idul Fitri 1446 H</h6>
                        <span class="pengumuman-badge">10 Apr</span>
                    </div>
                    <p>Kegiatan belajar mengajar libur mulai 28 Maret s.d. 7 April 2025. Aktivitas dimulai kembali 8 April 2025.</p>
                </div>
                <div class="pengumuman-item" style="margin-bottom:0;">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h6 class="fw-bold">Pembayaran SPP Bulan Mei 2025</h6>
                        <span class="pengumuman-badge">5 Apr</span>
                    </div>
                    <p>Batas akhir pembayaran SPP bulan Mei adalah tanggal 10 Mei 2025. Harap selesaikan sebelum batas waktu.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section" id="kontak">
    <div class="container">
        <div class="cta-box text-white position-relative" style="z-index:1;">
            <p class="section-label mb-2" style="color:rgba(255,255,255,0.7);">Bergabunglah Bersama Kami</p>
            <h2 class="fw-bold text-white mb-3">Daftarkan Putra-Putri Anda</h2>
            <p class="mb-4" style="color:rgba(255,255,255,0.8);max-width:460px;margin:0 auto 28px;">
                Investasi terbaik untuk masa depan adalah pendidikan yang berlandaskan iman dan taqwa. Dayah Budi siap membimbing generasi terbaik.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="#" class="btn" style="background:#fff;color:var(--hijau);font-weight:700;padding:12px 32px;border-radius:8px;">
                    <i class="bi bi-person-plus-fill me-2"></i>Daftar Sekarang
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="btn" style="border:1.5px solid rgba(255,255,255,0.5);color:#fff;padding:12px 32px;border-radius:8px;">
                    <i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<a href="#beranda" class="back-top" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></a>

@endsection