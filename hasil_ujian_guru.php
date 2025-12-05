<?php
session_start();

// Ganti detail koneksi sesuai konfigurasi Anda
$servername = "localhost";
$username_db = "root"; // Ganti dengan username DB Anda
$password_db = ""; // Ganti dengan password DB Anda
$dbname = "db_ujian";

// 1. Periksa apakah user sudah login dan memiliki role 'guru'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// 2. KONEKSI KE DATABASE
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    // Tampilkan error dan hentikan eksekusi jika gagal koneksi
    die("Koneksi gagal: " . $conn->connect_error);
}

// 3. QUERY UNTUK MENGAMBIL TOTAL MAPEL
$total_mapel = 0; // Inisialisasi
$sql_mapel = "SELECT COUNT(*) AS total_mapel FROM mapel";
$result_mapel = $conn->query($sql_mapel);

if ($result_mapel->num_rows > 0) {
    // Ambil hasil query
    $row_mapel = $result_mapel->fetch_assoc();
    $total_mapel = $row_mapel['total_mapel'];
}

// 4. QUERY UNTUK MENGAMBIL TOTAL SOAL (BARU DITAMBAH)
$total_soal = 0; // Inisialisasi
// Pastikan nama tabel soal Anda adalah 'soal'
$sql_soal = "SELECT COUNT(*) AS total_soal FROM soal"; 
$result_soal = $conn->query($sql_soal);

if ($result_soal->num_rows > 0) {
    $row_soal = $result_soal->fetch_assoc();
    $total_soal = $row_soal['total_soal']; // Variabel $total_soal siap digunakan
}

// 5. QUERY BARU UNTUK MENGAMBIL TOTAL SISWA
$total_siswa = 0; // Inisialisasi variabel baru
// Pastikan nama tabel siswa Anda adalah 'siswa'
$sql_siswa = "SELECT COUNT(*) AS total_siswa FROM siswa"; 
$result_siswa = $conn->query($sql_siswa);

if ($result_siswa->num_rows > 0) {
    $row_siswa = $result_siswa->fetch_assoc();
    $total_siswa = $row_siswa['total_siswa']; // Menyimpan hasil hitungan total siswa
}

// TUTUP KONEKSI (penting!)
$conn->close();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru | Ujian Online</title>
    <link rel="stylesheet" href="halaman_guru.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
      /* --- Styling Khusus Halaman Hasil Ujian --- */

/* Container Utama Kartu Rekap */
.card {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    padding: 0; /* Hapus padding default */
}

.rekap-ujian-container {
    /* Mengisi ruang di dalam dashboard-body */
    width: 100%;
    margin-top: 0;
}

/* Header Kartu (Judul dan Tombol Aksi) */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    background-color: #f8f9fa; /* Latar belakang header lebih terang */
}

.card-title-rekap {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 0;
}

.action-buttons button {
    margin-left: 10px;
    padding: 8px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    transition: background-color 0.3s;
}

/* Tombol Export Excel (Hijau) */
.btn-success-rekap {
    background-color: #28a745;
    color: white;
}
.btn-success-rekap:hover {
    background-color: #218838;
}

/* Tombol Print Rekap (Biru) */
.btn-primary-rekap {
    background-color: #007bff;
    color: white;
}
.btn-primary-rekap:hover {
    background-color: #0056b3;
}

