
<?php
session_start();

// Jika pengguna sudah login, arahkan langsung ke dashboard.
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$namaInstansi = 'Laboratorium Konstruksi';
$nomorWhatsApp = '6281523333390';
$pesanWhatsApp = rawurlencode('Halo Admin Laboratorium Konstruksi Kabupaten Magelang, saya ingin bertanya mengenai layanan pengujian laboratorium.');
$linkWhatsApp = "https://wa.me/{$nomorWhatsApp}?text={$pesanWhatsApp}";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Informasi layanan dan permohonan pengujian Laboratorium Konstruksi UPTD Jasa dan Peralatan Konstruksi Kabupaten Magelang.">
    <title>Laboratorium Konstruksi | Kabupaten Magelang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy: #102b4e;
            --navy-dark: #091d35;
            --blue: #1769aa;
            --blue-light: #eaf3fb;
            --gold: #e2b64e;
            --ink: #18283b;
            --muted: #66778b;
            --line: #e7edf3;
            --white: #fff;
            --surface: #f5f8fc;
            --shadow: 0 18px 50px rgba(16, 43, 78, .10);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--surface);
            font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
            line-height: 1.65;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1160px, calc(100% - 40px));
            margin: auto;
        }

        .topline {
            height: 5px;
            background: linear-gradient(90deg, var(--navy), var(--blue), var(--gold));
        }

        /* HEADER */
        .header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(220,229,239,.9);
        }

        .nav {
            min-height: 88px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        /* LOGO */
        .brand-logo {
            width: 58px;
            height: 64px;
            object-fit: contain;
            flex: 0 0 auto;
        }

        .logo-fallback {
            width: 58px;
            height: 58px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            background: var(--blue-light);
            color: var(--blue);
            font-size: 27px;
            flex: 0 0 auto;
        }

        .brand-copy {
            min-width: 0;
        }

        .brand-copy strong {
            display: block;
            color: var(--navy);
            font-size: 15px;
            line-height: 1.35;
            font-weight: 800;
            letter-spacing: -.25px;
        }

        .brand-copy span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.4;
            font-weight: 700;
            letter-spacing: .55px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
            color: #52647a;
            font-size: 13px;
            font-weight: 700;
        }

        .nav-links a:hover {
            color: var(--blue);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 10px;
            padding: 12px 18px;
            font: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-outline {
            color: var(--navy);
            border: 1px solid #cbd7e4;
            background: white;
        }

        .btn-primary {
            color: white;
            background: var(--blue);
            box-shadow: 0 8px 20px rgba(23,105,170,.2);
        }

        .btn-primary:hover {
            background: #10588f;
        }

        .menu-toggle {
            display: none;
            width: 42px;
            height: 42px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: white;
            color: var(--navy);
            font-size: 21px;
        }

        /* HERO */
        .hero {
            position: relative;
            overflow: hidden;
            min-height: 530px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(7,25,46,.94) 0%, rgba(10,39,69,.82) 48%, rgba(10,39,69,.38) 100%),
                url('uploads/laboratorium.jpg') center/cover no-repeat,
                linear-gradient(135deg, #183d61, #0a1e35);
        }

        .hero::after {
            content: '';
            position: absolute;
            inset: auto -8% -170px auto;
            width: 520px;
            height: 330px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 50%;
            transform: rotate(-18deg);
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 760px;
            padding: 76px 0 86px;
            color: white;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 13px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 100px;
            background: rgba(255,255,255,.09);
            color: #f4d98e;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .eyebrow i {
            font-size: 14px;
        }

        .hero h1 {
            max-width: 740px;
            margin: 23px 0 17px;
            font-size: clamp(34px, 5vw, 57px);
            line-height: 1.12;
            letter-spacing: -2px;
            font-weight: 800;
        }

        .hero h1 span {
            color: #f0c85f;
        }

        .hero p {
            max-width: 650px;
            margin: 0;
            color: rgba(255,255,255,.82);
            font-size: 16px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-gold {
            background: var(--gold);
            color: #17283b;
        }

        .btn-glass {
            color: white;
            background: rgba(255,255,255,.10);
            border: 1px solid rgba(255,255,255,.35);
        }

        .hero-note {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 34px;
            color: rgba(255,255,255,.78);
            font-size: 12px;
        }

        .hero-note span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .hero-note i {
            color: #f0c85f;
        }

        /* QUICK INFO */
        .quick-info {
            position: relative;
            z-index: 2;
            margin-top: -38px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            background: white;
            border: 1px solid var(--line);
            border-radius: 17px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .quick-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 22px 25px;
        }

        .quick-item + .quick-item {
            border-left: 1px solid var(--line);
        }

        .quick-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 13px;
            color: var(--blue);
            background: var(--blue-light);
            font-size: 21px;
        }

        .quick-item strong {
            display: block;
            font-size: 13px;
            color: var(--navy);
        }

        .quick-item small {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 11px;
        }

        /* SECTION */
        section {
            scroll-margin-top: 105px;
        }

        .section {
            padding: 88px 0;
        }

        .section-head {
            max-width: 690px;
            margin: 0 auto 38px;
            text-align: center;
        }

        .section-kicker {
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .section-head h2 {
            margin: 10px 0 12px;
            color: var(--navy);
            font-size: clamp(26px, 3vw, 36px);
            line-height: 1.2;
            letter-spacing: -.8px;
        }

        .section-head p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        /* SERVICES */
        .services {
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 17px;
        }

        .service-card {
            min-height: 185px;
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: white;
            transition: .22s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: #b7d2e9;
            box-shadow: var(--shadow);
        }

        .service-card .service-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
            border-radius: 14px;
            background: var(--blue-light);
            color: var(--blue);
            font-size: 22px;
        }

        .service-card h3 {
            margin: 0 0 7px;
            color: var(--navy);
            font-size: 15px;
        }

        .service-card p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        /* GUIDE */
        .guide-section {
            background: white;
        }

        .guide-layout {
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            gap: 50px;
            align-items: start;
        }

        .guide-intro {
            position: sticky;
            top: 125px;
        }

        .guide-intro h2 {
            margin: 12px 0 14px;
            color: var(--navy);
            font-size: clamp(27px,3vw,38px);
            line-height: 1.2;
            letter-spacing: -.9px;
        }

        .guide-intro p {
            color: var(--muted);
            font-size: 14px;
        }

        .guide-contact {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
            padding: 15px;
            border-radius: 13px;
            background: #eef8f2;
            color: #187344;
        }

        .guide-contact i {
            font-size: 25px;
        }

        .guide-contact strong {
            display: block;
            font-size: 13px;
        }

        .guide-contact small {
            display: block;
            font-size: 11px;
            color: #4e7862;
        }

        .steps {
            display: grid;
            gap: 13px;
        }

        .step {
            display: grid;
            grid-template-columns: 42px 1fr;
            gap: 15px;
            padding: 17px 18px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: #fff;
        }

        .step-number {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--blue-light);
            color: var(--blue);
            font-weight: 800;
            font-size: 13px;
        }

        .step h3 {
            margin: 0 0 4px;
            color: var(--navy);
            font-size: 13px;
        }

        .step p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .important-note {
            margin-top: 17px;
            padding: 17px 19px;
            border-left: 4px solid var(--gold);
            border-radius: 9px;
            background: #fff9e9;
            color: #725a20;
            font-size: 12px;
        }

        .important-note strong {
            display: block;
            margin-bottom: 4px;
        }

        /* CTA */
        .cta {
            padding: 0 0 82px;
        }

        .cta-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 35px 40px;
            border-radius: 19px;
            background: linear-gradient(120deg, #102b4e, #1769aa);
            color: white;
        }

        .cta-panel::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            right: 12%;
            top: -180px;
            border: 1px solid rgba(255,255,255,.17);
            border-radius: 50%;
            box-shadow: 0 0 0 35px rgba(255,255,255,.04), 0 0 0 70px rgba(255,255,255,.03);
        }

        .cta-copy {
            position: relative;
            z-index: 1;
        }

        .cta-copy h2 {
            margin: 0 0 7px;
            font-size: 23px;
        }

        .cta-copy p {
            margin: 0;
            color: rgba(255,255,255,.75);
            font-size: 13px;
        }

        .cta-panel .btn {
            position: relative;
            z-index: 1;
            flex: 0 0 auto;
        }

        /* FOOTER */
        footer {
            padding: 32px 0;
            background: #091d35;
            color: rgba(255,255,255,.72);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .footer-title {
            color: white;
            font-weight: 800;
            font-size: 13px;
        }

        .footer-inner p {
            margin: 4px 0 0;
            font-size: 11px;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            font-size: 12px;
        }

        .footer-links a:hover {
            color: white;
        }

        /* WHATSAPP */
        .wa-float {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 60;
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #20b968;
            color: white;
            font-size: 27px;
            box-shadow: 0 9px 25px rgba(18,140,78,.3);
        }

        .wa-float:hover {
            transform: translateY(-3px);
        }

        /* TABLET */
        @media (max-width: 980px) {
            .nav-links {
                gap: 15px;
            }

            .brand-copy strong {
                font-size: 13px;
            }

            .services {
                grid-template-columns: repeat(2,1fr);
            }

            .guide-layout {
                gap: 30px;
            }
        }

        /* MOBILE */
        @media (max-width: 760px) {
            .container {
                width: min(100% - 30px, 600px);
            }

            .nav {
                min-height: 76px;
            }

            .brand-logo,
            .logo-fallback {
                width: 47px;
                height: 52px;
            }

            .brand-copy strong {
                font-size: 11px;
            }

            .brand-copy span {
                font-size: 8px;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 76px;
                left: 0;
                right: 0;
                padding: 18px 22px;
                background: white;
                border-bottom: 1px solid var(--line);
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .nav-links.show {
                display: flex;
            }

            .nav-actions .btn-outline {
                display: none;
            }

            .nav-actions .btn {
                padding: 10px 13px;
                font-size: 11px;
            }

            .hero {
                min-height: 490px;
                background-position: center;
            }

            .hero-content {
                padding: 65px 0 85px;
            }

            .hero h1 {
                letter-spacing: -1.2px;
            }

            .hero p {
                font-size: 14px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
            }

            .quick-item {
                padding: 16px 19px;
            }

            .quick-item + .quick-item {
                border-left: 0;
                border-top: 1px solid var(--line);
            }

            .section {
                padding: 68px 0;
            }

            .guide-layout {
                grid-template-columns: 1fr;
            }

            .guide-intro {
                position: static;
            }

            .cta-panel {
                align-items: flex-start;
                flex-direction: column;
                padding: 28px 24px;
            }

            .footer-inner {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 450px) {
            .services {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .service-card {
                min-height: 170px;
                padding: 17px;
            }

            .service-card h3 {
                font-size: 13px;
            }

            .service-card p {
                font-size: 11px;
            }

            .hero-buttons .btn {
                width: 100%;
            }

            .hero-note {
                gap: 10px 15px;
            }
        }
    </style>
</head>

<body>

<div class="topline"></div>

<!-- HEADER -->
<header class="header">
    <div class="container nav">

        <a class="brand" href="index.php" aria-label="Beranda Laboratorium Konstruksi">

            <!-- LOGO DARI FOLDER ASSET -->
           <img
    class="brand-logo"
    src="../uploads/logo.png"
    alt="Logo Laboratorium Konstruksi"
    onerror="this.style.display='none';this.nextElementSibling.style.display='grid';"
>

            <span class="logo-fallback" style="display:none">
                <i class="bi bi-building-check"></i>
            </span>

            <span class="brand-copy">
                <strong>LABORATORIUM KONSTRUKSI</strong>
                <span>UPTD Jasa dan Peralatan Konstruksi · Kabupaten Magelang</span>
            </span>

        </a>

        <nav class="nav-links" id="navLinks">
            <a href="#beranda">Beranda</a>
            <a href="#layanan">Layanan</a>
            <a href="#panduan">Panduan Permohonan</a>
            <a href="#kontak">Kontak</a>
        </nav>

        <div class="nav-actions">
            <a class="btn btn-outline" href="register.php">Daftar Akun</a>

            <a class="btn btn-primary" href="login.php">
                <i class="bi bi-box-arrow-in-right"></i>
                Login
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
        </div>

    </div>
</header>

<main>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container">

            <div class="hero-content">

                <div class="eyebrow">
                    <i class="bi bi-patch-check-fill"></i>
                    Pelayanan Pengujian Konstruksi
                </div>

                <h1>
                    Layanan Pengujian Material Konstruksi
                    <span>Kabupaten Magelang</span>
                </h1>

                <p>
                    Laboratorium Konstruksi UPTD Jasa dan Peralatan Konstruksi,
                    Dinas Pekerjaan Umum dan Penataan Ruang Kabupaten Magelang,
                    melayani kebutuhan pengujian material konstruksi.
                </p>

                <div class="hero-buttons">

                    <a class="btn btn-gold" href="register.php">
                        <i class="bi bi-file-earmark-plus"></i>
                        Ajukan Permohonan
                    </a>

                    <a class="btn btn-glass" href="#panduan">
                        <i class="bi bi-info-circle"></i>
                        Lihat Panduan
                    </a>

                </div>

                <div class="hero-note">
                    <span>
                        <i class="bi bi-check-circle-fill"></i>
                        Informasi layanan
                    </span>

                    <span>
                        <i class="bi bi-shield-check"></i>
                        Proses terpantau
                    </span>

                    <span>
                        <i class="bi bi-whatsapp"></i>
                        Bantuan melalui WhatsApp
                    </span>
                </div>

            </div>
        </div>
    </section>

    <!-- QUICK INFO -->
    <div class="container quick-info">

        <div class="quick-grid">

            <div class="quick-item">
                <div class="quick-icon">
                    <i class="bi bi-building"></i>
                </div>

                <div>
                    <strong>Laboratorium Konstruksi</strong>
                    <small>UPTD Jasa dan Peralatan Konstruksi</small>
                </div>
            </div>

            <div class="quick-item">
                <div class="quick-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>

                <div>
                    <strong>Kabupaten Magelang</strong>
                    <small>Dinas Pekerjaan Umum dan Penataan Ruang</small>
                </div>
            </div>

            <div class="quick-item">
                <div class="quick-icon">
                    <i class="bi bi-headset"></i>
                </div>

                <div>
                    <strong>Admin Laboratorium</strong>
                    <small>081523333390 · WhatsApp</small>
                </div>
            </div>

        </div>
    </div>

    <!-- LAYANAN -->
    <section class="section" id="layanan">

        <div class="container">

            <div class="section-head">

                <div class="section-kicker">
                    Layanan Laboratorium
                </div>

                <h2>Dukungan Pengujian untuk Kebutuhan Konstruksi</h2>

                <p>
                    Pilih jenis pengujian sesuai kebutuhan pekerjaan konstruksi Anda.
                    Informasi jenis dan paket pengujian lebih lanjut dapat dikonfirmasi
                    kepada admin laboratorium.
                </p>

            </div>

            <div class="services">

                <article class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-bricks"></i>
                    </div>
                    <h3>Pengujian Beton</h3>
                    <p>Layanan pengujian material beton untuk mendukung pekerjaan konstruksi.</p>
                </article>

                <article class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-layers"></i>
                    </div>
                    <h3>Pengujian Tanah</h3>
                    <p>Pengujian karakteristik tanah sesuai kebutuhan pekerjaan.</p>
                </article>

                <article class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-cone-striped"></i>
                    </div>
                    <h3>Pengujian Aspal</h3>
                    <p>Layanan pengujian material aspal untuk pekerjaan jalan.</p>
                </article>

                <article class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-rulers"></i>
                    </div>
                    <h3>Material Konstruksi</h3>
                    <p>Pengujian material konstruksi lainnya sesuai jenis layanan tersedia.</p>
                </article>

            </div>
        </div>
    </section>

    <!-- PANDUAN -->
    <section class="section guide-section" id="panduan">

        <div class="container guide-layout">

            <div class="guide-intro">

                <div class="section-kicker">
                    Panduan Pemohon
                </div>

                <h2>Cara Pengisian Form Permohonan Uji Lab</h2>

                <p>
                    Ikuti tahapan berikut agar permohonan pengujian dapat diterima
                    dan diproses oleh admin Laboratorium Konstruksi.
                </p>

                <div class="guide-contact">

                    <i class="bi bi-whatsapp"></i>

                    <div>
                        <strong>Admin Laboratorium: 081523333390</strong>
                        <small>Hubungi admin untuk konfirmasi dan informasi layanan.</small>
                    </div>

                </div>

            </div>

            <div>

                <div class="steps">

                    <article class="step">
                        <div class="step-number">01</div>
                        <div>
                            <h3>Isi data identitas dengan lengkap</h3>
                            <p>Pastikan seluruh data identitas terisi dengan benar dan nomor WhatsApp yang dicantumkan dalam keadaan aktif.</p>
                        </div>
                    </article>

                    <article class="step">
                        <div class="step-number">02</div>
                        <div>
                            <h3>Pilih jenis dan jumlah pengujian</h3>
                            <p>Pilih jenis pengujian serta jumlah pengujian sesuai kebutuhan pekerjaan konstruksi.</p>
                        </div>
                    </article>

                    <article class="step">
                        <div class="step-number">03</div>
                        <div>
                            <h3>Baca dan setujui pernyataan</h3>
                            <p>Periksa kembali data permohonan, kemudian centang bagian pernyataan atau persetujuan.</p>
                        </div>
                    </article>

                    <article class="step">
                        <div class="step-number">04</div>
                        <div>
                            <h3>Kirim permohonan</h3>
                            <p>Tekan tombol Submit/Kirim Permohonan untuk mengirim data melalui sistem.</p>
                        </div>
                    </article>

                    <article class="step">
                        <div class="step-number">05</div>
                        <div>
                            <h3>Konfirmasi melalui WhatsApp</h3>
                            <p>Setelah mengirim permohonan, klik tautan WhatsApp untuk terhubung dengan admin laboratorium.</p>
                        </div>
                    </article>

                    <article class="step">
                        <div class="step-number">06</div>
                        <div>
                            <h3>Pantau informasi dan tahapan proses</h3>
                            <p>Informasi, tagihan pembayaran, serta proses atau tahapan pengujian akan disampaikan melalui WhatsApp.</p>
                        </div>
                    </article>

                </div>

                <div class="important-note">
                    <strong>
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Perhatian
                    </strong>
                    Permohonan tidak dapat kami proses apabila belum dikonfirmasi
                    melalui WhatsApp kepada admin Laboratorium Konstruksi.
                </div>

            </div>
        </div>
    </section>

    <!-- CTA KONTAK -->
    <section class="cta" id="kontak">

        <div class="container">

            <div class="cta-panel">

                <div class="cta-copy">
                    <h2>Siap Mengajukan Permohonan Pengujian?</h2>
                    <p>Silakan masuk atau buat akun terlebih dahulu untuk menggunakan layanan permohonan online.</p>
                </div>

                <a class="btn btn-gold" href="login.php">
                    <i class="bi bi-arrow-right-circle"></i>
                    Masuk ke Sistem
                </a>

            </div>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer>

    <div class="container footer-inner">

        <div>
            <div class="footer-title">
                LABORATORIUM KONSTRUKSI KABUPATEN MAGELANG
            </div>

            <p>
                UPTD Jasa dan Peralatan Konstruksi ·
                Dinas Pekerjaan Umum dan Penataan Ruang
            </p>

            <p>
                © <?= date('Y') ?> Pemerintah Kabupaten Magelang.
            </p>
        </div>

        <div class="footer-links">
            <a href="#beranda">Beranda</a>
            <a href="#layanan">Layanan</a>
            <a href="#panduan">Panduan</a>

            <a
                href="<?= htmlspecialchars($linkWhatsApp, ENT_QUOTES, 'UTF-8') ?>"
                target="_blank"
                rel="noopener"
            >
                WhatsApp Admin
            </a>
        </div>

    </div>

</footer>

<!-- WHATSAPP FLOATING -->
<a
    class="wa-float"
    href="<?= htmlspecialchars($linkWhatsApp, ENT_QUOTES, 'UTF-8') ?>"
    target="_blank"
    rel="noopener"
    aria-label="Hubungi admin melalui WhatsApp"
>
    <i class="bi bi-whatsapp"></i>
</a>

<!-- JAVASCRIPT -->
<script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('show');
    });

    navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('show');
        });
    });
</script>

</body>
</html>
