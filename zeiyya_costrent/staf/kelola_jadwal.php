<?php
$basePath = '../';

require_once dirname(__DIR__) . '/auth.php';
require_once dirname(__DIR__) . '/config.php';
requireLogin(['admin', 'staf']);

if (!function_exists('e')) {
    function e($text) {
        return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$kostum = $conn->query("
    SELECT id_kostum, nama_kostum, character_name
    FROM kostum
    ORDER BY id_kostum DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal Booking | Zeiyya Costrent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php include dirname(__DIR__) . '/style.php'; ?>
    <style>
        .form-hint {
            font-size: 13px;
            color: #6c757d;
        }
        .preview-box {
            background: rgba(255,255,255,0.6);
            border: 1px solid rgba(139, 92, 246, 0.15);
            border-radius: 18px;
            padding: 18px;
        }
    </style>
</head>
<body>

<?php include dirname(__DIR__) . '/navbar.php'; ?>

<div class="container pb-5">
    <div class="hero-card p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="tag-soft bg-white text-dark mb-3">Input Booking Pelanggan</span>
                <h1 class="fw-bold mb-2">Kelola Jadwal Booking 📅</h1>
                <p class="mb-0">
                    Di halaman ini, admin dan staf bisa langsung menambahkan pembookingan pelanggan.
                    Setelah disimpan, data akan otomatis masuk ke jadwal, notifikasi, data booking, dashboard, dan laporan.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <button onclick="history.back()" class="btn btn-light rounded-pill px-4 py-2 fw-bold me-2 mb-2">
                    ⬅ Kembali
                </button>
                <a href="data_booking.php" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold mb-2">
                    Lihat Booking
                </a>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger soft-alert">
            Gagal menyimpan booking. Pastikan semua data wajib sudah diisi dengan benar.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success soft-alert">
            Booking berhasil ditambahkan dan sudah masuk ke sistem.
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h3 class="fw-bold mb-1">Form Jadwal + Booking</h3>
                        <p class="text-muted mb-0">Isi data pelanggan dan detail kostum yang akan dibooking.</p>
                    </div>
                    <span class="tag-soft">Admin & Staf Access</span>
                </div>

                <form action="<?php echo $basePath; ?>proses_jadwal.php" method="POST">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Contoh: Nayla Putri" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 081234567890" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pilih Kostum</label>
                            <select name="id_kostum" id="id_kostum" class="form-select" required>
                                <option value="">-- Pilih Kostum --</option>
                                <?php while ($k = $kostum->fetch_assoc()): ?>
                                    <option
                                        value="<?php echo (int)$k['id_kostum']; ?>"
                                        data-nama="<?php echo e($k['nama_kostum']); ?>"
                                        data-character="<?php echo e($k['character_name']); ?>"
                                    >
                                        <?php echo e($k['nama_kostum']); ?><?php echo !empty($k['character_name']) ? ' - ' . e($k['character_name']) : ''; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Booking</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Durasi</label>
                            <div class="input-group">
                                <input type="number" name="durasi_jam" class="form-control" min="1" placeholder="Contoh: 24" required>
                                <span class="input-group-text">jam</span>
                            </div>
                            <div class="form-hint mt-1">Isi durasi penyewaan dalam satuan jam.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ukuran</label>
                            <select name="ukuran_pilihan" class="form-select" required>
                                <option value="">-- Pilih Ukuran --</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="XXL">XXL</option>
                                <option value="Double XL">Double XL</option>
                                <option value="Triple XL">Triple XL</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Detail Ukuran (cm)</label>
                            <input type="text" name="detail_ukuran_cm" class="form-control" placeholder="Contoh: Dada 92 cm, Pinggang 74 cm">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Aksesoris</label>
                            <input type="text" name="aksesoris" class="form-control" placeholder="Contoh: Wig, pedang, mahkota">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga" class="form-control" min="0" placeholder="Contoh: 150000" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select" required>
                                <option value="">-- Pilih Metode Pembayaran --</option>
                                <option value="Cash">Cash</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="QRIS">QRIS</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Booking</label>
                            <input type="text" class="form-control" value="Menunggu" readonly>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-anime px-4 py-3">
                                Simpan Jadwal & Booking ✨
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card p-4 mb-4">
                <h4 class="fw-bold mb-3">Preview Kostum</h4>
                <div class="preview-box">
                    <div class="mb-2">
                        <div class="small text-muted">Nama Kostum</div>
                        <div class="fw-bold" id="preview_nama">-</div>
                    </div>
                    <div>
                        <div class="small text-muted">Character</div>
                        <div class="fw-bold" id="preview_character">-</div>
                    </div>
                </div>
            </div>

            <div class="glass-card p-4">
                <h4 class="fw-bold mb-3">Alur Sistem</h4>
                <div class="soft-alert p-3 mb-3">
                    <strong>1.</strong> Admin/Staf input data pelanggan dan kostum.
                </div>
                <div class="soft-alert p-3 mb-3">
                    <strong>2.</strong> Sistem otomatis simpan ke <code>jadwal_kostum</code>.
                </div>
                <div class="soft-alert p-3 mb-3">
                    <strong>3.</strong> Sistem otomatis simpan ke <code>booking</code>.
                </div>
                <div class="soft-alert p-3 mb-0">
                    <strong>4.</strong> Sistem otomatis buat notifikasi untuk dashboard dan halaman notifikasi.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const kostumSelect = document.getElementById('id_kostum');
const previewNama = document.getElementById('preview_nama');
const previewCharacter = document.getElementById('preview_character');

kostumSelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    previewNama.textContent = selected.getAttribute('data-nama') || '-';
    previewCharacter.textContent = selected.getAttribute('data-character') || '-';
});
</script>
</body>
</html>