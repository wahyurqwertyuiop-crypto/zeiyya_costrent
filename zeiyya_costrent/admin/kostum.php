<?php
require_once '../auth.php';
requireLogin(['admin']);
require_once '../helpers.php';
$basePath = '../';

$editData = null;
$error = '';

if (isset($_GET['delete'])) {
    $idDelete = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM kostum WHERE id_kostum = ?');
    $stmt->bind_param('i', $idDelete);
    $stmt->execute();
    header('Location: kostum.php?deleted=1');
    exit;
}

if (isset($_GET['edit'])) {
    $idEdit = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM kostum WHERE id_kostum = ?');
    $stmt->bind_param('i', $idEdit);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)($_POST['id_kostum'] ?? 0);
        $nama = trim($_POST['nama_kostum'] ?? '');
        $character = trim($_POST['character_name'] ?? '');
        $kategori = trim($_POST['kategori'] ?? 'Anime / Cosplay');
        $size = $_POST['size_default'] ?? 'M';
        $detail = trim($_POST['detail_ukuran_cm'] ?? '');
        $aksesoris = trim($_POST['aksesoris'] ?? '');
        $harga = (float)($_POST['harga'] ?? 0);
        $stok = (int)($_POST['stok'] ?? 1);
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $old1 = $_POST['old_gambar1'] ?? null;
        $old2 = $_POST['old_gambar2'] ?? null;

        $gambar1 = uploadImageField('gambar1', $old1, $id === 0);
        $gambar2 = uploadImageField('gambar2', $old2, $id === 0);

        if ($id > 0) {
            $stmt = $conn->prepare('UPDATE kostum SET nama_kostum=?, character_name=?, kategori=?, size_default=?, detail_ukuran_cm=?, aksesoris=?, harga=?, stok=?, gambar1=?, gambar2=?, deskripsi=? WHERE id_kostum=?');
            $stmt->bind_param('ssssssdisssi', $nama, $character, $kategori, $size, $detail, $aksesoris, $harga, $stok, $gambar1, $gambar2, $deskripsi, $id);
            $stmt->execute();
            header('Location: kostum.php?updated=1');
        } else {
            $stmt = $conn->prepare('INSERT INTO kostum (nama_kostum, character_name, kategori, size_default, detail_ukuran_cm, aksesoris, harga, stok, gambar1, gambar2, deskripsi) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->bind_param('ssssssdisss', $nama, $character, $kategori, $size, $detail, $aksesoris, $harga, $stok, $gambar1, $gambar2, $deskripsi);
            $stmt->execute();
            header('Location: kostum.php?added=1');
        }
        exit;
    } catch (Throwable $th) {
        $error = $th->getMessage();
    }
}

