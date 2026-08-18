<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgendaDigital - Kelola Surat Lebih Mudah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f0f4f8;
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: white;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar .logo {
            font-size: 24px;
            font-weight: 700;
            color: #1a3c6e;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar .logo span {
            color: #2563eb;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #4b5563;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: #2563eb;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #2563eb;
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .btn-nav {
            padding: 10px 28px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.35);
        }

        .btn-outline {
            background: transparent;
            color: #2563eb;
            border: 2px solid #2563eb;
        }

        .btn-outline:hover {
            background: #2563eb;
            color: white;
            transform: translateY(-2px);
        }

        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(135deg, #1a3c6e 0%, #2563eb 100%);
            color: white;
            padding: 80px 40px 70px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .hero h1 .highlight {
            color: #fcd34d;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 30px;
            line-height: 1.7;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero {
            padding: 14px 40px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-hero-primary {
            background: #fcd34d;
            color: #1a3c6e;
        }

        .btn-hero-primary:hover {
            background: #fbbf24;
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(252, 211, 77, 0.4);
        }

        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }

        /* ===== STATISTIK ===== */
        .stats-section {
            background: white;
            padding: 50px 40px;
            margin: -30px 40px 0;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            z-index: 2;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 800px;
            margin: 0 auto;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            border-radius: 16px;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }

        .stat-item .number {
            font-size: 36px;
            font-weight: 800;
            color: #1a3c6e;
            display: block;
        }

        .stat-item .label {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
            margin-top: 4px;
        }

        .stat-item .icon {
            font-size: 28px;
            display: block;
            margin-bottom: 6px;
        }

        /* ===== KEUNGGULAN ===== */
        .features {
            padding: 70px 40px 60px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .features h2 {
            text-align: center;
            font-size: 32px;
            color: #1a3c6e;
            margin-bottom: 10px;
        }

        .features .subtitle {
            text-align: center;
            color: #6b7280;
            margin-bottom: 45px;
            font-size: 16px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: white;
            padding: 30px 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            text-align: center;
            transition: all 0.3s;
            border: 1px solid #e5e7eb;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
            border-color: #2563eb;
        }

        .feature-card .icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #1a3c6e;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .feature-card p {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        /* ===== CTA ===== */
        .cta-section {
            background: linear-gradient(135deg, #1a3c6e, #2563eb);
            color: white;
            padding: 60px 40px;
            text-align: center;
            margin: 20px 0 0;
        }

        .cta-section h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .cta-section p {
            opacity: 0.9;
            max-width: 500px;
            margin: 0 auto 30px;
            font-size: 16px;
        }

        .btn-cta {
            padding: 14px 45px;
            background: #fcd34d;
            color: #1a3c6e;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-cta:hover {
            background: #fbbf24;
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(252, 211, 77, 0.4);
        }

        /* ===== FOOTER ===== */
        .footer {
            background: #0f2a4a;
            color: #94a3b8;
            padding: 40px;
            text-align: center;
        }

        .footer .brand {
            font-size: 20px;
            font-weight: 700;
            color: white;
            margin-bottom: 6px;
        }

        .footer .brand span {
            color: #fcd34d;
        }

        .footer p {
            font-size: 14px;
            opacity: 0.8;
        }

        .footer .links {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .footer .links a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .footer .links a:hover {
            color: white;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .navbar {
                padding: 12px 20px;
                justify-content: center;
            }

            .navbar .logo {
                font-size: 20px;
            }

            .nav-links {
                gap: 15px;
                justify-content: center;
            }

            .nav-links a {
                font-size: 13px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .hero {
                padding: 50px 20px 40px;
            }

            .stats-section {
                margin: -20px 15px 0;
                padding: 30px 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }

            .stat-item .number {
                font-size: 26px;
            }

            .features {
                padding: 40px 20px;
            }

            .features h2 {
                font-size: 24px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .cta-section {
                padding: 40px 20px;
            }

            .cta-section h2 {
                font-size: 24px;
            }

            .btn-hero {
                padding: 12px 28px;
                font-size: 14px;
            }

            .btn-nav {
                padding: 8px 18px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-hero {
                width: 100%;
                max-width: 280px;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <div class="logo">
            📋 <span>Agenda</span>Digital
        </div>
        <div class="nav-links">
            <a href="#features">Fitur</a>
            <a href="#stats">Statistik</a>
            <a href="#contact">Kontak</a>
            @if(session('user_id'))
                <a href="{{ route('surat.index') }}" class="btn-nav btn-primary">📊 Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-nav btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn-nav btn-primary">Daftar</a>
            @endif
        </div>
    </nav>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero">
        <div class="hero-content">
            <h1>Kelola Surat <br><span class="highlight">Lebih Mudah</span></h1>
            <p>
                Platform digital untuk mengelola agenda surat masuk dan keluar secara efisien.
                Mudah, cepat, dan terorganisir.
            </p>
            <div class="hero-buttons">
                @if(session('user_id'))
                    <a href="{{ route('surat.index') }}" class="btn-hero btn-hero-primary">📊 Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn-hero btn-hero-primary">🚀 Mulai Sekarang</a>
                    <a href="#features" class="btn-hero btn-hero-secondary">📖 Pelajari Lebih Lanjut</a>
                @endif
            </div>
        </div>
    </section>

    <!-- ===== STATISTIK ===== -->
    <section class="stats-section" id="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="icon">📊</span>
                <span class="number">{{ $totalSurat ?? 0 }}</span>
                <span class="label">Total Surat</span>
            </div>
            <div class="stat-item">
                <span class="icon">📥</span>
                <span class="number">{{ $suratMasuk ?? 0 }}</span>
                <span class="label">Surat Masuk</span>
            </div>
            <div class="stat-item">
                <span class="icon">📤</span>
                <span class="number">{{ $suratKeluar ?? 0 }}</span>
                <span class="label">Surat Keluar</span>
            </div>
        </div>
    </section>

    <!-- ===== KEUNGGULAN ===== -->
    <section class="features" id="features">
        <h2>✨ Keunggulan Kami</h2>
        <p class="subtitle">Solusi terbaik untuk mengelola surat-menyurat organisasi Anda</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="icon">📱</div>
                <h3>Mudah Digunakan</h3>
                <p>Antarmuka yang sederhana dan intuitif, siap pakai tanpa pelatihan panjang.</p>
            </div>
            <div class="feature-card">
                <div class="icon">⚡</div>
                <h3>Cepat & Efisien</h3>
                <p>Proses pencatatan dan pencarian surat dilakukan dalam hitungan detik.</p>
            </div>
            <div class="feature-card">
                <div class="icon">🔒</div>
                <h3>Aman & Terpercaya</h3>
                <p>Data surat tersimpan dengan aman dan hanya dapat diakses oleh pengguna terautentikasi.</p>
            </div>
            <div class="feature-card">
                <div class="icon">📊</div>
                <h3>Terorganisir</h3>
                <p>Semua surat tercatat dengan rapi, lengkap dengan nomor, jenis, dan tanggal.</p>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="cta-section" id="contact">
        <h2>Siap Mengelola Surat dengan Lebih Baik?</h2>
        <p>Bergabunglah sekarang dan rasakan kemudahan mengelola agenda surat digital.</p>
        @if(session('user_id'))
            <a href="{{ route('surat.index') }}" class="btn-cta">📊 Buka Dashboard</a>
        @else
            <a href="{{ route('register') }}" class="btn-cta">🚀 Daftar Sekarang</a>
        @endif
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="brand">📋 <span>Agenda</span>Digital</div>
        <p>Platform digital untuk mengelola agenda surat masuk dan keluar secara efisien.</p>
        <div class="links">
            <a href="#features">Fitur</a>
            <a href="#stats">Statistik</a>
            <a href="#contact">Kontak</a>
            @if(!session('user_id'))
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endif
        </div>
        <p style="margin-top:20px; font-size:12px; opacity:0.6;">
            &copy; 2026 AgendaDigital. All rights reserved.
        </p>
    </footer>

</body>

</html>