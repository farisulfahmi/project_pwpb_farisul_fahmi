<?php
session_start();

// --- KONFIGURASI DATABASE ---
$host = "localhost"; 
$user = "root"; 	
$password = ""; 	
$dbname = "db_ujian"; 

// Membuat koneksi ke database
$conn = new mysqli($host, $user, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Periksa apakah user sudah login dan memiliki role 'admin'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

// --- PROSES HAPUS MAPEL ---

// 1. Pastikan ID mapel ada di URL (menggunakan metode GET)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id_mapel = $_GET['id'];

    // Query untuk menghapus data
    $sql_delete = "DELETE FROM mapel WHERE id_mapel = ?";
    
    // Menggunakan Prepared Statement untuk keamanan
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("i", $id_mapel); // "i" menandakan integer
    
    if ($stmt->execute()) {
        // Hapus berhasil, redirect kembali ke halaman kelola mapel
        header("Location: kelola_ujian.php?status=success_delete");
        exit;
    } else {
        // Handle error penghapusan
        $error_message = "Gagal menghapus data: " . $stmt->error;
        header("Location: kelola_ujian.php?status=error_delete&msg=" . urlencode($error_message));
        exit;
    }

    $stmt->close();
} else {
    // Jika ID tidak valid atau tidak ada
    header("Location: kelola_ujian.php?status=error_delete&msg=ID mata pelajaran tidak valid.");
    exit;
}

$conn->close();
?>