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
        /* Styling Konten Utama */
.dashboard-body {
    padding: 20px;
}

/* Bagian Statistik (Stat Cards) */
.stats-row {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    flex: 1;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    padding: 20px;
    display: flex;
    align-items: center;
    color: #fff; /* Warna teks untuk card-info */
}

/* Warna Latar Belakang untuk Setiap Card (sesuai gambar) */
.total-siswa-card { background-color: #4a5a70; } /* Biru Tua/Abu-abu */
.total-guru-card { background-color: #7b8ea0; } /* Abu-abu Sedang */
.total-soal-card { background-color: #4CAF50; } /* Hijau */
.total-mapel-card { background-color: #9E9E9E; } /* Abu-abu Terang */

.card-icon {
    font-size: 40px;
    opacity: 0.5; /* Agak transparan seperti di gambar */
    margin-right: 15px;
}

.card-info {
    text-align: right;
    margin-left: auto;
}

.stat-number {
    display: block;
    font-size: 32px;
    font-weight: 700;
}

.stat-label {
    display: block;
    font-size: 14px;
    opacity: 0.9;
}

/* Bagian Konten Bawah (Aktivitas dan Aksi Cepat) */
.content-row {
    display: flex;
    gap: 20px;
}

.main-panel {
    flex: 3; /* Panel aktivitas lebih lebar */
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    padding: 20px;
}

.action-panel {
    flex: 1; /* Panel aksi cepat lebih sempit */
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.panel-title {
    font-size: 18px;
    font-weight: 600;
    color: #444;
    margin-bottom: 15px;
}

.panel-title.hidden {
    display: none; /* Judul panel aksi di gambar tidak terlihat */
}

/* Styling Daftar Aktivitas */
.activity-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.activity-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border: 1px solid #eee;
    border-radius: 6px;
    background-color: #fafafa;
    color: #555;
    font-size: 15px;
}

.activity-item i {
    margin-right: 15px;
    font-size: 18px;
}

.activity-item.new-exam i {
    color: #007bff; /* Warna biru untuk Ujian Baru */
}

.activity-item.completed-exam i {
    color: #28a745; /* Warna hijau untuk Ujian Selesai */
}

.activity-time {
    font-size: 12px;
    color: #999;
    margin-left: auto;
    margin-right: 15px;
}

.activity-badge {
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    color: #fff;
}

.new-badge {
    background-color: #007bff; /* Biru */
}

/* Styling Tombol Aksi Cepat */
.action-btn {
    width: 500px;
    padding: 20px;
    text-align: center;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
    font-weight: 600;
    transition: opacity 0.3s;
}

.action-btn i {
    margin-right: 8px;
}

.action-btn:hover {
    opacity: 0.9;
}

/* Warna Tombol Aksi Cepat */
.btn-purple { background-color: #9c27b0; }
.btn-green { background-color: #4CAF50; }
.btn-blue { background-color: #2196F3; }
.btn-orange { background-color: #FF9800; }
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
                    <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard Guru</a></li>
                    <li><a href="kelola_ujian_guru.php"><i class="fas fa-list-alt"></i> Kelola Mapel</a></li>
                    <li><a href="kelola_soal_guru.php"><i class="fas fa-book"></i> Kelola Soal</a></li>
                    <li><a href="kelola_ujian_guruu.php"><i class="fas fa-file-alt"></i> Kelola Ujian</a></li>
                    <li><a href="hasil_ujian_guru.php"><i class="fas fa-clipboard-check"></i> Hasil Ujian</a></li>
                    <li><a href="pengaturan_guru.php"><i class="fas fa-cogs"></i> Pengaturan</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">Dashboar Guru</h1>
                    <span class="breadcrumb">Home / Dashboard Guru</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Guru</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="dashboard-body">
                <div class="stats-row">
    <div class="stat-card total-siswa-card">
        <i class="fas fa-user-graduate card-icon"></i>
        <div class="card-info">
            <span class="stat-number"><?php echo $total_siswa; ?></span>
            <span class="stat-label">Total Siswa</span>
        </div>
    </div>
    <div class="stat-card total-guru-card">
        <i class="fas fa-list-alt card-icon"></i>
        <div class="card-info">
            <span class="stat-number"><?php echo $total_mapel; ?></span> 
            <span class="stat-label">Total Mapel</span>
        </div>
    </div>
    <div class="stat-card total-soal-card">
        <i class="fas fa-book card-icon"></i>
        <div class="card-info">
            <span class="stat-number"><?php echo $total_soal; ?></span> <span class="stat-label">Total Soal</span>
        </div>
    </div>
    <div class="stat-card total-mapel-card">
        <i class="fas fa-clipboard-check card-icon"></i>
        <div class="card-info">
            <span class="stat-number">0</span>
            <span class="stat-label">Hasil Ujian</span>
        </div>
    </div>
</div>

<div class="content-row">
    <div class="main-panel">
        <h2 class="panel-title">Aktivitas Terbaru</h2>
        <div class="activity-list">
            <div class="activity-item new-exam">
                <i class="fas fa-file-alt"></i>
                <span>Ujian Matematika Kelas X</span>
                <span class="activity-time">Dibuat 2 jam yang lalu</span>
                <span class="activity-badge new-badge">Baru</span>
            </div>
            <div class="activity-item completed-exam">
                <i class="fas fa-check-circle"></i>
                <span>25 Siswa menyelesaikan ujian</span>
                <span class="activity-time">1 hari yang lalu</span>
            </div>
            </div>
    </div>

    <div class="action-panel">
        <h2 class="panel-title hidden">Aksi Cepat</h2>
        <a href="kelola_soal_guru.php?action=tambah" class="action-btn btn-purple">
            <i class="fas fa-plus"></i> Tambah Soal
        </a>
        <a href="kelola_ujian_guru.php?action=buat" class="action-btn btn-green">
              <i class="fas fa-edit"></i> Buat Ujian
        </a>
        <a href="hasil_ujian_guru.php" class="action-btn btn-blue">
            <i class="fas fa-eye"></i> Lihat Hasil
        </a>
        <a href="pengaturan_guru.php" class="action-btn btn-orange">
            <i class="fas fa-cogs"></i> Pengaturan
        </a>
    </div>
</div>
            </div>
        </main>
    </div>

</body>
</html>