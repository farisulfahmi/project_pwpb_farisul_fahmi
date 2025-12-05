<?php
session_start();

$servername = "localhost";
$username_db = "root"; 
$password_db = ""; 
$dbname = "db_ujian";

if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa'){
    $_SESSION['username'] = 'Andi Wijaya';
    $_SESSION['role'] = 'siswa';
    $_SESSION['siswa_kelas'] = 'XI'; 
    $_SESSION['siswa_id'] = 101; 
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
$siswa_kelas = $_SESSION['siswa_kelas'] ?? 'X'; 

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$daftar_ujian = [];

$sql_ujian = "SELECT 
                m.id_mapel, 
                m.nama_mapel,
                COUNT(s.id_soal) AS total_soal,
                SUM(s.skor) AS total_skor
              FROM mapel m
              JOIN soal s ON m.id_mapel = s.id_mapel
              WHERE s.kelas = ? 
              GROUP BY m.id_mapel, m.nama_mapel
              ORDER BY m.nama_mapel ASC";

$stmt_ujian = $conn->prepare($sql_ujian);
$stmt_ujian->bind_param("s", $siswa_kelas);
$stmt_ujian->execute();
$result_ujian = $stmt_ujian->get_result();

if ($result_ujian->num_rows > 0) {
    while ($row = $result_ujian->fetch_assoc()) {
        
        $simulasi_waktu = 60; 
        $simulasi_status = (rand(0, 1) == 1) ? 'Aktif' : 'Menunggu Jadwal';

        $daftar_ujian[] = [
            'id_mapel' => $row['id_mapel'],
            'nama_mapel' => $row['nama_mapel'],
            'total_soal' => $row['total_soal'],
            'total_skor' => $row['total_skor'] ?? 0,
            'waktu_simulasi' => $simulasi_waktu,
            'status_simulasi' => $simulasi_status
        ];
    }
}

$stmt_ujian->close();
$conn->close();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ujian | Ujian Online</title>
    <link rel="stylesheet" href="halaman_admin.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .siswa-role-badge { background-color: #007bff !important; }
        .siswa-sidebar { background-color: #007bff; }
        .siswa-sidebar .active a { background-color: #0056b3; }
        .card { background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
        .table-responsive { overflow-x: auto; }
        .table-ujian { width: 100%; border-collapse: collapse; }
        .table-ujian th, .table-ujian td { padding: 12px 15px; text-align: left; border: 1px solid #ddd; }
        .table-ujian th { background-color: #f2f2f2; }
        .status-badge { padding: 5px 10px; border-radius: 5px; font-weight: bold; font-size: 12px; }
        .status-aktif { background-color: #d4edda; color: #155724; }
        .status-tunggu { background-color: #fff3cd; color: #856404; }
        .btn-mulai { background-color: #28a745; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; display: inline-block; }
        .btn-disabled { background-color: #6c757d; cursor: not-allowed; }
    </style>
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
                    <li class="active"><a href="daftar_ujian_siswa.php"><i class="fas fa-list-alt"></i> Daftar Ujian</a></li>
                    <li><a href="riwayat_ujian_siswa.php"><i class="fas fa-history"></i> Riwayat Ujian</a></li>
                    <li><a href="profile_siswa.php"><i class="fas fa-user"></i> Profile</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">Daftar Ujian</h1>
                    <span class="breadcrumb">Home / Daftar Ujian</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span>
                    <span class="user-role-header siswa-role-badge"><?php echo htmlspecialchars(ucfirst($role)); ?></span> 
                </div>
            </header>

            <div class="content-area">
                <div class="card">
                    <h2>Ujian Tersedia</h2>
                    
                    <?php if (empty($daftar_ujian)): ?>
                        <div style="text-align: center; padding: 30px; border: 1px dashed #ccc; margin-top: 20px;">
                            <p>Tidak ada ujian yang tersedia untuk kelas Anda saat ini.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table-ujian">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 30%;">Mata Pelajaran</th>
                                        <th style="width: 15%;">Total Soal</th>
                                        <th style="width: 15%;">Waktu Ujian</th>
                                        <th style="width: 15%;">Status</th>
                                        <th style="width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($daftar_ujian as $ujian): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>**<?php echo htmlspecialchars($ujian['nama_mapel']); ?>**</td>
                                        <td><?php echo htmlspecialchars($ujian['total_soal']); ?> Soal (Total Skor: <?php echo htmlspecialchars($ujian['total_skor']); ?>)</td>
                                        <td><?php echo htmlspecialchars($ujian['waktu_simulasi']); ?> Menit</td>
                                        <td>
                                            <?php 
                                            $status_class = ($ujian['status_simulasi'] == 'Aktif') ? 'status-aktif' : 'status-tunggu';
                                            echo "<span class='status-badge {$status_class}'>" . htmlspecialchars($ujian['status_simulasi']) . "</span>";
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($ujian['status_simulasi'] == 'Aktif'): ?>
                                                <a href="mulai_ujian.php?id_mapel=<?php echo $ujian['id_mapel']; ?>" class="btn-mulai"><i class="fas fa-play"></i> Mulai Ujian</a>
                                            <?php else: ?>
                                                <button class="btn-mulai btn-disabled" disabled>Menunggu Waktu</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </main>
    </div>

</body>
</html>