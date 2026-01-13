<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= esc($title) ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 20px;
    }

    .error-container {
        max-width: 600px;
        width: 100%;
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .error-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        text-align: center;
        padding: 50px 40px;
        border-top: 5px solid #ffc107;
    }

    .cadenza-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .logo-icon {
        font-size: 40px;
        color: #667eea;
    }

    .logo-text {
        color: #667eea;
        font-weight: 700;
        font-size: 28px;
        text-align: left;
    }

    .logo-subtext {
        color: #6c757d;
        font-size: 14px;
        font-weight: 400;
    }

    .error-icon {
        font-size: 80px;
        color: #ffc107;
        margin-bottom: 25px;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: translateY(0);
        }

        40% {
            transform: translateY(-10px);
        }

        60% {
            transform: translateY(-5px);
        }
    }

    .error-title {
        font-size: 28px;
        font-weight: 700;
        color: #343a40;
        margin-bottom: 15px;
    }

    .error-message {
        color: #6c757d;
        font-size: 18px;
        line-height: 1.6;
        margin-bottom: 10px;
    }

    .error-submessage {
        color: #868e96;
        font-size: 16px;
        line-height: 1.5;
        margin-bottom: 30px;
    }

    .firebase-id-box {
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 15px;
        margin: 25px 0;
        font-family: 'Courier New', monospace;
        font-size: 16px;
        color: #495057;
        text-align: center;
    }

    .id-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
        margin: 30px 0;
    }

    .btn-cadenza {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .btn-cadenza:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-outline-cadenza {
        background: transparent;
        border: 2px solid #667eea;
        color: #667eea;
        padding: 10px 25px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .btn-outline-cadenza:hover {
        background: #667eea;
        color: white;
        transform: translateY(-3px);
    }

    .contact-section {
        margin-top: 40px;
        padding-top: 25px;
        border-top: 1px solid #e9ecef;
    }

    .contact-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 16px;
    }

    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 10px;
        color: #6c757d;
        font-size: 14px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .contact-icon {
        color: #667eea;
        width: 20px;
    }

    .btn-icon {
        margin-right: 8px;
    }

    .music-notes {
        position: absolute;
        color: rgba(102, 126, 234, 0.1);
        font-size: 60px;
        z-index: 0;
    }

    .note-1 {
        top: 20px;
        left: 20px;
        transform: rotate(-20deg);
    }

    .note-2 {
        bottom: 20px;
        right: 20px;
        transform: rotate(20deg);
    }

    .solutions {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 20px;
        margin: 25px 0;
        text-align: left;
    }

    .solutions-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .solution-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 12px;
        color: #495057;
    }

    .solution-icon {
        color: #28a745;
        margin-right: 10px;
        margin-top: 3px;
        flex-shrink: 0;
    }
    </style>
</head>

<body>
    <!-- Decorative music notes -->
    <div class="music-notes note-1">
        <i class="fas fa-music"></i>
    </div>
    <div class="music-notes note-2">
        <i class="fas fa-music"></i>
    </div>

    <div class="error-container">
        <div class="error-card">
            <!-- Logo Cadenza -->
            <div class="cadenza-logo">
                <div class="logo-icon">
                    <i class="fas fa-guitar"></i>
                </div>
                <div>
                    <div class="logo-text">CADENZA MUSIC</div>
                    <div class="logo-subtext">Jayapura - Center of Music Education</div>
                </div>
            </div>

            <!-- Error Icon -->
            <div class="error-icon">
                <?php if ($error_type === 'no_id'): ?>
                <i class="fas fa-link-slash"></i>
                <?php else: ?>
                <i class="fas fa-user-slash"></i>
                <?php endif; ?>
            </div>

            <!-- Error Title -->
            <h1 class="error-title">
                <?php if ($error_type === 'no_id'): ?>
                ID Tidak Ditemukan
                <?php else: ?>
                Data Siswa Tidak Ditemukan
                <?php endif; ?>
            </h1>

            <!-- Error Message -->
            <p class="error-message">
                <?= esc($message) ?>
            </p>

            <!-- Sub Message -->
            <p class="error-submessage">
                <?= $submessage ?>
            </p>

            <!-- Firebase ID Display (jika ada) -->
            <?php if (isset($firebaseId) && $firebaseId): ?>
            <div class="firebase-id-box">
                <div class="id-label">ID yang dicari</div>
                <div class="id-value"><?= htmlspecialchars($firebaseId) ?></div>
            </div>
            <?php endif; ?>

            <!-- Solutions (hanya untuk not_found) -->
            <?php if ($error_type === 'not_found'): ?>
            <div class="solutions">
                <div class="solutions-title">
                    <i class="fas fa-lightbulb"></i>
                    Apa yang harus dilakukan?
                </div>

                <div class="solution-item">
                    <div class="solution-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <strong>Pastikan Anda sudah terdaftar</strong> sebagai siswa di Cadenza Music Jayapura
                    </div>
                </div>

                <div class="solution-item">
                    <div class="solution-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <strong>Hubungi admin atau instruktur</strong> untuk memverifikasi data Anda
                    </div>
                </div>

                <div class="solution-item">
                    <div class="solution-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <strong>Datang langsung ke studio</strong> untuk konfirmasi pendaftaran
                    </div>
                </div>

                <div class="solution-item">
                    <div class="solution-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <strong>Pastikan menggunakan link yang benar</strong> dari aplikasi Cadenza Music
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="<?= base_url('/') ?>" class="btn-cadenza">
                    <i class="fas fa-home btn-icon"></i>
                    Kembali ke Beranda
                </a>

                <?php if ($error_type === 'no_id'): ?>
                <a href="javascript:history.back()" class="btn-outline-cadenza">
                    <i class="fas fa-arrow-left btn-icon"></i>
                    Kembali
                </a>
                <?php else: ?>
                <a href="javascript:location.reload()" class="btn-outline-cadenza">
                    <i class="fas fa-redo btn-icon"></i>
                    Coba Lagi
                </a>
                <?php endif; ?>
            </div>

            <!-- Contact Information -->
            <div class="contact-section">
                <div class="contact-title">Butuh Bantuan?</div>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-phone contact-icon"></i>
                        <span>Hubungi Admin: +62 812-XXXX-XXXX</span>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt contact-icon"></i>
                        <span>Studio Cadenza Music Jayapura</span>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-clock contact-icon"></i>
                        <span>Senin - Sabtu: 08:00 - 20:00 WIT</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Auto refresh setelah 30 detik untuk kasus not_found

    // Copy Firebase ID ke clipboard
    function copyFirebaseId() {
        const firebaseId = "<?= isset($firebaseId) ? $firebaseId : '' ?>";
        if (firebaseId) {
            navigator.clipboard.writeText(firebaseId).then(() => {
                alert('ID disalin: ' + firebaseId);
            });
        }
    }
    </script>
</body>

</html>