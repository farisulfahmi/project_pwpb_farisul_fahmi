<?php
session_start();

// Ganti detail koneksi sesuai konfigurasi Anda
$servername = "localhost";
$username_db = "root"; // Ganti dengan username DB Anda
$password_db = ""; // Ganti dengan password DB Anda
$dbname = "db_ujian";

// Periksa apakah user sudah login dan memiliki role 'guru'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// ---------------------------------------------------------------------
// --- FUNGSI PROSES HAPUS SOAL (DIPROSES SEBELUM AMBIL DATA) ---
// ---------------------------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    // Re-connect / Gunakan koneksi untuk proses penghapusan
    $conn_process_delete = new mysqli($servername, $username_db, $password_db, $dbname);
    if ($conn_process_delete->connect_error) {
        die("Koneksi gagal: " . $conn_process_delete->connect_error);
    }
    
    $id_soal = $_GET['id'];
    
    // Query DELETE menggunakan prepared statement
    $sql_delete = "DELETE FROM soal WHERE id_soal = ?";
    $stmt_delete = $conn_process_delete->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id_soal);
    
    if ($stmt_delete->execute()) {
        $_SESSION['notif'] = "Soal berhasil dihapus!";
    } else {
        $_SESSION['notif_error'] = "Error saat menghapus soal: " . $stmt_delete->error;
    }

    $stmt_delete->close();
    $conn_process_delete->close();
    // Redirect setelah proses selesai
    header("Location: kelola_soal_guru.php");
    exit;
}


// ---------------------------------------------------------------------
// --- FUNGSI PROSES SIMPAN SOAL (DIJALANKAN DULU SEBELUM TAMPILAN) ---
// ---------------------------------------------------------------------

if (isset($_POST['submit_soal'])) {
    // Re-connect / Gunakan koneksi untuk proses penyimpanan
    $conn_process = new mysqli($servername, $username_db, $password_db, $dbname);
    if ($conn_process->connect_error) {
        die("Koneksi gagal: " . $conn_process->connect_error);
    }
    
    // Ambil data dari form dan sanitasi
    $id_mapel = $_POST['id_mapel'];
    $kelas = $_POST['kelas'];
    $pertanyaan = $conn_process->real_escape_string($_POST['pertanyaan']);
    
    // NAMA INPUTAN OPSI JAWABAN (digunakan sebagai isi pilihan, BUKAN kunci)
    $pilihan_a = $conn_process->real_escape_string($_POST['pilihan_a']);
    $pilihan_b = $conn_process->real_escape_string($_POST['pilihan_b']);
    $pilihan_c = $conn_process->real_escape_string($_POST['pilihan_c']);
    $pilihan_d = $conn_process->real_escape_string($_POST['pilihan_d']);
    
    // INI ADALAH KUNCI YANG DIPILIH DARI DROPDOWN (A, B, C, atau D)
    $jawaban_benar_key = $_POST['jawaban_benar']; // Kunci A/B/C/D
    $skor = (int)$_POST['skor'];

    // HILANGKAN LOGIKA SWITCH CASE SEBELUMNYA.
    // Sekarang, kita akan langsung menggunakan variabel $jawaban_benar_key

    // Query INSERT
    // Perhatikan urutan kolom harus sesuai dengan bind_param di bawah
    $sql_insert = "INSERT INTO soal (id_mapel, pertanyaan, jawaban_benar, pilihan_a, pilihan_b, pilihan_c, pilihan_d, skor, kelas) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    
    $stmt = $conn_process->prepare($sql_insert);
    
    // PERUBAHAN DI SINI: Variabel ke-3 (jawaban_benar) sekarang menggunakan $jawaban_benar_key (string 'A', 'B', 'C', atau 'D')
    // Tipe parameter menjadi 'isssssssi' karena $jawaban_benar_key adalah string
    $stmt->bind_param("isssssssi", 
        $id_mapel, 
        $pertanyaan, 
        $jawaban_benar_key, // <-- DIGANTI menjadi Kunci A/B/C/D
        $pilihan_a, 
        $pilihan_b, 
        $pilihan_c, 
        $pilihan_d, 
        $skor, 
        $kelas
    );
    
    if ($stmt->execute()) {
        $_SESSION['notif'] = "Soal baru berhasil ditambahkan!";
    } else {
        $_SESSION['notif_error'] = "Error saat menambahkan soal: " . $stmt->error;
    }

    $stmt->close();
    $conn_process->close();
    // Redirect setelah proses selesai
    header("Location: kelola_soal_guru.php");
    exit;
}

