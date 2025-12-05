<?php
session_start();

// Ganti detail koneksi sesuai konfigurasi Anda
$servername = "localhost";
$username_db = "root"; // Ganti dengan username DB Anda
$password_db = ""; // Ganti dengan password DB Anda
$dbname = "db_ujian";

// 1. Periksa apakah user sudah login dan memiliki role 'admin'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// 2. KONEKSI KE DATABASE
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 3. AMBIL DATA STATISTIK DARI DATABASE
$stats = [
    'total_soal' => 0,
    'total_mapel' => 0,
    'total_siswa' => 0,
    'soal_hari_ini' => 0 
];

// Query Total Soal
$sql_total_soal = "SELECT COUNT(*) AS total_soal FROM soal";
$result_total_soal = $conn->query($sql_total_soal);
if ($result_total_soal && $result_total_soal->num_rows > 0) {
    $stats['total_soal'] = $result_total_soal->fetch_assoc()['total_soal'];
}

// Query Total Mapel
$sql_total_mapel = "SELECT COUNT(*) AS total_mapel FROM mapel";
$result_total_mapel = $conn->query($sql_total_mapel);
if ($result_total_mapel && $result_total_mapel->num_rows > 0) {
    $stats['total_mapel'] = $result_total_mapel->fetch_assoc()['total_mapel'];
}

// Query untuk mengambil daftar Mapel dan Kelas untuk dropdown (Digunakan di Filter dan Modal)
$mapel_list = [];
$sql_mapel_list = "SELECT id_mapel, nama_mapel FROM mapel";
$result_mapel_list = $conn->query($sql_mapel_list);
if ($result_mapel_list) {
    while ($row = $result_mapel_list->fetch_assoc()) {
        // ID Mapel yang benar adalah 'id_mapel' sesuai query
        $mapel_list[] = $row; 
    }
}

// Query untuk mengambil semua data soal
$sql_soal = "
    SELECT 
        s.id_soal,       
        s.pertanyaan, 
        s.jawaban_benar, 
        s.skor, 
        s.kelas,
        m.nama_mapel 
    FROM soal s
    JOIN mapel m ON s.id_mapel = m.id_mapel      
    ORDER BY s.id_soal ASC";                      
$result_soal = $conn->query($sql_soal);


// 4. LOGIKA NOTIFIKASI
$notification_message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success_add') {
        $notification_message = '<div class="alert alert-success">Soal berhasil ditambahkan!</div>';
    } elseif ($_GET['status'] == 'error' && isset($_GET['message'])) {
        $notification_message = '<div class="alert alert-danger">Error: ' . htmlspecialchars($_GET['message']) . '</div>';
    }
}

// 5. QUERY BARU UNTUK MENGAMBIL TOTAL SKOR SEMUA SOAL
$sql_total_skor = "SELECT SUM(skor) AS total_skor FROM soal";
$result_total_skor = $conn->query($sql_total_skor);
if ($result_total_skor && $result_total_skor->num_rows > 0) {
    // Pastikan hasil SUM tidak NULL (jika tabel kosong)
    $row_skor = $result_total_skor->fetch_assoc();
    $stats['total_skor'] = $row_skor['total_skor'] ?? 0; // Menggunakan operator Null Coalescing untuk memastikan 0 jika NULL
}

