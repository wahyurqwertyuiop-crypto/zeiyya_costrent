<?php
$basePath = $basePath ?? '';
$role = $_SESSION['admin_role'] ?? 'staf';
$isAdminArea = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/');

if (!function_exists('e')) {
    function e($text) {
        return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
    }
}
?>
<nav class="navbar navbar-expand-lg navbar-light glass-nav mb-4 sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-purple" href="<?php echo $basePath . ($role === 'admin' ? 'admin/dashboard.php' : 'staf/dashboard.php'); ?>">
            🎀 Zeiyya Costrent
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="kostum.php">Kostum</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" id="transaksiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Transaksi
                    </a>
                    <ul class="dropdown-menu shadow border-0 rounded-4" aria-labelledby="transaksiDropdown">
                        <li>
                            <a class="dropdown-item py-2" href="data_booking.php">📝 Booking</a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="kelola_jadwal.php">📅 Jadwal</a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="pengembalian.php">🔁 Pengembalian</a>
                        </li>
                        <?php if ($isAdminArea): ?>
                            <li>
                                <a class="dropdown-item py-2" href="notifikasi.php">🔔 Notifikasi</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>

                <?php if ($isAdminArea): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="staf.php">Staf</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="laporan.php">Laporan</a>
                    </li>
                <?php endif; ?>

            </ul>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <button onclick="history.back()" class="btn btn-back-cute">
                    ◀ Kawaii Back
                </button>

                <span class="small text-muted d-none d-md-inline">
                    <?php echo ucfirst(e($role)); ?>: <?php echo e($_SESSION['admin_name'] ?? 'Staf'); ?>
                </span>

                <a href="<?php echo $basePath; ?>logout.php" class="btn btn-outline-danger rounded-pill px-3">
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>