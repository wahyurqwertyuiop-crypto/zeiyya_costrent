<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin(['admin', 'staf']);

$jadwal = $conn->query("
    SELECT 
        j.id_jadwal,
        j.id_kostum,
        j.tanggal,
        j.durasi_jam,
        k.nama_kostum,
        k.character_name,
        k.harga_sewa
    FROM jadwal_kostum j
    LEFT JOIN kostum k ON k.id_kostum = j.id_kostum
    ORDER BY j.tanggal ASC, j.id_jadwal DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Booking | Zeiyya Costrent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include 'style.php'; ?>
</head>
<body>

<?php if (file_exists('navbar.php')) include 'navbar.php'; ?>

<div class="container py-4">
    <div class="hero-card p-4 p-md-5 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="tag-soft bg-white text-dark mb-3">Input Booking Baru</span>
                <h1 class="fw-bold mb-2">Tambah Booking 🎀</h1>
                <p class="mb-0">
                    Admin maupun staf bisa memasukkan jadwal pembookingan beserta nama pelanggan.
                    Setelah disimpan, data akan masuk ke booking dan notifikasi.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <button onclick="history.back()" class="btn btn-light rounded-pill px-4 py-2 fw-bold me-2 mb-2">⬅ Kembali</button>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger soft-alert">
            Gagal menyimpan booking. Cek lagi data yang diisi.
        </div>
    <?php endif; ?>

    <div class="glass-card p-4">
        <form action="proses_booking.php" method="POST">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control" required placeholder="Masukkan nama pelanggan">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" required placeholder="Masukkan nomor HP">
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Pilih Jadwal Booking</label>
                    <select name="id_jadwal" id="id_jadwal" class="form-select" required>
                        <option value="">-- Pilih Jadwal --</option>
                        <?php while ($j = $jadwal->fetch_assoc()): ?>
                            <option
                                value="<?php echo $j['id_jadwal']; ?>"
                                data-kostum="<?php echo htmlspecialchars($j['nama_kostum'] ?? '-'); ?>"
                                data-character="<?php echo htmlspecialchars($j['character_name'] ?? '-'); ?>"
                                data-tanggal="<?php echo htmlspecialchars($j['tanggal'] ?? '-'); ?>"
                                data-durasi="<?php echo htmlspecialchars($j['durasi_jam'] ?? '0'); ?>"
                                data-harga="<?php echo htmlspecialchars($j['harga_sewa'] ?? '0'); ?>"
                            >
                                <?php echo htmlspecialchars(($j['nama_kostum'] ?? '-') . ' | ' . ($j['tanggal'] ?? '-') . ' | ' . ($j['durasi_jam'] ?? '0') . ' jam'); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kostum</label>
                    <input type="text" id="preview_kostum" class="form-control" readonly placeholder="Otomatis dari jadwal">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Character</label>
                    <input type="text" id="preview_character" class="form-control" readonly placeholder="Otomatis dari jadwal">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <input type="text" id="preview_tanggal" class="form-control" readonly placeholder="Otomatis dari jadwal">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Durasi</label>
                    <input type="text" id="preview_durasi" class="form-control" readonly placeholder="Otomatis dari jadwal">
                </div>

                <div class="col-md-4">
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

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Detail Ukuran (cm)</label>
                    <input type="text" name="detail_ukuran_cm" class="form-control" placeholder="Contoh: Lingkar dada 92 cm">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Aksesoris</label>
                    <input type="text" name="aksesoris" class="form-control" placeholder="Contoh: Wig, pedang, mahkota">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga</label>
                    <input type="number" name="harga" id="harga" class="form-control" min="0" required placeholder="Masukkan harga">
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
                    <button type="submit" class="btn btn-anime px-4 py-3">Simpan Booking ✨</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (file_exists('footer.php')) include 'footer.php'; ?>

<script>
document.getElementById('id_jadwal').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];

    document.getElementById('preview_kostum').value = selected.getAttribute('data-kostum') || '';
    document.getElementById('preview_character').value = selected.getAttribute('data-character') || '';
    document.getElementById('preview_tanggal').value = selected.getAttribute('data-tanggal') || '';
    document.getElementById('preview_durasi').value = (selected.getAttribute('data-durasi') || '') + ' jam';

    const harga = selected.getAttribute('data-harga') || '';
    if (harga !== '') {
        document.getElementById('harga').value = harga;
    }
});
</script>

</body>
</html>