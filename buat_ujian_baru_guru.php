<?php
session_start();

// Periksa apakah user sudah login dan memiliki role 'guru'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// --- Koneksi Database dan Query ---
$servername = "localhost";
$db_username = "root"; 
$db_password = ""; 
$dbname = "db_ujian";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Query untuk mengambil Mata Pelajaran yang memiliki Soal terkait.
$sql_mapel = "SELECT DISTINCT 
                m.id_mapel, 
                m.nama_mapel 
              FROM 
                mapel m
              JOIN 
                soal s ON m.id_mapel = s.id_mapel
              ORDER BY 
                m.nama_mapel ASC";

$result_mapel = $conn->query($sql_mapel);

$mapel_dengan_soal = [];
if ($result_mapel->num_rows > 0) {
    while($row = $result_mapel->fetch_assoc()) {
        $mapel_dengan_soal[] = $row;
    }
}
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
        
.form-container {
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    margin-top: 20px;
}

.form-container h2 {
    margin-top: 0;
    margin-bottom: 25px;
    font-size: 1.8rem;
    color: #333;
}

.form-row {
    display: flex;
    gap: 30px; 
    margin-bottom: 20px;
}

.form-group {
    flex: 1; 
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 5px;
    color: #555;
}

.form-group input[type="text"],
.form-group input[type="datetime-local"],
.form-group select {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 1rem;
    width: 100%;
    box-sizing: border-box; 
}

.form-info-text {
    font-size: 0.85rem;
    color: #888;
    margin-top: 5px;
}

.durasi-info {
    padding: 10px;
    border: 1px solid #e0e0e0;
    background-color: #f7f7f7;
    border-radius: 4px;
    font-size: 1rem;
    color: #333;
    font-weight: 500;
}

.info-box {
    display: flex;
    align-items: flex-start;
    padding: 15px;
    margin-top: 30px;
    background-color: #d9edf7; 
    border: 1px solid #bce8f1; 
    color: #31708f; 
    border-radius: 4px;
}

.info-box i.fa-info-circle {
    font-size: 1.5rem;
    margin-right: 15px;
    margin-top: 2px;
}

.info-box strong {
    display: block;
    margin-bottom: 5px;
}

.info-box ul {
    margin: 5px 0 0 0;
    padding-left: 20px;
    list-style-type: disc;
    font-size: 0.95rem;
}

.form-actions {
    margin-top: 30px;
    text-align: right;
    border-top: 1px solid #eee; 
    padding-top: 20px;
}

.btn-simpan-ujian {
    background-color: #007bff; 
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
}

.btn-simpan-ujian i {
    margin-right: 8px;
}

.btn-kembali {
    background-color: #6c757d; 
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    text-decoration: none;
    margin-right: 20px; 
}

.btn-kembali i {
    margin-right: 5px;
}

@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 0;
    }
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
                    <li class="active"><a href="kelola_ujian_guruu.php"><i class="fas fa-file-alt"></i> Kelola Ujian</a></li>
                    <li><a href="hasil_ujian_guru.php"><i class="fas fa-clipboard-check"></i> Hasil Ujian</a></li>
                    <li><a href="pengaturan_guru.php"><i class="fas fa-cogs"></i> Pengaturan</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
    <div class="topbar-left">
        <h1 class="page-title">Buat Ujian Baru</h1> 
        </div>
    <div class="topbar-right">
        <a href="kelola_ujian_guruu.php" class="btn-kembali">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <i class="fas fa-user-circle admin-icon"></i>
        <span>Guru</span>
        <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span>
        <i class="fas fa-caret-down"></i>
    </div>
</header>

    <div class="dashboard-body">
        <div class="dashboard-body">
    <div class="form-container">
        
    <h2>Buat Ujian Baru</h2>
        
    <form action="proses_buat_ujian.php" method="POST" class="form-ujian">
            
        <div class="form-row">
            <div class="form-group half">
    <label for="mapel">Mata Pelajaran *</label>
    <select id="mapel" name="id_mapel" required>
        <option value="">Pilih Mata Pelajaran</option>
        
        <?php 
        foreach ($mapel_dengan_soal as $mapel) {
            echo '<option value="' . htmlspecialchars($mapel['id_mapel']) . '">' 
                 . htmlspecialchars($mapel['nama_mapel']) 
                 . '</option>';
        }
        ?>
        
    </select>
</div>
                <div class="form-group half">
                    <label for="waktu_mulai">Waktu Mulai *</label>
                    <input type="datetime-local" id="waktu_mulai" name="waktu_mulai" value="2025-11-07T13:54" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group half">
                    <label for="kelas">Kelas Target</label>
                    <select id="kelas" name="kelas">
                        <option value="">Semua Kelas</option>
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>
                    <p class="form-info-text">Pilih kelas tertentu atau biarkan kosong untuk semua kelas</p>
                </div>
                <div class="form-group half">
                    <label for="waktu_selesai">Waktu Selesai *</label>
                    <input type="datetime-local" id="waktu_selesai" name="waktu_selesai" value="2025-11-07T14:54" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group half">
                    <label for="judul">Judul Ujian *</label>
                    <input type="text" id="judul" name="judul" placeholder="Contoh: Ujian Matematika Kelas X - Semester 1" required>
                </div>
                <div class="form-group half">
                    <label for="durasi">Durasi Otomatis</label>
                    <div class="durasi-info" id="durasi_display">
                        1 jam 0 menit (60 menit) 
                    </div>
                    <p class="form-info-text">Durasi dihitung otomatis dari selisih waktu mulai dan selesai</p>
                </div>
            </div>
            
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <div class="info-text">
                    <strong>Informasi:</strong>
                    <ul>
                        <li>Pilih kelas tertentu untuk membatasi ujian hanya untuk kelas tersebut.</li>
                        <li>Biarkan "Semua Kelas" untuk ujian yang dapat diakses semua siswa.</li>
                        <li>Durasi dihitung otomatis dari waktu mulai dan selesai.</li>
                    </ul>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-simpan-ujian">
                    <i class="fas fa-save"></i> Simpan Ujian
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mulaiInput = document.getElementById('waktu_mulai');
        const selesaiInput = document.getElementById('waktu_selesai');
        const durasiDiv = document.getElementById('durasi_display');

        function hitungDurasi() {
            const mulai = new Date(mulaiInput.value);
            const selesai = new Date(selesaiInput.value);
            
            if (mulaiInput.value && selesaiInput.value && selesai > mulai) {
                const diffMs = selesai.getTime() - mulai.getTime();
                const diffMins = Math.floor(diffMs / 60000);
                
                const hours = Math.floor(diffMins / 60);
                const minutes = diffMins % 60;
                
                durasiDiv.textContent = `${hours} jam ${minutes} menit (${diffMins} menit)`;
            } else {
                durasiDiv.textContent = `0 jam 0 menit (0 menit)`;
            }
        }

        mulaiInput.addEventListener('change', hitungDurasi);
        selesaiInput.addEventListener('change', hitungDurasi);
        
        hitungDurasi(); 
    });
</script>
            </div>
        </main>
    </div>

</body>
</html>