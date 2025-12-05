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
      /* Styling untuk Konten Utama */
      .dashboard-body {
        padding: 20px;
      }

      .settings-container {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      }

      .settings-title {
        font-size: 24px;
        font-weight: 300;
        color: #333;
        margin-bottom: 5px;
      }

      hr {
        border: none;
        height: 1px;
        background-color: #eee;
        margin-bottom: 20px;
      }

      /* Styling Bagian Profil */
      .section-heading {
        font-size: 14px;
        color: #888;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 5px;
        border-bottom: 1px solid #eee;
      }

      .info-group-title {
        font-size: 18px;
        font-weight: 400;
        color: #444;
        margin-bottom: 25px;
      }

      /* Tata Letak Info Umum */
      .profile-content {
        display: flex;
        gap: 40px;
      }

      .profile-avatar-area {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        padding-top: 10px;
      }

      .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
        border: 3px solid #f0f0f0;
      }

      .avatar-controls {
        display: flex;
        gap: 5px;
      }

      .btn-icon {
        background: none;
        border: 1px solid #ddd;
        color: #888;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        cursor: pointer;
        transition: background 0.3s;
      }

      .btn-icon:hover {
        background-color: #f5f5f5;
      }

      /* Tata Letak Form */
      .general-info-form {
        flex-grow: 1;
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
        font-size: 14px;
        color: #555;
        font-weight: 600;
      }

      .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
        font-size: 15px;
      }

      .form-group input[readonly] {
        background-color: #f9f9f9;
        color: #777;
      }

      /* Styling Email Group */
      .email-group {
        max-width: 66.66%; /* Agar lebar field sama dengan dua field di atas */
        margin-bottom: 30px;
      }

      .email-group input {
        width: calc(100% - 100px); /* Beri ruang untuk tombol/link */
        display: inline-block;
      }

      .link-change-email {
        color: #ff6b81; /* Warna merah muda dari tombol Save */
        margin-left: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
      }

      .link-change-email:hover {
        text-decoration: underline;
      }

      /* Styling Tombol Save */
      .form-actions {
        margin-top: 25px;
        text-align: left;
      }

      .btn-save {
        background-color: #ff6b81;
        color: white;
        padding: 10px 30px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        transition: background-color 0.3s;
      }

      .btn-save:hover {
        background-color: #e55a71;
      }

      /* Styling Bagian Collapsible (Optional: Payment & Notifications) */
      .section-heading-collapsible {
        font-size: 14px;
        color: #888;
        font-weight: 600;
        padding: 15px 0;
        border-top: 1px solid #eee;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .section-content-hidden {
        /* Atur agar konten tersembunyi secara default, bisa diaktifkan dengan JavaScript */
        display: none;
        padding: 10px 0;
      }
      /* --- Tambahan/Perubahan CSS untuk Logo User --- */

/* Tata Letak Logo/Avatar */
.user-logo-container {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background-color: #f0f0f0; /* Latar belakang abu-abu terang */
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 10px;
    border: 3px solid #ddd;
}

.default-user-logo {
    font-size: 60px; /* Ukuran Ikon User */
    color: #a0a0a0; /* Warna ikon user abu-abu */
}

/* Hapus atau non-aktifkan CSS profile-avatar lama */
.profile-avatar {
    /* width: 100px; */
    /* height: 100px; */
    /* border-radius: 50%; */
    /* object-fit: cover; */
    /* margin-bottom: 10px; */
    /* border: 3px solid #f0f0f0; */
    display: none; /* Sembunyikan jika Anda hanya menggunakan ikon */
}

/* ... CSS lainnya dari respons sebelumnya tetap berlaku ... */

.btn-password-change {
    /* Ganti warna Tombol Ubah Password menjadi Kuning/Orange */
    background-color: #ffc107; 
    color: #212529; 
    padding: 10px 20px;
    font-weight: 600;
    box-shadow: 0 2px 4px rgba(255, 193, 7, 0.4);
}

.btn-password-change:hover {
    background-color: #e0a800; 
}

.btn-save {
    background-color: #007bff; 
    color: white;
    padding: 10px 25px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s;
}

.btn-save:hover {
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
                    <li><a href="kelola_ujian_guru.php"><i class="fas fa-list-alt"></i> Kelola Mapel</a></li>
                    <li><a href="kelola_soal_guru.php"><i class="fas fa-book"></i> Kelola Soal</a></li>
                    <li><a href="kelola_ujian_guruu.php"><i class="fas fa-file-alt"></i> Kelola Ujian</a></li>
                    <li><a href="hasil_ujian_guru.php"><i class="fas fa-clipboard-check"></i> Hasil Ujian</a></li>
                    <li class="active"><a href="#"><i class="fas fa-cogs"></i> Pengaturan</a></li>
                    <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">Pengaturan</h1>
                    <span class="breadcrumb">Home / Pengaturan</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Guru</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="dashboard-body">
              <div class="settings-container">
    <h2 class="settings-title"><i class="fas fa-cogs"></i> Pengaturan Akun</h2>
    <hr>

    <div class="info-group-title"><i class="fas fa-user-edit"></i> Edit Profil Guru</div>

    <div class="profile-content">
        <div class="profile-avatar-area">
            <div class="user-logo-container">
                <i class="fas fa-user-circle default-user-logo"></i>
            </div>
            <div class="avatar-controls">
                <button class="btn-icon" title="Unggah Foto"><i class="fas fa-upload"></i></button>
                <button class="btn-icon" title="Hapus Foto"><i class="fas fa-trash-alt"></i></button>
            </div>
            <p style="font-size: 12px; color: #888; margin-top: 10px;">Max 2MB (JPG/PNG)</p>
        </div>

        <form class="general-info-form" action="update_profile.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" 
                           value="<?php echo htmlspecialchars($username); ?>" required>
                </div>
            </div>

            
            <div class="form-actions">
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <br><br>
    <hr>
    
    <div class="info-group-title" style="margin-top: 30px;"><i class="fas fa-lock"></i> Ubah Password</div>
    
    <form class="general-info-form" style="max-width: 650px;" action="update_password.php" method="POST">
        <div class="form-group">
            <label for="password_lama">Password Lama *</label>
            <input type="password" id="password_lama" name="password_lama" required>
        </div>

        <div class="form-group">
            <label for="password_baru">Password Baru *</label>
            <input type="password" id="password_baru" name="password_baru" required>
            <small class="form-text text-muted" style="color: #999; font-size: 13px;">Minimal 6 karakter</small>
        </div>

        <div class="form-group">
            <label for="konfirmasi_password">Konfirmasi Password Baru *</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>
        </div>
        
        <div class="form-actions" style="text-align: right;">
            <button type="submit" class="btn-save btn-password-change"><i class="fas fa-key"></i> Ubah Password</button>
        </div>
    </form>
</div>
            </div>
        </main>
    </div>

</body>
</html>