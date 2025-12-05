<?php
session_start();

// Periksa apakah user sudah login dan memiliki role 'admin'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

// --- BAGIAN KONFIGURASI DAN KONEKSI DATABASE BARU ---
$host = 'localhost'; // Ganti dengan host Anda
$db   = 'db_ujian'; // Ganti dengan nama database Anda
$user = 'root'; // Ganti dengan username database Anda
$pass = ''; // Ganti dengan password database Anda
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
// --- AKHIR BAGIAN KONEKSI DATABASE BARU ---

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// --- BAGIAN PENGAMBILAN DATA STATISTIK BARU ---
// Query untuk Total Siswa
$stmt_siswa = $pdo->query('SELECT COUNT(*) AS total FROM siswa');
$total_siswa = $stmt_siswa->fetchColumn();

// Query untuk Total Guru
$stmt_guru = $pdo->query('SELECT COUNT(*) AS total FROM guru'); // Asumsi ada kolom 'role' di tabel guru
$total_guru = $stmt_guru->fetchColumn();

// Query untuk Total Mapel
$stmt_mapel = $pdo->query('SELECT COUNT(*) AS total FROM mapel'); // Asumsi ada kolom 'role' di tabel guru
$total_mapel = $stmt_mapel->fetchColumn();

// Data statistik yang lain (TETAP SEMENTARA, akan diupdate nanti)
$total_ujian = 0; 
// --- AKHIR BAGIAN PENGAMBILAN DATA STATISTIK BARU ---

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Ujian Online</title>
    <link rel="stylesheet" href="halaman_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2 class="main-logo-text"><?php echo htmlspecialchars($username); ?></h2>
                <span class="user-role-header">Admin</span>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard Admin</a></li>
                    <li><a href="kelola_guru.php"><i class="fas fa-user-tie"></i> Kelola Guru</a></li>
                    <li><a href="kelola_siswa.php"><i class="fas fa-user-graduate"></i> Kelola Siswa</a></li>
                    <li><a href="kelola_ujian.php"><i class="fas fa-list-alt"></i> Kelola Mapel</a></li>
                    <li><a href="kelola_soal.php"><i class="fas fa-book"></i> Kelola Soal</a></li>
                    <li><a href="hasil_ujian.php"><i class="fas fa-clipboard-check"></i> Hasil Ujian</a></li>
                    <li><a href="pengaturan.php"><i class="fas fa-cogs"></i> Pengaturan</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">Dashboard Admin</h1>
                    <span class="breadcrumb">Home / Dashboard Admin</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Administrator</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="dashboard-body">
                <div class="stats-row">
    <div class="stat-card dark-blue">
        <div class="stat-info">
            <span class="stat-value"><?php echo $total_siswa; ?></span>
            <span class="stat-title">Total Siswa</span>
        </div>
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
    </div>
    <div class="stat-card dark-grey">
        <div class="stat-info">
            <span class="stat-value"><?php echo $total_guru; ?></span>
            <span class="stat-title">Total Guru</span>
        </div>
        <div class="stat-icon">
            <i class="fas fa-user-tie"></i>
        </div>
    </div>
    <div class="stat-card dark-blue"> <div class="stat-info">
            <span class="stat-value"><?php echo $total_ujian; ?></span>
            <span class="stat-title">Hasil Ujian</span>
        </div>
        <div class="stat-icon">
            <i class="fas fa-clipboard-check"></i>
        </div>
    </div>
    <div class="stat-card dark-grey"> <div class="stat-info">
            <span class="stat-value"><?php echo $total_mapel; ?></span>
            <span class="stat-title">Mata Pelajaran</span>
        </div>
        <div class="stat-icon">
            <i class="fas fa-list-alt"></i>
        </div>
    </div>
</div>

<div class="content-row">
    <div class="activity-box">
        <div class="activity-item primary">
            <i class="fas fa-plus-square"></i>
            <div class="activity-text">
                <h4>Ujian Matematika Kelas X</h4>
                <p>Dibuat 2 jam yang lalu</p>
            </div>
            <span class="badge blue">Baru</span>
        </div>
        
        <div class="activity-item success">
            <i class="fas fa-check-circle"></i>
            <div class="activity-text">
                <h4>25 Siswa menyelesaikan ujian</h4>
                <p>1 hari yang lalu</p>
            </div>
        </div>
    </div>

    <div class="quick-actions">
        <a href="kelola_soal.php" class="action-button purple">
            <i class="fas fa-plus"></i> Tambah Soal
        </a>
        <a href="kelola_ujian.php" class="action-button green">
            <i class="fas fa-edit"></i> Buat Ujian
        </a>
        <a href="hasil_ujian.php" class="action-button blue">
            <i class="fas fa-poll"></i> Lihat Hasil
        </a>
        <a href="pengaturan.php" class="action-button orange">
            <i class="fas fa-cogs"></i> Pengaturan
        </a>
    </div>
</div>

                <div class="stats-row">
                    </div>
                
                <div class="content-row">
                    </div>
            </div>
        </main>
    </div>

</body>
</html>