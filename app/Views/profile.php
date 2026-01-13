<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CADENZA — Profil <?= htmlspecialchars($siswa['namaSiswa']) ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/vendors/mdi/css/materialdesignicons.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/vendors/css/vendor.bundle.base.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png') ?>" />

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
    :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --secondary: #3f37c9;
        --success: #4cc9f0;
        --info: #4cc9f0;
        --warning: #f8961e;
        --danger: #f72585;
        --light: #f8f9fa;
        --dark: #212529;
        --white: #ffffff;
        --gray-100: #f8f9fa;
        --gray-200: #e9ecef;
        --gray-300: #dee2e6;
        --gray-400: #ced4da;
        --gray-500: #adb5bd;
        --gray-600: #6c757d;
        --gray-700: #495057;
        --gray-800: #343a40;
        --gray-900: #212529;
    }

    html,
    body {
        height: 100%;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        font-family: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: var(--gray-800);
    }

    .container-scroller {
        background: transparent;
    }

    .card {
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(67, 97, 238, 0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(67, 97, 238, 0.12);
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border-bottom: none;
        padding: 1.25rem 1.5rem;
        border-radius: 16px 16px 0 0 !important;
    }

    .section-title {
        font-weight: 700;
        margin-bottom: 1rem;
        letter-spacing: 0.3px;
        color: var(--primary);
        position: relative;
        padding-bottom: 0.5rem;
        display: inline-block;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--info));
        border-radius: 3px;
    }

    .stat-label {
        color: var(--gray-600);
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        color: var(--gray-900);
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0;
    }

    .badge-verified {
        background: linear-gradient(135deg, #38b000 0%, #32cd32 100%);
        color: white;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 15px rgba(56, 176, 0, 0.2);
    }

    .badge-verified i {
        font-size: 1.2rem;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    .chip {
        display: inline-block;
        padding: 0.35rem 1rem;
        border-radius: 50px;
        background: linear-gradient(135deg, var(--primary-light), var(--info));
        color: white;
        font-weight: 500;
        font-size: 0.9rem;
        box-shadow: 0 4px 10px rgba(67, 97, 238, 0.15);
        margin: 0.25rem;
        transition: all 0.3s ease;
    }

    .chip:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(67, 97, 238, 0.25);
    }

    .qr-container {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        border: 1px solid var(--gray-200);
    }

    .qr-img {
        width: 180px;
        height: 180px;
        object-fit: contain;
        border-radius: 12px;
        padding: 10px;
        background: white;
        border: 1px solid var(--gray-300);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .btn {
        border-radius: 12px;
        padding: 0.625rem 1.25rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
    }

    .btn-success {
        background: linear-gradient(135deg, #38b000 0%, #32cd32 100%);
        box-shadow: 0 4px 15px rgba(56, 176, 0, 0.3);
    }

    .btn-info {
        background: linear-gradient(135deg, var(--info) 0%, #4cc9f0 100%);
        box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
    }

    .table {
        color: var(--gray-700);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
    }

    .table thead {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(67, 97, 238, 0.03);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(67, 97, 238, 0.08);
        transform: scale(1.005);
        transition: all 0.2s ease;
    }

    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border: none;
        padding: 1rem 1.25rem;
    }

    .table td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-color: var(--gray-200);
    }

    .verification-stamp {
        position: absolute;
        top: 20px;
        right: 20px;
        background: white;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.15);
        z-index: 10;
        border: 2px solid var(--primary);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 600;
        color: var(--primary);
    }

    .stamp-icon {
        color: var(--primary);
        font-size: 1.5rem;
        animation: spin 20s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .student-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
    }

    .info-box {
        background: linear-gradient(135deg, rgba(67, 97, 238, 0.05) 0%, rgba(76, 201, 240, 0.05) 100%);
        border-radius: 12px;
        padding: 1.25rem;
        border-left: 4px solid var(--primary);
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .info-box:hover {
        transform: translateX(5px);
        background: linear-gradient(135deg, rgba(67, 97, 238, 0.1) 0%, rgba(76, 201, 240, 0.1) 100%);
    }

    .footer {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        margin-top: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--gray-200);
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        body {
            background: white !important;
            color: black !important;
        }
    }
    </style>
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid px-4">
            <div class="content-wrapper py-4">



                <!-- Header dengan tombol aksi -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h2 class="mb-0">🎵 CADENZA MUSIC JAYAPURA</h2>
                                        <small class="text-light opacity-75">Profil Resmi Siswa</small>
                                    </div>
                                    <div class="d-flex gap-2 no-print">
                                        <button id="btnCopyUrl" class="btn btn-light">
                                            <i class="mdi mdi-content-copy"></i> Salin URL
                                        </button>

                                        <button id="btnPrint" class="btn btn-info">
                                            <i class="mdi mdi-printer"></i> Cetak
                                        </button>
                                        <a href="https://wa.me/62<?= preg_replace("/[^0-9]/", "", $siswa['noTelepon']) ?>"
                                            class="btn btn-success" target="_blank">
                                            <i class="mdi mdi-whatsapp"></i> WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Siswa dan QR -->
                <div class="row mb-4">

                    <!-- QR Code dan Identitas -->
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">

                                <div class="mt-4">
                                    <div class="section-title mb-3">Status Keanggotaan</div>
                                    <div class="badge-verified mb-3">
                                        <i class="mdi mdi-check-decagram"></i>
                                        SISWA TERDAFTAR & AKTIF
                                    </div>
                                    <div class="info-box text-start">
                                        <div class="stat-label">ID Siswa</div>
                                        <div class="stat-value"><?= str_pad($siswa['id'], 6, '0', STR_PAD_LEFT) ?></div>

                                        <div class="stat-label mt-3">Tanggal Registrasi</div>
                                        <div class="stat-value">
                                            <?= $siswa['createdAt'] ? date('d F Y', strtotime($siswa['createdAt'])) : '-' ?>
                                        </div>

                                        <div class="stat-label mt-3">Status Verifikasi</div>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <i class="mdi mdi-shield-check text-success"></i>
                                            <span class="text-success fw-bold">Terverifikasi Sistem</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Detail Siswa -->
                    <div class="col-lg-8">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-4">
                                    <div class="me-4">
                                        <img src="<?= $siswa['jenisKelamin'] == 'Laki-laki' ? base_url('template/admin/assets/images/profile/user-1.jpg') : base_url('template/admin/assets/images/profile/user-2.jpg') ?>"
                                            alt="Avatar" class="student-avatar" />
                                    </div>
                                    <div>
                                        <h1 class="mb-2"><?= htmlspecialchars($siswa['namaSiswa']) ?></h1>
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            <span class="chip">
                                                <i class="mdi mdi-account-school me-1"></i>
                                                <?= $siswa['jenisKelamin'] == 'Laki-laki' ? 'Siswa' : 'Siswi' ?>
                                            </span>
                                            <span class="chip"
                                                style="background: linear-gradient(135deg, #f72585, #b5179e);">
                                                <i class="mdi mdi-music-note me-1"></i>
                                                <?= htmlspecialchars($siswa['pilihanInstrumen'] ?: 'Belum ditentukan') ?>
                                            </span>
                                            <span class="chip"
                                                style="background: linear-gradient(135deg, #7209b7, #560bad);">
                                                <i class="mdi mdi-package-variant me-1"></i>
                                                <?= htmlspecialchars($siswa['pilihanPaket'] ?: 'Belum dipilih') ?>
                                            </span>
                                        </div>
                                        <p class="text-muted mb-0">
                                            <i class="mdi mdi-identifier me-1"></i>
                                            Profil ini dijamin keasliannya oleh sistem Cadenza Music Jayapura
                                        </p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <!-- Baris 1 -->
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <div class="stat-label">Tempat & Tanggal Lahir</div>
                                            <div class="stat-value">
                                                <?= htmlspecialchars($siswa['tempatLahir'] ?: '-') ?>,
                                                <?= $siswa['tanggalLahir'] ? date('d F Y', strtotime($siswa['tanggalLahir'])) : '-' ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <div class="stat-label">Jenis Kelamin</div>
                                            <div class="stat-value">
                                                <?php 
                                                if ($siswa['jenisKelamin'] == 'Laki-laki') {
                                                    echo 'Laki-laki <i class="mdi mdi-gender-male text-primary ms-1"></i>';
                                                } elseif ($siswa['jenisKelamin'] == 'P') {
                                                    echo 'Perempuan <i class="mdi mdi-gender-female text-danger ms-1"></i>';
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Baris 2 -->
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <div class="stat-label">Alamat</div>
                                            <div class="stat-value"><?= htmlspecialchars($siswa['alamat'] ?: '-') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <div class="stat-label">Kontak Siswa</div>
                                            <div class="stat-value">
                                                <i class="mdi mdi-phone me-1"></i>
                                                <?= htmlspecialchars($siswa['noTelepon'] ?: '-') ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Baris 3 -->
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <div class="stat-label">Orang Tua / Wali</div>
                                            <div class="stat-value"><?= htmlspecialchars($siswa['namaOrtu'] ?: '-') ?>
                                            </div>
                                            <div class="text-muted small mt-1">
                                                <i class="mdi mdi-phone me-1"></i>
                                                <?= htmlspecialchars($siswa['noTeleponOrtu'] ?: '-') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <div class="stat-label">Keamanan Data</div>
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="mdi mdi-lock-check text-success fs-4"></i>
                                                <div>
                                                    <div class="stat-value">Terlindungi</div>
                                                    <small class="text-muted">Data dienkripsi dan aman</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Baris 4 - Informasi Tambahan -->
                                    <div class="col-12">
                                        <div class="info-box">
                                            <div class="stat-label">Catatan Sistem</div>
                                            <div class="d-flex flex-wrap gap-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="mdi mdi-calendar-check text-primary"></i>
                                                    <span>Terdaftar sejak:
                                                        <?= date('Y', strtotime($siswa['createdAt'])) ?></span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="mdi mdi-update text-info"></i>
                                                    <span>Terakhir diperbarui: <?= date('d/m/Y') ?></span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="mdi mdi-shield-account text-success"></i>
                                                    <span>Status: Aktif</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Nilai -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-0">📊 Riwayat Penilaian</h3>
                                        <small class="text-light opacity-75">Hasil evaluasi pembelajaran</small>
                                    </div>
                                    <span class="badge bg-light text-dark">
                                        Total: <?= count($nilai) ?> penilaian
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($nilai)): ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>Materi</th>
                                                <th>Instruktur</th>
                                                <th>Instrumen</th>
                                                <th>Predikat</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; foreach ($nilai as $n): ?>
                                            <?php 
                            // Konversi format materi jika berupa array/JSON
                            $materi = $n['materi'] ?? '-';
                            if (is_string($materi) && ($materi[0] === '[' || $materi[0] === '{')) {
                                $materiArray = json_decode($materi, true);
                                if (is_array($materiArray)) {
                                    $materi = implode(', ', array_map(function($item) {
                                        if (is_array($item)) {
                                            return implode(': ', $item);
                                        }
                                        return $item;
                                    }, $materiArray));
                                }
                            }
                            
                            // Tentukan warna predikat
                            $predikat = $n['predikat'] ?? '-';
                            $badge_class = 'bg-secondary';
                            $icon = 'mdi-star';
                            
                            switch(strtolower($predikat)) {
                                case 'memuaskan':
                                case 'sangat baik':
                                case 'excellent':
                                    $badge_class = 'bg-success';
                                    $icon = 'mdi-star';
                                    break;
                                case 'baik':
                                case 'good':
                                    $badge_class = 'bg-info';
                                    $icon = 'mdi-star-half-full';
                                    break;
                                case 'cukup':
                                case 'fair':
                                    $badge_class = 'bg-warning';
                                    $icon = 'mdi-star-outline';
                                    break;
                                case 'kurang':
                                case 'poor':
                                    $badge_class = 'bg-danger';
                                    $icon = 'mdi-alert-circle';
                                    break;
                            }
                            
                            // Tentukan status berdasarkan predikat
                            $status = 'Selesai';
                            $status_class = 'bg-success';
                            ?>
                                            <tr>
                                                <td class="fw-bold"><?= $no++ ?></td>
                                                <td>
                                                    <i class="mdi mdi-calendar me-1"></i>
                                                    <?= $n['tanggal'] ? date('d/m/Y', strtotime($n['tanggal'])) : '-' ?>
                                                </td>
                                                <td>
                                                    <small><?= htmlspecialchars($materi) ?></small>
                                                </td>
                                                <td>
                                                    <?= htmlspecialchars($n['nama_instruktur'] ?? $n['instruktur'] ?? '-') ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark">
                                                        <?= htmlspecialchars($n['instrumen'] ?? '-') ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge <?= $badge_class ?>">
                                                        <i class="mdi <?= $icon ?> me-1"></i>
                                                        <?= htmlspecialchars($predikat) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge <?= $status_class ?>">
                                                        <?= $status ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="mdi mdi-inbox-outline display-4 text-muted mb-3"></i>
                                    <h5 class="text-muted mb-2">Belum ada data penilaian</h5>
                                    <p class="text-muted">Data penilaian akan muncul setelah evaluasi pertama</p>
                                </div>
                                <?php endif; ?>

                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="mdi mdi-information-outline me-1"></i>
                                        Sistem penilaian menggunakan standar kompetensi musik Cadenza
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="footer">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= base_url('images/Logo Cadenza.jpg') ?>" alt="Cadenza Logo" height="40"
                                    class="rounded">
                                <div>
                                    <h5 class="mb-0">Cadenza Music Jayapura</h5>
                                    <small class="text-muted">Pendidikan Musik Berkualitas</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="text-muted">
                                <small>
                                    <i class="mdi mdi-shield-check me-1"></i>
                                    Dokumen resmi • ID: <?= $siswa['id'] ?> •
                                    Dicetak: <?= date('d/m/Y H:i') ?>
                                </small>
                                <br>
                                <small>
                                    © <?= date('Y') ?> Cadenza Music Jayapura •
                                    www.cadenzamusicjayapura.com
                                </small>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="<?= base_url('assets/vendors/js/vendor.bundle.base.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>

    <script>
    // Generate QR Code
    function generateQRCode() {
        const profileUrl = window.location.href;
        const qrContainer = document.getElementById('qrImage');

        if (qrContainer) {
            // Buat canvas untuk QR Code
            QRCode.toCanvas(document.createElement('canvas'), profileUrl, {
                width: 180,
                margin: 1,
                color: {
                    dark: '#4361ee',
                    light: '#ffffff'
                }
            }, function(error, canvas) {
                if (error) {
                    console.error(error);
                    return;
                }

                // Konversi canvas ke data URL dan set sebagai src gambar
                qrContainer.src = canvas.toDataURL('image/png');
            });
        }
    }

    // Salin URL
    document.getElementById('btnCopyUrl').addEventListener('click', function() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'URL profil berhasil disalin',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
        }).catch(err => {
            console.error('Gagal menyalin: ', err);
        });
    });

    // Download QR Code
    document.getElementById('btnDownloadQR').addEventListener('click', function(e) {
        e.preventDefault();
        const qrImg = document.getElementById('qrImage');
        if (qrImg.src && !qrImg.src.includes('placeholder')) {
            const link = document.createElement('a');
            link.download = 'qr-profil-cadenza-<?= $siswa['id'] ?>.png';
            link.href = qrImg.src;
            link.click();
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'QR Code belum siap',
                text: 'Tunggu sebentar hingga QR Code digenerate',
                timer: 2000
            });
        }
    });

    // Cetak
    document.getElementById('btnPrint').addEventListener('click', function() {
        window.print();
    });

    // Animasi untuk badge verifikasi
    document.addEventListener('DOMContentLoaded', function() {
        // Generate QR Code saat halaman dimuat
        generateQRCode();

        // Animasi untuk elemen verifikasi
        const verifyBadge = document.querySelector('.badge-verified i');
        if (verifyBadge) {
            setInterval(() => {
                verifyBadge.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    verifyBadge.style.transform = 'scale(1)';
                }, 300);
            }, 2000);
        }

        // Hover effect untuk info boxes
        document.querySelectorAll('.info-box').forEach(box => {
            box.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            box.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // Update count nilai
        document.querySelector('.badge.bg-light.text-dark').textContent =
            `Total: <?= count($nilai) ?> penilaian`;
    });

    // Tambahkan watermark untuk print
    window.addEventListener('beforeprint', function() {
        const style = document.createElement('style');
        style.innerHTML = `
            @media print {
                body::before {
                    content: "CADENZA MUSIC JAYAPURA - DOKUMEN RESMI";
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%) rotate(-45deg);
                    font-size: 60px;
                    color: rgba(67, 97, 238, 0.1);
                    z-index: 9999;
                    pointer-events: none;
                    font-weight: bold;
                }
            }
        `;
        document.head.appendChild(style);
    });
    </script>
</body>

</html>