<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Cadenza Music Jayapura</title>
    <meta name="description" content="Lembaga pendidikan musik terbaik di Jayapura" />
    <meta name="keywords" content="kursus musik, belajar musik, piano, gitar, drum, vocal, jayapura" />

    <!-- Favicons -->
    <link href="<?= base_url('template/landing/') ?>assets/img/favicon.png" rel="icon" />
    <link href="<?= base_url('template/landing/') ?>assets/img/apple-touch-icon.png" rel="apple-touch-icon" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet" />

    <!-- Vendor CSS Files -->
    <link href="<?= base_url('template/landing/') ?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?= base_url('template/landing/') ?>assets/vendor/bootstrap-icons/bootstrap-icons.css"
        rel="stylesheet" />
    <link href="<?= base_url('template/landing/') ?>assets/vendor/aos/aos.css" rel="stylesheet" />
    <link href="<?= base_url('template/landing/') ?>assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet" />
    <link href="<?= base_url('template/landing/') ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" />
    <link href="<?= base_url('template/landing/') ?>assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet" />

    <!-- Main CSS File -->
    <link href="<?= base_url('template/landing/') ?>assets/css/main.css" rel="stylesheet" />

    <!-- Custom CSS untuk tampilan data -->
    <style>
    /* ===== KELAS SECTION ===== */
    .kelas-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 80px 0;
    }

    .kelas-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        height: 100%;
        transition: all 0.3s;
        border: 2px solid transparent;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .kelas-card:hover {
        transform: translateY(-10px);
        border-color: #667eea;
        box-shadow: 0 15px 30px rgba(102, 126, 234, 0.2);
    }

    .kelas-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 32px;
    }

    .kelas-title {
        font-size: 24px;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
    }

    .kelas-description {
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .kelas-features {
        list-style: none;
        padding: 0;
        text-align: left;
        margin-bottom: 25px;
    }

    .kelas-features li {
        margin-bottom: 10px;
        padding-left: 25px;
        position: relative;
        color: #555;
    }

    .kelas-features li:before {
        content: "✓";
        position: absolute;
        left: 0;
        color: #28a745;
        font-weight: bold;
    }

    /* ===== PAKET SECTION ===== */
    .paket-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        position: relative;
        height: 100%;
    }

    .paket-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .paket-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .paket-header:after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.1);
        transform: skewY(-5deg) translateY(-50%);
    }

    .paket-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
    }

    .paket-duration {
        font-size: 16px;
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }

    .paket-body {
        padding: 30px;
    }

    .paket-price {
        font-size: 36px;
        font-weight: 800;
        color: #333;
        margin-bottom: 25px;
        text-align: center;
    }

    .paket-price span {
        font-size: 16px;
        color: #666;
        font-weight: 400;
    }

    .paket-features {
        list-style: none;
        padding: 0;
        margin-bottom: 30px;
    }

    .paket-features li {
        margin-bottom: 15px;
        padding-left: 30px;
        position: relative;
        color: #555;
    }

    .paket-features li:before {
        content: "✓";
        position: absolute;
        left: 0;
        color: #667eea;
        font-weight: bold;
        font-size: 18px;
    }

    .paket-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s;
    }

    .paket-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    .popular-badge {
        position: absolute;
        top: 20px;
        right: -30px;
        background: #ffc107;
        color: #333;
        padding: 8px 40px;
        transform: rotate(45deg);
        font-weight: 600;
        font-size: 14px;
        z-index: 2;
    }

    /* ===== INSTRUKTUR SECTION ===== */
    .instruktur-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
        height: 100%;
        cursor: pointer;
    }

    .instruktur-card:hover {
        transform: translateY(-10px);
    }

    .instruktur-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s;
    }

    .instruktur-card:hover .instruktur-img {
        transform: scale(1.05);
    }

    .instruktur-info {
        padding: 20px;
        text-align: center;
    }

    .instruktur-name {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #333;
    }

    .instruktur-specialty {
        color: #667eea;
        font-weight: 600;
        margin-bottom: 15px;
        display: block;
    }

    .detail-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .detail-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    /* Modal Instruktur */
    .modal-instruktur-img {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 20px;
        border: 5px solid #667eea;
    }

    /* ===== GALERI SECTION ===== */
    .galeri-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
    }

    .galeri-item:hover {
        transform: scale(1.03);
    }

    .galeri-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .galeri-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 15px;
        transform: translateY(100%);
        transition: transform 0.3s;
    }

    .galeri-item:hover .galeri-overlay {
        transform: translateY(0);
    }

    /* ===== TESTIMONI SECTION ===== */
    .testimonial-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        height: 100%;
        transition: transform 0.3s;
        position: relative;
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
    }

    .testimonial-quote {
        position: absolute;
        top: 15px;
        left: 15px;
        font-size: 24px;
        color: #667eea;
        opacity: 0.3;
    }

    .testimonial-text {
        font-style: italic;
        color: #555;
        line-height: 1.6;
        margin-top: 10px;
    }

    .testimonial-author {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #eee;
        font-weight: 600;
        color: #333;
    }

    .testimonial-rating {
        color: #ffc107;
        margin-bottom: 10px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {

        .kelas-card,
        .paket-card,
        .instruktur-card,
        .testimonial-card {
            margin-bottom: 20px;
        }

        .kelas-icon {
            width: 60px;
            height: 60px;
            font-size: 24px;
        }

        .paket-price {
            font-size: 28px;
        }
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title h2 {
        color: #333;
        font-weight: 700;
        margin-bottom: 15px;
        position: relative;
        display: inline-block;
    }

    .section-title h2:after {
        content: '';
        position: absolute;
        width: 50px;
        height: 3px;
        background: #667eea;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
    }

    .section-title p {
        color: #666;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
    }
    </style>
</head>

<body class="index-page">
    <header id="header" class="header fixed-top">
        <div class="topbar d-flex align-items-center dark-background">
            <div class="container d-flex justify-content-center justify-content-md-between">
                <div class="contact-info d-flex align-items-center">
                    <!-- <i class="bi bi-envelope d-flex align-items-center"><a
                            href="mailto:contact@example.com">cadenzamusicjayapura@gmail.com</a></i> -->
                    <i class="bi bi-phone d-flex align-items-center ms-4"><span>+62 813 4457 3356</span></i>
                </div>
            </div>
        </div>

        <div class="branding d-flex align-items-cente">
            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="<?= base_url('/') ?>" class="logo d-flex align-items-center">
                    <h1 class="sitename">Cadenza Music Jayapura</h1>
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li><a href="#hero">Beranda</a></li>
                        <li><a href="#kelas">Kelas</a></li>
                        <li><a href="#paket">Paket</a></li>
                        <li><a href="#instruktur">Instruktur</a></li>
                        <li><a href="#galeri">Galeri</a></li>
                        <li><a href="#testimoni">Testimoni</a></li>
                        <li><a href="#footer">Kontak</a></li>
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <!-- Hero Section -->
        <section id="hero" class="hero section mt-5">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <h2 data-aos="fade-right" data-aos-delay="300">
                                Ayo bergabung bersama <span class="highlight">Cadenza Music Jayapura</span> untuk
                                mengembangkan bakat musik Anda!
                            </h2>

                            <p class="hero-description" data-aos="fade-right" data-aos-delay="400">
                                Bergabunglah dengan ratusan siswa lainnya yang telah merasakan transformasi luar biasa
                                dalam perjalanan musik mereka. Kami menawarkan program pembelajaran yang adaptif, dengan
                                instruktur berpengalaman, serta fasilitas yang memadai untuk mendukung perkembangan
                                musikal Anda.
                            </p>

                            <div class="emergency-contact" data-aos="fade-right" data-aos-delay="700">
                                <div class="emergency-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div class="emergency-info">
                                    <small>Kontak Kami</small>
                                    <strong>+62 813 4457 3356</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
                            <div class="main-image">
                                <img src="<?= base_url('template/landing/') ?>assets/img/hero_1.jpg"
                                    alt="Modern Healthcare Facility" class="img-fluid" />
                                <div class="floating-card appointment-card">
                                    <div class="card-icon">
                                        <i class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="card-content">
                                        <h6>Buka Senin-Sabtu</h6>
                                        <p>2:30 WIT</p>
                                        <small>Entrop, Jayapura Selatan</small>
                                    </div>
                                </div>
                            </div>
                            <div class="background-elements">
                                <div class="element element-1"></div>
                                <div class="element element-2"></div>
                                <div class="element element-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kelas Section -->
        <section id="kelas" class="kelas-section section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Kelas Musik Kami</h2>
                <p>
                    Pilih kelas musik yang sesuai dengan minat dan bakat Anda. Kami menyediakan berbagai pilihan kelas
                    dengan instruktur profesional.
                </p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-4">
                    <!-- Piano -->
                    <div class="col-lg-3 col-md-6">
                        <div class="kelas-card" data-aos="zoom-in" data-aos-delay="100">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Piano</h3>
                            <p class="kelas-description">
                                Belajar piano klasik dan modern dengan teknik yang benar dan kurikulum terstruktur.
                            </p>
                            <ul class="kelas-features">
                                <li>Teknik dasar hingga mahir</li>
                                <li>Reading sheet music</li>
                                <li>Improvisasi dan komposisi</li>
                                <li>Persiapan ujian musik</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Keyboard -->
                    <div class="col-lg-3 col-md-6">
                        <div class="kelas-card" data-aos="zoom-in" data-aos-delay="150">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Keyboard</h3>
                            <p class="kelas-description">
                                Menguasai keyboard untuk berbagai genre musik pop, rock, jazz, dan kontemporer.
                            </p>
                            <ul class="kelas-features">
                                <li>Chord progression</li>
                                <li>Rhythm patterns</li>
                                <li>Sound programming</li>
                                <li>Performance techniques</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Drum -->
                    <div class="col-lg-3 col-md-6">
                        <div class="kelas-card" data-aos="zoom-in" data-aos-delay="200">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Drum</h3>
                            <p class="kelas-description">
                                Kembangkan sense of rhythm dan teknik drumming untuk berbagai aliran musik.
                            </p>
                            <ul class="kelas-features">
                                <li>Basic rudiments</li>
                                <li>Groove and fill</li>
                                <li>Drum chart reading</li>
                                <li>Band performance</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Gitar -->
                    <div class="col-lg-3 col-md-6">
                        <div class="kelas-card" data-aos="zoom-in" data-aos-delay="250">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Gitar</h3>
                            <p class="kelas-description">
                                Belajar gitar akustik dan elektrik dengan fokus pada teknik dan ekspresi musikal.
                            </p>
                            <ul class="kelas-features">
                                <li>Chord mastery</li>
                                <li>Fingerstyle techniques</li>
                                <li>Lead guitar improvisation</li>
                                <li>Music theory application</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Biola -->
                    <div class="col-lg-3 col-md-6">
                        <div class="kelas-card" data-aos="zoom-in" data-aos-delay="300">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Biola</h3>
                            <p class="kelas-description">
                                Pelajari teknik biola yang benar mulai dari dasar hingga tingkat lanjut.
                            </p>
                            <ul class="kelas-features">
                                <li>Bow holding techniques</li>
                                <li>Finger positioning</li>
                                <li>Vibrato and pizzicato</li>
                                <li>Classical repertoire</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Bass -->
                    <div class="col-lg-3 col-md-6">
                        <div class="kelas-card" data-aos="zoom-in" data-aos-delay="350">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Bass</h3>
                            <p class="kelas-description">
                                Kuasai teknik bass untuk menjadi backbone dalam berbagai formasi band.
                            </p>
                            <ul class="kelas-features">
                                <li>Fingerstyle and pick techniques</li>
                                <li>Walking bass lines</li>
                                <li>Slap and pop techniques</li>
                                <li>Groove development</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Vokal -->
                    <div class="col-lg-3 col-md-6">
                        <div class="kelas-card" data-aos="zoom-in" data-aos-delay="400">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Vokal</h3>
                            <p class="kelas-description">
                                Kembangkan suara Anda dengan teknik vokal yang sehat dan ekspresif.
                            </p>
                            <ul class="kelas-features">
                                <li>Breathing techniques</li>
                                <li>Vocal range expansion</li>
                                <li>Stage performance</li>
                                <li>Microphone techniques</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Saxophone -->
                    <div class="col-lg-3 col-md-6">
                        <div class="kelas-card" data-aos="zoom-in" data-aos-delay="450">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Saxophone</h3>
                            <p class="kelas-description">
                                Pelajari saxophone untuk jazz, klasik, dan musik kontemporer.
                            </p>
                            <ul class="kelas-features">
                                <li>Embouchure development</li>
                                <li>Fingering techniques</li>
                                <li>Improvisation skills</li>
                                <li>Jazz standards</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Paket Section -->
        <section id="paket" class="featured-departments section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Paket-Paket Pembelajaran Kami</h2>
                <p>
                    Pilih paket pembelajaran yang sesuai dengan kebutuhan dan tujuan musik Anda
                </p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-5">
                    <?php if (!empty($paket)): ?>
                    <?php foreach ($paket as $index => $p): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="paket-card" data-aos="zoom-in" data-aos-delay="<?= ($index + 1) * 100 ?>">
                            <?php if ($index == 1): ?>
                            <div class="popular-badge">POPULAR</div>
                            <?php endif; ?>

                            <div class="paket-header">
                                <h3 class="paket-title"><?= esc($p['namaPaket']) ?></h3>
                                <div class="paket-duration"><?= esc($p['durasiPaket']) ?></div>
                            </div>

                            <div class="paket-body">
                                <div class="paket-price">
                                    Rp <?= number_format($p['hargaPaket'], 0, ',', '.') ?>
                                    <span></span>
                                </div>

                                <ul class="paket-features">
                                    <?php
                                        // Generate fitur berdasarkan paket
                                        $features = [
                                            'Pertemuan 1-2 kali/minggu',
                                            'Materi disesuaikan level',
                                            'Free konsultasi jadwal',
                                            'Laporan perkembangan bulanan',
                                            'Sertifikat kelulusan',
                                            'Akses studio diluar jam kelas'
                                        ];
                                        
                                        foreach ($features as $feature):
                                        ?>
                                    <li><?= $feature ?></li>
                                    <?php endforeach; ?>
                                </ul>

                                <button class="paket-btn"
                                    onclick="showPaketModal('<?= esc($p['namaPaket']) ?>', '<?= esc($p['durasiPaket']) ?>', <?= $p['hargaPaket'] ?>)">
                                    Pilih Paket Ini
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div class="col-12 text-center">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Data paket sedang dalam pengembangan.
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="emergency-banner mt-5" data-aos="fade-up" data-aos-delay="400">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="emergency-content">
                                <h3>Konsultasi Gratis untuk Memilih Paket</h3>
                                <p>
                                    Hubungi kami untuk mendapatkan konsultasi gratis dan memilih paket pembelajaran yang
                                    paling sesuai dengan level dan tujuan musik Anda.
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <a href="tel:+6281234567890" class="emergency-btn">
                                <i class="bi bi-telephone-fill"></i>
                                +6281344573356
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Instruktur Section -->
        <section id="instruktur" class="find-a-doctor section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Instruktur-instruktur Kami</h2>
                <p>Tim instruktur profesional dan berpengalaman di bidangnya masing-masing</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <?php if (!empty($instruktur)): ?>
                <div class="row g-4">
                    <?php foreach ($instruktur as $index => $inst): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="instruktur-card" data-aos="zoom-in" data-aos-delay="<?= ($index + 1) * 100 ?>"
                            onclick="showInstrukturModal(
                                 '<?= esc($inst['namaInstruktur']) ?>',
                                 '<?= esc($inst['bidangKeahlian']) ?>',
                                 '<?= !empty($inst['pasFoto']) ? base_url('uploads/instruktur/' . $inst['pasFoto']) : base_url('template/landing/') . 'assets/img/default-instruktur.jpg' ?>',
                                 '<?= esc($inst['pengalaman'] ?? '5+') ?>',
                                 '<?= esc($inst['deskripsi'] ?? 'Instruktur berpengalaman di Cadenza Music') ?>',
                                 '<?= esc($inst['pendidikan'] ?? 'Lulusan Institut Musik Indonesia') ?>'
                             )">
                            <?php if (!empty($inst['pasFoto'])): ?>
                            <img src="<?= base_url('uploads/instruktur/' . $inst['pasFoto']) ?>"
                                alt="<?= esc($inst['namaInstruktur']) ?>" class="instruktur-img">
                            <?php else: ?>
                            <img src="<?= base_url('template/landing/') ?>assets/img/default-instruktur.jpg"
                                alt="Default" class="instruktur-img">
                            <?php endif; ?>
                            <div class="instruktur-info">
                                <h4 class="instruktur-name"><?= esc($inst['namaInstruktur']) ?></h4>
                                <span class="instruktur-specialty"><?= esc($inst['bidangKeahlian']) ?></span>
                                <?php if (!empty($inst['pengalaman'])): ?>
                                <div class="instruktur-experience small text-muted mb-3">
                                    <i class="bi bi-award me-1"></i>
                                    <?= esc($inst['pengalaman']) ?> Tahun
                                </div>
                                <?php endif; ?>
                                <button class="detail-btn">Lihat Detail</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Data instruktur sedang dalam pengembangan.
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Galeri Section -->
        <section id="galeri" class="home-about section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Galeri Kegiatan Kami</h2>
                <p>Momen-momen spesial dan kegiatan pembelajaran di Cadenza Music</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <?php if (!empty($galeri)): ?>
                <div class="row g-4">
                    <?php foreach ($galeri as $index => $g): ?>
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="<?= ($index + 1) * 100 ?>">
                        <div class="galeri-item">
                            <?php if (!empty($g['photo'])): ?>
                            <img src="<?= base_url('uploads/galeri/' . $g['photo']) ?>"
                                alt="<?= esc($g['judul'] ?? 'Galeri Cadenza') ?>" class="img-fluid">
                            <?php else: ?>
                            <img src="<?= base_url('template/landing/') ?>assets/img/default-galeri.jpg" alt="Default"
                                class="img-fluid">
                            <?php endif; ?>
                            <div class="galeri-overlay">
                                <?php if (!empty($g['judul'])): ?>
                                <h6 class="mb-1"><?= esc($g['judul']) ?></h6>
                                <?php endif; ?>
                                <?php if (!empty($g['deskripsi'])): ?>
                                <p class="mb-0 small"><?= esc($g['deskripsi']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Galeri sedang dalam pengembangan.
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Testimoni Section -->
        <section id="testimoni" class="featured-services section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Testimoni Siswa</h2>
                <p>Apa kata mereka tentang pengalaman belajar di Cadenza Music</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <?php if (!empty($testimoni)): ?>
                <div class="row g-4">
                    <?php foreach ($testimoni as $index => $t): ?>
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="<?= ($index + 1) * 100 ?>">
                        <div class="testimonial-card">
                            <div class="testimonial-quote">"</div>
                            <div class="testimonial-rating">
                                <?php
                                $rating = $t['rating'] ?? 5;
                                for ($i = 1; $i <= 5; $i++):
                                    if ($i <= $rating):
                                ?>
                                <i class="bi bi-star-fill"></i>
                                <?php else: ?>
                                <i class="bi bi-star"></i>
                                <?php
                                    endif;
                                endfor;
                                ?>
                            </div>
                            <p class="testimonial-text">"<?= esc($t['testimoni']) ?>"</p>
                            <div class="testimonial-author">
                                <?= esc($t['nama']) ?>
                                <?php if (!empty($t['kelas'])): ?>
                                <span class="text-muted d-block small">Kelas <?= esc($t['kelas']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Testimoni sedang dalam pengembangan.
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer id="footer" class="footer-16 footer position-relative">
        <div class="container">
            <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-start">
                    <div class="col-lg-5">
                        <div class="brand-section">
                            <a href="<?= base_url('/') ?>" class="logo d-flex align-items-center mb-4">
                                <span class="sitename">Cadenza Music Jayapura</span>
                            </a>

                            <div class="contact-info mt-5">
                                <div class="contact-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>Entrop, Jayapura Selatan</span>
                                </div>
                                <div class="contact-item">
                                    <i class="bi bi-telephone"></i>
                                    <span>+62 812 3456 7890</span>
                                </div>
                                <div class="contact-item">
                                    <i class="bi bi-envelope"></i>
                                    <span>cadenzamusicjayapura@gmail.com</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="copyright">
                                <p>
                                    © <span class="sitename">Cadenza Music Jayapura</span>. All rights reserved.
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="legal-links">
                                <!-- <a href="#!">Privacy Policy</a>
                                <a href="#!">Terms of Service</a>
                                <a href="#!">Cookie Policy</a> -->
                                <div class="credits">
                                    Designed by DM</a>.
                                    <!-- Distributed by <a href="https://themewagon.com" target="_blank">ThemeWagon</a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll Top -->
    <a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Modal Instruktur -->
    <div class="modal fade" id="instrukturModal" tabindex="-1" aria-labelledby="instrukturModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="instrukturModalLabel">Detail Instruktur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img id="modalInstrukturImg" src="" alt="" class="modal-instruktur-img">
                        </div>
                        <div class="col-md-8">
                            <h3 id="modalInstrukturName" class="mb-2"></h3>
                            <div id="modalInstrukturSpecialty" class="badge bg-primary mb-3"></div>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="info-item">
                                        <small class="text-muted">Pengalaman</small>
                                        <div id="modalInstrukturExperience" class="fw-bold"></div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-item">
                                        <small class="text-muted">Pendidikan</small>
                                        <div id="modalInstrukturEducation" class="fw-bold"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted">Tentang Instruktur</small>
                                <p id="modalInstrukturDescription" class="mb-0"></p>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a href="https://wa.me/6281344573356" class="btn btn-primary">
                        <i class="bi bi-telephone me-1"></i> Hubungi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Paket -->
    <div class="modal fade" id="paketModal" tabindex="-1" aria-labelledby="paketModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paketModalLabel">Detail Paket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 id="modalPaketName" class="mb-2"></h4>
                    <div id="modalPaketDuration" class="text-muted mb-4"></div>

                    <div class="text-center mb-4">
                        <h3 id="modalPaketPrice" class="text-primary"></h3>
                        <small class="text-muted"></small>
                    </div>

                    <h6>Fitur Utama:</h6>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success me-2"></i> Pertemuan 1-2 kali/minggu</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i> Materi disesuaikan level</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i> Free konsultasi jadwal</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i> Laporan perkembangan bulanan</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i> Sertifikat kelulusan</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i> Akses studio diluar jam kelas</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a href="https://wa.me/6281344573356?text=Halo,%20saya%20ingin%20mendaftar%20paket%20"
                        class="btn btn-success" id="modalWhatsappBtn">
                        <i class="bi bi-whatsapp me-1"></i> Daftar via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Vendor JS Files -->
    <script src="<?= base_url('template/landing/') ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('template/landing/') ?>assets/vendor/php-email-form/validate.js"></script>
    <script src="<?= base_url('template/landing/') ?>assets/vendor/aos/aos.js"></script>
    <script src="<?= base_url('template/landing/') ?>assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="<?= base_url('template/landing/') ?>assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="<?= base_url('template/landing/') ?>assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="<?= base_url('template/landing/') ?>assets/js/main.js"></script>

    <!-- Custom Script -->
    <script>
    // Fungsi untuk modal instruktur
    function showInstrukturModal(name, specialty, image, experience, description, education) {
        document.getElementById('modalInstrukturName').textContent = name;
        document.getElementById('modalInstrukturSpecialty').textContent = specialty;
        document.getElementById('modalInstrukturImg').src = image;
        document.getElementById('modalInstrukturImg').alt = name;
        document.getElementById('modalInstrukturExperience').textContent = experience + ' Tahun Pengalaman';
        document.getElementById('modalInstrukturDescription').textContent = description;
        document.getElementById('modalInstrukturEducation').textContent = education;

        const modal = new bootstrap.Modal(document.getElementById('instrukturModal'));
        modal.show();
    }

    // Fungsi untuk modal paket
    function showPaketModal(name, duration, price) {
        document.getElementById('modalPaketName').textContent = name;
        document.getElementById('modalPaketDuration').textContent = duration;
        document.getElementById('modalPaketPrice').textContent = 'Rp ' + price.toLocaleString('id-ID');

        // Update WhatsApp button
        const whatsappBtn = document.getElementById('modalWhatsappBtn');
        const message = `Halo, saya ingin mendaftar paket ${name} (${duration}) di Cadenza Music Jayapura`;
        whatsappBtn.href = `https://wa.me/6281344573356?text=${encodeURIComponent(message)}`;

        const modal = new bootstrap.Modal(document.getElementById('paketModal'));
        modal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll untuk navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animasi saat scroll
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Preloader
        const preloader = document.getElementById('preloader');
        if (preloader) {
            window.addEventListener('load', () => {
                preloader.style.display = 'none';
            });
        }

        // Scroll top button
        const scrollTop = document.getElementById('scroll-top');
        if (scrollTop) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    scrollTop.classList.add('active');
                } else {
                    scrollTop.classList.remove('active');
                }
            });

            scrollTop.addEventListener('click', (e) => {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    });
    </script>
</body>

</html>