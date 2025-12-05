<?php
session_start();

// Detail Koneksi Database (HARUS SAMA DENGAN kelola_soal.php)
$servername = "localhost";
$username_db = "root"; 
$password_db = ""; 
$dbname = "db_ujian";

// 1. Periksa apakah user sudah login dan memiliki role 'admin'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

// 2. Periksa apakah ID soal diterima dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: kelola_soal.php?status=error&message=ID Soal tidak ditemukan.");
    exit;
}

$id_soal = $_GET['id'];

// 3. KONEKSI KE DATABASE
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    // Jika koneksi gagal, kembalikan ke halaman utama dengan pesan error
    header("Location: kelola_soal.php?status=error&message=Koneksi database gagal.");
    die("Koneksi gagal: " . $conn->connect_error);
}

// 4. PREPARED STATEMENT untuk menghindari SQL Injection
$sql_delete = "DELETE FROM soal WHERE id_soal = ?";

// Inisialisasi prepared statement
$stmt = $conn->prepare($sql_delete);

// Bind parameter (i = integer)
$stmt->bind_param("i", $id_soal);

// 5. Eksekusi Statement
if ($stmt->execute()) {
    // Jika penghapusan berhasil
    if ($stmt->affected_rows > 0) {
        header("Location: kelola_soal.php?status=success_delete");
    } else {
        // Soal tidak ditemukan di DB
        header("Location: kelola_soal.php?status=error&message=Soal dengan ID $id_soal tidak ditemukan.");
    }
} else {
    // Jika eksekusi gagal
    header("Location: kelola_soal.php?status=error&message=Gagal menghapus soal: " . $stmt->error);
}

// 6. Tutup koneksi
$stmt->close();
$conn->close();

exit;
?>