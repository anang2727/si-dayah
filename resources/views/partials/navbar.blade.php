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
           font-family: 'DM Sans', sans-serif;
           background-color: #fff;
           color: var(--teks);
       }

       h1,
       h2,
       h3,
       h4,
       h5 {
           font-family: 'Playfair Display', serif;
       }

       /* ─── NAVBAR ─── */
       .navbar {
           background-color: #fff !important;
           border-bottom: 2px solid var(--hijau-border);
           box-shadow: 0 2px 16px rgba(58, 176, 122, 0.08);
       }

       .navbar-brand {
           font-family: 'Playfair Display', serif;
           color: var(--gelap) !important;
           font-size: 1.2rem;
           letter-spacing: 0.3px;
       }

       .nav-link {
           color: var(--teks) !important;
           font-weight: 500;
           font-size: 0.92rem;
           transition: color 0.2s;
       }

       .nav-link:hover,
       .nav-link.active {
           color: var(--hijau) !important;
       }

       .btn-login-admin {
           background-color: var(--hijau);
           color: #fff !important;
           font-weight: 600;
           border-radius: 6px;
           padding: 7px 18px;
           border: none;
           transition: background 0.2s;
           font-size: 0.87rem;
           text-decoration: none;
       }

       .btn-login-admin:hover {
           background-color: #2e9466;
           color: #fff !important;
       }

       .btn-login-guru {
           background-color: transparent;
           color: var(--hijau) !important;
           font-weight: 600;
           border-radius: 6px;
           padding: 7px 18px;
           border: 1.5px solid var(--hijau);
           transition: all 0.2s;
           font-size: 0.87rem;
           text-decoration: none;
       }

       .btn-login-guru:hover {
           background-color: var(--hijau-pale);
           color: var(--hijau) !important;
       }
   </style>
   <!-- NAVBAR -->
   <nav class="navbar navbar-expand-lg sticky-top">
       <div class="container">
           <a class="navbar-brand d-flex align-items-center gap-2" href="#">
               <img src="/logo.png" alt="Logo Dayah Budi" style="width:44px;height:44px;object-fit:contain;border-radius:50%;" />
               <div>
                   <div style="font-weight:700;font-size:1rem;line-height:1.1;">Dayah Budi</div>
                   <div style="font-size:0.68rem;color:var(--abu);font-family:'DM Sans',sans-serif;font-weight:400;">Pidie Jaya – Aceh</div>
               </div>
           </a>
           <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
               <i class="bi bi-list fs-4" style="color:var(--gelap);"></i>
           </button>
           <div class="collapse navbar-collapse" id="navMenu">
               <ul class="navbar-nav mx-auto gap-1">
                   <li class="nav-item"><a class="nav-link px-3" href="#beranda">Beranda</a></li>
                   <li class="nav-item"><a class="nav-link px-3" href="#sejarah">Sejarah</a></li>
                   <li class="nav-item"><a class="nav-link px-3" href="#fasilitas">Fasilitas</a></li>
                   <li class="nav-item"><a class="nav-link px-3" href="#berita">Berita</a></li>
                   <li class="nav-item"><a class="nav-link px-3" href="#pengumuman">Pengumuman</a></li>
                   <li class="nav-item"><a class="nav-link px-3" href="#kontak">Kontak</a></li>
               </ul>
               <div class="d-flex gap-2 mt-2 mt-lg-0">
                   <a href="/admin/login" class="btn-login-guru">
                       <i class="bi bi-shield-lock-fill me-1"></i> Admin
                   </a>
                   <a href="/guru/login" class="btn-login-admin">
                       <i class="bi bi-person-badge-fill me-1"></i> Login Guru
                   </a>
               </div>
           </div>
       </div>
   </nav>