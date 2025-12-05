<?php
// Koneksi Database
$db = mysqli_connect("localhost", "root", "", "db_ujian"); 

if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_edit_data_guru'])) {
    
    // 1. Ambil dan Sanitasi Data Input
    $id = mysqli_real_escape_string($db, $_POST['id']);
    $username_baru = mysqli_real_escape_string($db, $_POST['username']);
    $password_baru = $_POST['password_baru'];
    $confirm_password_baru = $_POST['confirm_password_baru'];
    
    $pesan_error = "";

    // 2. Cek Username Unik (kecuali untuk dirinya sendiri)
    $check_query = "SELECT id FROM siswa WHERE username = '$username_baru' AND id != '$id'";
    $check_result = mysqli_query($db, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        $pesan_error = "Username **$username_baru** sudah digunakan oleh siswa lain.";
    }

    // 3. Validasi Password Baru
    if (!empty($password_baru) || !empty($confirm_password_baru)) {
        if ($password_baru !== $confirm_password_baru) {
            $pesan_error = "Password baru dan Konfirmasi Password tidak cocok.";
        }
    }
    
    if (!empty($pesan_error)) {
        $_SESSION['pesan_error'] = $pesan_error;
        header("Location: kelola_siswa.php");
        exit;
    }
    
    // Tentukan klausa UPDATE password
    $update_password_clause = "";
    $hashed_password = "";
    if (!empty($password_baru)) {
        // Enkripsi password baru sebelum disimpan (Penting!)
        $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
        $update_password_clause = ", password = '$hashed_password'";
    }

    // Ambil username lama untuk digunakan dalam klausa WHERE UPDATE tabel users
    $get_old_user_query = mysqli_query($db, "SELECT username FROM siswa WHERE id = '$id'");
    $old_user_data = mysqli_fetch_assoc($get_old_user_query);
    $old_username = $old_user_data['username'];

    // 4. Mulai Transaksi untuk Integritas Data
    mysqli_autocommit($db, FALSE); 
    $berhasil = true;
    
    // --- Query 1: UPDATE ke Tabel 'guru' ---
    $query_guru = "UPDATE siswa SET username = '$username_baru' $update_password_clause WHERE id = '$id'";
    if (!mysqli_query($db, $query_guru)) {
        $berhasil = false;
    }
    
    // --- Query 2: UPDATE ke Tabel 'users' ---
    // Gunakan username lama di klausa WHERE untuk menemukan entri yang benar di tabel users
    $query_users = "UPDATE users SET username = '$username_baru' $update_password_clause WHERE username = '$old_username'";
    
    if (!mysqli_query($db, $query_users)) {
        $berhasil = false;
    }
    
    // 5. Selesaikan Transaksi
    if ($berhasil) {
        mysqli_commit($db);
        $_SESSION['pesan_sukses'] = "Data Siswa **$username_baru** berhasil diperbarui di tabel Siswa dan Users.";
    } else {
        mysqli_rollback($db);
        $_SESSION['pesan_error'] = "Gagal memperbarui data Siswa. Transaksi dibatalkan (Rollback).";
    }

    mysqli_autocommit($db, TRUE);
    mysqli_close($db);
    header("Location: kelola_siswa.php");
    exit;
    
} else {
    header("Location: kelola_siswa.php");
    exit;
}
?>