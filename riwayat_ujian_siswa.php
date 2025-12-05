<?php
session_start();

// Periksa apakah user sudah login dan memiliki role 'siswa' (Simulasi)
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa'){
    // header("Location: login.php");
    // exit;
    // --- Simulasi data jika belum login (untuk demonstrasi) ---
    $_SESSION['username'] = 'Andi Wijaya';
    $_SESSION['role'] = 'siswa';
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Data dashboard siswa (Contoh)
$ujian_tersedia = 1; 
$ujian_selesai = 0; 
$nilai_tertinggi = '0.0'; 

// Data Aktivitas Ujian (Contoh)
$aktivitas_ujian = [
    [
        'status' => 'akan_datang',
        'judul' => 'Ujian Matematika',
        'keterangan' => 'Mulai 30 menit lagi',
        'nilai' => null
    ],
    [
        'status' => 'selesai',
        'judul' => 'Ujian Bahasa Indonesia',
        'keterangan' => 'selesai',
        'nilai' => 85
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | Ujian Online</title>
    <link rel="stylesheet" href="halaman_admin.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <div class="dashboard-wrapper">
        <aside class="sidebar siswa-sidebar">
            <div class="sidebar-header">
                <h2 class="main-logo-text">Ujian Online</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="halaman_siswa.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="daftar_ujian_siswa.php"><i class="fas fa-list-alt"></i> Daftar Ujian</a></li>
                    <li class="active"><a href="#"><i class="fas fa-history"></i> Riwayat Ujian</a></li>
                        <li><a href="profile_siswa.php"><i class="fas fa-user"></i> Profile</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">Riwayat Ujian</h1>
                    <span class="breadcrumb">Home / Riwayat Ujian</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span>
                    <span class="user-role-header siswa-role-badge">Siswa</span> 
                </div>
            </header>

           
        </main>
    </div>

</body>
</html>