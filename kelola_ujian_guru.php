<?php
session_start();
// --- START: Konfigurasi Koneksi Database ---
$host = "localhost";
$user = "root"; 
$password = ""; 
$database = "db_ujian";

// Buat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
// --- END: Konfigurasi Koneksi Database ---


// --- START: Cek Otentikasi dan Role ---
// Periksa apakah user sudah login dan memiliki role 'guru'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
// --- END: Cek Otentikasi dan Role ---


// --- START: LOGIKA MENAMPILKAN DATA MAPEL ---
// PERUBAHAN DI SINI: Mengubah DESC menjadi ASC agar urutan data sesuai DB (Terlama ke Terbaru)
$query_mapel = "SELECT * FROM mapel ORDER BY tgl_dibuat ASC";
$result_mapel = mysqli_query($koneksi, $query_mapel);

$mapel_data = [];
if ($result_mapel) {
    while ($row = mysqli_fetch_assoc($result_mapel)) {
        $mapel_data[] = $row;
    }
}
$is_empty = empty($mapel_data); // Cek apakah data kosong
// --- END: LOGIKA MENAMPILKAN DATA MAPEL ---

// --- START: LOGIKA PROSES TAMBAH MAPEL (Diintegrasikan di file yang sama) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_tambah_mapel'])) {
    
    // Ambil dan bersihkan data input
    $kode_mapel = mysqli_real_escape_string($koneksi, $_POST['kode_mapel']);
    $nama_mapel = mysqli_real_escape_string($koneksi, $_POST['nama_mapel']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_mapel']);
    $tgl_dibuat = date("Y-m-d H:i:s");

    // Validasi sederhana (pastikan kolom wajib terisi)
    if (empty($kode_mapel) || empty($nama_mapel)) {
        // PERBAIKAN: Mengarahkan kembali ke kelola_mapel.php, bukan kelola_ujian_guru.php
        header("Location: kelola_mapel.php?status=gagal&error=" . urlencode("Kode Mapel dan Nama Mapel wajib diisi."));
        exit();
    }

    // Query untuk memasukkan data
    $query = "INSERT INTO mapel (kode_mapel, nama_mapel, deskripsi, tgl_dibuat) 
              VALUES ('$kode_mapel', '$nama_mapel', '$deskripsi', '$tgl_dibuat')";

    if (mysqli_query($koneksi, $query)) {
        // PERBAIKAN: Mengarahkan kembali ke kelola_mapel.php, bukan kelola_ujian_guru.php.php
        header("Location: kelola_mapel.php?status=sukses");
        exit();
    } else {
        // PERBAIKAN: Mengarahkan kembali ke kelola_mapel.php, bukan kelola_ujian_guru.php.php
        header("Location: kelola_mapel.php?status=gagal&error=" . urlencode(mysqli_error($koneksi)));
        exit();
    }
}
// --- END: LOGIKA PROSES TAMBAH MAPEL ---

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mapel | Ujian Online</title>
    <link rel="stylesheet" href="halaman_guru.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Styling Umum untuk Konten Mapel */
        .mapel-container {
            padding: 20px;
            background-color: #f7f7f7;
            min-height: 80vh;
        }

        /* Tombol Aksi di Kanan Atas */
        .action-buttons-mapel {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 15px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: background-color 0.3s;
            font-size: 14px;
        }

        .btn i {
            margin-right: 5px;
        }

        .btn-import-csv {
            background-color: #28a745; /* Hijau */
        }

        .btn-import-csv:hover {
            background-color: #1e7e34;
        }

        .btn-tambah-mapel {
            background-color: #007bff; /* Biru */
            cursor: pointer; /* Menandakan ini adalah tombol yang bisa diklik */
        }

        .btn-tambah-mapel:hover {
            background-color: #0056b3;
        }

        /* Kotak Informasi */
        .info-box {
            background-color: #e6f0ff; /* Biru muda */
            border: 1px solid #b3d9ff;
            padding: 20px;
            border-radius: 8px;
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            color: #004085;
        }

        .info-icon {
            font-size: 24px;
            color: #007bff;
        }

        .info-content {
            flex-grow: 1;
        }

        .info-title {
            font-size: 16px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 10px;
        }

        .info-details-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .info-details-row p {
            flex: 1;
            margin: 0;
            padding-right: 20px;
        }

        .info-details-row strong {
            font-weight: 600;
            color: #004085;
        }

        .link-download {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
        }

        .link-download:hover {
            text-decoration: underline;
        }

        /* Styling Tabel */
        .table-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th, .data-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        .data-table th {
            background-color: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
        }

        /* Data Kosong Placeholder */
        .empty-data {
            text-align: center;
            padding: 50px 0;
            color: #999;
            font-size: 16px;
        }

        .empty-icon {
            font-size: 40px;
            color: #ccc;
            margin-bottom: 10px;
        }

        .empty-data p {
            margin: 5px 0;
        }

        /* Styling Tombol Aksi di dalam Tabel */
        .btn-action {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 4px;
            margin-right: 5px;
            font-size: 12px;
            text-decoration: none;
            color: white;
        }

        .btn-action.edit {
            background-color: #ffc107; /* Kuning/Edit */
        }

        .btn-action.delete {
            background-color: #dc3545; /* Merah/Hapus */
        }

        /* --- MODAL STYLING --- */

        .modal-overlay {
            display: none; 
            position: fixed;
            z-index: 1000; 
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5); 
        }

        .modal-content {
            background-color: #fefefe;
            margin: 10% auto; 
            padding: 20px;
            border-radius: 8px;
            width: 450px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .close-btn {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close-btn:hover,
        .close-btn:focus {
            color: #000;
            text-decoration: none;
        }

        .form-group-modal {
            margin-bottom: 20px;
        }

        .form-group-modal label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-group-modal input[type="text"],
        .form-group-modal textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .form-group-modal small {
            display: block;
            margin-top: 5px;
            color: #999;
            font-size: 12px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            padding-top: 15px;
            gap: 10px;
        }

        .btn-cancel {
            background-color: #ccc;
            color: #333;
        }

        .btn-cancel:hover {
            background-color: #bbb;
        }

        .btn-submit-mapel {
            background-color: #007bff; 
        }

        .btn-submit-mapel:hover {
            background-color: #0056b3;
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
                    <li class="active"><a href="#"><i class="fas fa-list-alt"></i> Kelola Mapel</a></li>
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
                    <h1 class="page-title">Kelola Mapel</h1>
                    <span class="breadcrumb">Home / Kelola Mapel</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Guru</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="dashboard-body">
                <div class="mapel-container">
                <div class="action-buttons-mapel">
                    <a href="import_csv.php" class="btn btn-import-csv">
                        <i class="fas fa-file-import"></i> Import CSV
                    </a>
                    <button type="button" class="btn btn-tambah-mapel" id="openModalBtn">
                        <i class="fas fa-plus"></i> Tambah Mapel
                    </button>
                </div>

                <div class="info-box">
                    <i class="fas fa-info-circle info-icon"></i>
                    <div class="info-content">
                        <h4 class="info-title">Informasi Mata Pelajaran</h4>
                        <div class="info-details-row">
                            <p><strong>Kode Mapel:</strong> identifikasi singkat (contoh: MTK, BIN, BIG)</p>
                            <p><strong>ID Mapel:</strong> digunakan saat Import soal dari Excel</p>
                            <p><strong>Import CSV:</strong> tambah banyak mapel sekaligus</p>
                        </div>
                        <div class="info-details-row">
                            <p><strong>Nama Mapel:</strong> nama lengkap mata pelajaran</p>
                            <p><strong>Deskripsi:</strong> penjelasan tambahan (opsional)</p>
                            <p><strong>Template:</strong> <a href="download_template.csv" class="link-download">Download Template</a></p>
                        </div>
                    </div>
                </div>

                <div class="table-card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Mapel</th>
                                <th>Nama Mata Pelajaran</th>
                                <th>Deskripsi</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($is_empty) {
                                // ... Kode tampilan data kosong ...
                            } else {
                                $no = 1;
                                foreach ($mapel_data as $mapel) {
                                    // PERBAIKAN: Cek ID mapel. Gunakan 'id_mapel' jika ada, atau 'id' jika tabel lama
                                    $mapel_id = $mapel['id_mapel'] ?? ($mapel['id_mapel'] ?? 0); // Menggunakan operator Null Coalescing PHP 7+

                                    echo '<tr>';
                                    echo '<td>' . $no++ . '</td>';
                                    echo '<td>' . htmlspecialchars($mapel['kode_mapel']) . '</td>';
                                    echo '<td>' . htmlspecialchars($mapel['nama_mapel']) . '</td>';
                                    echo '<td>' . htmlspecialchars($mapel['deskripsi']) . '</td>';
                                    echo '<td>' . htmlspecialchars(date('d M Y', strtotime($mapel['tgl_dibuat']))) . '</td>';
                                    echo '<td>
                                            <a href="edit_mapel.php?id=' . $mapel_id . '" class="btn-action edit" title="Edit"><i class="fas fa-edit"></i></a>
                                            <a href="hapus_mapel_guru.php?id=' . $mapel_id . '" class="btn-action delete" title="Hapus" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>
                                           </td>';
                                    echo '</tr>';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
            </div>
        </main>
    </div>

    <div id="tambahMapelModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Mata Pelajaran Baru</h3>
                <span class="close-btn">&times;</span>
            </div>
            <form action="proses_tambah_mapel.php" method="POST" class="modal-form"> 
                <div class="form-group-modal">
                    <label for="kode_mapel">Kode Mapel *</label>
                    <input type="text" id="kode_mapel" name="kode_mapel" placeholder="Contoh: FIQH 7" maxlength="10" required>
                    <small>Kode singkat (maksimal 10 karakter)</small>
                </div>
                <div class="form-group-modal">
                    <label for="nama_mapel">Nama Mata Pelajaran *</label>
                    <input type="text" id="nama_mapel" name="nama_mapel" placeholder="Fiqh" required>
                </div>
                <div class="form-group-modal">
                    <label for="deskripsi_mapel">Deskripsi</label>
                    <textarea id="deskripsi_mapel" name="deskripsi_mapel" rows="3" placeholder="Ujian akhir semester Fiqh"></textarea>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" id="batalTambahMapel">Batal</button>
                    <button type="submit" name="submit_tambah_mapel" class="btn btn-submit-mapel">Simpan Mapel</button> 
                </div>
            </form>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ambil elemen modal
        var modal = document.getElementById('tambahMapelModal');
        
        // Ambil tombol yang membuka modal (Menggunakan ID untuk kepastian)
        var btnOpen = document.getElementById('openModalBtn');
        
        // Ambil elemen <span> (tombol tutup "x")
        var btnClose = document.querySelector('.close-btn');
        
        // Ambil tombol Batal
        var btnCancel = document.getElementById('batalTambahMapel');

        // Fungsi untuk membuka modal saat tombol "Tambah Mapel" diklik
        if(btnOpen) {
            btnOpen.addEventListener('click', function(e) {
                e.preventDefault(); 
                modal.style.display = "block";
            });
        }

        // Fungsi untuk menutup modal saat tombol "x" diklik
        if(btnClose) {
            btnClose.addEventListener('click', function() {
                modal.style.display = "none";
            });
        }

        // Fungsi untuk menutup modal saat tombol "Batal" diklik
        if(btnCancel) {
            btnCancel.addEventListener('click', function() {
                modal.style.display = "none";
            });
        }
        
        // Fungsi untuk menutup modal saat user mengklik di luar modal
        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        });
        
        // Secara otomatis tutup modal setelah sukses
        <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            // Tidak perlu menutup modal karena halaman sudah di-refresh (redirect)
        <?php endif; ?>
    });
    </script>

</body>
</html>