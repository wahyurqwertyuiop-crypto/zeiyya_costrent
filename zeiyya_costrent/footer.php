<?php $basePath = $basePath ?? ''; $role = $_SESSION['admin_role'] ?? null; ?>
<footer class="mt-5 pt-5 pb-4 text-white" style="background: linear-gradient(135deg,#ff77ba,#8b5cf6);">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">🌸 Zeiyya Costrent</h5>
                <p class="small">Platform rental kostum bertema anime untuk booking, pengembalian, dan laporan penyewaan.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold">Sitemap</h6>
                <ul class="list-unstyled small">
                    <?php if ($role === 'admin'): ?>
                        <li><a href="<?php echo $basePath; ?>admin/dashboard.php" class="text-white text-decoration-none">🏠 Dashboard Admin</a></li>
                        <li><a href="<?php echo $basePath; ?>admin/kostum.php" class="text-white text-decoration-none">👗 Kostum</a></li>
                        <li><a href="<?php echo $basePath; ?>admin/data_booking.php" class="text-white text-decoration-none">📝 Booking</a></li>
                        <li><a href="<?php echo $basePath; ?>admin/laporan.php" class="text-white text-decoration-none">📊 Laporan</a></li>
                    <?php elseif ($role === 'staf'): ?>
                        <li><a href="<?php echo $basePath; ?>staf/dashboard.php" class="text-white text-decoration-none">🏠 Dashboard Staf</a></li>
                        <li><a href="<?php echo $basePath; ?>staf/kostum.php" class="text-white text-decoration-none">👗 Lihat Kostum</a></li>
                        <li><a href="<?php echo $basePath; ?>staf/data_booking.php" class="text-white text-decoration-none">📝 Booking</a></li>
                        <li><a href="<?php echo $basePath; ?>staf/pengembalian.php" class="text-white text-decoration-none">📦 Pengembalian</a></li>
                    <?php else: ?>
                        <li><a href="index.php" class="text-white text-decoration-none">🏠 Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold">Kontak</h6>
                <p class="small mb-1">📍 Indonesia</p>
                <p class="small mb-1">📧 admin@zeiyya.com</p>
                <p class="small">📱 08xxxxxxxxxx</p>
            </div>
        </div>
        <hr class="border-light">
        <div class="text-center small">© <?php echo date('Y'); ?> Zeiyya Costrent ✨ | All Rights Reserved</div>
    </div>
</footer>
