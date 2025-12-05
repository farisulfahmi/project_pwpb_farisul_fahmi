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
$ujian_tersedia = 0; 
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
                    <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="daftar_ujian_siswa.php"><i class="fas fa-list-alt"></i> Daftar Ujian</a></li>
                    <li><a href="riwayat_ujian_siswa.php"><i class="fas fa-history"></i> Riwayat Ujian</a></li>
                    <li><a href="profile_siswa.php"><i class="fas fa-user"></i> Profile</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">Dashboard Siswa</h1>
                    <span class="breadcrumb">Home / Dashboard Siswa</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span>
                    <span class="user-role-header siswa-role-badge">Siswa</span> 
                </div>
            </header>

            <div class="dashboard-body siswa-body">
                
                <div class="stats-row siswa-stats-row">
                    <div class="stat-card stat-tersedia">
                        <div class="stat-content">
                            <span class="stat-label">Ujian Tersedia</span>
                            <span class="stat-value"><?php echo $ujian_tersedia; ?></span>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-clipboard-list stat-icon"></i>
                        </div>
                    </div>

                    <div class="stat-card stat-selesai">
                        <div class="stat-content">
                            <span class="stat-label">Ujian Selesai</span>
                            <span class="stat-value"><?php echo $ujian_selesai; ?></span>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-check-circle stat-icon"></i>
                        </div>
                    </div>

                    <div class="stat-card stat-nilai">
                        <div class="stat-content">
                            <span class="stat-label">Nilai Tertinggi</span>
                            <span class="stat-value"><?php echo $nilai_tertinggi; ?></span>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-trophy stat-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="content-row siswa-content-row">
                    
                    <div class="left-column activity-column">
                        <div class="card activity-card">
                            <div class="card-body">
                                
                                <?php foreach ($aktivitas_ujian as $aktivitas): ?>
                                <div class="ujian-item <?php echo $aktivitas['status']; ?>">
                                    <div class="item-icon">
                                        <?php if ($aktivitas['status'] === 'akan_datang'): ?>
                                            <i class="fas fa-play-circle"></i>
                                        <?php else: ?>
                                            <i class="fas fa-check-circle"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="item-details">
                                        <div class="item-title"><?php echo htmlspecialchars($aktivitas['judul']); ?></div>
                                        <div class="item-subtitle">
                                            <?php echo htmlspecialchars($aktivitas['keterangan']); ?>
                                            <?php if ($aktivitas['nilai'] !== null): ?>
                                                <span class="nilai-badge">Nilai: <?php echo $aktivitas['nilai']; ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="item-action">
                                        <?php if ($aktivitas['status'] === 'akan_datang'): ?>
                                            <span class="btn btn-info-datang">Akan Datang</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                
                            </div>
                        </div>
                    </div>

                    <div class="right-column action-column">
                        <a href="daftar_ujian.php" class="quick-action-btn btn-purple">
                            <i class="fas fa-graduation-cap"></i>
                            Ikuti Ujian
                        </a>
                        <a href="riwayat_ujian_siswa.php" class="quick-action-btn btn-green-dark">
                            <i class="fas fa-history"></i>
                            Riwayat Ujian
                        </a>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>