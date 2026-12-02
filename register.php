
<?php
// ==========================================
// 1. KONEKSI DATABASE DAN SESSION
// ==========================================
require_once 'koneksi.php';

$error = "";

// ==========================================
// 2. PROSES REGISTRASI
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_input = $_POST['password'] ?? '';

    $role = 'pemohon';

    // Validasi input
    if ($nama === '' || $email === '' || $password_input === '') {

        $error = "Semua kolom wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak valid.";

    } else {

        // ==========================================
        // 3. CEK EMAIL
        // ==========================================
        $cek = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {

            $error = "Email sudah terdaftar! Gunakan email lain.";

        } else {

            // ==========================================
            // 4. HASH PASSWORD
            // ==========================================
            $password = password_hash(
                $password_input,
                PASSWORD_DEFAULT
            );

            // ==========================================
            // 5. SIMPAN DATA PENGGUNA
            // ==========================================
            $query = mysqli_prepare(
                $conn,
                "INSERT INTO users (nama, email, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $query,
                "ssss",
                $nama,
                $email,
                $password,
                $role
            );

            if (mysqli_stmt_execute($query)) {

                // ==========================================
                // 6. LOGIN OTOMATIS
                // ==========================================
                $user_id = mysqli_insert_id($conn);

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user_id;
                $_SESSION['nama']    = $nama;
                $_SESSION['email']   = $email;
                $_SESSION['role']    = $role;

                // ==========================================
                // 7. ARAHKAN KE HALAMAN PERMOHONAN
                // ==========================================
                header("Location: permohonan.php");
                exit;

            } else {

                $error = "Registrasi gagal. Silakan coba kembali.";

            }

            mysqli_stmt_close($query);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Pemohon - SIMPEL-LAB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f3f6fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        }

        .register-header {
            background: linear-gradient(135deg, #087f5b, #0ca678);
            color: white;
            text-align: center;
            padding: 28px 20px;
        }

        .register-header h4 {
            font-weight: 700;
        }

        .register-body {
            padding: 30px;
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: #344054;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 9px;
        }

        .form-control:focus {
            border-color: #0ca678;
            box-shadow: 0 0 0 0.2rem rgba(12, 166, 120, 0.12);
        }

        .btn-register {
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #066649;
            color: white;
        }

        .register-footer {
            font-size: 13px;
            color: #667085;
        }

        .register-footer a {
            color: #087f5b;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container px-3">

        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-5">

                <div class="card register-card">

                    <!-- HEADER -->
                    <div class="register-header">

                        <h4 class="mb-2">
                            Pendaftaran Akun Pemohon
                        </h4>

                        <small>
                            Sistem Pelayanan Pengujian Laboratorium
                        </small>

                    </div>

                    <!-- BODY -->
                    <div class="register-body">

                        <p class="text-muted text-center mb-4">
                            Silakan buat akun untuk mengajukan permohonan pengujian laboratorium.
                        </p>

                        <!-- PESAN ERROR -->
                        <?php if (!empty($error)): ?>

                            <div class="alert alert-danger py-2">
                                <?= htmlspecialchars($error) ?>
                            </div>

                        <?php endif; ?>

                        <!-- FORM REGISTRASI -->
                        <form method="POST" action="">

                            <div class="mb-3">

                                <label class="form-label">
                                    Nama Lengkap / Instansi
                                </label>

                                <input
                                    type="text"
                                    name="nama"
                                    class="form-control"
                                    placeholder="Masukkan nama lengkap..."
                                    value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                                    required
                                    autofocus
                                >

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Masukkan email..."
                                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                    required
                                >

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Password
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Buat password..."
                                    required
                                    minlength="6"
                                >

                            </div>

                            <button
                                type="submit"
                                class="btn btn-register w-100">

                                Daftar Sekarang

                            </button>

                        </form>

                        <!-- FOOTER -->
                        <div class="register-footer text-center mt-4">

                            Sudah punya akun?

                            <a href="index.php">
                                Masuk di sini
                            </a>

                        </div>

                    </div>

                </div>

                <div class="text-center mt-3 text-muted">
                    <small>
                        &copy; <?= date('Y') ?> SIMPEL-LAB
                    </small>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
