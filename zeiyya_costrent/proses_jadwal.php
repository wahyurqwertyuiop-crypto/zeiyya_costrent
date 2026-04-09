<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin(['admin', 'staf']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kelola_jadwal.php');
    exit;
}

$nama_pelanggan    = trim($_POST['nama_pelanggan'] ?? '');
$no_hp             = trim($_POST['no_hp'] ?? '');
$id_kostum         = (int)($_POST['id_kostum'] ?? 0);
$tanggal           = trim($_POST['tanggal'] ?? '');
$durasi_jam        = (int)($_POST['durasi_jam'] ?? 0);
$ukuran_pilihan    = trim($_POST['ukuran_pilihan'] ?? '');
$detail_ukuran_cm  = trim($_POST['detail_ukuran_cm'] ?? '');
$aksesoris         = trim($_POST['aksesoris'] ?? '');
$harga             = (float)($_POST['harga'] ?? 0);
$metode_pembayaran = trim($_POST['metode_pembayaran'] ?? '');
$id_staf_layanan   = (int)($_SESSION['admin_id'] ?? 0);
$status_booking    = 'Menunggu';

if (
    $nama_pelanggan === '' ||
    $no_hp === '' ||
    $id_kostum <= 0 ||
    $tanggal === '' ||
    $durasi_jam <= 0 ||
    $ukuran_pilihan === '' ||
    $metode_pembayaran === ''
) {
    header('Location: kelola_jadwal.php?error=1');
    exit;
}

/* 1. Simpan ke jadwal_kostum */
$stmtJadwal = $conn->prepare("
    INSERT INTO jadwal_kostum (id_kostum, tanggal, durasi_jam)
    VALUES (?, ?, ?)
");
$stmtJadwal->bind_param("isi", $id_kostum, $tanggal, $durasi_jam);

if (!$stmtJadwal->execute()) {
    header('Location: kelola_jadwal.php?error=1');
    exit;
}

$id_jadwal = $stmtJadwal->insert_id;

/* 2. Simpan ke booking */
$stmtBooking = $conn->prepare("
    INSERT INTO booking (
        id_kostum,
        id_jadwal,
        nama_pelanggan,
        no_hp,
        tanggal_booking,
        durasi_booking,
        ukuran_pilihan,
        detail_ukuran_cm,
        aksesoris,
        harga,
        metode_pembayaran,
        status_booking,
        id_staf_layanan
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmtBooking->bind_param(
    "iisssisssdssi",
    $id_kostum,
    $id_jadwal,
    $nama_pelanggan,
    $no_hp,
    $tanggal,
    $durasi_jam,
    $ukuran_pilihan,
    $detail_ukuran_cm,
    $aksesoris,
    $harga,
    $metode_pembayaran,
    $status_booking,
    $id_staf_layanan
);

if (!$stmtBooking->execute()) {
    header('Location: kelola_jadwal.php?error=1');
    exit;
}

$id_booking = $stmtBooking->insert_id;

/* 3. Ambil nama kostum untuk notifikasi */
$stmtKostum = $conn->prepare("SELECT nama_kostum FROM kostum WHERE id_kostum = ? LIMIT 1");
$stmtKostum->bind_param("i", $id_kostum);
$stmtKostum->execute();
$resultKostum = $stmtKostum->get_result();
$kostum = $resultKostum->fetch_assoc();
$nama_kostum = $kostum['nama_kostum'] ?? '-';

/* 4. Simpan ke notifikasi_booking */
$judul = 'Booking baru masuk';
$pesan = 'Booking atas nama ' . $nama_pelanggan . ' untuk kostum ' . $nama_kostum . ' berhasil ditambahkan.';

$stmtNotif = $conn->prepare("
    INSERT INTO notifikasi_booking (id_booking, judul, pesan, status_notif)
    VALUES (?, ?, ?, 'Baru')
");
$stmtNotif->bind_param("iss", $id_booking, $judul, $pesan);
$stmtNotif->execute();

/* 5. Redirect */
$role = $_SESSION['admin_role'] ?? 'staf';

if ($role === 'admin') {
    header('Location: data_booking.php?success=tambah');
    exit;
}

header('Location: data_booking.php?success=tambah');
exit;
?>