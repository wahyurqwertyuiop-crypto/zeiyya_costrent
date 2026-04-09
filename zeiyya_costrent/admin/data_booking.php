<?php
require_once '../auth.php';
requireLogin(['admin']);
require_once '../helpers.php';
$basePath = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_booking'])) {
    $idBooking = (int)$_POST['id_booking'];
    $status = $_POST['status_booking'] ?? 'Menunggu';
    $metode = $_POST['metode_pembayaran'] ?? 'Transfer Bank';
    $stafLayanan = (int)($_POST['id_staf_layanan'] ?? $_SESSION['admin_id']);
    $allowed = ['Menunggu', 'Disetujui', 'Diproses', 'Selesai', 'Ditolak'];
    if (in_array($status, $allowed, true)) {
        $stmt = $conn->prepare('UPDATE booking SET status_booking=?, metode_pembayaran=?, id_staf_layanan=?, updated_at=CURRENT_TIMESTAMP WHERE id_booking=?');
        $stmt->bind_param('ssii', $status, $metode, $stafLayanan, $idBooking);
        $stmt->execute();
        $pelanggan = $conn->query("SELECT nama_pelanggan FROM booking WHERE id_booking={$idBooking}")->fetch_assoc()['nama_pelanggan'] ?? 'pelanggan';
        createNotification($conn, $idBooking, 'Status booking diperbarui', "Booking {$pelanggan} diubah menjadi {$status}.");
        header('Location: data_booking.php?update=1');
        exit;
    }
}
$staf = $conn->query("SELECT id_staf, nama_staf, role FROM staf ORDER BY nama_staf ASC");
$booking = $conn->query("SELECT b.*, k.nama_kostum, k.character_name, k.gambar1, k.gambar2, s.nama_staf
FROM booking b
JOIN kostum k ON k.id_kostum = b.id_kostum
LEFT JOIN staf s ON s.id_staf = b.id_staf_layanan
ORDER BY b.id_booking DESC");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Data Booking</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css"><?php include '../style.php'; ?></head><body><?php include '../navbar.php'; ?><div class="container pb-5"><div class="glass-card p-4 table-card"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><div><h3 class="fw-bold mb-1">Data Booking Lengkap</h3><p class="text-muted mb-0">Admin bisa mengatur status booking, metode pembayaran, dan staf yang melayani.</p></div><span class="tag-soft">Admin Full Access</span></div><?php if (isset($_GET['update'])): ?><div class="alert alert-success soft-alert">Booking berhasil diperbarui.</div><?php endif; ?><div class="table-responsive"><table id="bookingTable" class="table align-middle table-hover w-100"><thead><tr><th>Pelanggan</th><th>Kostum</th><th>Ukuran</th><th>Aksesoris</th><th>Harga</th><th>Gambar</th><th>Status</th><th>Pengembalian</th><th>Pelayan</th><th>Aksi Admin</th></tr></thead><tbody><?php while ($row = $booking->fetch_assoc()): ?><tr><td><strong><?php echo e($row['nama_pelanggan']); ?></strong><br><small class="text-muted"><?php echo e($row['no_hp']); ?></small><br><small><?php echo e($row['tanggal_booking']); ?></small></td><td><?php echo e($row['nama_kostum']); ?><br><small class="text-muted"><?php echo e($row['character_name']); ?></small></td><td><strong><?php echo e($row['ukuran_pilihan']); ?></strong><br><small class="text-muted"><?php echo e($row['detail_ukuran_cm']); ?></small></td><td><?php echo e($row['aksesoris']); ?></td><td><?php echo rupiah($row['harga']); ?><br><small><?php echo e($row['metode_pembayaran']); ?></small></td><td><div class="kostum-thumb-stack"><img src="<?php echo e(imagePath($row['gambar1'])); ?>" class="kostum-thumb"><img src="<?php echo e(imagePath($row['gambar2'])); ?>" class="kostum-thumb"></div></td><td><span class="badge rounded-pill <?php echo statusBadge($row['status_booking']); ?> px-3 py-2"><?php echo e($row['status_booking']); ?></span></td><td><span class="badge rounded-pill <?php echo pengembalianBadge($row['status_pengembalian']); ?>"><?php echo e($row['status_pengembalian']); ?></span><?php if ($row['tanggal_kembali']): ?><br><small><?php echo e($row['tanggal_kembali']); ?></small><?php endif; ?></td><td><?php echo e($row['nama_staf'] ?? '-'); ?></td><td><form method="POST" class="d-grid gap-2" style="min-width:220px;"><input type="hidden" name="id_booking" value="<?php echo (int)$row['id_booking']; ?>"><select name="status_booking" class="form-select form-select-sm"><?php foreach (['Menunggu','Disetujui','Diproses','Selesai','Ditolak'] as $status): ?><option value="<?php echo e($status); ?>" <?php echo $row['status_booking'] === $status ? 'selected' : ''; ?>><?php echo e($status); ?></option><?php endforeach; ?></select><select name="metode_pembayaran" class="form-select form-select-sm"><?php foreach (['Transfer Bank','E-Wallet','Cash','QRIS'] as $m): ?><option value="<?php echo e($m); ?>" <?php echo $row['metode_pembayaran'] === $m ? 'selected' : ''; ?>><?php echo e($m); ?></option><?php endforeach; ?></select><select name="id_staf_layanan" class="form-select form-select-sm"><?php $staf->data_seek(0); while($s = $staf->fetch_assoc()): ?><option value="<?php echo (int)$s['id_staf']; ?>" <?php echo (int)$row['id_staf_layanan'] === (int)$s['id_staf'] ? 'selected' : ''; ?>><?php echo e($s['nama_staf']); ?> (<?php echo e($s['role']); ?>)</option><?php endwhile; ?></select><button type="submit" class="btn btn-anime btn-sm">Simpan</button></form></td></tr><?php endwhile; ?></tbody></table></div></div></div><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script><script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script><script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script><script>$(function(){ $('#bookingTable').DataTable({pageLength:5, order:[[0,'desc']], language:{search:'Cari:', lengthMenu:'Tampilkan _MENU_', info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ data', paginate:{previous:'‹', next:'›'}}}); });</script><?php include '../footer.php'; ?></body></html>