/* --- Bagian Filter --- */
.filter-section {
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.filter-title {
    font-size: 16px;
    font-weight: 600;
    color: #007bff; /* Warna biru untuk judul filter */
    margin-bottom: 15px;
}

.filter-controls {
    display: flex;
    gap: 30px; /* Jarak antara dropdown Kelas dan Mapel */
    margin-bottom: 15px;
}

.filter-group label {
    display: block;
    font-size: 14px;
    color: #555;
    margin-bottom: 5px;
    font-weight: 500;
}

.filter-group select {
    padding: 8px 10px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 14px;
    width: 200px; /* Lebar dropdown */
}

.filter-actions {
    display: flex;
    gap: 10px;
}

.filter-actions .btn {
    padding: 8px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    transition: background-color 0.3s;
    color: white;
}

/* Tombol Terapkan Filter (Biru Muda/Primary) */
.btn-terapkan {
    background-color: #17a2b8; /* Mirip warna di gambar */
}
.btn-terapkan:hover {
    background-color: #138496;
}

/* Tombol Reset Filter (Abu-abu/Secondary) */
.btn-reset {
    background-color: #6c757d;
}
.btn-reset:hover {
    background-color: #5a6268;
}

/* --- Bagian Hasil Rekap (Kosong) --- */
.hasil-rekap-section {
    padding: 20px;
}

.rekap-title-result {
    font-size: 16px;
    font-weight: 600;
    color: white;
    background-color: #28a745; /* Latar belakang hijau seperti di gambar */
    padding: 10px 15px;
    border-radius: 4px;
    margin-top: 0;
    margin-bottom: 20px;
}

.no-data-message {
    text-align: center;
    padding: 50px 20px;
    color: #6c757d;
}

.no-data-icon {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.6;
}

.no-data-message p {
    margin: 5px 0;
    font-size: 14px;
}

.no-data-message strong {
    font-size: 16px;
    color: #495057;
}

/* Tambahkan juga gaya ini ke file CSS Anda untuk tampilan keseluruhan */
/* .main-content {
    background-color: #f4f6f9; Ganti warna latar belakang konten utama
} */
    </style>
</head>
<body>

    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2 class="main-logo-text"><?php echo htmlspecialchars($username); ?></h2>
                <span class="user-role-header">Guru</span>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="halaman_guru.php"><i class="fas fa-tachometer-alt"></i> Dashboard Guru</a></li>
                    <li><a href="kelola_ujian_guru.php"><i class="fas fa-list-alt"></i> Kelola Mapel</a></li>
                    <li><a href="kelola_soal_guru.php"><i class="fas fa-book"></i> Kelola Soal</a></li>
                    <li><a href="kelola_ujian_guruu.php"><i class="fas fa-file-alt"></i> Kelola Ujian</a></li>
                    <li class="active"><a href="#"><i class="fas fa-clipboard-check"></i> Hasil Ujian</a></li>
                    <li><a href="pengaturan_guru.php"><i class="fas fa-cogs"></i> Pengaturan</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">Hasil Ujian</h1>
                    <span class="breadcrumb">Home / Hasil Ujian</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Guru</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="card rekap-ujian-container">
    <div class="card-header">
        <h3 class="card-title-rekap">
            <i class="fas fa-list-alt"></i> Rekap Hasil Ujian
        </h3>
        <div class="action-buttons">
            <button class="btn btn-success-rekap"><i class="fas fa-file-excel"></i> Export Excel</button>
            <button class="btn btn-primary-rekap"><i class="fas fa-print"></i> Print Rekap</button>
        </div>
    </div>
    
    <div class="filter-section">
        <h4 class="filter-title"><i class="fas fa-filter"></i> Filter Rekap Ujian</h4>
        <div class="filter-controls">
            <div class="filter-group">
                <label for="kelas">Kelas</label>
                <select id="kelas" name="kelas">
                    <option>Semua Kelas</option>
                    </select>
            </div>
            <div class="filter-group">
                <label for="mapel">Mata Pelajaran</label>
                <select id="mapel" name="mapel">
                    <option>Semua Mapel</option>
                    </select>
            </div>
        </div>
        <div class="filter-actions">
            <button class="btn btn-terapkan"><i class="fas fa-search"></i> Terapkan Filter</button>
            <button class="btn btn-reset"><i class="fas fa-undo"></i> Reset Filter</button>
        </div>
    </div>

    <div class="hasil-rekap-section">
        <h4 class="rekap-title-result"><i class="fas fa-chart-bar"></i> Rekap Hasil Ujian Per Kelas & Mata Pelajaran</h4>
        <div class="no-data-message">
            <i class="fas fa-clipboard-list no-data-icon"></i>
            <p><strong>Tidak ada data rekap hasil ujian</strong></p>
            <p>Data rekap akan muncul setelah ada siswa yang menyelesaikan ujian.</p>
        </div>
    </div>
</div>
        </main>
    </div>

</body>
</html>