$kostum = $conn->query('SELECT * FROM kostum ORDER BY id_kostum DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Kostum | Zeiyya Costrent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php include '../style.php'; ?>
</head>
<body>
<?php include '../navbar.php'; ?>
<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="form-card p-4">
                <h3 class="fw-bold mb-1"><?php echo $editData ? 'Edit Kostum' : 'Tambah Kostum'; ?> 👘</h3>
                <p class="text-muted mb-4">Upload minimal 2 gambar untuk setiap produk kostum.</p>
                <?php if ($error): ?><div class="alert alert-danger soft-alert"><?php echo e($error); ?></div><?php endif; ?>
                <?php if (isset($_GET['added'])): ?><div class="alert alert-success soft-alert">Kostum berhasil ditambahkan.</div><?php endif; ?>
                <?php if (isset($_GET['updated'])): ?><div class="alert alert-success soft-alert">Kostum berhasil diperbarui.</div><?php endif; ?>
                <?php if (isset($_GET['deleted'])): ?><div class="alert alert-success soft-alert">Kostum berhasil dihapus.</div><?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_kostum" value="<?php echo (int)($editData['id_kostum'] ?? 0); ?>">
                    <input type="hidden" name="old_gambar1" value="<?php echo e($editData['gambar1'] ?? ''); ?>">
                    <input type="hidden" name="old_gambar2" value="<?php echo e($editData['gambar2'] ?? ''); ?>">
                    <div class="mb-3"><label class="form-label fw-semibold">Nama Kostum</label><input type="text" name="nama_kostum" class="form-control" value="<?php echo e($editData['nama_kostum'] ?? ''); ?>" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Character</label><input type="text" name="character_name" class="form-control" value="<?php echo e($editData['character_name'] ?? ''); ?>" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Kategori</label><input type="text" name="kategori" class="form-control" value="<?php echo e($editData['kategori'] ?? 'Anime / Cosplay'); ?>"></div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label fw-semibold">Size</label><?php $currentSize = $editData['size_default'] ?? ''; ?><select name="size_default" class="form-select" required><?php foreach (['S','M','L','XL','XXL','Doubel XL','Tripel XL'] as $sizeOpt): ?><option value="<?php echo e($sizeOpt); ?>" <?php echo $currentSize === $sizeOpt ? 'selected' : ''; ?>><?php echo e($sizeOpt); ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-8"><label class="form-label fw-semibold">Detail Ukuran (cm)</label><input type="text" name="detail_ukuran_cm" class="form-control" value="<?php echo e($editData['detail_ukuran_cm'] ?? ''); ?>" required></div>
                    </div>
                    <div class="mb-3 mt-3"><label class="form-label fw-semibold">Aksesoris</label><input type="text" name="aksesoris" class="form-control" value="<?php echo e($editData['aksesoris'] ?? ''); ?>"></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">Harga Sewa</label><input type="number" name="harga" class="form-control" value="<?php echo e($editData['harga'] ?? ''); ?>" min="1" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Stok</label><input type="number" name="stok" class="form-control" value="<?php echo e($editData['stok'] ?? 1); ?>" min="0"></div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6"><label class="form-label fw-semibold">Gambar 1</label><input type="file" name="gambar1" class="form-control" accept="image/*" <?php echo $editData ? '' : 'required'; ?>></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Gambar 2</label><input type="file" name="gambar2" class="form-control" accept="image/*" <?php echo $editData ? '' : 'required'; ?>></div>
                    </div>
                    <div class="mb-3 mt-3"><label class="form-label fw-semibold">Deskripsi</label><textarea name="deskripsi" rows="4" class="form-control"><?php echo e($editData['deskripsi'] ?? ''); ?></textarea></div>
                    <div class="d-grid gap-2"><button class="btn btn-anime py-3" type="submit"><?php echo $editData ? 'Update Kostum ✨' : 'Simpan Kostum ✨'; ?></button><?php if ($editData): ?><a href="kostum.php" class="btn btn-soft">Batal Edit</a><?php endif; ?></div>
                </form>
            </div>
        </div>
        <div class="col-lg-7"><div class="glass-card p-4 table-card"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><div><h3 class="fw-bold mb-1">Tabel Kostum</h3><p class="text-muted mb-0">Mendukung pencarian, penomoran halaman, dan pengurutan.</p></div><span class="tag-soft">Bootstrap Table</span></div><div class="table-responsive"><table id="kostumTable" class="table align-middle table-hover w-100"><thead><tr><th>Produk</th><th>Character</th><th>Ukuran</th><th>Aksesoris</th><th>Harga</th><th>Gambar</th><th>Aksi</th></tr></thead><tbody><?php while ($k = $kostum->fetch_assoc()): ?><tr><td><strong><?php echo e($k['nama_kostum']); ?></strong><br><small class="text-muted"><?php echo e($k['kategori']); ?></small></td><td><?php echo e($k['character_name']); ?></td><td><strong><?php echo e($k['size_default']); ?></strong><br><small class="text-muted"><?php echo e($k['detail_ukuran_cm']); ?></small></td><td><?php echo e($k['aksesoris']); ?></td><td><?php echo rupiah($k['harga']); ?></td><td><div class="kostum-thumb-stack"><img src="<?php echo e(imagePath($k['gambar1'])); ?>" class="kostum-thumb"><img src="<?php echo e(imagePath($k['gambar2'])); ?>" class="kostum-thumb"></div></td><td><div class="d-flex gap-2"><a href="kostum.php?edit=<?php echo (int)$k['id_kostum']; ?>" class="btn btn-sm btn-soft">Edit</a><a href="kostum.php?delete=<?php echo (int)$k['id_kostum']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kostum ini?')">Hapus</a></div></td></tr><?php endwhile; ?></tbody></table></div></div></div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script><script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script><script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script><script>$(function(){ $('#kostumTable').DataTable({pageLength:5, order:[[0,'asc']], language:{search:'Cari:', lengthMenu:'Tampilkan _MENU_', info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ data', paginate:{previous:'‹', next:'›'}}}); });</script>
<?php include '../footer.php'; ?>
</body>
</html>
