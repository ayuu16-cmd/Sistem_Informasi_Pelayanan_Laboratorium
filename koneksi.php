
<?php

// ==========================================
// 1. SESSION
// ==========================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================================
// 2. KONEKSI DATABASE
// ==========================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pelayanan_lab";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengatur charset database
mysqli_set_charset($conn, "utf8mb4");

// ==========================================
// 3. FUNGSI LABEL STATUS
// ==========================================
if (!function_exists('labelStatus')) {

    function labelStatus($status) {

        $map = [
            'diajukan'            => ['Diajukan (Menunggu Admin)', 'warning'],
            'verifikasi_admin'    => ['Terverifikasi Admin', 'info'],
            'persetujuan_kadin'   => ['Menunggu Persetujuan Kadin', 'primary'],
            'penunjukan_personil' => ['Penunjukan Teknisi (Ka. Lab)', 'primary'],
            'menunggu_bayar'      => ['Menunggu Pembayaran Pemohon', 'danger'],
            'verifikasi_bayar'    => ['Verifikasi Pembayaran (Admin)', 'warning'],
            'proses_uji'          => ['Sedang Diuji Teknisi', 'info'],
            'verifikasi_penyelia' => ['Pemeriksaan Penyelia', 'info'],
            'pengesahan_teknis'   => ['Pengesahan Divisi Teknis', 'primary'],
            'pengesahan_kalab'    => ['Pengesahan Akhir Ka. Lab', 'primary'],
            'sertifikat_terbit'   => ['Sertifikat Terbit (Isi Survei)', 'success'],
            'selesai'             => ['Selesai', 'success']
        ];

        return $map[$status] ?? [$status, 'secondary'];
    }
}

?>
