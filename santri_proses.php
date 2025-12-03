<?php
require_once 'koneksi.php';
require_once 'flash.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: santri.php');
    exit;
}

$mode = isset($_POST['mode']) ? $_POST['mode'] : '';

/**
 * Upload foto (jika ada), kembalikan path relatif (mis: "uploads/nama_file.jpg")
 * Jika tidak ada file yang diupload dan $existingPath dikirim, akan mengembalikan $existingPath.
 */
function upload_foto(?string $existingPath = null): ?string
{
    // Tidak ada input file atau tidak dipilih
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
        return $existingPath;
    }

    // Jika ada error lain
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        set_flash('error', 'Upload foto gagal. Coba lagi.');
        return $existingPath;
    }

    // Batas ukuran 2MB
    $maxSize = 2 * 1024 * 1024;
    if ($_FILES['foto']['size'] > $maxSize) {
        set_flash('error', 'Ukuran foto maksimal 2MB.');
        return $existingPath;
    }

    $tmpName = $_FILES['foto']['tmp_name'];
    $fileName = $_FILES['foto']['name'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($ext, $allowedExt, true)) {
        set_flash('error', 'Format foto harus JPG, JPEG, PNG, atau GIF.');
        return $existingPath;
    }

    // Pastikan folder uploads ada
    $uploadDir = 'uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Nama file baru unik
    $newName = 'santri_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
    $destPath = $uploadDir . '/' . $newName;

    if (!move_uploaded_file($tmpName, $destPath)) {
        set_flash('error', 'Gagal menyimpan file foto.');
        return $existingPath;
    }

    return $destPath; // ini yang nanti disimpan di kolom foto_url
}

if ($mode === 'create' || $mode === 'edit') {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $kelas = isset($_POST['kelas']) ? trim($_POST['kelas']) : '';

    if ($nama === '' || $kelas === '') {
        set_flash('error', 'Nama dan kelas wajib diisi.');
        header('Location: santri_tambah.php' . ($mode === 'edit' ? '?id=' . (int)($_POST['id'] ?? 0) : ''));
        exit;
    }

    $nama_safe = mysqli_real_escape_string($koneksi, $nama);
    $kelas_safe = mysqli_real_escape_string($koneksi, $kelas);

    if ($mode === 'create') {
        // Upload foto baru (jika ada)
        $fotoPath = upload_foto(null);
        $fotoSql = $fotoPath !== null ? "'" . mysqli_real_escape_string($koneksi, $fotoPath) . "'" : "NULL";

        $sql = "
            INSERT INTO santri (nama, kelas, foto_url)
            VALUES ('$nama_safe', '$kelas_safe', $fotoSql)
        ";
        $ok = mysqli_query($koneksi, $sql);
        if ($ok) {
            set_flash('success', 'Santri baru berhasil ditambahkan.');
        } else {
            set_flash('error', 'Gagal menambahkan santri.');
        }
        header('Location: santri.php');
        exit;

    } elseif ($mode === 'edit') {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            set_flash('error', 'ID santri tidak valid.');
            header('Location: santri.php');
            exit;
        }

        // Ambil foto lama
        $old = mysqli_query($koneksi, "SELECT foto_url FROM santri WHERE id = $id LIMIT 1");
        $oldRow = $old ? mysqli_fetch_assoc($old) : null;
        $oldFoto = $oldRow['foto_url'] ?? null;

        // Upload foto baru, jika tidak ada tetap pakai lama
        $fotoPath = upload_foto($oldFoto);
        $fotoSql = $fotoPath !== null ? "'" . mysqli_real_escape_string($koneksi, $fotoPath) . "'" : "NULL";

        $sql = "
            UPDATE santri
            SET nama = '$nama_safe',
                kelas = '$kelas_safe',
                foto_url = $fotoSql
            WHERE id = $id
        ";
        $ok = mysqli_query($koneksi, $sql);
        if ($ok) {
            set_flash('success', 'Data santri berhasil diperbarui.');
        } else {
            set_flash('error', 'Gagal memperbarui data santri.');
        }
        header('Location: santri.php');
        exit;
    }
} elseif ($mode === 'delete') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id <= 0) {
        set_flash('error', 'ID santri tidak valid.');
        header('Location: santri.php');
        exit;
    }

    $sql = "DELETE FROM santri WHERE id = $id";
    $ok = mysqli_query($koneksi, $sql);
    if ($ok) {
        set_flash('success', 'Santri berhasil dihapus.');
    } else {
        set_flash('error', 'Gagal menghapus santri.');
    }
    header('Location: santri.php');
    exit;
} else {
    header('Location: santri.php');
    exit;
}