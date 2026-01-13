<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Admin Cadenza Music Jayapura</title>
    <link rel="shortcut icon" type="image/png"
        href="<?= base_url('/template/admin'); ?>/assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="<?= base_url('/template/admin'); ?>/assets/css/styles.min.css" />
    <style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        max-width: 420px;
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

    .login-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 40px 30px;
        text-align: center;
        color: white;
    }

    .login-header h2 {
        margin: 0;
        font-weight: 600;
        font-size: 28px;
    }

    .login-header p {
        margin: 10px 0 0;
        opacity: 0.9;
        font-size: 14px;
    }

    .login-body {
        padding: 40px 30px;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 10px;
        font-weight: 600;
        width: 100%;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    .input-group {
        position: relative;
        margin-bottom: 20px;
    }

    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
        z-index: 10;
    }

    .input-group input {
        padding-left: 45px;
    }

    .logo-music {
        font-size: 40px;
        margin-bottom: 15px;
        color: white;
    }

    .alert {
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 20px;
        border: none;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .text-danger {
        color: #ef4444;
        font-size: 13px;
        margin-top: 5px;
    }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <div class="logo-music">
                <iconify-icon icon="ph:music-notes-fill"></iconify-icon>
            </div>
            <h2>Cadenza Music Jayapura</h2>
            <p>Admin Dashboard Login</p>
        </div>

        <div class="login-body">
            <!-- Alert untuk pesan sukses/error -->
            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
            <?php endif; ?>

            <form action="<?= base_url('/auth/process') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="input-group">
                    <div class="input-icon">
                        <iconify-icon icon="mdi:account-outline"></iconify-icon>
                    </div>
                    <input type="text" class="form-control <?= (isset($errors['username']) ? 'is-invalid' : '') ?>"
                        name="username" placeholder="Username" value="<?= old('username') ?>" required>
                    <?php if (isset($errors['username'])): ?>
                    <div class="text-danger"><?= $errors['username'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="input-group">
                    <div class="input-icon">
                        <iconify-icon icon="mdi:lock-outline"></iconify-icon>
                    </div>
                    <input type="password" class="form-control <?= (isset($errors['password']) ? 'is-invalid' : '') ?>"
                        name="password" placeholder="Password" required>
                    <?php if (isset($errors['password'])): ?>
                    <div class="text-danger"><?= $errors['password'] ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-login">
                    <iconify-icon icon="mdi:login" style="margin-right: 8px;"></iconify-icon>
                    Login
                </button>
            </form>

            <div class="text-center mt-4">
                <p style="color: #6b7280; font-size: 14px;">
                    <iconify-icon icon="mdi:shield-check" style="margin-right: 5px;"></iconify-icon>
                    Akses terbatas untuk admin terautorisasi
                </p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= base_url('/template/admin'); ?>/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="<?= base_url('/template/admin'); ?>/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

    <script>
    // Animasi untuk input focus
    $(document).ready(function() {
        $('.form-control').on('focus', function() {
            $(this).parent().find('.input-icon').css('color', '#764ba2');
        }).on('blur', function() {
            $(this).parent().find('.input-icon').css('color', '#667eea');
        });

        // Auto hide alert setelah 5 detik
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
    </script>
</body>

</html>