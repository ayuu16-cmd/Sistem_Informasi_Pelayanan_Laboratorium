

<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$nama    = $_SESSION['nama'] ?? 'Pengguna';
$role    = strtolower($_SESSION['role'] ?? '');
$flash   = $flash ?? '';

$sql = "
    SELECT
        p.*,
        b.id AS pembayaran_id,
        b.kode_billing,
        b.nominal,
        b.bukti_bayar,
        b.status_bayar,
        h.ringkasan_hasil,
        h.file_sertifikat,
        h.nilai_survei,
        h.saran_survei
    FROM permohonan p
    LEFT JOIN pembayaran b
        ON b.permohonan_id = p.id
    LEFT JOIN hasil_uji h
        ON h.permohonan_id = p.id
";

if ($role === 'pemohon') {

    $sql .= "
        WHERE p.pemohon_id = ?
        ORDER BY p.id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $q = mysqli_stmt_get_result($stmt);

} else {

    $sql .= " ORDER BY p.id DESC";

    $q = mysqli_query($conn, $sql);
}

if (!$q) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard - SIMPEL-LAB Konstruksi</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #174a82;
            --primary-dark: #102f56;
            --primary-light: #eaf2fc;
            --blue: #2675c7;
            --background: #f4f7fc;
            --text: #24364b;
            --muted: #8491a3;
            --border: #e8edf4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--background);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            font-size: 13px;
        }

        /* NAVBAR */

        .navbar {
            background: linear-gradient(120deg, #102f56, #174a82, #2473b9);
            min-height: 75px;
            box-shadow: 0 5px 20px rgba(16,47,86,.15);
        }

        .navbar-brand {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dcecff;
            color: #174a82;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        /* MAIN */

        .main-container {
            margin-top: 35px;
            margin-bottom: 60px;
            min-height: 75vh;
        }

        .page-title {
            color: #173d68;
            font-weight: 800;
            font-size: 24px;
            margin-bottom: 7px;
        }

        .page-description {
            color: var(--muted);
            font-size: 12px;
        }

        /* CARD */

        .main-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 5px 22px rgba(25,55,95,.045);
            overflow: hidden;
        }

        .main-card-header {
            padding: 20px 23px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .main-card-title {
            color: #193d68;
            font-weight: 800;
            font-size: 14px;
            margin: 0;
        }

        .main-card-body {
            padding: 22px;
        }

        /* BUTTON */

        .btn {
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            padding: 9px 14px;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: #216bb1;
            border-color: #216bb1;
        }

        .btn-primary:hover {
            background: #164c83;
        }

        /* TABLE */

        .table-responsive {
            border-radius: 9px;
        }

        .table {
            margin-bottom: 0;
            border-color: #e9edf3;
        }

        .table thead th {
            background: #153d6a;
            color: white;
            padding: 15px 13px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
            vertical-align: middle;
            border-color: #31547a;
        }

        .table tbody td {
            padding: 15px 13px;
            font-size: 12px;
            color: #485a70;
            vertical-align: middle;
            line-height: 1.7;
        }

        .table tbody tr:hover {
            background: #f5f9ff;
        }

        .table tbody td b {
            color: #243e60;
            font-weight: 700;
        }

        .action-area {
            min-width: 190px;
        }

        /* STATUS */

        .status-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            white-space: normal;
        }

        /* INFO */

        .info-box {
            background: #edf5ff;
            border: 1px solid #dceaff;
            border-left: 4px solid #2878c5;
            padding: 15px;
            border-radius: 9px;
            color: #244b76;
            line-height: 2;
        }

        /* MODAL */

        .modal-content {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0,0,0,.15);
        }

        .modal-header {
            background: #153d6a;
            color: white;
            padding: 18px 22px;
            border: none;
        }

        .modal-title {
            font-size: 15px;
            font-weight: 800;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 15px 22px;
            border-top: 1px solid var(--border);
        }

        /* FORM */

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #344d6c;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            border: 1px solid #dce4ee;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 12px;
            color: #35485f;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4d91d1;
            box-shadow: 0 0 0 3px rgba(38,117,199,.1);
        }

        /* ALERT */

        .alert {
            border: none;
            border-radius: 10px;
            padding: 14px 17px;
            font-size: 12px;
        }

        /* EMPTY */

        .empty-state {
            padding: 40px 15px !important;
            text-align: center;
            color: #8997a9 !important;
        }

        .empty-icon {
            font-size: 32px;
            color: #b4c6dc;
            display: block;
            margin-bottom: 10px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #98a4b4;
            font-size: 11px;
            padding: 20px 10px;
        }

        /* RESPONSIVE */

        @media(max-width: 768px) {

            .navbar {
                padding: 12px 0;
            }

            .navbar-brand {
                font-size: 12px;
            }

            .brand-icon {
                width: 33px;
                height: 33px;
                font-size: 16px;
            }

            .user-info {
                gap: 7px;
            }

            .user-info .small {
                display: none;
            }

            .main-container {
                margin-top: 23px;
            }

            .page-title {
                font-size: 19px;
            }

            .main-card-body {
                padding: 13px;
            }

            .main-card-header {
                padding: 16px;
            }

            .table thead th {
                font-size: 9px;
                padding: 12px 10px;
            }

            .table tbody td {
                font-size: 11px;
                padding: 12px 10px;
            }

            .action-area {
                min-width: 175px;
            }

            .btn {
                font-size: 11px;
            }

            .modal-dialog {
                margin: 10px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
            <span class="brand-icon">
                <i class="bi bi-buildings"></i>
            </span>

            <span>
                SIMPEL-LAB
                <small class="d-block fw-normal opacity-75"
                       style="font-size:9px;letter-spacing:1.2px">
                    LABORATORIUM KONSTRUKSI
                </small>
            </span>
        </a>

        <div class="user-info text-white">

            <div class="user-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="small">
                <div class="opacity-75">Selamat datang,</div>
                <strong><?= htmlspecialchars($nama) ?></strong>
            </div>

            <span class="badge rounded-pill bg-light text-primary px-3 py-2">
                <?= strtoupper(htmlspecialchars($role)) ?>
            </span>

            <a href="logout.php" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>
                Keluar
            </a>

        </div>

    </div>
</nav>


<div class="container main-container">

    <!-- NOTIFIKASI -->
    <?php if ($flash): ?>

        <div class="alert alert-info alert-dismissible fade show shadow-sm mb-4">
            <i class="bi bi-info-circle-fill me-2"></i>
            <?= htmlspecialchars($flash) ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>

    <?php endif; ?>


    <!-- =====================================
         DASHBOARD PEMOHON
    ====================================== -->

    <?php if ($role === 'pemohon'): ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h4 class="page-title">
                    Dashboard Pemohon
                </h4>

                <p class="page-description mb-0">
                    <i class="bi bi-house-door me-1"></i>
                    Pantau status dan riwayat permohonan pengujian laboratorium Anda.
                </p>
            </div>

            <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambah">

                <i class="bi bi-plus-circle me-2"></i>
                Buat Permohonan Baru

            </button>

        </div>


        <div class="main-card">

            <div class="main-card-header">

                <h6 class="main-card-title">
                    <i class="bi bi-folder2-open me-2 text-primary"></i>
                    Riwayat Permohonan Saya
                </h6>

                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <?= mysqli_num_rows($q) ?> Permohonan
                </span>

            </div>

            <div class="main-card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Permohonan</th>
                                <th>Paket & Instansi</th>
                                <th>Jenis Pengujian</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        $no = 1;

                        if (mysqli_num_rows($q) === 0):
                        ?>

                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="bi bi-folder-x empty-icon"></i>
                                    Belum ada permohonan pengujian.
                                    <br>
                                    Silakan buat permohonan baru.
                                </td>
                            </tr>

                        <?php endif; ?>


                        <?php while ($row = mysqli_fetch_assoc($q)): ?>

                            <?php
                            if ($row['status'] === 'ditolak') {
                                $label = 'Ditolak';
                                $badge = 'danger';
                            } else {
                                [$label, $badge] = labelStatus($row['status']);
                            }
                            ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>
                                    <b><?= htmlspecialchars($row['kode_permohonan']) ?></b>
                                </td>

                                <td>
                                    <b><?= htmlspecialchars($row['nama_paket_pekerjaan']) ?></b>
                                    <br>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($row['instansi_perusahaan']) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['jenis_uji_lab']) ?>
                                    <br>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($row['sub_uji']) ?>
                                    </small>
                                </td>

                                <td>

                                    <span class="badge bg-<?= $badge ?> status-badge">
                                        <?= htmlspecialchars($label) ?>
                                    </span>

                                    <?php if (!empty($row['alasan_penolakan'])): ?>

                                        <div class="small text-danger mt-2">
                                            <strong>Catatan penolakan:</strong>
                                            <br>

                                            <?= nl2br(htmlspecialchars($row['alasan_penolakan'])) ?>

                                            <?php if (!empty($row['ditolak_oleh'])): ?>
                                                <br>
                                                <span class="text-muted">
                                                    Oleh:
                                                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['ditolak_oleh']))) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                    <?php endif; ?>

                                </td>

                                <td class="action-area">

                                    <?php if ($row['status'] === 'ditolak'): ?>

                                        <span class="text-danger small fw-semibold">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Permohonan ditolak.
                                        </span>


                                    <?php elseif ($row['status'] === 'menunggu_bayar'): ?>

                                        <?php if (!empty($row['pembayaran_id'])): ?>

                                            <button class="btn btn-sm btn-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalBayar<?= $row['id'] ?>">

                                                <i class="bi bi-credit-card me-1"></i>
                                                Bayar & Upload Bukti

                                            </button>

                                            <div class="modal fade"
                                                id="modalBayar<?= $row['id'] ?>"
                                                tabindex="-1">

                                                <div class="modal-dialog">

                                                    <form method="POST"
                                                        enctype="multipart/form-data"
                                                        class="modal-content">

                                                        <div class="modal-header">

                                                            <h5 class="modal-title">
                                                                <i class="bi bi-wallet2 me-2"></i>
                                                                Konfirmasi Pembayaran
                                                            </h5>

                                                            <button type="button"
                                                                class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal"></button>

                                                        </div>

                                                        <div class="modal-body">

                                                            <input type="hidden" name="aksi"
                                                                value="upload_bayar">

                                                            <input type="hidden"
                                                                name="pembayaran_id"
                                                                value="<?= $row['pembayaran_id'] ?>">

                                                            <input type="hidden"
                                                                name="permohonan_id"
                                                                value="<?= $row['id'] ?>">

                                                            <div class="info-box mb-3">

                                                                Kode Billing:
                                                                <b><?= htmlspecialchars($row['kode_billing']) ?></b>

                                                                <br>

                                                                Total Tagihan:
                                                                <b>
                                                                    Rp <?= number_format($row['nominal'], 0, ',', '.') ?>
                                                                </b>

                                                            </div>

                                                            <label class="form-label">
                                                                Upload Bukti Pembayaran
                                                            </label>

                                                            <input type="file"
                                                                name="bukti_bayar"
                                                                class="form-control"
                                                                accept=".jpg,.jpeg,.png,.pdf"
                                                                required>

                                                            <small class="text-muted">
                                                                JPG, PNG, atau PDF. Maksimal 5 MB.
                                                            </small>

                                                        </div>

                                                        <div class="modal-footer">

                                                            <button type="button"
                                                                class="btn btn-light"
                                                                data-bs-dismiss="modal">
                                                                Batal
                                                            </button>

                                                            <button type="submit"
                                                                class="btn btn-primary">
                                                                <i class="bi bi-send me-1"></i>
                                                                Kirim Bukti Bayar
                                                            </button>

                                                        </div>

                                                    </form>

                                                </div>

                                            </div>

                                        <?php else: ?>

                                            <span class="text-danger small">
                                                Billing belum tersedia.
                                            </span>

                                        <?php endif; ?>


                                    <?php elseif ($row['status'] === 'sertifikat_terbit'): ?>

                                        <span class="text-success small">
                                            <i class="bi bi-hourglass-split me-1"></i>
                                            Sertifikat sedang disiapkan admin.
                                        </span>


                                    <?php elseif ($row['status'] === 'selesai'): ?>

                                        <?php if (!empty($row['file_sertifikat'])): ?>

                                            <a href="../uploads/<?= rawurlencode($row['file_sertifikat']) ?>"
                                                target="_blank"
                                                class="btn btn-sm btn-outline-success mb-2">

                                                <i class="bi bi-file-earmark-pdf me-1"></i>
                                                Download Sertifikat

                                            </a>

                                            <?php if (empty($row['nilai_survei'])): ?>

                                                <button class="btn btn-sm btn-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalSurvei<?= $row['id'] ?>">

                                                    <i class="bi bi-star me-1"></i>
                                                    Isi Survei

                                                </button>

                                                <div class="modal fade"
                                                    id="modalSurvei<?= $row['id'] ?>"
                                                    tabindex="-1">

                                                    <div class="modal-dialog">

                                                        <form method="POST"
                                                            class="modal-content">

                                                            <div class="modal-header">

                                                                <h5 class="modal-title">
                                                                    <i class="bi bi-star-fill me-2"></i>
                                                                    Survei Kepuasan Pelanggan
                                                                </h5>

                                                                <button type="button"
                                                                    class="btn-close btn-close-white"
                                                                    data-bs-dismiss="modal"></button>

                                                            </div>

                                                            <div class="modal-body">

                                                                <input type="hidden"
                                                                    name="aksi"
                                                                    value="kirim_survei">

                                                                <input type="hidden"
                                                                    name="permohonan_id"
                                                                    value="<?= $row['id'] ?>">

                                                                <label class="form-label">
                                                                    Seberapa puas Anda dengan pelayanan kami?
                                                                </label>

                                                                <select name="nilai_survei"
                                                                    class="form-select mb-3"
                                                                    required>

                                                                    <option value="5">⭐⭐⭐⭐⭐ Sangat Puas</option>
                                                                    <option value="4">⭐⭐⭐⭐ Puas</option>
                                                                    <option value="3">⭐⭐⭐ Cukup</option>
                                                                    <option value="2">⭐⭐ Kurang</option>
                                                                    <option value="1">⭐ Buruk</option>

                                                                </select>

                                                                <label class="form-label">
                                                                    Kritik / Saran
                                                                </label>

                                                                <textarea name="saran_survei"
                                                                    class="form-control"
                                                                    rows="4"
                                                                    placeholder="Tuliskan kritik dan saran Anda..."></textarea>

                                                            </div>

                                                            <div class="modal-footer">

                                                                <button type="submit"
                                                                    class="btn btn-primary">
                                                                    <i class="bi bi-send me-1"></i>
                                                                    Kirim Survei
                                                                </button>

                                                            </div>

                                                        </form>

                                                    </div>

                                                </div>

                                            <?php else: ?>

                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    Survei Selesai
                                                </span>

                                            <?php endif; ?>

                                        <?php else: ?>

                                            <span class="text-danger small">
                                                File sertifikat belum tersedia.
                                            </span>

                                        <?php endif; ?>


                                    <?php else: ?>

                                        <span class="text-muted small">
                                            <i class="bi bi-clock me-1"></i>
                                            Menunggu proses berikutnya.
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <!-- MODAL TAMBAH PERMOHONAN -->

        <div class="modal fade" id="modalTambah" tabindex="-1">

            <div class="modal-dialog modal-lg modal-dialog-scrollable">

                <form method="POST" class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            <i class="bi bi-file-earmark-plus me-2"></i>
                            Formulir Permohonan Uji Laboratorium
                        </h5>

                        <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"></button>

                    </div>

                    <div class="modal-body">

                        <input type="hidden"
                            name="aksi"
                            value="tambah_permohonan">

                        <div class="alert alert-primary">
                            <i class="bi bi-info-circle me-2"></i>
                            Silakan lengkapi data permohonan pengujian laboratorium dengan benar.
                        </div>

                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-person-vcard me-2"></i>
                            Informasi Pemohon
                        </h6>

                        <div class="mb-3">

                            <label class="form-label">Nama Pemohon *</label>

                            <input type="text"
                                name="nama_pemohon"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Alamat Perusahaan *</label>

                            <textarea name="alamat_perusahaan"
                                class="form-control"
                                rows="2"
                                required></textarea>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Instansi / Perusahaan *</label>

                                <input type="text"
                                    name="instansi_perusahaan"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Nomor HP / WhatsApp *</label>

                                <input type="text"
                                    name="nomor_hp"
                                    class="form-control"
                                    placeholder="08xxxxxxxxxx"
                                    required>

                            </div>

                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-building me-2"></i>
                            Informasi Pekerjaan
                        </h6>

                        <div class="mb-3">

                            <label class="form-label">Nama Paket Pekerjaan *</label>

                            <input type="text"
                                name="nama_paket_pekerjaan"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Lokasi Pekerjaan *</label>

                            <textarea name="lokasi_pekerjaan"
                                class="form-control"
                                rows="2"
                                required></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Tanggal Permohonan *</label>

                            <input type="date"
                                name="tanggal_permohonan"
                                class="form-control"
                                required>

                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-clipboard2-check me-2"></i>
                            Detail Pengujian
                        </h6>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Kategori Uji Laboratorium *</label>

                                <select name="jenis_uji_lab"
                                    class="form-select"
                                    required>

                                    <option value="">Pilih Kategori</option>
                                    <option value="UJI TANAH">UJI TANAH</option>
                                    <option value="UJI AGREGAT">UJI AGREGAT</option>
                                    <option value="UJI ASPAL">UJI ASPAL</option>
                                    <option value="UJI BETON">UJI BETON</option>
                                    <option value="UJI BESI">UJI BESI</option>

                                </select>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Spesifikasi / Sub Uji *</label>

                                <input type="text"
                                    name="sub_uji"
                                    class="form-control"
                                    placeholder="Contoh: Uji Abrasi Agregat"
                                    required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Jumlah Pengujian (Sampel / Titik) *</label>

                            <input type="number"
                                name="jumlah_sampel"
                                class="form-control"
                                value="1"
                                min="1"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Keterangan / Catatan Tambahan</label>

                            <textarea name="keterangan"
                                class="form-control"
                                rows="3"
                                placeholder="Tuliskan keterangan tambahan jika ada..."></textarea>

                        </div>

                        <div class="border rounded-3 p-3 bg-light">

                            <h6 class="fw-bold text-danger">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                Pernyataan Persetujuan
                            </h6>

                            <p class="small text-muted mb-3">
                                Dengan ini saya menyatakan kesesuaian data,
                                setuju dan memahami ketentuan yang timbul dari
                                permohonan ini, serta bersedia membayar biaya
                                Uji Laboratorium Konstruksi sesuai dengan
                                ketentuan yang berlaku.
                            </p>

                            <div class="form-check">

                                <input class="form-check-input"
                                    type="checkbox"
                                    required
                                    id="setuju">

                                <label class="form-check-label fw-bold"
                                    for="setuju">
                                    Saya menyetujui seluruh ketentuan di atas.
                                </label>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">

                            Batal

                        </button>

                        <button type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-send me-1"></i>
                            Kirim Permohonan

                        </button>

                    </div>

                </form>

            </div>

        </div>


    <!-- =====================================
         DASHBOARD INTERNAL
    ====================================== -->

    <?php else: ?>

        <div class="mb-4">

            <h4 class="page-title">
                Panel Kendali <?= htmlspecialchars(ucwords(str_replace('_', ' ', $role))) ?>
            </h4>

            <p class="page-description mb-0">
                <i class="bi bi-speedometer2 me-1"></i>
                Kelola permohonan dan proses pengujian laboratorium sesuai kewenangan Anda.
            </p>

        </div>


        <div class="main-card">

            <div class="main-card-header">

                <h6 class="main-card-title">
                    <i class="bi bi-database me-2 text-primary"></i>
                    Data Permohonan Laboratorium
                </h6>

                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <?= mysqli_num_rows($q) ?> Permohonan
                </span>

            </div>

            <div class="main-card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Kode Permohonan</th>
                                <th>Pemohon / Instansi</th>
                                <th>Paket & Jenis Uji</th>
                                <th>Status</th>
                                <th>Aksi Tugas</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php
                        $no = 1;

                        if (mysqli_num_rows($q) === 0):
                        ?>

                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="bi bi-inbox empty-icon"></i>
                                    Belum ada data permohonan laboratorium.
                                </td>
                            </tr>

                        <?php endif; ?>


                        <?php while ($row = mysqli_fetch_assoc($q)): ?>

                            <?php
                            if ($row['status'] === 'ditolak') {
                                $label = 'Ditolak';
                                $badge = 'danger';
                            } else {
                                [$label, $badge] = labelStatus($row['status']);
                            }
                            ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>
                                    <b><?= htmlspecialchars($row['kode_permohonan']) ?></b>
                                </td>

                                <td>

                                    <b><?= htmlspecialchars($row['nama_sampel']) ?></b>

                                    <br>

                                    <small class="text-muted">
                                        <?= htmlspecialchars($row['instansi_perusahaan']) ?>
                                    </small>

                                </td>

                                <td>

                                    <b>
                                        <?= htmlspecialchars($row['nama_paket_pekerjaan']) ?>
                                    </b>

                                    <br>

                                    <small class="text-muted">
                                        <?= htmlspecialchars($row['jenis_uji_lab']) ?>
                                        -
                                        <?= htmlspecialchars($row['sub_uji']) ?>
                                    </small>

                                </td>

                                <td>

                                    <span class="badge bg-<?= $badge ?> status-badge">
                                        <?= htmlspecialchars($label) ?>
                                    </span>

                                    <?php if (!empty($row['alasan_penolakan'])): ?>

                                        <div class="small text-danger mt-2">

                                            <strong>Alasan:</strong>
                                            <br>

                                            <?= nl2br(htmlspecialchars($row['alasan_penolakan'])) ?>

                                            <?php if (!empty($row['ditolak_oleh'])): ?>

                                                <br>

                                                <span class="text-muted">
                                                    Oleh:
                                                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['ditolak_oleh']))) ?>
                                                </span>

                                            <?php endif; ?>

                                        </div>

                                    <?php endif; ?>

                                </td>


                                <td class="action-area">

                                    <!-- ADMIN: VERIFIKASI AWAL -->

                                    <?php if ($role === 'admin' && $row['status'] === 'diajukan'): ?>

                                        <form method="POST">

                                            <input type="hidden"
                                                name="aksi"
                                                value="verifikasi_admin">

                                            <input type="hidden"
                                                name="permohonan_id"
                                                value="<?= $row['id'] ?>">

                                            <button type="submit"
                                                class="btn btn-sm btn-primary">

                                                <i class="bi bi-check-circle me-1"></i>
                                                Verifikasi & Teruskan

                                            </button>

                                        </form>


                                    <!-- ADMIN: VERIFIKASI PEMBAYARAN -->

                                    <?php elseif ($role === 'admin' && $row['status'] === 'verifikasi_bayar'): ?>

                                        <?php if (!empty($row['bukti_bayar'])): ?>

                                            <a href="uploads/<?= rawurlencode($row['bukti_bayar']) ?>"
                                                target="_blank"
                                                class="btn btn-sm btn-info text-white mb-2">

                                                <i class="bi bi-file-earmark-image me-1"></i>
                                                Lihat Bukti Bayar

                                            </a>

                                        <?php endif; ?>

                                        <form method="POST">

                                            <input type="hidden"
                                                name="aksi"
                                                value="verifikasi_bayar">

                                            <input type="hidden"
                                                name="pembayaran_id"
                                                value="<?= $row['pembayaran_id'] ?>">

                                            <input type="hidden"
                                                name="permohonan_id"
                                                value="<?= $row['id'] ?>">

                                            <button type="submit"
                                                class="btn btn-sm btn-success">

                                                <i class="bi bi-check-circle me-1"></i>
                                                Konfirmasi Lunas

                                            </button>

                                        </form>


                                    <!-- ADMIN: UPLOAD SERTIFIKAT -->

                                    <?php elseif ($role === 'admin' && $row['status'] === 'sertifikat_terbit'): ?>

                                        <form method="POST"
                                            enctype="multipart/form-data">

                                            <input type="hidden"
                                                name="aksi"
                                                value="upload_sertifikat">

                                            <input type="hidden"
                                                name="permohonan_id"
                                                value="<?= $row['id'] ?>">

                                            <input type="file"
                                                name="file_sertifikat"
                                                class="form-control form-control-sm mb-2"
                                                accept=".pdf"
                                                required>

                                            <button type="submit"
                                                class="btn btn-sm btn-success">

                                                <i class="bi bi-cloud-upload me-1"></i>
                                                Upload Sertifikat PDF

                                            </button>

                                        </form>


                                    <!-- KADIN -->

                                    <?php elseif ($role === 'kadin' && $row['status'] === 'persetujuan_kadin'): ?>

                                        <form method="POST">

                                            <input type="hidden"
                                                name="aksi"
                                                value="persetujuan_kadin">

                                            <input type="hidden"
                                                name="permohonan_id"
                                                value="<?= $row['id'] ?>">

                                            <button type="submit"
                                                class="btn btn-sm btn-success">

                                                <i class="bi bi-check-circle me-1"></i>
                                                Setujui Permohonan

                                            </button>

                                        </form>


                                    <!-- KALAB: PENUNJUKAN TEKNISI -->

                                    <?php elseif ($role === 'kalab' && $row['status'] === 'penunjukan_personil'): ?>

                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalKalab<?= $row['id'] ?>">

                                            <i class="bi bi-person-gear me-1"></i>
                                            Tunjuk Teknisi & Billing

                                        </button>

                                        <div class="modal fade"
                                            id="modalKalab<?= $row['id'] ?>"
                                            tabindex="-1">

                                            <div class="modal-dialog">

                                                <form method="POST"
                                                    class="modal-content">

                                                    <div class="modal-header">

                                                        <h5 class="modal-title">
                                                            <i class="bi bi-person-gear me-2"></i>
                                                            Penunjukan Teknisi & Billing
                                                        </h5>

                                                        <button type="button"
                                                            class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>

                                                    </div>

                                                    <div class="modal-body">

                                                        <input type="hidden"
                                                            name="aksi"
                                                            value="penunjukan_personil">

                                                        <input type="hidden"
                                                            name="permohonan_id"
                                                            value="<?= $row['id'] ?>">

                                                        <div class="mb-3">

                                                            <label class="form-label">
                                                                Pilih Teknisi Penguji
                                                            </label>

                                                            <select name="teknisi_id"
                                                                class="form-select"
                                                                required>

                                                                <option value="">
                                                                    Pilih Teknisi
                                                                </option>

                                                                <?php
                                                                $q_tek = mysqli_query($conn, "
                                                                    SELECT id, nama
                                                                    FROM users
                                                                    WHERE role = 'teknisi'
                                                                    ORDER BY nama ASC
                                                                ");

                                                                while ($t = mysqli_fetch_assoc($q_tek)):
                                                                ?>

                                                                    <option value="<?= $t['id'] ?>">
                                                                        <?= htmlspecialchars($t['nama']) ?>
                                                                    </option>

                                                                <?php endwhile; ?>

                                                            </select>

                                                        </div>

                                                        <div class="mb-3">

                                                            <label class="form-label">
                                                                Nominal Biaya Uji (Rp)
                                                            </label>

                                                            <input type="number"
                                                                name="nominal"
                                                                class="form-control"
                                                                min="1"
                                                                required>

                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="submit"
                                                            class="btn btn-primary">

                                                            <i class="bi bi-save me-1"></i>
                                                            Simpan & Terbitkan Billing

                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>


                                    <!-- KALAB: PENGESAHAN AKHIR -->

                                    <?php elseif ($role === 'kalab' && $row['status'] === 'pengesahan_kalab'): ?>

                                        <form method="POST">

                                            <input type="hidden"
                                                name="aksi"
                                                value="pengesahan_kalab">

                                            <input type="hidden"
                                                name="permohonan_id"
                                                value="<?= $row['id'] ?>">

                                            <button type="submit"
                                                class="btn btn-sm btn-success">

                                                <i class="bi bi-patch-check me-1"></i>
                                                Sahkan Laporan Akhir

                                            </button>

                                        </form>


                                    <!-- TEKNISI -->

                                    <?php elseif ($role === 'teknisi' && $row['status'] === 'proses_uji'): ?>

                                        <button class="btn btn-sm btn-info text-white"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalUji<?= $row['id'] ?>">

                                            <i class="bi bi-pencil-square me-1"></i>
                                            Input Hasil Pengujian

                                        </button>

                                        <div class="modal fade"
                                            id="modalUji<?= $row['id'] ?>"
                                            tabindex="-1">

                                            <div class="modal-dialog">

                                                <form method="POST"
                                                    class="modal-content">

                                                    <div class="modal-header">

                                                        <h5 class="modal-title">
                                                            Input Hasil Uji Laboratorium
                                                        </h5>

                                                        <button type="button"
                                                            class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>

                                                    </div>

                                                    <div class="modal-body">

                                                        <input type="hidden"
                                                            name="aksi"
                                                            value="proses_uji">

                                                        <input type="hidden"
                                                            name="permohonan_id"
                                                            value="<?= $row['id'] ?>">

                                                        <label class="form-label">
                                                            Ringkasan Hasil Pengujian
                                                        </label>

                                                        <textarea name="ringkasan_hasil"
                                                            class="form-control"
                                                            rows="5"
                                                            required><?= htmlspecialchars($row['ringkasan_hasil'] ?? '') ?></textarea>

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="submit"
                                                            class="btn btn-primary">

                                                            <i class="bi bi-send me-1"></i>
                                                            Kirim ke Penyelia

                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>


                                    <!-- PENYELIA -->

                                    <?php elseif ($role === 'penyelia' && $row['status'] === 'verifikasi_penyelia'): ?>

                                        <div class="small mb-3">

                                            <b class="text-primary">
                                                Hasil Pengujian:
                                            </b>

                                            <p class="mt-2 mb-2">
                                                <?= nl2br(htmlspecialchars($row['ringkasan_hasil'] ?? '-')) ?>
                                            </p>

                                        </div>

                                        <form method="POST">

                                            <input type="hidden"
                                                name="aksi"
                                                value="verifikasi_penyelia">

                                            <input type="hidden"
                                                name="permohonan_id"
                                                value="<?= $row['id'] ?>">

                                            <button type="submit"
                                                class="btn btn-sm btn-success">

                                                <i class="bi bi-check-circle me-1"></i>
                                                Setujui Hasil

                                            </button>

                                        </form>


                                    <!-- DIVISI TEKNIS -->

                                    <?php elseif ($role === 'divisi_teknis' && $row['status'] === 'pengesahan_teknis'): ?>

                                        <form method="POST">

                                            <input type="hidden"
                                                name="aksi"
                                                value="pengesahan_teknis">

                                            <input type="hidden"
                                                name="permohonan_id"
                                                value="<?= $row['id'] ?>">

                                            <button type="submit"
                                                class="btn btn-sm btn-success">

                                                <i class="bi bi-patch-check me-1"></i>
                                                Sahkan Divisi Teknis

                                            </button>

                                        </form>


                                    <!-- RIWAYAT / MENUNGGU -->

                                    <?php else: ?>

                                        <span class="text-muted small">

                                            <?php
                                            if ($row['status'] === 'ditolak') {
                                                echo 'Permohonan telah ditolak.';
                                            } elseif ($row['status'] === 'selesai') {
                                                echo '✓ Permohonan selesai.';
                                            } elseif ($row['status'] === 'menunggu_bayar') {
                                                echo 'Menunggu pembayaran pemohon.';
                                            } elseif ($row['status'] === 'proses_uji') {
                                                echo 'Sedang dalam proses pengujian.';
                                            } elseif ($row['status'] === 'verifikasi_penyelia') {
                                                echo 'Menunggu verifikasi Penyelia.';
                                            } elseif ($row['status'] === 'pengesahan_teknis') {
                                                echo 'Menunggu pengesahan Divisi Teknis.';
                                            } elseif ($row['status'] === 'pengesahan_kalab') {
                                                echo 'Menunggu pengesahan Ka. Lab.';
                                            } elseif ($row['status'] === 'sertifikat_terbit') {
                                                echo 'Menunggu upload sertifikat.';
                                            } elseif ($row['status'] === 'persetujuan_kadin') {
                                                echo 'Menunggu persetujuan Kadin.';
                                            } elseif ($row['status'] === 'penunjukan_personil') {
                                                echo 'Menunggu penunjukan teknisi.';
                                            } else {
                                                echo 'Tidak ada aksi untuk tahap ini.';
                                            }
                                            ?>

                                        </span>

                                    <?php endif; ?>


                                    <!-- TOMBOL PENOLAKAN -->

                                    <?php

                                    $statusBolehDitolak = [
                                        'admin' => ['diajukan'],
                                        'kadin' => ['persetujuan_kadin'],
                                        'kalab' => ['penunjukan_personil', 'pengesahan_kalab'],
                                        'penyelia' => ['verifikasi_penyelia'],
                                        'divisi_teknis' => ['pengesahan_teknis']
                                    ];

                                    $bolehTolak = isset($statusBolehDitolak[$role]) &&
                                        in_array($row['status'], $statusBolehDitolak[$role], true);

                                    ?>

                                    <?php if ($bolehTolak): ?>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger mt-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalTolak<?= (int)$row['id'] ?>">

                                            <i class="bi bi-x-circle me-1"></i>
                                            Tolak Permohonan

                                        </button>

                                        <div class="modal fade"
                                            id="modalTolak<?= (int)$row['id'] ?>"
                                            tabindex="-1">

                                            <div class="modal-dialog modal-dialog-centered">

                                                <form method="POST"
                                                    class="modal-content">

                                                    <div class="modal-header bg-danger">

                                                        <h5 class="modal-title">
                                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                                            Tolak Permohonan
                                                        </h5>

                                                        <button type="button"
                                                            class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>

                                                    </div>

                                                    <div class="modal-body">

                                                        <input type="hidden"
                                                            name="aksi"
                                                            value="tolak_permohonan">

                                                        <input type="hidden"
                                                            name="permohonan_id"
                                                            value="<?= (int)$row['id'] ?>">

                                                        <p>
                                                            Permohonan
                                                            <strong>
                                                                <?= htmlspecialchars($row['kode_permohonan']) ?>
                                                            </strong>
                                                            akan ditolak.
                                                        </p>

                                                        <label class="form-label">
                                                            Alasan Penolakan *
                                                        </label>

                                                        <textarea name="alasan_penolakan"
                                                            class="form-control"
                                                            rows="4"
                                                            placeholder="Tuliskan alasan penolakan..."
                                                            required></textarea>

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="button"
                                                            class="btn btn-light"
                                                            data-bs-dismiss="modal">
                                                            Batal
                                                        </button>

                                                        <button type="submit"
                                                            class="btn btn-danger"
                                                            onclick="return confirm('Yakin ingin menolak permohonan ini?')">

                                                            <i class="bi bi-x-circle me-1"></i>
                                                            Konfirmasi Tolak

                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    <?php endif; ?>


                                    <!-- TOLAK BUKTI PEMBAYARAN -->

                                    <?php if ($role === 'admin' && $row['status'] === 'verifikasi_bayar'): ?>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger mt-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalTolakBayar<?= (int)$row['id'] ?>">

                                            <i class="bi bi-x-circle me-1"></i>
                                            Tolak Bukti Bayar

                                        </button>

                                        <div class="modal fade"
                                            id="modalTolakBayar<?= (int)$row['id'] ?>"
                                            tabindex="-1">

                                            <div class="modal-dialog modal-dialog-centered">

                                                <form method="POST"
                                                    class="modal-content">

                                                    <div class="modal-header bg-danger">

                                                        <h5 class="modal-title">
                                                            Tolak Bukti Pembayaran
                                                        </h5>

                                                        <button type="button"
                                                            class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>

                                                    </div>

                                                    <div class="modal-body">

                                                        <input type="hidden"
                                                            name="aksi"
                                                            value="tolak_pembayaran">

                                                        <input type="hidden"
                                                            name="pembayaran_id"
                                                            value="<?= (int)$row['pembayaran_id'] ?>">

                                                        <input type="hidden"
                                                            name="permohonan_id"
                                                            value="<?= (int)$row['id'] ?>">

                                                        <label class="form-label">
                                                            Alasan Penolakan *
                                                        </label>

                                                        <textarea name="alasan_penolakan"
                                                            class="form-control"
                                                            rows="4"
                                                            placeholder="Contoh: Bukti pembayaran tidak terbaca..."
                                                            required></textarea>

                                                        <small class="text-muted d-block mt-2">
                                                            Status akan dikembalikan ke Menunggu Pembayaran agar pemohon dapat mengunggah ulang.
                                                        </small>

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="button"
                                                            class="btn btn-light"
                                                            data-bs-dismiss="modal">
                                                            Batal
                                                        </button>

                                                        <button type="submit"
                                                            class="btn btn-danger"
                                                            onclick="return confirm('Yakin menolak bukti pembayaran ini?')">

                                                            Tolak Bukti Bayar

                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    <?php endif; ?>


    <!-- FOOTER -->

    <div class="footer">
        <i class="bi bi-buildings me-1"></i>
        SIMPEL-LAB Konstruksi &copy; 2026
        <br>
        Sistem Informasi Pelayanan Laboratorium Konstruksi
    </div>

</div>


<!-- BOOTSTRAP JAVASCRIPT -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
