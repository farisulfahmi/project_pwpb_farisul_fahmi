<?php
session_start();
require 'config.php';  // HARUS menghasilkan $db (koneksi mysqli)

// Periksa apakah ID diterima
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan di URL.");
}

$id = intval($_GET['id']); // keamanan, pastikan integer

// Ambil username guru berdasarkan id
$getUser = mysqli_query($koneksi, "SELECT username FROM guru WHERE id = $id");
$data = mysqli_fetch_assoc($getUser);

if (!$data) {
    die("Data guru tidak ditemukan.");
}

$username = $data['username'];

// HAPUS dari tabel guru dan users
$deleteGuru = mysqli_query($koneksi, "DELETE FROM guru WHERE id = $id");
$deleteUser = mysqli_query($koneksi, "DELETE FROM users WHERE username = '$username'");

if ($deleteGuru && $deleteUser) {
    header("Location: kelola_guru.php?msg=deleted");
    exit;
} else {
    echo "Gagal menghapus data.";
}
?>
