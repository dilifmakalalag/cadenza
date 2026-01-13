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

    <!-- Custom CSS -->
    <style>
    /* Kelas Section Styles */
    .kelas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .kelas-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
    }

    .kelas-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .kelas-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .kelas-icon {
        font-size: 50px;
        margin-bottom: 15px;
        display: inline-block;
    }

    .kelas-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .kelas-level {
        background: rgba(255, 255, 255, 0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 14px;
        display: inline-block;
    }

    .kelas-content {
        padding: 25px;
    }

    .kelas-features {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
    }

    .kelas-features li {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
    }

    .kelas-features li:last-child {
        border-bottom: none;
    }

    .kelas-features li i {
        color: #667eea;
        margin-right: 10px;
        width: 20px;
    }

    .kelas-price {
        font-size: 24px;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 15px;
    }

    .kelas-button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s;
    }

    .kelas-button:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    /* Instruktur Modal Styles */
    .instruktur-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
    }

    .instruktur-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .instruktur-img-container {
        height: 250px;
        overflow: hidden;
    }

    .instruktur-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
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
        font-size: 16px;
    }

    .instruktur-experience {
        color: #666;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .btn-detail {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-detail:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 20px;
        border: none;
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px 20px 0 0;
        border: none;
        padding: 25px;
    }

    .modal-body {
        padding: 30px;
    }

    .instruktur-modal-img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 20px;
    }

    .modal-feature {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .modal-feature i {
        color: #667eea;
        font-size: 20px;
        margin-right: 15px;
        width: 30px;
    }

    .modal-feature-content h6 {
        margin-bottom: 5px;
        color: #333;
    }

    .modal-feature-content p {
        margin-bottom: 0;
        color: #666;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .kelas-grid {
            grid-template-columns: 1fr;
        }

        .modal-body {
            padding: 20px;
        }

        .instruktur-modal-img {
            height: 200px;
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
                    <i class="bi bi-envelope d-flex align-items-center"><a
                            href="mailto:contact@example.com">cadenzamusicjayapura@gmail.com</a></i>
                    <i class="bi bi-phone d-flex align-items-center ms-4"><span>+62 812 3456 7890</span></i>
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
                        <li><a href="#tentang">Tentang</a></li>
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

        <!-- Home About Section -->
        <section id="tentang" class="home-about section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
                        <div class="about-content">
                            <h2 class="section-heading">
                                Tentang Kami di Cadenza Music Jayapura
                            </h2>
                            <p class="lead-text">
                                Cadenza Music Jayapura adalah salah satu lembaga pendidikan musik di Kota Jayapura
                                yang berfokus pada pengembangan potensi musikal setiap individu secara personal,
                                kreatif, dan kontekstual. Kami percaya bahwa setaip orang memiliki bakat musik yang unik
                                dan perlu dikembangkan melalui metode pembalajaran yang sesuai dengan kebutuhan, usia,
                                dan tujuan masing-masing siwa.
                            </p>

                            <h3>Visi</h3>
                            <p>
                                Menjadi lembaga kursus musik yang unggul, kreatif, dan profesional dalam mengembangkan
                                potensi musikal setiap individu untuk mencapai prestasi dan ekspresi terbaiknya.
                            </p>

                            <h3>Misi</h3>
                            <div class="mission-list">
                                <ul style="list-style-type: none; padding-left: 0;">
                                    <li style="margin-bottom: 12px;">
                                        <i class="bi bi-check-circle" style="color: #0d6efd; margin-right: 8px;"></i>
                                        Menyelenggarakan pembelajaran musik yang berkualitas dan menyenangkan bagi semua
                                        kalangan.
                                    </li>
                                    <li style="margin-bottom: 12px;">
                                        <i class="bi bi-check-circle" style="color: #0d6efd; margin-right: 8px;"></i>
                                        Mengembangkan kemampuan teknis dan ekspresif siswa melalui metode yang relevan.
                                    </li>
                                    <li style="margin-bottom: 12px;">
                                        <i class="bi bi-check-circle" style="color: #0d6efd; margin-right: 8px;"></i>
                                        Mendorong siswa untuk tampil percaya diri melalui kegiatan recital, ujian level,
                                        dan pertunjukan musik.
                                    </li>
                                    <li style="margin-bottom: 12px;">
                                        <i class="bi bi-check-circle" style="color: #0d6efd; margin-right: 8px;"></i>
                                        Menciptakan lingkungan belajar yang positif, disiplin, dan berorientasi pada
                                        hasil.
                                    </li>
                                    <li>
                                        <i class="bi bi-check-circle" style="color: #0d6efd; margin-right: 8px;"></i>
                                        Menjalin kerja sama dengan berbagai pihak dalam pengembangan pendidikan musik di
                                        Jayapura.
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                        <div class="about-visual">
                            <div class="main-image">
                                <img src="<?= base_url('template/landing/') ?>assets/img/hero_2.jpeg"
                                    alt="Studio Musik Modern Cadenza" class="img-fluid" />
                            </div>
                            <div class="floating-card">
                                <div class="card-content">
                                    <div class="icon">
                                        <i class="bi bi-music-note-beamed"></i>
                                    </div>
                                    <div class="card-text">
                                        <h4>Pembelajaran Fleksibel</h4>
                                        <p>Kelas disesuaikan dengan jadwal Anda</p>
                                    </div>
                                </div>
                            </div>
                            <div class="experience-badge">
                                <div class="badge-content">
                                    <span class="years">5+</span>
                                    <span class="text">Tahun Melayani Komunitas Musik</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kelas Section -->
        <section id="kelas" class="section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Kelas-kelas Pembelajaran Kami</h2>
                <p>
                    Pilih kelas yang sesuai dengan minat dan bakat musik Anda. Kami menyediakan berbagai pilihan kelas
                    dengan instruktur profesional di bidangnya masing-masing.
                </p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="kelas-grid">
                    <!-- Kelas Piano -->
                    <div class="kelas-card" data-aos="zoom-in" data-aos-delay="100">
                        <div class="kelas-header">
                            <div class="kelas-icon">
                                <i class="bi bi-piano"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Piano</h3>
                            <div class="kelas-level">Pemula - Mahir</div>
                        </div>
                        <div class="kelas-content">
                            <ul class="kelas-features">
                                <li><i class="bi bi-check-circle"></i> Teknik dasar piano klasik & modern</li>
                                <li><i class="bi bi-check-circle"></i> Pembelajaran notasi musik & chord</li>
                                <li><i class="bi bi-check-circle"></i> Latihan lagu populer & klasik</li>
                                <li><i class="bi bi-check-circle"></i> Persiapan ujian musik</li>
                            </ul>
                            <div class="kelas-price">Mulai Rp 350.000/bulan</div>
                            <button class="kelas-button">Daftar Sekarang</button>
                        </div>
                    </div>

                    <!-- Kelas Keyboard -->
                    <div class="kelas-card" data-aos="zoom-in" data-aos-delay="150">
                        <div class="kelas-header">
                            <div class="kelas-icon">
                                <i class="bi bi-keyboard"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Keyboard</h3>
                            <div class="kelas-level">Pemula - Lanjutan</div>
                        </div>
                        <div class="kelas-content">
                            <ul class="kelas-features">
                                <li><i class="bi bi-check-circle"></i> Teknik bermain keyboard modern</li>
                                <li><i class="bi bi-check-circle"></i> Penggunaan rhythm & auto-accompaniment</li>
                                <li><i class="bi bi-check-circle"></i> Aransemen lagu pop & jazz</li>
                                <li><i class="bi bi-check-circle"></i> Praktek band & ensemble</li>
                            </ul>
                            <div class="kelas-price">Mulai Rp 300.000/bulan</div>
                            <button class="kelas-button">Daftar Sekarang</button>
                        </div>
                    </div>

                    <!-- Kelas Drum -->
                    <div class="kelas-card" data-aos="zoom-in" data-aos-delay="200">
                        <div class="kelas-header">
                            <div class="kelas-icon">
                                <i class="bi bi-drum"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Drum</h3>
                            <div class="kelas-level">Pemula - Profesional</div>
                        </div>
                        <div class="kelas-content">
                            <ul class="kelas-features">
                                <li><i class="bi bi-check-circle"></i> Teknik pukulan dasar & rudiment</li>
                                <li><i class="bi bi-check-circle"></i> Pola ritme berbagai genre musik</li>
                                <li><i class="bi bi-check-circle"></i> Improvisasi & fill drum</li>
                                <li><i class="bi bi-check-circle"></i> Praktek dengan backing track</li>
                            </ul>
                            <div class="kelas-price">Mulai Rp 400.000/bulan</div>
                            <button class="kelas-button">Daftar Sekarang</button>
                        </div>
                    </div>

                    <!-- Kelas Biola -->
                    <div class="kelas-card" data-aos="zoom-in" data-aos-delay="250">
                        <div class="kelas-header">
                            <div class="kelas-icon">
                                <i class="bi bi-violin"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Biola</h3>
                            <div class="kelas-level">Pemula - Mahir</div>
                        </div>
                        <div class="kelas-content">
                            <ul class="kelas-features">
                                <li><i class="bi bi-check-circle"></i> Teknik pegang bow & fingering</li>
                                <li><i class="bi bi-check-circle"></i> Latihan scale & etude</li>
                                <li><i class="bi bi-check-circle"></i> Repertoire klasik & modern</li>
                                <li><i class="bi bi-check-circle"></i> Persiapan pertunjukan solo</li>
                            </ul>
                            <div class="kelas-price">Mulai Rp 450.000/bulan</div>
                            <button class="kelas-button">Daftar Sekarang</button>
                        </div>
                    </div>

                    <!-- Kelas Gitar -->
                    <div class="kelas-card" data-aos="zoom-in" data-aos-delay="100">
                        <div class="kelas-header">
                            <div class="kelas-icon">
                                <i class="bi bi-guitar"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Gitar</h3>
                            <div class="kelas-level">Pemula - Mahir</div>
                        </div>
                        <div class="kelas-content">
                            <ul class="kelas-features">
                                <li><i class="bi bi-check-circle"></i> Akustik & elektrik gitar</li>
                                <li><i class="bi bi-check-circle"></i> Chord, scale & teknik picking</li>
                                <li><i class="bi bi-check-circle"></i> Fingerstyle & solo gitar</li>
                                <li><i class="bi bi-check-circle"></i> Praktek lagu berbagai genre</li>
                            </ul>
                            <div class="kelas-price">Mulai Rp 350.000/bulan</div>
                            <button class="kelas-button">Daftar Sekarang</button>
                        </div>
                    </div>

                    <!-- Kelas Bass -->
                    <div class="kelas-card" data-aos="zoom-in" data-aos-delay="150">
                        <div class="kelas-header">
                            <div class="kelas-icon">
                                <i class="bi bi-music-note-list"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Bass</h3>
                            <div class="kelas-level">Pemula - Lanjutan</div>
                        </div>
                        <div class="kelas-content">
                            <ul class="kelas-features">
                                <li><i class="bi bi-check-circle"></i> Teknik fingerstyle & slap bass</li>
                                <li><i class="bi bi-check-circle"></i> Rhythm & groove development</li>
                                <li><i class="bi bi-check-circle"></i> Walking bass & improvisasi</li>
                                <li><i class="bi bi-check-circle"></i> Praktek dengan band</li>
                            </ul>
                            <div class="kelas-price">Mulai Rp 400.000/bulan</div>
                            <button class="kelas-button">Daftar Sekarang</button>
                        </div>
                    </div>

                    <!-- Kelas Vokal -->
                    <div class="kelas-card" data-aos="zoom-in" data-aos-delay="200">
                        <div class="kelas-header">
                            <div class="kelas-icon">
                                <i class="bi bi-mic-fill"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Vokal</h3>
                            <div class="kelas-level">Pemula - Profesional</div>
                        </div>
                        <div class="kelas-content">
                            <ul class="kelas-features">
                                <li><i class="bi bi-check-circle"></i> Teknik pernafasan & vokal dasar</li>
                                <li><i class="bi bi-check-circle"></i> Pengembangan range & tone</li>
                                <li><i class="bi bi-check-circle"></i> Interpretasi lagu & ekspresi</li>
                                <li><i class="bi bi-check-circle"></i> Persiapan audisi & rekaman</li>
                            </ul>
                            <div class="kelas-price">Mulai Rp 300.000/bulan</div>
                            <button class="kelas-button">Daftar Sekarang</button>
                        </div>
                    </div>

                    <!-- Kelas Saxophone -->
                    <div class="kelas-card" data-aos="zoom-in" data-aos-delay="250">
                        <div class="kelas-header">
                            <div class="kelas-icon">
                                <i class="bi bi-saxophone"></i>
                            </div>
                            <h3 class="kelas-title">Kelas Saxophone</h3>
                            <div class="kelas-level">Pemula - Mahir</div>
                        </div>
                        <div class="kelas-content">
                            <ul class="kelas-features">
                                <li><i class="bi bi-check-circle"></i> Teknik embouchure & fingering</li>
                                <li><i class="bi bi-check-circle"></i> Scale, arpeggio & improvisasi</li>
                                <li><i class="bi bi-check-circle"></i> Jazz & blues repertoire</li>
                                <li><i class="bi bi-check-circle"></i> Praktek dengan rhythm section</li>
                            </ul>
                            <div class="kelas-price">Mulai Rp 500.000/bulan</div>
                            <button class="kelas-button">Daftar Sekarang</button>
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
                    <?php foreach ($paket as $p): ?>
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                        <div class="paket-card">
                            <div class="paket-title">
                                <?= esc($p['namaPaket']) ?>
                            </div>
                            <div class="paket-duration">
                                <?= esc($p['durasiPaket']) ?>
                            </div>
                            <div class="paket-price">
                                Rp <?= number_format($p['hargaPaket'], 0, ',', '.') ?>
                            </div>
                            <?php if (!empty($p['deskripsi'])): ?>
                            <div class="paket-description">
                                <?= esc($p['deskripsi']) ?>
                            </div>
                            <?php endif; ?>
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
            </div>
        </section>

        <!-- Instruktur Section -->
        <section id="instruktur" class="section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Instruktur-instruktur Kami</h2>
                <p>Tim instruktur profesional dan berpengalaman di bidangnya masing-masing</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <?php if (!empty($instruktur)): ?>
                <div class="row g-4">
                    <?php foreach ($instruktur as $index => $inst): ?>
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="<?= ($index % 4) * 100 ?>">
                        <div class="instruktur-card">
                            <div class="instruktur-img-container">
                                <?php if (!empty($inst['pasFoto'])): ?>
                                <img src="<?= base_url('uploads/instruktur/' . $inst['pasFoto']) ?>"
                                    alt="<?= esc($inst['namaInstruktur']) ?>" class="instruktur-img">
                                <?php else: ?>
                                <img src="<?= base_url('template/landing/') ?>assets/img/default-instruktur.jpg"
                                    alt="Default" class="instruktur-img">
                                <?php endif; ?>
                            </div>
                            <div class="instruktur-info">
                                <h4 class="instruktur-name"><?= esc($inst['namaInstruktur']) ?></h4>
                                <div class="instruktur-specialty"><?= esc($inst['bidangKeahlian']) ?></div>
                                <?php if (!empty($inst['pengalaman'])): ?>
                                <div class="instruktur-experience">
                                    <i class="bi bi-award me-1"></i>
                                    <?= esc($inst['pengalaman']) ?> Tahun Pengalaman
                                </div>
                                <?php endif; ?>
                                <button class="btn btn-detail" data-bs-toggle="modal"
                                    data-bs-target="#instrukturModal<?= $inst['id'] ?>">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal untuk detail instruktur -->
                    <div class="modal fade" id="instrukturModal<?= $inst['id'] ?>" tabindex="-1"
                        aria-labelledby="instrukturModalLabel<?= $inst['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="instrukturModalLabel<?= $inst['id'] ?>">
                                        <i class="bi bi-person-badge me-2"></i>
                                        Profil Instruktur
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <?php if (!empty($inst['pasFoto'])): ?>
                                            <img src="<?= base_url('uploads/instruktur/' . $inst['pasFoto']) ?>"
                                                alt="<?= esc($inst['namaInstruktur']) ?>" class="instruktur-modal-img">
                                            <?php else: ?>
                                            <img src="<?= base_url('template/landing/') ?>assets/img/default-instruktur.jpg"
                                                alt="Default" class="instruktur-modal-img">
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-7">
                                            <h3 class="mb-3"><?= esc($inst['namaInstruktur']) ?></h3>
                                            <div class="modal-feature">
                                                <i class="bi bi-mortarboard"></i>
                                                <div class="modal-feature-content">
                                                    <h6>Bidang Keahlian</h6>
                                                    <p><?= esc($inst['bidangKeahlian']) ?></p>
                                                </div>
                                            </div>

                                            <?php if (!empty($inst['pengalaman'])): ?>
                                            <div class="modal-feature">
                                                <i class="bi bi-award"></i>
                                                <div class="modal-feature-content">
                                                    <h6>Pengalaman</h6>
                                                    <p><?= esc($inst['pengalaman']) ?> Tahun Mengajar</p>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <?php if (!empty($inst['pendidikan'])): ?>
                                            <div class="modal-feature">
                                                <i class="bi bi-book"></i>
                                                <div class="modal-feature-content">
                                                    <h6>Pendidikan</h6>
                                                    <p><?= esc($inst['pendidikan']) ?></p>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <?php if (!empty($inst['prestasi'])): ?>
                                            <div class="modal-feature">
                                                <i class="bi bi-trophy"></i>
                                                <div class="modal-feature-content">
                                                    <h6>Prestasi</h6>
                                                    <p><?= esc($inst['prestasi']) ?></p>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <?php if (!empty($inst['deskripsi'])): ?>
                                            <div class="modal-feature">
                                                <i class="bi bi-chat-text"></i>
                                                <div class="modal-feature-content">
                                                    <h6>Tentang Instruktur</h6>
                                                    <p><?= esc($inst['deskripsi']) ?></p>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <?php if (!empty($inst['noTelepon'])): ?>
                                            <div class="modal-feature">
                                                <i class="bi bi-telephone"></i>
                                                <div class="modal-feature-content">
                                                    <h6>Kontak</h6>
                                                    <p><?= esc($inst['noTelepon']) ?></p>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Tutup</button>
                                </div>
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

        <!-- Galeri dan Testimoni Sections tetap sama seperti sebelumnya -->
        <!-- ... (kode untuk galeri dan testimoni tetap sama) ... -->

    </main>

    <footer id="footer" class="footer-16 footer position-relative">
        <!-- Footer code tetap sama -->
        <!-- ... -->
    </footer>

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
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll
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

        // Animasi untuk kelas card
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, {
            threshold: 0.1
        });

        // Observe semua card
        document.querySelectorAll('.kelas-card, .instruktur-card').forEach(card => {
            observer.observe(card);
        });

        // Tombol daftar kelas
        document.querySelectorAll('.kelas-button').forEach(button => {
            button.addEventListener('click', function() {
                const kelasTitle = this.closest('.kelas-card').querySelector('.kelas-title')
                    .textContent;
                const kelasPrice = this.closest('.kelas-card').querySelector('.kelas-price')
                    .textContent;

                // Tampilkan modal konfirmasi
                if (confirm(
                        `Anda akan mendaftar untuk ${kelasTitle}\n${kelasPrice}\n\nLanjutkan?`
                        )) {
                    // Redirect ke WhatsApp atau form pendaftaran
                    const message =
                        `Halo, saya ingin mendaftar ${kelasTitle} di Cadenza Music Jayapura`;
                    const phone = '6281234567890'; // Ganti dengan nomor WhatsApp admin
                    window.open(`https://wa.me/${phone}?text=${encodeURIComponent(message)}`,
                        '_blank');
                }
            });
        });

        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    });
    </script>
</body>

</html>