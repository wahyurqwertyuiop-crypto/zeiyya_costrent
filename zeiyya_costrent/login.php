<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Zeiyya Costrent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php include 'style.php'; ?>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-lg-10">
            <div class="glass-card overflow-hidden">
                <div class="row g-0">
                    <div class="col-lg-6 p-4 p-lg-5 d-flex flex-column justify-content-center" style="background:linear-gradient(135deg,#ff77ba,#8b5cf6); color:white;">
                        <span class="tag-soft bg-white text-dark mb-3">Admin Rental Kostum</span>
                        <h1 class="fw-bold mb-3">Zeiyya Costrent ✨</h1>
                        <p class="mb-4">Masuk ke panel admin bertema anime untuk mengelola kostum, booking, jadwal, notifikasi, pengembalian, dan laporan penyewaan.</p>
                        <div class="row g-3">
                            <div class="col-6"><div class="bg-white bg-opacity-25 rounded-4 p-3"><strong>Multi Role</strong><br><small>Admin & staf</small></div></div>
                            <div class="col-6"><div class="bg-white bg-opacity-25 rounded-4 p-3"><strong>Laporan</strong><br><small>Grafik bulanan</small></div></div>
                        </div>
                    </div>
                    <div class="col-lg-6 p-4 p-lg-5">
                        <h3 class="fw-bold mb-1">Login</h3>
                        <p class="small-note mb-4">Gunakan akun dari tabel <strong>staf</strong>.</p>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger soft-alert">Username atau password salah.</div>
                        <?php endif; ?>
                        <?php if (isset($_GET['logout'])): ?>
                            <div class="alert alert-success soft-alert">Kamu berhasil logout.</div>
                        <?php endif; ?>

                        <form action="proses_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username staf" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" class="btn btn-anime w-100 py-3">Masuk ke Dashboard 🌸</button>
                        </form>

                        <div class="text-center mt-4 small-note">
                            Demo admin: <strong>admin</strong> / <strong>admin123</strong><br>
                            Demo staf: <strong>staf</strong> / <strong>staf123</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
