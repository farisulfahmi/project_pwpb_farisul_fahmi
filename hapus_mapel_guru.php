<?php

session_start();
// --- START: Konfigurasi Koneksi Database ---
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
// --- END: Konfigurasi Koneksi Database ---

// Cek Otentikasi
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru'){
    header("Location: login.php");
    exit;
}

if(isset($_GET['id']) && !empty($_GET['id'])){
    $id_value = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Logika Penghapusan
    // Kita coba hapus dengan kolom 'id'. Jika gagal, MySQL akan memberi error.
    // Jika kolom di DB adalah 'id_mapel', query ini harus diganti.
    
    // Coba Query Pertama (Menggunakan 'id', sesuai kode sebelumnya)
    $query = "DELETE FROM mapel WHERE id_mapel = '$id_value'";
    $delete = mysqli_query($koneksi, $query);

    // Cek apakah ada error 'Unknown column' (indikasi nama kolom salah)
    if (!$delete) {
        $error_msg = mysqli_error($koneksi);
        
        // Asumsi: Jika error adalah 'Unknown column id', coba dengan 'id_mapel'
        if (strpos($error_msg, "Unknown column 'id'") !== false) {
             $query = "DELETE FROM mapel WHERE id_mapel = '$id_value'";
             $delete = mysqli_query($koneksi, $query);
             
             // Cek lagi setelah mencoba 'id_mapel'
             if (!$delete) {
                 $error_msg = mysqli_error($koneksi);
             }
        }
    }
    
    if($delete){
        // Redirect ke halaman Kelola Mapel dengan status sukses
        header("Location: kelola_ujian_guru.php?status=hapus_sukses");
        exit;
    }else{
        // Redirect ke halaman Kelola Mapel dengan status gagal dan pesan error database
        header("Location: kelola_ujian_guru.php?status=hapus_gagal&error=" . urlencode("Gagal menghapus: " . $error_msg));
        exit;
    }
} else {
    // Jika ID tidak disediakan
    header("Location: kelola_ujian_guru.php?status=gagal&error=" . urlencode("ID mapel tidak ditemukan."));
    exit;
}

?>