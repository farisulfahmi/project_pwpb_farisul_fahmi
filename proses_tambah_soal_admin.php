<?php
session_start();

// Ganti detail koneksi sesuai konfigurasi Anda
$servername = "localhost";
$username_db = "root"; 
$password_db = ""; 
$dbname = "db_ujian";

// 1. Periksa apakah user sudah login dan memiliki role 'admin'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

// 2. Periksa apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Ambil dan sanitasi data dari form
    $mapel_id       = $_POST['mapel_id'] ?? null;
    $kelas          = $_POST['kelas'] ?? null;
    $pertanyaan     = $_POST['pertanyaan'] ?? null;
    $opsi_a         = $_POST['opsi_a'] ?? null;
    $opsi_b         = $_POST['opsi_b'] ?? null;
    $opsi_c         = $_POST['opsi_c'] ?? null;
    $opsi_d         = $_POST['opsi_d'] ?? null;
    $jawaban_benar  = $_POST['jawaban_benar'] ?? null;
    $skor           = $_POST['skor'] ?? 10; // Default 10 jika kosong

    // Validasi data penting
    if (empty($mapel_id) || empty($kelas) || empty($pertanyaan) || empty($jawaban_benar)) {
        header("Location: kelola_soal.php?status=error&message=Semua kolom wajib diisi.");
        exit;
    }
    
    // Pastikan skor adalah integer
    $skor = intval($skor);

    // 4. KONEKSI KE DATABASE
    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    if ($conn->connect_error) {
        header("Location: kelola_soal.php?status=error&message=Koneksi database gagal.");
        exit;
    }

    // 5. Tentukan SQL Query dengan Prepared Statement
    $sql = "INSERT INTO soal (id_mapel, kelas, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar, skor) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Siapkan statement
    $stmt = $conn->prepare($sql);
    
    // Cek apakah prepared statement berhasil
    if ($stmt === false) {
        header("Location: kelola_soal.php?status=error&message=Gagal menyiapkan statement: " . $conn->error);
        $conn->close();
        exit;
    }

    // Bind parameter (s = string, i = integer)
    $stmt->bind_param(
        "isssssssi", 
        $mapel_id, 
        $kelas, 
        $pertanyaan, 
        $opsi_a, 
        $opsi_b, 
        $opsi_c, 
        $opsi_d, 
        $jawaban_benar, 
        $skor
    );

    // 6. Jalankan Statement
    if ($stmt->execute()) {
        // Jika berhasil, redirect kembali dengan notifikasi sukses
        header("Location: kelola_soal.php?status=success_add");
    } else {
        // Jika gagal, redirect dengan notifikasi error
        header("Location: kelola_soal.php?status=error&message=Gagal menyimpan soal: " . $stmt->error);
    }

    // 7. Tutup statement dan koneksi
    $stmt->close();
    $conn->close();

} else {
    // Jika diakses tanpa POST request
    header("Location: kelola_soal.php");
    exit;
}
?>