// TUTUP KONEKSI
$conn->close();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Soal | Ujian Online</title>
    <link rel="stylesheet" href="halaman_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS Tambahan untuk Tampilan Data Soal */
        .jawaban-badge {
            display: inline-block;
            padding: 3px 8px;
            background-color: #28a745; 
            color: white;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.8em;
        }
        .action-icons a {
            margin-right: 5px;
        }
        .data-soal-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-soal-table th, .data-soal-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        .data-soal-table th {
            background-color: #f4f4f4;
        }
        .empty-table-message {
            text-align: center;
            padding: 40px;
            color: #888;
        }
        .empty-icon {
            font-size: 30px;
            margin-bottom: 10px;
            display: block;
        }
        /* Style untuk modal form */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none; /* Sembunyikan secara default */
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
        }
        .large-modal-box {
            width: 700px; /* Lebar yang lebih besar untuk form soal */
            max-width: 90%;
        }
        .modal-title {
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .modal-close-btn {
            position: absolute;
            top: 15px;
            right: 25px;
            font-size: 24px;
            text-decoration: none;
            color: #aaa;
        }
        .modal-actions {
            text-align: right;
            padding-top: 20px;
            border-top: 1px solid #eee;
            margin-top: 20px;
        }
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        .form-group {
            flex: 1;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .form-group select, .form-group input[type="number"], .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            resize: vertical;
        }
        .full-width {
            flex: 0 0 100%;
        }
        .input-hint {
            font-size: 0.8em;
            color: #666;
            display: block;
            margin-top: 5px;
        }
        /* Notifikasi */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
            font-weight: 600;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
    </style>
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
                    <li><a href="kelola_ujian.php"><i class="fas fa-list-alt"></i> Kelola Mapel</a></li>
                    <li class="active"><a href="kelola_soal.php"><i class="fas fa-book"></i> Kelola Soal</a></li>
                    <li><a href="hasil_ujian.php"><i class="fas fa-clipboard-check"></i> Hasil Ujian</a></li>
                    <li><a href="pengaturan.php"><i class="fas fa-cogs"></i> Pengaturan</a></li>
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
                    <span>Administrator</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

           <div class="dashboard-body">
                
                <?php echo $notification_message; // Tampilkan notifikasi di sini ?>
                
                <div class="stats-row soal-stats">
                    <div class="stat-card stat-total-soal">
                        <div class="stat-content">
                            <span class="stat-label">Total Soal</span>
                            <span class="stat-value"><?php echo $stats['total_soal']; ?></span>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-question-circle stat-icon"></i>
                            <span class="info-badge">1</span>
                        </div>
                    </div>

                    <div class="stat-card stat-mapel">
                        <div class="stat-content">
                            <span class="stat-label">Mata Pelajaran</span>
                            <span class="stat-value"><?php echo $stats['total_mapel']; ?></span>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-book stat-icon"></i>
                        </div>
                    </div>

                    <div class="stat-card stat-soal-hari-ini">
                        <div class="stat-content">
                            <span class="stat-label">Soal Hari Ini</span>
                            <span class="stat-value">0</span>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-calendar-alt stat-icon"></i>
                        </div>
                    </div>

                    <div class="stat-card stat-total-skor">
                        <div class="stat-content">
                            <span class="stat-label">Total Skor</span>
                            <span class="stat-value"><?php echo $stats['total_skor']; ?></span>
                        </div>
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-star stat-icon"></i>
                        </div>
                    </div>
                </div>
                
                <div class="content-row soal-content-area">
                    
                    <div class="left-column">
                        
                        <div class="card quick-actions-card">
                            <div class="card-header">
                                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                            </div>
                            <ul class="action-list">
                                <li><a href="kelola_ujian.php"><i class="fas fa-list-alt"></i> Kelola Mapel <span class="action-desc">Tambah/edit mata pelajaran</span></a></li>
                                <li><a href="#"><i class="fas fa-file-download"></i> Download Template <span class="action-desc">Template import Excel</span></a></li>
                            </ul>
                        </div>

                        <div class="card info-skor-card">
                            <div class="card-header">
                                <h3><i class="fas fa-info-circle"></i> Info Skor Dasar</h3>
                            </div>
                            <ul class="score-rules-list">
                                <li>Pengaturan Skor:</li>
                                <li class="highlight-rule">- Default: 10 poin</li>
                                <li class="highlight-rule">- Rentang: 1-100 poin</li>
                                <li class="highlight-rule">- Skor mempengaruhi nilai akhir</li>
                            </ul>
                        </div>

                        <div class="card daftar-kelas-card">
                            <div class="card-header">
                                <h3><i class="fas fa-users"></i> Daftar Kelas Siswa (Statik)</h3>
                            </div>
                            <table class="simple-data-table">
                                <thead>
                                    <tr>
                                        <th>Kelas</th>
                                        <th>Jumlah Siswa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>X</td>
                                        <td>30</td>
                                    </tr>
                                    <tr>
                                        <td>XI</td>
                                        <td>40</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    
                    <div class="right-column">
                        
                        <div class="card filter-card">
                            <div class="card-header">
                                <h3><i class="fas fa-filter"></i> Filter Soal</h3>
                            </div>
                            <div class="filter-controls">
                                <div class="filter-group">
                                    <label for="filterMapel">Mata Pelajaran</label>
                                    <select id="filterMapel">
                                        <option value="">Semua Mapel</option>
                                        <?php foreach ($mapel_list as $mapel): ?>
                                            <option value="<?php echo htmlspecialchars($mapel['id_mapel']); ?>"><?php echo htmlspecialchars($mapel['nama_mapel']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label for="filterKelas">Kelas</label>
                                    <select id="filterKelas">
                                        <option value="">Semua Kelas</option>
                                        <option value="X">X</option>
                                        <option value="XI">XI</option>
                                        <option value="XII">XII</option>
                                    </select>
                                </div>
                                <div class="filter-actions">
                                    <button class="btn btn-filter"><i class="fas fa-filter"></i> Filter</button>
                                    <button class="btn btn-reset"><i class="fas fa-redo"></i> Reset</button>
                                </div>
                            </div>
                        </div>

                        <div class="card daftar-soal-card">
                            <div class="card-header">
                                <h3><i class="fas fa-clipboard-list"></i> Daftar Soal</h3>
                                <div class="card-actions">
                                    <a href="#" class="btn btn-success open-import-modal"><i class="fas fa-file-excel"></i> Import Excel</a>
                                    <a href="#" class="btn btn-primary open-soal-modal"><i class="fas fa-plus"></i> Tambah Soal</a>
                                </div>
                            </div>
                            <div class="table-soal-wrapper">
                                <table class="data-soal-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pertanyaan</th>
                                            <th>Jawaban</th>
                                            <th>Mapel & Kelas</th>
                                            <th>Skor</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result_soal && $result_soal->num_rows > 0): ?>
                                            <?php $no = 1; while($row_soal = $result_soal->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo htmlspecialchars(substr($row_soal['pertanyaan'], 0, 50)); ?><?php echo (strlen($row_soal['pertanyaan']) > 50) ? '...' : ''; ?></td>
                                                <td><span class="jawaban-badge"><?php echo htmlspecialchars($row_soal['jawaban_benar']); ?></span></td>
                                                <td><?php echo htmlspecialchars($row_soal['nama_mapel']); ?> (<?php echo htmlspecialchars($row_soal['kelas']); ?>)</td>
                                                <td><?php echo htmlspecialchars($row_soal['skor']); ?></td>
                                                <td class="action-icons">
                                                    <a href="#" class="action-btn edit-btn" title="Edit" data-id="<?php echo $row_soal['id_soal']; ?>"><i class="fas fa-edit"></i></a>
                                                    <a href="proses_hapus_soal_admin.php?id=<?php echo $row_soal['id_soal']; ?>" class="action-btn delete-btn" title="Hapus" onclick="return confirm('Yakin ingin menghapus soal ini?')"><i class="fas fa-trash-alt"></i></a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="empty-table-message">
                                                    <i class="fas fa-box-open empty-icon"></i>
                                                    <p>Tidak ada soal ditemukan</p>
                                                    <span>Silakan tambah soal manual atau import dari Excel</span>
                                                </td>
                                            </tr>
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
    
    <div id="modalTambahSoal" class="modal-overlay">
        <form id="formTambahSoal" class="modal-box large-modal-box" method="POST" action="proses_tambah_soal_admin.php">
            <h2 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Soal Baru</h2>
            <a href="#" class="modal-close-btn" id="closeSoalModalButton">&times;</a>

            <div class="modal-body soal-form-body">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="soal_mapel">Mata Pelajaran *</label>
                        <select id="soal_mapel" name="mapel_id" required>
                            <option value="">Pilih Mata Pelajaran</option>
                            <?php 
                                // MENGGUNAKAN $mapel_list yang sudah diinisialisasi di awal file.
                                // KODE INI MENGGANTIKAN LOGIKA RE-CONNECT DATABASE YANG TIDAK EFISIEN
                                if (!empty($mapel_list)) {
                                    foreach ($mapel_list as $mapel) {
                                        // Pastikan key-nya sesuai dengan kolom di tabel mapel Anda ('id_mapel')
                                        echo "<option value='" . htmlspecialchars($mapel['id_mapel']) . "'>" . htmlspecialchars($mapel['nama_mapel']) . "</option>";
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="soal_kelas">Kelas *</label>
                        <select id="soal_kelas" name="kelas" required>
                            <option value="">Pilih Kelas</option>
                            <option value="X">X</option>
                            <option value="XI">XI</option>
                            <option value="XII">XII</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="pertanyaan">Pertanyaan *</label>
                    <textarea id="pertanyaan" name="pertanyaan" placeholder="Tulis pertanyaan di sini..." required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="opsi_a">Opsi A *</label>
                        <textarea id="opsi_a" name="opsi_a" placeholder="Jawaban A" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="opsi_b">Opsi B *</label>
                        <textarea id="opsi_b" name="opsi_b" placeholder="Jawaban B" required></textarea>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="opsi_c">Opsi C *</label>
                        <textarea id="opsi_c" name="opsi_c" placeholder="Jawaban C" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="opsi_d">Opsi D *</label>
                        <textarea id="opsi_d" name="opsi_d" placeholder="Jawaban D" required></textarea>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="jawaban_benar">Jawaban Benar *</label>
                        <select id="jawaban_benar" name="jawaban_benar" required>
                            <option value="">Pilih Jawaban Benar</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="skor_soal">Skor Soal</label>
                        <input type="number" id="skor_soal" name="skor" value="10" min="1" max="100" required>
                        <span class="input-hint">Skor untuk soal ini (1-100 poin)</span>
                    </div>
                </div>

            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" id="cancelSoalModalButton">Batal</button>
                <button type="submit" class="btn-simpan">Simpan Soal</button>
            </div>
        </form>
    </div>

    <div id="modalImportSoal" class="modal-overlay">
        <div class="modal-box small-modal-box import-modal-box">
            <h2 class="modal-title"><i class="fas fa-file-import"></i> Import Soal dari Excel/CSV</h2>
            <a href="#" class="modal-close-btn" id="closeImportModalButton">&times;</a>

            <div class="modal-body import-form-body">

                <div class="form-row import-options-row">
                    <div class="import-action-group download-group">
                        <button type="button" class="btn btn-template" id="downloadTemplateButton"><i class="fas fa-file-excel"></i> Download Template</button>
                        <p class="hint-text">Gunakan template untuk format yang benar</p>
                    </div>

                    <div class="import-action-group upload-group">
                        <label for="uploadFile" class="upload-label">Upload File *</label>
                        <input type="file" id="uploadFile" accept=".xls,.xlsx,.csv" class="input-file">
                        <span class="file-name-display">Pilih File: Tidak ada file yang dipilih</span>
                        <p class="hint-text">Format: .xls, .xlsx, .csv (Maksimal 5MB)</p>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="opsiImport">Opsi Import</label>
                    <div class="checkbox-group">
                        <input type="checkbox" id="lewatiSoalDuplikat">
                        <label for="lewatiSoalDuplikat">Lewati soal duplikat</label>
                    </div>
                </div>
                
                <div class="format-info-box">
                    <label>Format File Excel/CSV:</label>
                    <pre>mapel_id | kelas | pertanyaan | opsi_a | opsi_b | opsi_c | opsi_d | jawaban_benar | skor</pre>
                    <p>Contoh: 1 | X | Pertanyaan contoh? | Jawaban A | Jawaban B | Jawaban C | Jawaban D | A | 10</p>
                    <p class="warning-text">Kelas harus sesuai dengan kelas yang ada di sistem: X, XI, XII</p>
                </div>

            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" id="cancelImportModalButton">Batal</button>
                <button type="button" class="btn-simpan btn-import-data" id="importDataButton"><i class="fas fa-upload"></i> Import Data</button>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Variabel DOM Import ---
            const openImportButton = document.querySelector('.card-actions .open-import-modal'); 
            const modalImport = document.getElementById('modalImportSoal');
            const closeImportModalButton = document.getElementById('closeImportModalButton');
            const cancelImportModalButton = document.getElementById('cancelImportModalButton');
            const uploadFileInput = document.getElementById('uploadFile');
            const fileNameDisplay = document.querySelector('.file-name-display');

            // --- FUNGSI MODAL IMPORT ---
            function openImportModal(e) {
                e.preventDefault();
                modalImport.style.display = 'flex'; 
            }

            function closeImportModal() {
                modalImport.style.display = 'none';
                uploadFileInput.value = ''; 
                fileNameDisplay.textContent = 'Pilih File: Tidak ada file yang dipilih'; 
            }

            // Listeners Modal Import
            if (openImportButton) {
                openImportButton.addEventListener('click', openImportModal);
            }
            if (closeImportModalButton) closeImportModalButton.addEventListener('click', closeImportModal);
            if (cancelImportModalButton) cancelImportModalButton.addEventListener('click', closeImportModal);

            // Tutup modal jika klik di luar area modal (overlay)
            if (modalImport) {
                modalImport.addEventListener('click', function(e) {
                    if (e.target === modalImport) {
                        closeImportModal();
                    }
                });
            }

            // Menampilkan nama file yang dipilih
            if (uploadFileInput) {
                uploadFileInput.addEventListener('change', function() {
                    if (this.files && this.files.length > 0) {
                        fileNameDisplay.textContent = 'Pilih File: ' + this.files[0].name;
                    } else {
                        fileNameDisplay.textContent = 'Pilih File: Tidak ada file yang dipilih';
                    }
                });
                // Tambahkan event listener ke elemen display agar dapat diklik untuk memilih file
                fileNameDisplay.addEventListener('click', function() {
                    uploadFileInput.click();
                });
            }

            // Simulasi fungsi tombol Import Data & Download Template
            document.getElementById('importDataButton').addEventListener('click', function() {
                if(uploadFileInput.files.length > 0) {
                    alert('Simulasi Import Data: File ' + uploadFileInput.files[0].name + ' sedang diproses. Anda perlu mengimplementasikan proses import ini menggunakan PHP.');
                    closeImportModal();
                } else {
                    alert('Mohon pilih file Excel/CSV terlebih dahulu.');
                }
            });

            document.getElementById('downloadTemplateButton').addEventListener('click', function() {
                alert('Simulasi: Template Excel untuk Soal sedang diunduh.');
            });
            
            // --- Variabel DOM Soal ---
            const openSoalButton = document.querySelector('.card-actions .open-soal-modal'); 
            const closeModalSoalButton = document.getElementById('closeSoalModalButton');
            const cancelModalSoalButton = document.getElementById('cancelSoalModalButton');
            const modalSoal = document.getElementById('modalTambahSoal');
            const formTambahSoal = document.getElementById('formTambahSoal');
            

            // --- FUNGSI MODAL SOAL (SUDAH BENAR) ---
            function closeSoalModal() {
                modalSoal.style.display = 'none';
                formTambahSoal.reset(); // Mengosongkan form
            }

            // Listeners Modal Soal
            if (openSoalButton) {
                openSoalButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    modalSoal.style.display = 'flex'; // Tampilkan modal
                });
            }
            if (closeModalSoalButton) closeModalSoalButton.addEventListener('click', closeSoalModal);
            if (cancelModalSoalButton) cancelModalSoalButton.addEventListener('click', closeSoalModal);
            
            // Tutup modal jika klik di luar area modal (overlay)
            if (modalSoal) {
                modalSoal.addEventListener('click', function(e) {
                    if (e.target === modalSoal) {
                        closeSoalModal();
                    }
                });
            }

            
            // (Opsional) Fungsi Hapus Data Soal (Simulasi Konfirmasi)
            document.querySelector('.data-soal-table tbody').addEventListener('click', function(e) {
                if (e.target.closest('.delete-btn')) {
                    // Konfirmasi sudah dipasang di tag <a> di PHP
                    // Aksi hapus akan dilanjutkan ke hapus_soal_aksi.php
                }
            });
        });
    </script>
</body>
</html>