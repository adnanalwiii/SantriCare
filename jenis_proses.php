<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: jenis.php');
    exit;
}

$mode = isset($_POST['mode']) ? $_POST['mode'] : '';

if ($mode === 'create' || $mode === 'edit') {
    $nama_pelanggaran = isset($_POST['nama_pelanggaran']) ? trim($_POST['nama_pelanggaran']) : '';
    $poin = isset($_POST['poin']) ? (int) $_POST['poin'] : 0;

    if ($nama_pelanggaran === '' || $poin <= 0) {
        header('Location: jenis.php?status=gagal');
        exit;
    }

    $nama_safe = mysqli_real_escape_string($koneksi, $nama_pelanggaran);
    $poin_safe = (int) $poin;

    if ($mode === 'create') {
        $sql = "
            INSERT INTO jenis_pelanggaran (nama_pelanggaran, poin)
            VALUES ('$nama_safe', $poin_safe)
        ";
        $ok = mysqli_query($koneksi, $sql);
        if ($ok) {
            header('Location: jenis.php?status=tambah_sukses');
        } else {
            header('Location: jenis.php?status=gagal');
        }
        exit;
    } elseif ($mode === 'edit') {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            header('Location: jenis.php?status=gagal');
            exit;
        }

        $sql = "
            UPDATE jenis_pelanggaran
            SET nama_pelanggaran = '$nama_safe',
                poin = $poin_safe
            WHERE id = $id
        ";
        $ok = mysqli_query($koneksi, $sql);
        if ($ok) {
            header('Location: jenis.php?status=edit_sukses');
        } else {
            header('Location: jenis.php?status=gagal');
        }
        exit;
    }
} elseif ($mode === 'delete') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id <= 0) {
        header('Location: jenis.php?status=gagal');
        exit;
    }

    // Hapus jenis_pelanggaran
    $sql = "DELETE FROM jenis_pelanggaran WHERE id = $id";
    $ok = mysqli_query($koneksi, $sql);
    if ($ok) {
        header('Location: jenis.php?status=hapus_sukses');
    } else {
        header('Location: jenis.php?status=gagal');
    }
    exit;
} else {
    header('Location: jenis.php');
    exit;
}