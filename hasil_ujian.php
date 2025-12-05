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
            <li class="active">
              <a href="hasil_ujian.php"
                ><i class="fas fa-clipboard-check"></i> Hasil Ujian</a
              >
            </li>
            <li>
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
            <h1 class="page-title">Hasil Ujian</h1>
            <span class="breadcrumb">Home / Hasil Ujian</span>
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
          <div class="top-action-bar">
            <button class="btn btn-success">
              <i class="fas fa-file-excel"></i> Export Excel
            </button>
            <button class="btn btn-primary">
              <i class="fas fa-print"></i> Print Rekap
            </button>
          </div>

          <div class="card filter-rekap-card">
            <div class="card-header blue-header">
              <h3 class="card-title">
                <i class="fas fa-filter"></i> Filter Rekap Ujian
              </h3>
            </div>
            <div class="card-body filter-controls-body">
              <div class="form-row filter-row">
                <div class="form-group filter-group-item">
                  <label for="filterKelas">Kelas</label>
                  <select id="filterKelas" class="form-control">
                    <option value="">Semua Kelas</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                  </select>
                </div>
                <div class="form-group filter-group-item">
                  <label for="filterMapel">Mata Pelajaran</label>
                  <select id="filterMapel" class="form-control">
                    <option value="">Semua Mapel</option>
                    <option value="MTK">Matematika</option>
                    <option value="BIN">Bahasa Indonesia</option>
                  </select>
                </div>
              </div>
              <div class="filter-actions-bottom">
                <button class="btn btn-apply">
                  <i class="fas fa-search"></i> Terapkan Filter
                </button>
                <button class="btn btn-reset-filter">
                  <i class="fas fa-redo"></i> Reset Filter
                </button>
              </div>
            </div>
          </div>

          <div class="card rekap-table-card">
            <div class="card-header green-header">
              <h3 class="card-title">
                <i class="fas fa-clipboard-list"></i> Rekap Hasil Ujian Per
                Kelas & Mata Pelajaran
              </h3>
            </div>
            <div class="card-body table-rekap-wrapper">
              <table class="data-rekap-table">
                <tbody>
                  <tr>
                    <td colspan="6" class="empty-table-message">
                      <i class="fas fa-chart-bar empty-icon"></i>
                      <p>Tidak ada data rekap hasil ujian</p>
                      <span
                        >Data rekap akan muncul setelah ada siswa yang
                        menyelesaikan ujian.</span
                      >
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Listener untuk tombol filter (Simulasi)
        const btnTerapkanFilter = document.querySelector(".btn-apply");
        const btnResetFilter = document.querySelector(".btn-reset-filter");
        const filterKelas = document.getElementById("filterKelas");
        const filterMapel = document.getElementById("filterMapel");
        const rekapTableBody = document.querySelector(
          ".data-rekap-table tbody"
        );

        if (btnTerapkanFilter) {
          btnTerapkanFilter.addEventListener("click", function () {
            const kelas = filterKelas.value || "Semua Kelas";
            const mapel = filterMapel.value || "Semua Mapel";

            alert(
              `Menerapkan filter:\nKelas: ${kelas}\nMata Pelajaran: ${mapel}\n(Simulasi: Data akan dimuat di sini.)`
            );

            // Di sini Anda akan melakukan permintaan data ke server (AJAX/Fetch)
          });
        }

        if (btnResetFilter) {
          btnResetFilter.addEventListener("click", function () {
            filterKelas.value = "";
            filterMapel.value = "";
            alert("Filter telah direset.");
          });
        }

        // Listener untuk tombol Export/Print (Simulasi)
        document
          .querySelector(".top-action-bar .btn-success")
          .addEventListener("click", function () {
            alert("Simulasi: Mengekspor rekap hasil ujian ke Excel.");
          });

        document
          .querySelector(".top-action-bar .btn-primary")
          .addEventListener("click", function () {
            alert("Simulasi: Mencetak rekap hasil ujian.");
          });
      });
    </script>
  </body>
</html>
