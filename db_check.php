<?php
header('Content-Type: text/plain; charset=utf-8');
// simple DB + users table checker
include 'database.php';

echo "Memeriksa koneksi ke database...\n";
if (!isset($koneksi) || mysqli_connect_errno()) {
    echo "Koneksi gagal: ".mysqli_connect_error()."\n";
    exit;
}
echo "Koneksi berhasil ke MySQL.\n";

$tbl = mysqli_query($koneksi, "SHOW TABLES LIKE 'users'");
if ($tbl === false) {
    echo "Gagal menjalankan pengecekan tabel: ".mysqli_error($koneksi)."\n";
    exit;
}

if (mysqli_num_rows($tbl) > 0) {
    echo "Tabel 'users' ditemukan.\n";
    $res = mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM users");
    if ($res) {
        $r = mysqli_fetch_assoc($res);
        echo "Jumlah baris pada tabel users: ".($r['c'] ?? 0)."\n";
    }
} else {
    echo "Tabel 'users' TIDAK ditemukan.\n";
    echo "Untuk membuat tabel otomatis, buka: db_check.php?create=1\n";
    if (isset($_GET['create'])) {
        $sql = "CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $ok = mysqli_query($koneksi, $sql);
        if ($ok) {
            echo "Tabel 'users' berhasil dibuat.\n";
        } else {
            echo "Gagal membuat tabel: ".mysqli_error($koneksi)."\n";
        }
    }
}

echo "Selesai.\n";

?>
