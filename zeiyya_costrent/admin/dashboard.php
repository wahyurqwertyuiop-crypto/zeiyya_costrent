<?php
require_once '../auth.php';
requireLogin(['admin']);
require_once '../helpers.php';
$basePath = '../';

$totalBooking = (int)($conn->query("SELECT COUNT(*) total FROM booking")->fetch_assoc()['total'] ?? 0);
$totalKostum = (int)($conn->query("SELECT COUNT(*) total FROM kostum")->fetch_assoc()['total'] ?? 0);
$pending = (int)($conn->query("SELECT COUNT(*) total FROM booking WHERE status_booking='Menunggu'")->fetch_assoc()['total'] ?? 0);
$notifBaru = (int)($conn->query("SELECT COUNT(*) total FROM notifikasi_booking WHERE status_notif='Baru'")->fetch_assoc()['total'] ?? 0);
$belumKembali = (int)($conn->query("SELECT COUNT(*) total FROM booking WHERE status_pengembalian='Belum'")->fetch_assoc()['total'] ?? 0);

$recentNotif = $conn->query("SELECT n.*, b.nama_pelanggan FROM notifikasi_booking n LEFT JOIN booking b ON b.id_booking=n.id_booking ORDER BY n.id_notifikasi DESC LIMIT 4");
$booking = $conn->query("SELECT b.*, k.nama_kostum, k.character_name, k.gambar1, k.gambar2, s.nama_staf
    FROM booking b
    LEFT JOIN kostum k ON k.id_kostum = b.id_kostum
    LEFT JOIN staf s ON s.id_staf = b.id_staf_layanan
    ORDER BY b.id_booking DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Zeiyya Costrent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php include '../style.php'; ?>
</head>
<body>
<?php include '../navbar.php'; ?>
<div class="container pb-5">
    <div class="hero-card p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="tag-soft bg-white text-dark mb-3">Anime Admin Dashboard</span>
                <h1 class="fw-bold mb-2">Halo, <?php echo e($_SESSION['admin_name']); ?>! 🌸</h1>
                <p class="mb-0">Kelola rental kostum, booking, staf, pengembalian, notifikasi, dan laporan bulanan dari satu dashboard admin.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="kostum.php" class="btn btn-light rounded-pill px-4 py-2 fw-bold me-2 mb-2">+ Tambah Kostum</a>
                <a href="laporan.php" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold mb-2">Laporan Bulanan</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-2"><div class="stat-card p-4 h-100"><div class="fs-2">🧾</div><h6 class="text-muted mt-2">Booking</h6><h2 class="fw-bold"><?php echo $totalBooking; ?></h2></div></div>
        <div class="col-md-2"><div class="stat-card p-4 h-100"><div class="fs-2">👘</div><h6 class="text-muted mt-2">Kostum</h6><h2 class="fw-bold"><?php echo $totalKostum; ?></h2></div></div>
        <div class="col-md-2"><div class="stat-card p-4 h-100"><div class="fs-2">⏳</div><h6 class="text-muted mt-2">Menunggu</h6><h2 class="fw-bold"><?php echo $pending; ?></h2></div></div>
        <div class="col-md-2"><div class="stat-card p-4 h-100"><div class="fs-2">📦</div><h6 class="text-muted mt-2">Belum Kembali</h6><h2 class="fw-bold"><?php echo $belumKembali; ?></h2></div></div>
        <div class="col-md-2"><div class="stat-card p-4 h-100"><div class="fs-2">🔔</div><h6 class="text-muted mt-2">Notif Baru</h6><h2 class="fw-bold"><?php echo $notifBaru; ?></h2></div></div>
        <div class="col-md-2"><div class="stat-card p-4 h-100"><div class="fs-2">👩‍💼</div><h6 class="text-muted mt-2">Role</h6><h2 class="fw-bold">Admin</h2></div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h4 class="fw-bold mb-3">Navigasi Cepat</h4>
                <div class="d-grid gap-3">
                    <a href="kostum.php" class="btn btn-soft text-start">👗 <strong>CRUD Kostum</strong><br><small>Tambah, edit, hapus kostum.</small></a>
                    <a href="data_booking.php" class="btn btn-soft text-start">📝 <strong>Data Booking</strong><br><small>Kelola status dan staf pelayan.</small></a>
                    <a href="pengembalian.php" class="btn btn-soft text-start">📦 <strong>Pengembalian</strong><br><small>Tandai kostum sudah kembali.</small></a>
                    <a href="staf.php" class="btn btn-soft text-start">🧑‍💼 <strong>Data Staf</strong><br><small>Admin-only CRUD staf.</small></a>
                    <a href="laporan.php" class="btn btn-soft text-start">📊 <strong>Laporan</strong><br><small>Total uang dan grafik bulanan.</small></a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h4 class="fw-bold mb-1">Notifikasi Status Booking</h4>
                        <p class="text-muted mb-0">Perubahan status booking dan pengembalian akan dicatat di sini.</p>
                    </div>
                    <a href="notifikasi.php" class="tag-soft text-decoration-none">Lihat Semua</a>
                </div>
                <?php while ($n = $recentNotif->fetch_assoc()): ?>
                    <div class="soft-alert p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-bold"><?php echo e($n['judul']); ?></div>
                                <div class="small-note"><?php echo e($n['pesan']); ?></div>
                                <small class="text-muted">Pelanggan: <?php echo e($n['nama_pelanggan'] ?? '-'); ?></small>
                            </div>
                            <span class="badge rounded-pill <?php echo notifBadge($n['status_notif']); ?>"><?php echo e($n['status_notif']); ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div class="glass-card p-4 table-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <div>
                <h3 class="fw-bold mb-1">Booking Terbaru</h3>
                <p class="text-muted mb-0">Ringkasan cepat booking terbaru yang dilayani admin atau staf.</p>
            </div>
            <a href="data_booking.php" class="btn btn-anime btn-sm">Buka Booking</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover w-100">
                <thead>
                    <tr>
                        <th>Pelanggan</th><th>Kostum</th><th>Ukuran</th><th>Harga</th><th>Gambar</th><th>Status</th><th>Pelayan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $booking->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo e($row['nama_pelanggan']); ?></strong><br><small class="text-muted"><?php echo e($row['no_hp']); ?></small></td>
                            <td><?php echo e($row['nama_kostum']); ?><br><small class="text-muted"><?php echo e($row['character_name']); ?></small></td>
                            <td><?php echo e($row['ukuran_pilihan']); ?><br><small class="text-muted"><?php echo e($row['detail_ukuran_cm']); ?></small></td>
                            <td><?php echo rupiah($row['harga']); ?></td>
                            <td><div class="kostum-thumb-stack"><img src="<?php echo e(imagePath($row['gambar1'])); ?>" class="kostum-thumb"><img src="<?php echo e(imagePath($row['gambar2'])); ?>" class="kostum-thumb"></div></td>
                            <td><span class="badge rounded-pill <?php echo statusBadge($row['status_booking']); ?> px-3 py-2"><?php echo e($row['status_booking']); ?></span><br><span class="badge rounded-pill <?php echo pengembalianBadge($row['status_pengembalian']); ?> mt-2"><?php echo e($row['status_pengembalian']); ?></span></td>
                            <td><?php echo e($row['nama_staf'] ?? '-'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../footer.php'; ?>
</body>
</html>
