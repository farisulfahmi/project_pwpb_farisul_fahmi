<?php
session_start();

// Periksa apakah user sudah login dan memiliki role 'guru'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Data statistik (Contoh, ganti dengan query database Anda)
$total_siswa = 150; 
$total_ujian = 5; 
$total_soal = 250; 
$total_mapel = 8;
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
        /* --- Gaya untuk Konten Kelola Ujian --- */

.card-ujian {
    background: #fff;
    padding: 0px 0px 20px 0px; /* Padding hanya di bawah */
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    margin-top: 20px;
}

/* --- Gaya Tombol Buat Ujian Baru (di Topbar) --- */
.btn-buat-baru {
    background-color: #007bff; /* Warna biru */
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    text-decoration: none; 
    margin-left: 15px; /* Jarak dari elemen sebelumnya di topbar-right */
}

.btn-buat-baru i {
    margin-right: 5px;
}

/* --- Gaya Tabel Ujian --- */
.table-ujian-container {
    width: 100%;
    overflow-x: auto;
}

.table-ujian {
    width: 100%;
    border-collapse: collapse;
}

/* Header Tabel (Gelap seperti di gambar) */
.table-ujian thead th {
    background-color: #343a40; /* Warna header tabel (hitam/gelap) */
    color: white;
    text-align: left;
    padding: 12px 15px;
    font-weight: 600;
    /* Menghilangkan border di sini karena sudah menyatu dengan background */
}

.table-ujian tbody td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    vertical-align: top;
}

/* --- Gaya untuk Tampilan Kosong (Empty State) --- */
.table-empty-state {
    text-align: center;
    padding: 50px 0;
    color: #777;
}

.table-empty-state i {
    font-size: 3rem;
    color: #ccc; /* Warna abu-abu pucat untuk ikon */
    margin-bottom: 15px;
    display: block;
}

.btn-ujian-pertama {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 15px;
    text-decoration: none;
    display: inline-block;
}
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
                    <li class="active"><a href="#"><i class="fas fa-file-alt"></i> Kelola Ujian</a></li>
                    <li><a href="hasil_ujian_guru.php"><i class="fas fa-clipboard-check"></i> Hasil Ujian</a></li>
                    <li><a href="pengaturan_guru.php"><i class="fas fa-cogs"></i> Pengaturan</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">Kelola Ujian</h1>
                    <span class="breadcrumb">Home / Kelola Ujian</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Guru</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="dashboard-body">
                <div class="topbar-right">
    <a href="buat_ujian_baru_guru.php" class="btn-buat-baru">
        <i class="fas fa-plus"></i> Buat Ujian Baru
    </a>
</div>

<div class="dashboard-body">
    <div class="content-panel"> 
        <div class="card-ujian">
            
            <div class="table-ujian-container">
                <table class="table-ujian">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Ujian</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Peserta</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Jika $data_ujian kosong (sesuai dengan gambar yang belum ada data)
                        if (empty($data_ujian)): 
                        ?>
                            <tr>
                                <td colspan="10">
                                    <div class="table-empty-state">
                                        <i class="fas fa-file-alt"></i>
                                        <p>Belum ada ujian yang dibuat</p>
                                        <a href="buat_ujian_baru_guru.php" class="btn-ujian-pertama">
                                            Buat Ujian Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($data_ujian as $ujian): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($ujian['judul_ujian']); ?></td>
                                <td>
                                    <a href="edit_ujian.php?id=<?php echo $ujian['id']; ?>">Edit</a> | 
                                    <a href="hapus_ujian.php?id=<?php echo $ujian['id']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
            </div>
        </main>
    </div>

</body>
</html>