// ---------------------------------------------------------------------
// --- KONEKSI DAN QUERY DATABASE UNTUK TAMPILAN DASHBOARD ---
// ---------------------------------------------------------------------

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 1. Total Soal
$total_soal = 0;
$sql_total_soal = "SELECT COUNT(*) AS total FROM soal";
$result_soal = $conn->query($sql_total_soal);
if ($result_soal->num_rows > 0) {
    $total_soal = $result_soal->fetch_assoc()['total'];
}

// 2. Total Mapel
$total_mapel = 0;
$sql_total_mapel = "SELECT COUNT(*) AS total FROM mapel";
$result_mapel = $conn->query($sql_total_mapel);
if ($result_mapel->num_rows > 0) {
    $total_mapel = $result_mapel->fetch_assoc()['total'];
}

// 3. Total Skor
$total_skor = 0;
$sql_total_skor = "SELECT SUM(skor) AS total_skor FROM soal";
$result_skor = $conn->query($sql_total_skor);
if ($result_skor->num_rows > 0) {
    $total_skor = $result_skor->fetch_assoc()['total_skor'] ?? 0;
}

// 4. Soal Hari Ini (dibuat 0 sebagai contoh)
$soal_hari_ini = 0;
// Query ini tetap dikomentari sesuai permintaan

// 5. Query untuk mengambil daftar mata pelajaran untuk dropdown
$mapel_list = [];
$sql_mapel_list = "SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel";
$result_mapel_list = $conn->query($sql_mapel_list);

if ($result_mapel_list && $result_mapel_list->num_rows > 0) {
    while ($row = $result_mapel_list->fetch_assoc()) {
        $mapel_list[] = $row;
    }
}

// 6. Query untuk mengambil semua data soal UNTUK TABEL
$soal_data = [];
$sql_soal_data = "SELECT 
                      s.id_soal, 
                      s.pertanyaan, 
                      s.jawaban_benar, 
                      s.skor, 
                      s.kelas,
                      s.pilihan_a, 
                      s.pilihan_b, 
                      s.pilihan_c, 
                      s.pilihan_d, 
                      m.nama_mapel
                    FROM soal s
                    JOIN mapel m ON s.id_mapel = m.id_mapel
                    ORDER BY s.id_mapel ASC, s.kelas ASC, s.id_soal ASC";

$result_soal_data = $conn->query($sql_soal_data);

if ($result_soal_data && $result_soal_data->num_rows > 0) {
    while ($row = $result_soal_data->fetch_assoc()) {
        $soal_data[] = $row;
    }
}

// Tutup Koneksi untuk tampilan
$conn->close();

