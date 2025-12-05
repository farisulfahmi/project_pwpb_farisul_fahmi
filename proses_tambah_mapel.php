<?php
// proses_tambah_mapel.php

$host = "localhost";
$user = "root"; 
$password = ""; 
$database = "db_ujian";

// Buat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
session_start();

// Cek Role sebelum memproses (Hanya Guru yang boleh menambahkan)
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru'){
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil dan bersihkan data input
    $kode_mapel = mysqli_real_escape_string($koneksi, $_POST['kode_mapel']);
    $nama_mapel = mysqli_real_escape_string($koneksi, $_POST['nama_mapel']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_mapel']);
    $tgl_dibuat = date("Y-m-d H:i:s");

    // Validasi sederhana (pastikan kolom wajib terisi)
    if (empty($kode_mapel) || empty($nama_mapel)) {
        header("Location: kelola_ujian_guru.php?status=gagal&error=" . urlencode("Kode Mapel dan Nama Mapel wajib diisi."));
        exit();
    }

    // Query untuk memasukkan data
    $query = "INSERT INTO mapel (kode_mapel, nama_mapel, deskripsi, tgl_dibuat) 
              VALUES ('$kode_mapel', '$nama_mapel', '$deskripsi', '$tgl_dibuat')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: kelola_ujian_guru.php?status=sukses");
        exit();
    } else {
        header("Location: kelola_ujian_guru.php?status=gagal&error=" . urlencode(mysqli_error($koneksi)));
        exit();
    }
} else {
    header("Location: kelola_ujian_guru.php");
    exit();
}
?>