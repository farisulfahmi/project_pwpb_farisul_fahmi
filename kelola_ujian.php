<?php
session_start();

// --- KONFIGURASI DATABASE ---
$host = "localhost"; 
$user = "root"; 	
$password = ""; 	
$dbname = "db_ujian"; 

// Membuat koneksi ke database
$conn = new mysqli($host, $user, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Periksa apakah user sudah login dan memiliki role 'admin'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// --- PROSES TAMBAH MAPEL ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_simpan'])) {
    $kode_mapel = $conn->real_escape_string($_POST['kode_mapel']);
    $nama_mapel = $conn->real_escape_string($_POST['nama_mapel']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $tgl_dibuat = date('Y-m-d H:i:s'); // Format tanggal dan waktu saat ini

    // Query untuk menyimpan data
    $sql_insert = "INSERT INTO mapel (kode_mapel, nama_mapel, deskripsi, tgl_dibuat) VALUES (?, ?, ?, ?)";
    
    // Menggunakan Prepared Statement untuk keamanan
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("ssss", $kode_mapel, $nama_mapel, $deskripsi, $tgl_dibuat);
    
    if ($stmt->execute()) {
        // PERBAIKAN: Redirect ke kelola_mapel.php
        header("Location: kelola_ujian.php?status=success_add");
        exit;
    } else {
        // Handle error
        $error_message = "Error: " . $stmt->error;
    }

    $stmt->close();
}

// --- AMBIL DATA MAPEL UNTUK DITAMPILKAN ---
$mapel_data = [];
// Mengambil data diurutkan berdasarkan ID, karena kita akan menomori dari 1 di HTML
$sql_select = "SELECT id_mapel, kode_mapel, nama_mapel, deskripsi, tgl_dibuat FROM mapel ORDER BY id_mapel ASC"; 
$result = $conn->query($sql_select);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $mapel_data[] = $row;
    }
}