// Data Dummy
$kelas_list = ['X', 'XI', 'XII'];
$data_siswa_per_kelas = [
    'X' => 30,
    'XI' => 25,
    'XII' => 28
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Soal | Ujian Online</title>
    <link rel="stylesheet" href="halaman_guru.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Style untuk halaman kelola_soal_guru.php */
        /* Basic Panel Styling */
        .panel-box {
          background-color: #fff;
          border-radius: 8px;
          box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
          padding: 20px;
          border-left: 5px solid #007bff; /* Garis Biru seperti di Quick Actions */
        }

        .panel-title-soal {
          font-size: 16px;
          font-weight: 600;
          color: #333;
          margin-bottom: 15px;
        }

        .panel-title-soal i {
          margin-right: 8px;
          color: #007bff;
        }

        /* Stat Cards (Untuk Kelola Soal) */
        .stats-row .stat-card {
          border-radius: 8px;
          box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
          padding: 15px 20px;
          color: white;
          display: flex;
          justify-content: space-between;
          align-items: center;
        }

        .stats-row .card-icon-info {
          text-align: left;
        }

        .stats-row .stat-label {
          display: block;
          font-size: 13px;
          opacity: 0.8;
        }

        .stats-row .stat-number {
          display: block;
          font-size: 28px;
          font-weight: 700;
        }

        .stats-row .card-icon-sm {
          font-size: 36px;
          opacity: 0.3;
        }

        /* Quick Actions List */
        .quick-actions-list {
          list-style: none;
          padding: 0;
          margin: 0;
        }

        .quick-actions-list li a {
          display: block;
          padding: 10px 0;
          color: #555;
          text-decoration: none;
          border-bottom: 1px solid #eee;
          transition: color 0.2s;
        }

        .quick-actions-list li:last-child a {
          border-bottom: none;
        }

        .quick-actions-list li a:hover {
          color: #007bff;
        }

        .quick-actions-list small {
          display: block;
          font-size: 11px;
          color: #999;
        }

        /* Score Info List */
        .score-info-list {
          list-style: none;
          padding: 0;
          margin: 0;
          font-size: 13px;
          color: #555;
        }

        .score-info-list li {
          margin-bottom: 5px;
        }

        .score-info-list i {
          font-size: 8px;
          margin-right: 5px;
        }

        /* Siswa Table */
        .siswa-table {
          width: 100%;
          border-collapse: collapse;
          font-size: 14px;
        }

        .siswa-table th,
        .siswa-table td {
          padding: 10px;
          text-align: left;
          border-bottom: 1px solid #eee;
        }

        .siswa-table thead th {
          background-color: #f4f6f9;
          font-weight: 600;
        }
    </style>
</head>
<body>

    <?php 
    // Notifikasi Sederhana (Jika ada notif dari proses Simpan/Hapus)
    if (isset($_SESSION['notif'])): ?>
        <div style="position: fixed; top: 20px; right: 20px; background-color: #28a745; color: white; padding: 15px; border-radius: 5px; z-index: 1001; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            <i class="fas fa-check-circle"></i> <?php echo $_SESSION['notif']; ?>
        </div>
        <?php unset($_SESSION['notif']); ?>
    <?php elseif (isset($_SESSION['notif_error'])): ?>
        <div style="position: fixed; top: 20px; right: 20px; background-color: #dc3545; color: white; padding: 15px; border-radius: 5px; z-index: 1001; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            <i class="fas fa-times-circle"></i> <?php echo $_SESSION['notif_error']; ?>
        </div>
        <?php unset($_SESSION['notif_error']); ?>
    <?php endif; ?>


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
                    <li class="active"><a href="#"><i class="fas fa-book"></i> Kelola Soal</a></li>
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
                    <h1 class="page-title">Kelola Soal</h1>
                    <span class="breadcrumb">Home / Kelola Soal</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Guru</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="dashboard-body">
                <div class="stats-row" style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div class="stat-card" style="background-color: #007bff; flex: 1;">
                        <div class="card-icon-info">
                            <span class="stat-label">Total Soal</span>
                            <span class="stat-number"><?php echo $total_soal; ?></span>
                        </div>
                        <i class="fas fa-question-circle card-icon-sm"></i>
                    </div>
                    
                    <div class="stat-card" style="background-color: #28a745; flex: 1;">
                        <div class="card-icon-info">
                            <span class="stat-label">Mata Pelajaran</span>
                            <span class="stat-number"><?php echo $total_mapel; ?></span>
                        </div>
                        <i class="fas fa-file-alt card-icon-sm"></i>
                    </div>
                    
                    <div class="stat-card" style="background-color: #17a2b8; flex: 1;">
                        <div class="card-icon-info">
                            <span class="stat-label">Soal Hari Ini</span>
                            <span class="stat-number"><?php echo $soal_hari_ini; ?></span>
                        </div>
                        <i class="fas fa-calendar-day card-icon-sm"></i>
                    </div>
                    
                    <div class="stat-card" style="background-color: #ffc107; flex: 1;">
                        <div class="card-icon-info">
                            <span class="stat-label">Total Skor</span>
                            <span class="stat-number"><?php echo $total_skor; ?></span>
                        </div>
                        <i class="fas fa-star card-icon-sm"></i>
                    </div>
                </div>

                <div class="content-row-kelola-soal" style="display: flex; gap: 20px;">
                    
                    <div class="left-sidebar-soal" style="flex: 1; max-width: 300px; display: flex; flex-direction: column; gap: 20px;">
                        
                        <div class="panel-box">
                            <h3 class="panel-title-soal"><i class="fas fa-bolt"></i> Quick Actions</h3>
                            <ul class="quick-actions-list">
                                <li><a href="kelola_ujian_guru.php"><i class="fas fa-list-alt"></i> Kelola Mapel <small>Tambah/edit mata pelajaran</small></a></li>
                                <li><a href="#"><i class="fas fa-file-excel"></i> Download Template <small>Template import Excel</small></a></li>
                            </ul>
                        </div>
                        
                        <div class="panel-box">
                            <h3 class="panel-title-soal"><i class="fas fa-info-circle"></i> Info Skor Dasar</h3>
                            <p style="font-size: 14px; margin-bottom: 5px;">Pengaturan Skor:</p>
                            <ul class="score-info-list">
                                <li><i class="fas fa-minus"></i> Default: 10 poin</li>
                                <li><i class="fas fa-minus"></i> Rentang: 1-100 poin</li>
                                <li><i class="fas fa-minus"></i> Skor mempengaruhi nilai akhir</li>
                            </ul>
                        </div>
                        
                        <div class="panel-box">
                            <h3 class="panel-title-soal"><i class="fas fa-users"></i> Daftar Siswa</h3>
                            <table class="siswa-table">
                                <thead>
                                    <tr>
                                        <th>Kelas</th>
                                        <th>Jumlah Siswa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data_siswa_per_kelas as $kelas => $jumlah): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($kelas); ?></td>
                                            <td><?php echo $jumlah; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="main-panel-soal" style="flex: 3; background-color: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); padding: 20px;">
                        
                        <div class="filter-panel-soal" style="margin-bottom: 20px; padding: 15px; border: 1px solid #eee; border-radius: 6px;">
                            <h3 class="panel-title-soal" style="margin-bottom: 15px;"><i class="fas fa-filter"></i> Filter Soal</h3>
                            <form style="display: flex; gap: 15px; align-items: flex-end;">
                                <div>
                                    <label for="mapel" style="display: block; font-size: 13px; color: #666; margin-bottom: 5px;">Mata Pelajaran</label>
                                    <select id="mapel" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                                        <option>Semua Mapel</option>
                                        </select>
                                </div>
                                <div>
                                    <label for="kelas_filter" style="display: block; font-size: 13px; color: #666; margin-bottom: 5px;">Kelas</label>
                                    <select id="kelas_filter" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                                        <option>Semua Kelas</option>
                                        </select>
                                </div>
                                <button type="submit" class="btn btn-primary" style="padding: 8px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;"><i class="fas fa-filter"></i> Filter</button>
                                <button type="reset" class="btn btn-secondary" style="padding: 8px 15px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;"><i class="fas fa-sync-alt"></i> Reset</button>
                            </form>
                        </div>
                        
                        <div class="daftar-soal-table">
                            <h3 class="panel-title-soal" style="margin-bottom: 15px;"><i class="fas fa-list"></i> Daftar Soal</h3>
                            <div style="display: flex; justify-content: flex-end; margin-bottom: 10px;">
                                <button class="btn btn-success" onclick="openImportModal()" style="padding: 8px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;"><i class="fas fa-file-import"></i> Import Excel</button>
                                
                                <button class="btn btn-primary" onclick="openModal()" style="padding: 8px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;"><i class="fas fa-plus"></i> Tambah Soal</button>
                            </div>
                            
                            <table class="soal-list-table" style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr>
                                        <th style="padding: 10px; border: 1px solid #dee2e6; background-color: #f8f9fa; width: 5%;">No</th>
                                        <th style="padding: 10px; border: 1px solid #dee2e6; background-color: #f8f9fa; width: 35%;">Pertanyaan</th>
                                        <th style="padding: 10px; border: 1px solid #dee2e6; background-color: #f8f9fa; width: 10%;">Jawaban</th>
                                        <th style="padding: 10px; border: 1px solid #dee2e6; background-color: #f8f9fa; width: 15%;">Mapel & Kelas</th>
                                        <th style="padding: 10px; border: 1px solid #dee2e6; background-color: #f8f9fa; width: 5%;">Skor</th>
                                        <th style="padding: 10px; border: 1px solid #dee2e6; background-color: #f8f9fa; width: 15%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if (!empty($soal_data)): 
                                        $no = 1;
                                        foreach ($soal_data as $soal): 
                                    ?>
                                        <tr style="border: 1px solid #dee2e6;">
                                            <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center;"><?php echo $no++; ?></td>
                                            <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                <?php 
                                                    // Tampilkan maksimal 100 karakter pertama pertanyaan
                                                    echo htmlspecialchars(substr($soal['pertanyaan'], 0, 100));
                                                    if (strlen($soal['pertanyaan']) > 100) {
                                                        echo '...';
                                                    }
                                                ?>
                                            </td>
                                            <td style="padding: 10px; border: 1px solid #dee2e6; font-weight: 600; color: #28a745; text-align: center;"><?php echo htmlspecialchars($soal['jawaban_benar']); ?></td>
                                            <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                **<?php echo htmlspecialchars($soal['nama_mapel']); ?>**<br>
                                                <small style="color: #6c757d;">Kelas: <?php echo htmlspecialchars($soal['kelas']); ?></small>
                                            </td>
                                            <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center; font-weight: 700;"><?php echo htmlspecialchars($soal['skor']); ?></td>
                                            <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center; white-space: nowrap;">
                                                <a href="edit_soal.php?id=<?php echo $soal['id_soal']; ?>" style="text-decoration: none; padding: 5px 10px; background-color: #ffc107; color: #333; border-radius: 4px; margin-right: 5px; font-size: 12px;"><i class="fas fa-edit"></i> Edit</a>
                                                
                                                <a href="kelola_soal_guru.php?action=hapus&id=<?php echo $soal['id_soal']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus soal ini?')" style="text-decoration: none; padding: 5px 10px; background-color: #dc3545; color: white; border-radius: 4px; font-size: 12px;"><i class="fas fa-trash"></i> Hapus</a>
                                            </td>
                                        </tr>
                                    <?php 
                                        endforeach; 
                                    else: 
                                    ?>
                                        <tr>
                                            <td colspan="6" style="text-align: center; padding: 40px; color: #999; border: 1px solid #dee2e6;">
                                                <i class="fas fa-box-open" style="font-size: 48px; display: block; margin-bottom: 10px;"></i>
                                                Tidak ada soal ditemukan
                                                <p style="margin-top: 5px; font-size: 14px;">Silakan tambah soal manual atau import dari Excel</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="modalTambahSoal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 20px; border-radius: 8px; width: 800px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
            <div class="modal-header" style="padding-bottom: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="margin: 0; font-size: 20px;"><i class="fas fa-plus-circle"></i> Tambah Soal Baru</h2>
                <span class="close-btn" onclick="closeModal()" style="color: #aaa; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            </div>
            
            <form action="kelola_soal_guru.php" method="POST" style="padding-top: 20px;">
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="mapel_id" style="display: block; font-weight: 600; margin-bottom: 5px;">Mata Pelajaran *</label>
                        <select id="mapel_id" name="id_mapel" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                            <option value="">Pilih Mata Pelajaran</option>
                            <?php 
                            // Mengisi dropdown Mapel dari database
                            foreach ($mapel_list as $mapel) {
                                echo '<option value="' . htmlspecialchars($mapel['id_mapel']) . '">' . htmlspecialchars($mapel['nama_mapel']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label for="kelas" style="display: block; font-weight: 600; margin-bottom: 5px;">Kelas *</label>
                        <select id="kelas" name="kelas" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                            <option value="">Pilih Kelas</option>
                            <?php 
                            // Mengisi dropdown Kelas dari data hardcode
                            foreach ($kelas_list as $kelas) {
                                echo '<option value="' . htmlspecialchars($kelas) . '">' . htmlspecialchars($kelas) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label for="pertanyaan" style="display: block; font-weight: 600; margin-bottom: 5px;">Pertanyaan *</label>
                    <textarea id="pertanyaan" name="pertanyaan" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; resize: vertical;" placeholder="Tulis pertanyaan di sini..."></textarea>
                </div>
                
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="pilihan_a" style="display: block; font-weight: 600; margin-bottom: 5px;">Opsi A *</label>
                        <input type="text" id="pilihan_a" name="pilihan_a" required placeholder="Jawaban A" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div style="flex: 1;">
                        <label for="pilihan_b" style="display: block; font-weight: 600; margin-bottom: 5px;">Opsi B *</label>
                        <input type="text" id="pilihan_b" name="pilihan_b" required placeholder="Jawaban B" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                </div>
                
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="pilihan_c" style="display: block; font-weight: 600; margin-bottom: 5px;">Opsi C *</label>
                        <input type="text" id="pilihan_c" name="pilihan_c" required placeholder="Jawaban C" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div style="flex: 1;">
                        <label for="pilihan_d" style="display: block; font-weight: 600; margin-bottom: 5px;">Opsi D *</label>
                        <input type="text" id="pilihan_d" name="pilihan_d" required placeholder="Jawaban D" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label for="jawaban_benar" style="display: block; font-weight: 600; margin-bottom: 5px;">Jawaban Benar *</label>
                        <select id="jawaban_benar" name="jawaban_benar" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                            <option value="">Pilih Jawaban Benar</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label for="skor" style="display: block; font-weight: 600; margin-bottom: 5px;">Skor Soal</label>
                        <input type="number" id="skor" name="skor" value="10" min="1" max="100" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                        <small style="color: #666;">Skor untuk soal ini (1 - 100 poin)</small>
                    </div>
                </div>
                
                <div class="modal-footer" style="padding-top: 15px; border-top: 1px solid #eee; text-align: right;">
                    <button type="button" onclick="closeModal()" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">Batal</button>
                    <button type="submit" name="submit_soal" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="modalImportSoal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 20px; border-radius: 8px; width: 500px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
            <div class="modal-header" style="padding-bottom: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="margin: 0; font-size: 20px;"><i class="fas fa-file-upload"></i> Import Soal dari Excel/CSV</h2>
                <span class="close-btn" onclick="closeImportModal()" style="color: #aaa; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            </div>
            
            <form action="proses_import.php" method="POST" enctype="multipart/form-data" style="padding-top: 20px;">
                
                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1; max-width: 180px; text-align: center; background-color: #f9f9f9; padding: 15px; border-radius: 6px;">
                        <a href="template_import_soal.xlsx" download style="text-decoration: none;">
                            <button type="button" class="btn btn-success" style="padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; display: block; width: 100%; font-weight: 600;">
                                <i class="fas fa-file-download" style="margin-right: 5px;"></i> Download Template
                            </button>
                        </a>
                        <p style="font-size: 12px; margin-top: 10px; color: #666;">Gunakan template untuk format yang benar</p>
                    </div>
                    
                    <div style="flex: 1;">
                        <label for="file_upload" style="display: block; font-weight: 600; margin-bottom: 5px;">Upload File *</label>
                        <input type="file" id="file_upload" name="file_soal" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                        <small style="display: block; font-size: 12px; color: #999; margin-top: 5px;">Format: .xls, .xlsx, .csv (Maksimal 5MB)</small>
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="opsi_import" style="display: block; font-weight: 600; margin-bottom: 5px;">Opsi Import</label>
                    <div style="background-color: #f9f9f9; padding: 10px; border-radius: 4px;">
                        <input type="checkbox" id="lewati_duplikat" name="lewati_duplikat" value="1">
                        <label for="lewati_duplikat" style="font-size: 14px;">Lewati soal duplikat</label>
                    </div>
                </div>

                <div style="background-color: #fff3cd; border-left: 5px solid #ffc107; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-size: 13px; color: #856404;">
                    <label style="display: block; font-weight: 700; margin-bottom: 5px;">Format File Excel/CSV:</label>
                    <p style="margin: 0; line-height: 1.5;">
                        **mapel_id | kelas | pertanyaan | opsi_a | opsi_b | opsi_c | opsi_d | jawaban_benar | skor**
                    </p>
                    <p style="margin-top: 5px; font-weight: 600;">Contoh:</p>
                    <p style="margin: 0; line-height: 1.5;">
                        1 | X | Pertanyaan contoh? | Jawaban A | Jawaban B | Jawaban C | Jawaban D | A | 10
                    </p>
                    <p style="margin-top: 10px; font-size: 11px;">Kelas harus sesuai dengan kelas yang ada di sistem: X, XI, XII</p>
                </div>
                
                <div class="modal-footer" style="padding-top: 15px; border-top: 1px solid #eee; text-align: right;">
                    <button type="button" onclick="closeImportModal()" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">Batal</button>
                    <button type="submit" name="import_soal" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;"><i class="fas fa-file-import"></i> Mulai Import</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fungsi untuk menampilkan modal Tambah Soal
        function openModal() {
            document.getElementById('modalTambahSoal').style.display = 'block';
        }

        // Fungsi untuk menyembunyikan modal Tambah Soal
        function closeModal() {
            document.getElementById('modalTambahSoal').style.display = 'none';
        }

        // Fungsi untuk menampilkan modal Import Soal (BARU)
        function openImportModal() {
            document.getElementById('modalImportSoal').style.display = 'block';
        }

        // Fungsi untuk menyembunyikan modal Import Soal (BARU)
        function closeImportModal() {
            document.getElementById('modalImportSoal').style.display = 'none';
        }

        // Menutup modal jika user mengklik di luar area modal (MODIFIKASI)
        window.onclick = function(event) {
            var modalTambah = document.getElementById('modalTambahSoal');
            var modalImport = document.getElementById('modalImportSoal'); // Ambil modal import
            
            if (event.target == modalTambah) {
                modalTambah.style.display = "none";
            }
            // Tambahkan pengecekan untuk modal import
            if (event.target == modalImport) { 
                modalImport.style.display = "none";
            }
        }
    </script>
</body>
</html>