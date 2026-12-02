<?php
include 'koneksi.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMPEL-LAB</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f1f5fb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15, 42, 80, .12);
        }

        /* BAGIAN KIRI */
        .login-info {
            background: linear-gradient(145deg, #082b59, #10569a);
            color: white;
            padding: 48px 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-info::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -150px;
            bottom: -100px;
        }

        .login-info::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -90px;
            bottom: -40px;
        }

        .brand {
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 18px;
        }

        .brand h3 {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: .5px;
            margin-bottom: 7px;
        }

        .brand p {
            font-size: 12px;
            color: #c9dcef;
            letter-spacing: 1px;
            margin: 0;
        }

        .info-content {
            position: relative;
            z-index: 2;
            margin-top: 55px;
            margin-bottom: 55px;
        }

        .info-content h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.35;
            margin-bottom: 18px;
        }

        .info-content p {
            color: #d6e5f5;
            font-size: 14px;
            line-height: 1.9;
        }

        .info-list {
            margin-top: 28px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 13px;
            color: #edf5ff;
        }

        .info-item i {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: rgba(255,255,255,.13);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-footer {
            position: relative;
            z-index: 2;
            color: #c5d8ec;
            font-size: 11px;
        }

        /* BAGIAN KANAN */
        .login-form-section {
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .small-label {
            color: #1762a5;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .form-heading h2 {
            font-size: 29px;
            font-weight: 800;
            color: #142c49;
            margin-top: 12px;
            margin-bottom: 10px;
        }

        .form-heading p {
            font-size: 13px;
            color: #8492a5;
            line-height: 1.7;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #34445a;
            margin-bottom: 9px;
        }

        .input-group {
            border: 1px solid #e1e8f0;
            border-radius: 11px;
            overflow: hidden;
            transition: .2s;
        }

        .input-group:focus-within {
            border-color: #2478c7;
            box-shadow: 0 0 0 3px rgba(36,120,199,.10);
        }

        .input-group-text {
            background: #fff;
            border: none;
            color: #8293a9;
            padding-left: 15px;
        }

        .form-control {
            border: none;
            box-shadow: none !important;
            padding: 13px 12px;
            font-size: 13px;
        }

        .form-control:focus {
            border: none;
        }

        .form-control::placeholder {
            color: #aab5c3;
        }

        .btn-login {
            background: linear-gradient(100deg, #10569a, #247bc1);
            color: #fff;
            border: none;
            border-radius: 11px;
            padding: 14px;
            font-size: 13px;
            font-weight: 700;
            transition: .25s;
            box-shadow: 0 7px 17px rgba(24,99,164,.18);
        }

        .btn-login:hover {
            background: linear-gradient(100deg, #0b447e, #1768aa);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(24,99,164,.25);
        }

        .register-link {
            color: #1769ad;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            color: #0b447e;
            text-decoration: underline;
        }

        .register-text {
            font-size: 12px;
            color: #8492a5;
        }

        .security-note {
            background: #f3f7fc;
            border-radius: 10px;
            padding: 12px;
            font-size: 11px;
            color: #718198;
            line-height: 1.7;
        }

        .security-note i {
            color: #1769ad;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 470px;
                min-height: auto;
            }

            .login-info {
                padding: 30px;
                min-height: 245px;
            }

            .brand-icon {
                width: 43px;
                height: 43px;
                font-size: 22px;
                margin-bottom: 12px;
            }

            .brand h3 {
                font-size: 20px;
            }

            .info-content {
                margin: 30px 0 15px;
            }

            .info-content h1 {
                font-size: 23px;
            }

            .info-content p {
                font-size: 12px;
            }

            .info-list {
                display: none;
            }

            .info-footer {
                font-size: 10px;
            }

            .login-form-section {
                padding: 38px 28px;
            }

            .form-heading h2 {
                font-size: 25px;
            }
        }

        @media (max-width: 380px) {
            .login-form-section {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- BAGIAN INFORMASI -->
    <div class="login-info">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-building-gear"></i>
            </div>

            <h3>SIMPEL-LAB</h3>
            <p>SISTEM PELAYANAN PENGUJIAN LABORATORIUM</p>
        </div>

        <div class="info-content">
            <h1>Selamat Datang di Sistem Pelayanan Laboratorium</h1>

            <p>
                Sistem informasi pelayanan Laboratorium Konstruksi
                untuk memudahkan proses permohonan, pengujian,
                dan pemantauan layanan secara online.
            </p>

            <div class="info-list">
                <div class="info-item">
                    <i class="bi bi-check2-circle"></i>
                    <span>Pengajuan permohonan secara online</span>
                </div>

                <div class="info-item">
                    <i class="bi bi-file-earmark-check"></i>
                    <span>Pemantauan status permohonan</span>
                </div>

                <div class="info-item">
                    <i class="bi bi-headset"></i>
                    <span>Pelayanan informasi laboratorium</span>
                </div>
            </div>
        </div>

        <div class="info-footer">
            &copy; <?= date('Y') ?> SIMPEL-LAB. Sistem Pelayanan Laboratorium.
        </div>

    </div>

    <!-- BAGIAN FORM LOGIN -->
    <div class="login-form-section">

        <div class="form-heading">
            <div class="small-label">Portal Pengguna</div>

            <h2>Masuk Akun</h2>

            <p>
                Silakan masukkan email dan password
                untuk mengakses layanan laboratorium.
            </p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger border-0 rounded-3 small mb-4">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-4">
                <label class="form-label">Alamat Email</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email Anda"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        class="input-group-text"
                        type="button"
                        id="togglePassword"
                        style="cursor:pointer;"
                        aria-label="Tampilkan password"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Masuk ke Sistem
                <i class="bi bi-arrow-right ms-2"></i>
            </button>

        </form>

        <div class="text-center mt-4">
            <span class="register-text">
                Belum memiliki akun?
                <a href="register.php" class="register-link">
                    Daftar sebagai Pemohon
                </a>
            </span>
        </div>

        <div class="security-note mt-4">
            <i class="bi bi-shield-lock-fill me-2"></i>
            Pastikan email dan password yang Anda masukkan
            sudah benar. Jangan membagikan informasi akun
            kepada orang lain.
        </div>

    </div>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            password.type = 'password';
            eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
</script>

</body>
</html>
