<?php
// 1. Koneksi Database
// Pastikan path koneksi ini benar, atau gunakan variabel $db dari file sebelumnya
$db = mysqli_connect("localhost", "root", "", "db_ujian"); 

// Periksa koneksi
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Start session jika belum dimulai (untuk mungkin mengambil session admin atau keperluan lainnya)
session_start();

// Cek apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Ambil dan Sanitasi Data Input
    // mysqli_real_escape_string untuk mencegah SQL Injection
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password']; // Tidak akan dimasukkan ke DB

    // Tentukan Role (Untuk tabel users, role Guru biasanya 'guru')
    $role_guru = 'siswa'; 

    // 3. Validasi Sederhana
    if (empty($username) || empty($password) || empty($confirm_password)) {
        // Jika ada input yang kosong
        $_SESSION['pesan_error'] = "Semua field harus diisi.";
        header("Location: kelola_siswa.php");
        exit;
    }

    if ($password !== $confirm_password) {
        // Validasi kesamaan password
        $_SESSION['pesan_error'] = "Password dan Konfirmasi Password tidak cocok.";
        header("Location: kelola_siswa.php");
        exit;
    }
    
    // Pengecekan apakah username sudah terdaftar di tabel users atau guru
    $check_query = "SELECT username FROM users WHERE username = '$username' 
                    UNION SELECT username FROM siswa WHERE username = '$username'";
    $check_result = mysqli_query($db, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['pesan_error'] = "Username **$username** sudah terdaftar. Gunakan username lain.";
        header("Location: kelola_siswa.php");
        exit;
    }

    // 4. Enkripsi Password
    // Sangat penting untuk mengenkripsi password sebelum disimpan ke database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 5. Mulai Transaksi Database
    // Menggunakan transaksi untuk memastikan kedua query (guru & users) berhasil, 
    // jika salah satu gagal, maka kedua-duanya dibatalkan (rollback).
    mysqli_autocommit($db, FALSE); // Matikan autocommit
    $berhasil = true;

    // --- Query 1: INSERT ke Tabel 'guru' ---
    $query_guru = "INSERT INTO siswa (username, password) VALUES ('$username', '$hashed_password')";
    if (!mysqli_query($db, $query_guru)) {
        $berhasil = false;
        // Opsional: Log error
        // echo "Error Guru: " . mysqli_error($db); 
    }

    // --- Query 2: INSERT ke Tabel 'users' ---
    // Pastikan struktur tabel users Anda memiliki kolom username, password, dan role
    $query_users = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role_guru')";
    if (!mysqli_query($db, $query_users)) {
        $berhasil = false;
        // Opsional: Log error
        // echo "Error Users: " . mysqli_error($db);
    }

    // 6. Selesaikan Transaksi
    if ($berhasil) {
        mysqli_commit($db); // Commit (simpan permanen) jika kedua query berhasil
        $_SESSION['pesan_sukses'] = "Data Siswa **$username** berhasil ditambahkan ke database.";
    } else {
        mysqli_rollback($db); // Rollback (batalkan) jika salah satu query gagal
        $_SESSION['pesan_error'] = "Gagal menambahkan data Siswa. Terjadi kesalahan sistem.";
    }

    // Kembalikan autocommit ke default (opsional)
    mysqli_autocommit($db, TRUE);

    // 7. Tutup Koneksi dan Redirect
    mysqli_close($db);
    header("Location: kelola_siswa.php");
    exit;

} else {
    // Jika diakses tanpa POST (misalnya langsung diakses via URL)
    header("Location: kelola_siswa.php");
    exit;
}
?>