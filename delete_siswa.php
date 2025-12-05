<?php
session_start();
require 'config.php';  

// Periksa apakah ID diterima
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan di URL.");
}

$id = intval($_GET['id']); 

// Ambil username siswa berdasarkan id
$getUser = mysqli_query($koneksi, "SELECT username FROM siswa WHERE id = $id");
$data = mysqli_fetch_assoc($getUser);

if (!$data) {
    die("Data siswa tidak ditemukan.");
}

$username = $data['username'];

// HAPUS dari tabel siswa dan users
$deleteSiswa = mysqli_query($koneksi, "DELETE FROM siswa WHERE id = $id");
$deleteUser = mysqli_query($koneksi, "DELETE FROM users WHERE username = '$username'");

if ($deleteSiswa && $deleteUser) {
    header("Location: kelola_siswa.php?msg=deleted");
    exit;
} else {
    echo "Gagal menghapus data.";
}
?>