// Data statistik (Contoh, ganti dengan query database Anda)
$total_siswa = 150; 
$total_ujian = 5; 
$total_soal = 250; 
$total_mapel = count($mapel_data); // Menggunakan jumlah mapel dari DB
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Kelola Mata Pelajaran</title>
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
                    <li><a href="halaman_admin.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="kelola_guru.php"><i class="fas fa-user-tie"></i> Kelola Guru</a></li>
                    <li><a href="kelola_siswa.php"><i class="fas fa-user-graduate"></i> Kelola Siswa</a></li>
                    <li class="active"><a href="kelola_mapel.php"><i class="fas fa-list-alt"></i> Kelola Mapel</a></li>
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
                    <h1 class="page-title">Kelola Mata Pelajaran</h1>
                    <span class="breadcrumb">Home / Kelola Mapel</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Administrator</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="dashboard-body">
                
                <?php if (isset($_GET['status']) && $_GET['status'] == 'success_add'): ?>
                    


                <?php if (isset($_GET['status']) && $_GET['status'] == 'success_delete'): ?>
                <div class="alert success-alert">
                    <i class="fas fa-check-circle"></i> Mata pelajaran berhasil dihapus!
                </div>
                <?php endif; ?>

                <?php if (isset($_GET['status']) && $_GET['status'] == 'error_delete'): ?>
                <div class="alert error-alert">
                    <i class="fas fa-times-circle"></i> Gagal menghapus: <?php echo htmlspecialchars($_GET['msg']); ?>
                </div>
                <?php endif; ?>


                <div class="alert success-alert">
                    <i class="fas fa-check-circle"></i> Mata pelajaran berhasil ditambahkan!
                </div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                <div class="alert error-alert">
                    <i class="fas fa-times-circle"></i> Terjadi kesalahan: <?php echo $error_message; ?>
                </div>
                <?php endif; ?>
                
                <div class="data-management-container mapel-page-container">
                    
                    <div class="action-header">
                        <a href="#" class="add-button import-csv-btn"><i class="fas fa-file-import"></i> Import CSV</a>
                        <a href="#" class="add-button" id="openModalButton"><i class="fas fa-plus"></i> Tambah Mapel</a>
                    </div>

                    <div class="info-box">
                        <h4><i class="fas fa-info-circle"></i> Informasi Mata Pelajaran</h4>
                        <div class="info-grid">
                            <p><strong>Kode Mapel:</strong> identifikasi singkat (contoh: MTK, BIN, BIG)</p>
                            <p><strong>ID Mapel:</strong> digunakan saat import soal dari Excel</p>
                            <p><strong>Import CSV:</strong> tambah banyak mapel sekaligus</p>
                            <p><strong>Nama Mapel:</strong> nama lengkap mata pelajaran</p>
                            <p><strong>Deskripsi:</strong> penjelasan tambahan (opsional)</p>
                            <p><strong>Template:</strong> <a href="#" class="template-link">Download Template</a></p>
                        </div>
                    </div>

                    <div class="table-container mapel-table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th> <th>Kode Mapel</th>
                                    <th>Nama Mata Pelajaran</th>
                                    <th>Deskripsi</th>
                                    <th>Tanggal Dibuat</th>
                                    <th class="action-icons-header">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="mapelTableBody">
                                <?php if (count($mapel_data) > 0): ?>
                                    <?php $no = 1; // Inisialisasi counter ?>
                                    <?php foreach ($mapel_data as $mapel): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td> <td><?php echo htmlspecialchars($mapel['kode_mapel']); ?></td>
                                        <td><?php echo htmlspecialchars($mapel['nama_mapel']); ?></td>
                                        <td><?php echo htmlspecialchars($mapel['deskripsi']) ?: '-'; ?></td>
                                        <td><?php echo date('d M Y', strtotime($mapel['tgl_dibuat'])); ?></td>
                                        <td class="action-icons">
                                            <a href="edit_mapel.php?id=<?php echo $mapel['id_mapel']; ?>" class="action-btn edit-btn"><i class="fas fa-edit"></i></a>
                                            <a href="hapus_mapel.php?id=<?php echo $mapel['id_mapel']; ?>" class="action-btn delete-btn" onclick="return confirm('Yakin ingin menghapus mapel ini?');"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr id="emptyRow">
                                        <td colspan="6" class="empty-data-message">
                                            <i class="fas fa-folder-open empty-icon"></i>
                                            <p>Belum ada mata pelajaran</p>
                                            <span>Silakan tambah mata pelajaran terlebih dahulu</span>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </main>
    </div>

    <div id="modalTambahMapel" class="modal-overlay">
        <form id="formTambahMapel" class="modal-box" action="kelola_ujian.php" method="post">
            <h2 class="modal-title">Tambah Mata Pelajaran</h2>
            <a href="#" class="modal-close-btn" id="closeModalButton">&times;</a>

            <div class="modal-body">
                <label for="kode_mapel_input">Kode Mapel *</label>
                <input type="text" name="kode_mapel" id="kode_mapel_input" maxlength="10" placeholder="Contoh: FQH 7" required>
                <span class="input-hint">Kode singkat (maksimal 10 karakter)</span>

                <label for="nama_mapel_input">Nama Mata Pelajaran *</label>
                <input type="text" name="nama_mapel" id="nama_mapel_input" placeholder="Fiqih" required>

                <label for="deskripsi_input">Deskripsi</label>
                <textarea id="deskripsi_input" name="deskripsi" placeholder="Ujian akhir semester Fiqih"></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" id="cancelModalButton">Batal</button>
                <button type="submit" name="btn_simpan" class="btn-simpan">Simpan Mapel</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Variabel DOM ---
            const openModalButton = document.getElementById('openModalButton');
            const closeModalButton = document.getElementById('closeModalButton');
            const cancelModalButton = document.getElementById('cancelModalButton');
            const modal = document.getElementById('modalTambahMapel');

            // --- FUNGSI MODAL ---
            function openModal(e) {
                e.preventDefault();
                modal.style.display = 'flex';
            }

            function closeModal() {
                modal.style.display = 'none';
                document.getElementById('formTambahMapel').reset(); 
            }

            // Listeners Modal
            if (openModalButton) openModalButton.addEventListener('click', openModal);
            if (closeModalButton) closeModalButton.addEventListener('click', closeModal);
            if (cancelModalButton) cancelModalButton.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeModal();
                    }
                });
            }
        });
    </script>
</body>
</html>