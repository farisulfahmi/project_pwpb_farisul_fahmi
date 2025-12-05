<?php
session_start();

// Periksa apakah user sudah login dan memiliki role 'admin'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin | Ujian Online</title>
    <link rel="stylesheet" href="halaman_admin.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
    />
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
    </style>
  </head>
  <body>
    <div class="dashboard-wrapper">
      <aside class="sidebar">
        <div class="sidebar-header">
          <h2 class="main-logo-text">
            <?php echo htmlspecialchars($username); ?>
          </h2>
          <span class="user-role-header">Admin</span>
        </div>
        <nav class="sidebar-nav">
          <ul>
            <li>
              <a href="halaman_admin.php"
                ><i class="fas fa-tachometer-alt"></i> Dashboard</a
              >
            </li>
            <li>
              <a href="kelola_guru.php"
                ><i class="fas fa-user-tie"></i> Kelola Guru</a
              >
            </li>
            <li>
              <a href="kelola_siswa.php"
                ><i class="fas fa-user-graduate"></i> Kelola Siswa</a
              >
            </li>
            <li>
              <a href="kelola_ujian.php"
                ><i class="fas fa-list-alt"></i> Kelola Mapel</a
              >
            </li>
            <li>
              <a href="kelola_soal.php"
                ><i class="fas fa-book"></i> Kelola Soal</a
              >
            </li>
            <li>
              <a href="hasil_ujian.php"
                ><i class="fas fa-clipboard-check"></i> Hasil Ujian</a
              >
            </li>
            <li class="active">
              <a href="pengaturan.php"
                ><i class="fas fa-cogs"></i> Pengaturan</a
              >
            </li>
            <li class="logout">
              <a href="logout.php"
                ><i class="fas fa-sign-out-alt"></i> Logout</a
              >
            </li>
          </ul>
        </nav>
      </aside>

      <main class="main-content">
        <header class="topbar">
          <div class="topbar-left">
            <h1 class="page-title">Pengaturan Admin</h1>
            <span class="breadcrumb">Home / Pengaturan Admin</span>
          </div>
          <div class="topbar-right">
            <i class="fas fa-user-circle admin-icon"></i>
            <span>Administrator</span>
            <span class="topbar-username"
              ><?php echo htmlspecialchars($username); ?></span
            >
            <i class="fas fa-caret-down"></i>
          </div>
        </header>

        <div class="dashboard-body">
          <div class="settings-container">
            <h2 class="settings-title">Account Settings</h2>
            <hr />

            <section class="profile-section">
              <h3 class="section-heading">YOUR PROFILE</h3>

              <div class="info-group general-info">
                <h4 class="info-group-title">General Info</h4>
                <div class="profile-content">
                  <div class="profile-avatar-area">
                    <img
                      src="img/profil.png"
                      alt="Profile Avatar"
                      class="profile-avatar"
                    />
                    <div class="avatar-controls">
                      <button class="btn-icon" title="Change Image">
                        <i class="fas fa-redo"></i>
                      </button>
                      <button class="btn-icon" title="Remove Image">
                        <i class="fas fa-times"></i>
                      </button>
                    </div>
                  </div>

                  <form
                    action="update_profile.php"
                    method="POST"
                    class="general-info-form"
                  >
                    <div class="form-row">
                      <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input
                          type="text"
                          id="first_name"
                          name="first_name"
                          value="Farisul"
                          required
                        />
                      </div>
                      <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input
                          type="text"
                          id="last_name"
                          name="last_name"
                          value="Fahmi"
                          required
                        />
                      </div>
                    </div>

                    <div class="form-group email-group">
                      <label for="email">Your Email</label>
                      <input
                        type="email"
                        id="email"
                        name="email"
                        value="farisulfahmi294@gmail.com"
                        readonly
                      />
                      <a href="#" class="link-change-email">Change email</a>
                    </div>

                    <h4 class="info-group-title">Change password</h4>
                    <div class="form-row password-fields">
                      <div class="form-group">
                        <label for="current_password">Current password</label>
                        <input
                          type="password"
                          id="current_password"
                          name="current_password"
                          placeholder="*********"
                          required
                        />
                      </div>
                      <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input
                          type="password"
                          id="new_password"
                          name="new_password"
                          placeholder="*********"
                          required
                        />
                      </div>
                      <div class="form-group">
                        <label for="confirm_password">New Password</label>
                        <input
                          type="password"
                          id="confirm_password"
                          name="confirm_password"
                          placeholder="*********"
                          required
                        />
                      </div>
                    </div>

                    <div class="form-actions">
                      <button type="submit" class="btn btn-save">Save</button>
                    </div>
                  </form>
                </div>
              </div>
            </section>

            <section class="payment-section">
              <h3 class="section-heading-collapsible">
                PAYMENT DETAILS <i class="fas fa-chevron-down"></i>
              </h3>
              <div class="section-content-hidden"></div>
            </section>

            <section class="notifications-section">
              <h3 class="section-heading-collapsible">
                EMAIL NOTIFICATIONS <i class="fas fa-chevron-down"></i>
              </h3>
              <div class="section-content-hidden"></div>
            </section>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
