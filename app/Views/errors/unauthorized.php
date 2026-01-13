<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= esc($title) ?></title>
    <link rel="shortcut icon" type="image/png"
        href="<?= base_url('/template/admin'); ?>/assets/images/logos/favicon.png" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .unauthorized-container {
        max-width: 500px;
        width: 100%;
        padding: 20px;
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
        padding: 40px 30px;
        border-top: 5px solid #dc3545;
    }

    .error-icon {
        font-size: 80px;
        color: #dc3545;
        margin-bottom: 20px;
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

    .error-code {
        font-size: 72px;
        font-weight: 800;
        color: #dc3545;
        line-height: 1;
        margin-bottom: 10px;
    }

    .error-title {
        font-size: 24px;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
    }

    .error-message {
        color: #666;
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 30px;
    }

    .btn-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
        margin: 5px;
    }

    .btn-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-secondary-custom {
        background: #6c757d;
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
        margin: 5px;
    }

    .btn-secondary-custom:hover {
        background: #5a6268;
        color: white;
        transform: translateY(-3px);
    }

    .music-note {
        position: absolute;
        color: rgba(102, 126, 234, 0.1);
        font-size: 120px;
        z-index: -1;
    }

    .note-1 {
        top: 10%;
        left: 10%;
        transform: rotate(-15deg);
    }

    .note-2 {
        bottom: 10%;
        right: 10%;
        transform: rotate(15deg);
    }

    .actions {
        margin-top: 30px;
    }

    .footer-text {
        margin-top: 30px;
        color: #888;
        font-size: 14px;
    }

    .logo {
        color: #667eea;
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 20px;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 15px;
        background: #ffeaea;
        color: #dc3545;
        border-radius: 20px;
        font-size: 14px;
        margin-bottom: 20px;
    }
    </style>
</head>

<body>
    <!-- Decorative music notes -->
    <div class="music-note note-1">
        <i class="fas fa-music"></i>
    </div>
    <div class="music-note note-2">
        <i class="fas fa-music"></i>
    </div>

    <div class="unauthorized-container">
        <div class="error-card">
            <!-- Logo -->
            <div class="logo">
                <i class="fas fa-guitar me-2"></i>
                Cadenza Music Jayapura
            </div>

            <!-- Status Badge -->
            <div class="status-badge">
                <i class="fas fa-exclamation-triangle me-2"></i>
                ERROR <?= esc($code) ?>
            </div>

            <!-- Error Icon -->
            <div class="error-icon">
                <?php if ($code == 403): ?>
                <i class="fas fa-ban"></i>
                <?php elseif ($code == 401): ?>
                <i class="fas fa-user-lock"></i>
                <?php else: ?>
                <i class="fas fa-exclamation-circle"></i>
                <?php endif; ?>
            </div>

            <!-- Error Code -->
            <div class="error-code">
                <?= esc($code) ?>
            </div>

            <!-- Error Title -->
            <h1 class="error-title">
                <?php if ($code == 403): ?>
                Akses Ditolak
                <?php elseif ($code == 401): ?>
                Autentikasi Diperlukan
                <?php else: ?>
                Terjadi Kesalahan
                <?php endif; ?>
            </h1>

            <!-- Error Message -->
            <p class="error-message">
                <?= esc($message) ?>
            </p>

            <!-- Action Buttons -->
            <div class="actions">
                <?php if (isset($showLoginButton) && $showLoginButton): ?>
                <a href="<?= base_url('/login') ?>" class="btn-custom">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Login Sekarang
                </a>
                <?php endif; ?>

                <a href="<?= base_url('/') ?>" class="btn-secondary-custom">
                    <i class="fas fa-home me-2"></i>
                    Kembali ke Beranda
                </a>

                <?php if (session()->get('logged_in')): ?>
                <a href="<?= base_url('/dashboard') ?>" class="btn-custom">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
                <?php endif; ?>
            </div>

            <!-- Footer -->
            <div class="footer-text">
                <p>
                    <i class="fas fa-info-circle me-2"></i>
                    Jika Anda merasa ini adalah kesalahan, hubungi administrator.
                </p>
                <p class="small mt-2">
                    &copy; <?= date('Y') ?> Cadenza Music Jayapura. All rights reserved.
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Auto redirect setelah 10 detik jika ada tombol login
    <?php if (isset($showLoginButton) && $showLoginButton): ?>
    setTimeout(function() {
        window.location.href = "<?= base_url('/login') ?>";
    }, 10000);

    // Show countdown
    let countdown = 10;
    const countdownElement = document.createElement('div');
    countdownElement.className = 'mt-3 small text-muted';
    countdownElement.innerHTML =
        `Akan dialihkan ke halaman login dalam <span id="countdown">${countdown}</span> detik...`;
    document.querySelector('.actions').appendChild(countdownElement);

    const countdownInterval = setInterval(function() {
        countdown--;
        document.getElementById('countdown').textContent = countdown;
        if (countdown <= 0) {
            clearInterval(countdownInterval);
        }
    }, 1000);
    <?php endif; ?>
    </script>
</body>

</html>