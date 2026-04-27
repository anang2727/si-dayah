<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sistem Informasi Dayah Budi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />

    <style>
        :root {
            --hijau: #3ab07a;
            --hijau-muda: #5ecb96;
            --hijau-pale: #e8f8f1;
            --hijau-border: #b3e8d0;
            --emas: #c9a84c;
            --gelap: #1a3326;
            --teks: #2d4a3a;
            --abu: #6b7a72;
        }

        body {
            font-family: "DM Sans", sans-serif;
            background-color: #fff;
            color: var(--teks);
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: "Playfair Display", serif;
        }

        /* ─── HERO ─── */
        .hero-section {
            background: linear-gradient(150deg, #f0faf5 0%, #ffffff 55%, #e8f8f1 100%);
            padding: 90px 0 70px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            top: -80px;
            right: -100px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: rgba(58, 176, 122, 0.06);
        }

        .hero-section::after {
            content: "";
            position: absolute;
            bottom: -60px;
            left: -80px;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(58, 176, 122, 0.04);
        }

        .hero-badge {
            background-color: var(--hijau-pale);
            color: var(--hijau);
            border: 1px solid var(--hijau-border);
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .hero-section h1 {
            font-size: clamp(2rem, 5vw, 3rem);
            line-height: 1.2;
            color: var(--gelap);
        }

        .hero-accent {
            color: var(--hijau);
        }

        .hero-sub {
            color: var(--abu);
            max-width: 500px;
            font-weight: 300;
            line-height: 1.8;
        }

        .btn-hero-primary {
            background-color: var(--hijau);
            color: #fff;
            font-weight: 600;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-hero-primary:hover {
            background-color: #2e9466;
            color: #fff;
        }

        .btn-hero-outline {
            border: 1.5px solid var(--hijau-border);
            color: var(--teks);
            padding: 12px 30px;
            border-radius: 8px;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-hero-outline:hover {
            border-color: var(--hijau);
            background-color: var(--hijau-pale);
            color: var(--hijau);
        }

        .stat-box {
            border-left: 3px solid var(--hijau);
            padding-left: 16px;
        }

        .stat-num {
            font-family: "Playfair Display", serif;
            font-size: 1.9rem;
            color: var(--hijau);
            line-height: 1;
            font-weight: 700;
        }

        .stat-label {
            color: var(--abu);
            font-size: 0.82rem;
            margin-top: 4px;
        }

        /* logo ring */
        .hero-logo-ring {
            width: 320px;
            height: 320px;
            background: #fff;
            border: 2px solid var(--hijau-border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 16px 48px rgba(58, 176, 122, 0.12);
        }

        .hero-logo-ring img {
            width: 240px;
            height: 240px;
            object-fit: contain;
        }

        /* ─── SECTION LABELS ─── */
        .section-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--hijau);
            font-weight: 700;
        }

        .section-divider {
            width: 44px;
            height: 3px;
            background-color: var(--hijau);
            margin: 10px 0 22px;
            border-radius: 2px;
        }

        /* ─── SEJARAH ─── */
        .sejarah-section {
            background-color: var(--hijau-pale);
            padding: 80px 0;
        }

        .sejarah-img-wrap {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(58, 176, 122, 0.14);
            height: 380px;
            background: linear-gradient(160deg, var(--hijau) 0%, #1a6b4a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .sejarah-img-wrap img {
            width: 200px;
            height: 200px;
            object-fit: contain;
            filter: drop-shadow(0 4px 16px rgba(0, 0, 0, 0.2));
        }

        .sejarah-img-year {
            position: absolute;
            bottom: 24px;
            left: 24px;
            background: var(--emas);
            color: #fff;
            font-family: "Playfair Display", serif;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 8px 18px;
            border-radius: 6px;
        }

        .timeline-item {
            border-left: 2px solid var(--hijau-border);
            padding-left: 20px;
            margin-bottom: 22px;
            position: relative;
        }

        .timeline-item::before {
            content: "";
            width: 10px;
            height: 10px;
            background: var(--hijau);
            border-radius: 50%;
            position: absolute;
            left: -6px;
            top: 6px;
        }

        .timeline-year {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--hijau);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ─── FASILITAS ─── */
        .fasilitas-section {
            background-color: #fff;
            padding: 80px 0;
        }

        .fasilitas-card {
            background: #fff;
            border-radius: 14px;
            padding: 28px 24px;
            border: 1px solid var(--hijau-border);
            transition:
                box-shadow 0.25s,
                transform 0.25s;
            height: 100%;
        }

        .fasilitas-card:hover {
            box-shadow: 0 10px 32px rgba(58, 176, 122, 0.14);
            transform: translateY(-4px);
            border-color: var(--hijau);
        }

        .fasilitas-icon {
            width: 52px;
            height: 52px;
            background: var(--hijau-pale);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--hijau);
            font-size: 1.4rem;
            margin-bottom: 16px;
            border: 1px solid var(--hijau-border);
        }

        /* ─── BERITA ─── */
        .berita-section {
            background-color: var(--hijau-pale);
            padding: 80px 0;
        }

        .berita-card {
            background: #fff;
            border: 1px solid var(--hijau-border);
            border-radius: 14px;
            overflow: hidden;
            transition:
                box-shadow 0.25s,
                transform 0.25s;
            height: 100%;
        }

        .berita-card:hover {
            box-shadow: 0 12px 36px rgba(58, 176, 122, 0.14);
            transform: translateY(-4px);
        }

        .berita-img {
            height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.6rem;
            color: rgba(255, 255, 255, 0.5);
        }

        .berita-img-1 {
            background: linear-gradient(135deg, #3ab07a, #5ecb96);
        }

        .berita-img-2 {
            background: linear-gradient(135deg, #2c7eb5, #4a9fd4);
        }

        .berita-img-3 {
            background: linear-gradient(135deg, #b56b2c, #d4914a);
        }

        .berita-img-4 {
            background: linear-gradient(135deg, #7b3ab0, #a05ecb);
        }

        .berita-img-5 {
            background: linear-gradient(135deg, #2c8ab5, #4aaecc);
        }

        .berita-img-6 {
            background: linear-gradient(135deg, #b5932c, #d4b44a);
        }

        .berita-kategori {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--hijau);
            background: var(--hijau-pale);
            border: 1px solid var(--hijau-border);
            padding: 3px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        .berita-tanggal {
            font-size: 0.78rem;
            color: var(--abu);
        }

        .btn-baca {
            color: var(--hijau);
            font-weight: 600;
            font-size: 0.87rem;
            text-decoration: none;
            border: 1.5px solid var(--hijau);
            padding: 6px 18px;
            border-radius: 6px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-baca:hover {
            background-color: var(--hijau);
            color: #fff;
        }

        /* ─── PENGUMUMAN ─── */
        .pengumuman-section {
            background: #fff;
            padding: 80px 0;
        }

        .pengumuman-side {
            background: linear-gradient(160deg, var(--hijau) 0%, #1e7a52 100%);
            border-radius: 16px;
            padding: 40px 36px;
            height: 100%;
        }

        .pengumuman-item {
            background: #fff;
            border-left: 3px solid var(--hijau);
            border-radius: 0 10px 10px 0;
            padding: 16px 20px;
            margin-bottom: 14px;
            box-shadow: 0 2px 8px rgba(58, 176, 122, 0.06);
        }

        .pengumuman-item h6 {
            color: var(--gelap);
            margin-bottom: 4px;
            font-size: 0.9rem;
        }

        .pengumuman-item p {
            color: var(--abu);
            font-size: 0.83rem;
            margin: 0;
        }

        .pengumuman-badge {
            background: var(--hijau-pale);
            color: var(--hijau);
            font-size: 0.68rem;
            font-weight: 700;
            border: 1px solid var(--hijau-border);
            padding: 2px 8px;
            border-radius: 4px;
            white-space: nowrap;
        }

        /* ─── CTA ─── */
        .cta-section {
            background-color: var(--hijau-pale);
            padding: 80px 0;
        }

        .cta-box {
            background: linear-gradient(135deg, var(--hijau) 0%, #1e7a52 100%);
            border-radius: 18px;
            padding: 56px 48px;
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .cta-box::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }

        .cta-box::after {
            content: "";
            position: absolute;
            bottom: -40px;
            left: -40px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
        }

        /* ─── BACK TO TOP ─── */
        .back-top {
            position: fixed;
            bottom: 28px;
            right: 28px;
            background: var(--hijau);
            color: #fff;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(58, 176, 122, 0.3);
            z-index: 999;
            text-decoration: none;
            transition: background 0.2s;
        }

        .back-top:hover {
            background: #2e9466;
            color: #fff;
        }
    </style>
</head>

<body>
    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(s => {
                if (window.scrollY >= s.offsetTop - 80) current = s.getAttribute('id');
            });
            navLinks.forEach(link => {
                link.classList.toggle('active', link.getAttribute('href') === `#${current}`);
            });
        });
    </script>
</body>

</html>