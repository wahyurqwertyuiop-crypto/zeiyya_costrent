<?php
if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('rupiah')) {
    function rupiah($nominal): string {
        return 'Rp ' . number_format((float)$nominal, 0, ',', '.');
    }
}

if (!function_exists('statusBadge')) {
    function statusBadge(string $status): string {
        return match ($status) {
            'Disetujui', 'Selesai' => 'badge-soft-success',
            'Ditolak' => 'badge-soft-danger',
            'Diproses' => 'badge-soft-info',
            default => 'badge-soft-warning',
        };
    }
}

if (!function_exists('notifBadge')) {
    function notifBadge(string $status): string {
        return $status === 'Baru' ? 'badge-soft-danger' : 'badge-soft-info';
    }
}

if (!function_exists('pengembalianBadge')) {
    function pengembalianBadge(string $status): string {
        return $status === 'Sudah' ? 'badge-soft-success' : 'badge-soft-warning';
    }
}

if (!function_exists('ensureUploadDir')) {
    function ensureUploadDir(): string {
        $dir = __DIR__ . '/uploads';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        return $dir;
    }
}

if (!function_exists('uploadImageField')) {
    function uploadImageField(string $field, ?string $oldFile = null, bool $required = false): ?string {
        ensureUploadDir();

        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            if ($required && !$oldFile) {
                throw new RuntimeException('File ' . $field . ' wajib diunggah.');
            }
            return $oldFile;
        }

        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload gambar gagal untuk ' . $field . '.');
        }

        $tmpName = $_FILES[$field]['tmp_name'];
        $mime = mime_content_type($tmpName);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
        }

        $filename = uniqid('kostum_', true) . '.' . $allowed[$mime];
        $destination = ensureUploadDir() . '/' . $filename;

        if (!move_uploaded_file($tmpName, $destination)) {
            throw new RuntimeException('Gagal menyimpan file upload.');
        }

        if ($oldFile) {
            $oldPath = __DIR__ . '/' . ltrim($oldFile, '/');
            if (is_file($oldPath) && !str_contains($oldFile, 'sample')) {
                @unlink($oldPath);
            }
        }

        return 'uploads/' . $filename;
    }
}

if (!function_exists('imagePath')) {
    function imagePath(?string $path): string {
        if (!$path) return '../uploads/sample1.png';
        return '../' . ltrim($path, '/');
    }
}

if (!function_exists('createNotification')) {
    function createNotification(mysqli $conn, ?int $bookingId, string $judul, string $pesan): void {
        $stmt = $conn->prepare('INSERT INTO notifikasi_booking (id_booking, judul, pesan, status_notif) VALUES (?, ?, ?, "Baru")');
        $stmt->bind_param('iss', $bookingId, $judul, $pesan);
        $stmt->execute();
    }
}
