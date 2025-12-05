<?php
$db = mysqli_connect("localhost", "root", "", "db_ujian");
$tampil = mysqli_query($db, "SELECT * FROM siswa");
session_start();

// Periksa apakah user sudah login dan memiliki role 'admin'
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = 'Admin'; // Menggunakan Admin untuk tampilan di sidebar

// Anda tidak memerlukan data statistik di halaman ini, tapi variabelnya dibiarkan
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
    <title>Kelola Guru | Ujian Online</title>
    <link rel="stylesheet" href="halaman_admin.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS untuk Modal (Pop-up Form) */

/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1000; /* Sit on top */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    padding-top: 60px;
}

/* Modal Content/Box */
.modal-content {
    background-color: #fefefe;
    margin: 5% auto; /* 5% from the top and centered */
    padding: 20px;
    border: 1px solid #888;
    width: 80%; /* Could be more or less, depending on screen size */
    max-width: 500px; /* Max width for a nice form */
    border-radius: 8px;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

/* The Close Button */
.close-btn {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close-btn:hover,
.close-btn:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}

/* Form Styling within Modal */
.modal-content h2 {
    color: #333;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.form-group input[type="text"],
.form-group input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box; /* Important for padding/width calculation */
}

.submit-btn {
    background-color: #28a745;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
    width: 100%;
    margin-top: 10px;
}

.submit-btn:hover {
    background-color: #1e7e34;
}

/* CSS Notifikasi */
.notif-box {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
    font-weight: bold;
}

.notif-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.notif-error {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
}

/* Menggunakan class yang sama untuk tombol tutup edit untuk konsistensi */
.close-btn-edit {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close-btn-edit:hover,
.close-btn-edit:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}
/* ... CSS Modal yang sudah ada ... */

.submit-btn:hover {
    background-color: #1e7e34;
}

/* --- TAMBAHKAN CSS NOTIFIKASI INI --- */
.notif-box {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
    font-weight: bold;
}

.notif-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.notif-error {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
}

/* --- PASTIKAN TOMBOL TUTUP EDIT BERFUNGSI --- */
/* Menggunakan class 'close-btn' yang sudah ada, atau definisikan close-btn-edit */
/* Saya akan mendefinisikan close-btn-edit agar sesuai dengan ID Anda */
.close-btn-edit {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close-btn-edit:hover,
.close-btn-edit:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}

    </style>
</head>
    </style>
</head>
<body>

    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2 class="main-logo-text"><?php echo htmlspecialchars($username); ?></h2>
                <span class="user-role-header"><?php echo $role; ?></span>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="halaman_admin.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="kelola_guru.php"><i class="fas fa-user-tie"></i> Kelola Guru</a></li>
                    <li class="active"><a href="kelola_siswa.php"><i class="fas fa-user-graduate"></i> Kelola Siswa</a></li>
                    <li><a href="kelola_ujian.php"><i class="fas fa-list-alt"></i> Kelola Mapel</a></li>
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
                    <h1 class="page-title">Kelola Siswa</h1>
                    <span class="breadcrumb">Home / Kelola Siswa</span>
                </div>
                <div class="topbar-right">
                    <i class="fas fa-user-circle admin-icon"></i>
                    <span>Administrator</span>
                    <span class="topbar-username"><?php echo htmlspecialchars($username); ?></span> 
                    <i class="fas fa-caret-down"></i>
                </div>
            </header>

            <div class="dashboard-body">
                <?php
    // Tampilkan pesan sukses jika ada
    if (isset($_SESSION['pesan_sukses'])) {
        echo '<div class="notif-box notif-success">' . $_SESSION['pesan_sukses'] . '</div>';
        unset($_SESSION['pesan_sukses']); // Hapus pesan setelah ditampilkan
    }

    // Tampilkan pesan error jika ada
    if (isset($_SESSION['pesan_error'])) {
        echo '<div class="notif-box notif-error">' . $_SESSION['pesan_error'] . '</div>';
        unset($_SESSION['pesan_error']); // Hapus pesan setelah ditampilkan
    }
    ?>
                <div class="data-management-container">

                    <div class="action-header">
                        <a href="#" id="btnTambahGuru" class="add-button">
                           <i class="fas fa-plus-circle"></i> Tambah Data Siswa
                        </a>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Password (Hashed)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php while($tmp = mysqli_fetch_assoc($tampil)): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= htmlspecialchars($tmp['username']); ?></td>
                                        <td><span class="password-hashed"><?= substr(htmlspecialchars($tmp['password']), 0, 30); ?>...</span></td>
                                        <td class="action-icons">
                                            <a href="edit_siswa.php?id=<?= $tmp['id']; ?>" class="action-btn edit-btn" title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <a href="delete_siswa.php?id=<?= $tmp['id']; ?>" class="action-btn delete-btn" title="Delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php if(mysqli_num_rows($tampil) == 0): ?>
                            <p class="empty-data-message">Belum ada data Siswa.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div id="modalTambahGuru" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h2><i class="fas fa-plus-circle"></i> Tambah Data Siswa</h2>
        
        <form action="proses_tambah_siswa.php" method="POST" id="formTambahGuru">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="submit-btn" id="submitGuruBtn" name="btn_tambah_data_guru">Simpan Data</button>
        </form>
    </div>
</div>

    <div id="modalEditGuru" class="modal">
    <div class="modal-content">
        <span class="close-btn-edit" id="closeEdit">&times;</span>
        <h2><i class="fas fa-pencil-alt"></i> Edit Data Siswa</h2>
        
        <form action="proses_edit_guru.php" method="POST" id="formEditGuru">
            <input type="hidden" id="edit_id" name="id"> 
            
            <div class="form-group">
                <label for="edit_username">Username:</label>
                <input type="text" id="edit_username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="edit_password">Password Baru (Kosongkan jika tidak ingin diubah):</label>
                <input type="password" id="edit_password" name="password_baru">
            </div>
            <div class="form-group">
                <label for="edit_confirm_password">Konfirmasi Password Baru:</label>
                <input type="password" id="edit_confirm_password" name="confirm_password_baru">
            </div>
            
            <p id="edit-password-match-error" style="color: red; display: none; margin-top: 10px;">Password baru tidak cocok!</p>
            <button type="submit" class="submit-btn" id="submitEditGuruBtn" name="btn_edit_data_guru">Simpan Perubahan</button>
        </form>
    </div>
</div>
        </main>
    </div>

    <script>
    // Dapatkan elemen modal TAMBAH
    var modal = document.getElementById("modalTambahGuru");
    var btn = document.getElementById("btnTambahGuru");
    var span = document.getElementsByClassName("close-btn")[0];
    var password = document.getElementById("password");
    var confirmPassword = document.getElementById("confirm_password");
    var form = document.getElementById("formTambahGuru");
    var errorMsg = document.getElementById("password-match-error");
    var submitBtn = document.getElementById("submitGuruBtn");

    // Ketika user mengklik tombol, buka modal TAMBAH
    btn.onclick = function(e) {
        e.preventDefault(); 
        modal.style.display = "block";
    }

    // Ketika user mengklik <span> (x), tutup modal TAMBAH
    span.onclick = function() {
        modal.style.display = "none";
        form.reset(); 
        errorMsg.style.display = 'none';
        submitBtn.disabled = false;
    }

    // Ketika user mengklik di luar modal, tutup modal TAMBAH
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
            form.reset();
            errorMsg.style.display = 'none';
            submitBtn.disabled = false;
        }
    }

    // Validasi Password Match sebelum submit TAMBAH
    form.onsubmit = function(e) {
        if (password.value !== confirmPassword.value) {
            e.preventDefault();
            errorMsg.style.display = 'block';
            submitBtn.disabled = true; 
            return false;
        }
        return true; 
    };
    
    // Periksa kesesuaian password saat input berubah TAMBAH
    confirmPassword.onkeyup = function() {
        if (password.value !== confirmPassword.value) {
            errorMsg.style.display = 'block';
            submitBtn.disabled = true;
        } else {
            errorMsg.style.display = 'none';
            submitBtn.disabled = false;
        }
    };
    
    password.onkeyup = function() {
        if (password.value !== confirmPassword.value && confirmPassword.value !== "") {
             errorMsg.style.display = 'block';
             submitBtn.disabled = true;
        } else {
             errorMsg.style.display = 'none';
             submitBtn.disabled = false;
        }
    };

    // --- Logika untuk Modal Edit Guru ---

    var modalEdit = document.getElementById("modalEditGuru");
    var closeEditBtn = document.getElementById("closeEdit");
    var formEdit = document.getElementById("formEditGuru");
    var editPassword = document.getElementById("edit_password");
    var editConfirmPassword = document.getElementById("edit_confirm_password");
    var editErrorMsg = document.getElementById("edit-password-match-error");
    var submitEditBtn = document.getElementById("submitEditGuruBtn");

    // 1. Pasang event listener pada semua tombol edit
    var editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Ambil ID dari URL tombol edit
            var href = this.getAttribute('href');
            var urlParams = new URLSearchParams(href.split('?')[1]);
            var id = urlParams.get('id');

            // DEBUGGING: Untuk memastikan ID terambil
            // console.log("Edit ID:", id); 
            
            // 2. Kirim permintaan AJAX untuk mengambil data
            fetch('get_guru_data.php?id=' + id)
                .then(response => {
                    // DEBUGGING: Cek apakah response OK (status 200)
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    // DEBUGGING: Cek data yang diterima
                    // console.log("Data diterima:", data);
                    
                    if (data.status === 'success') {
                        // 3. Isi form dengan data yang didapat
                        document.getElementById('edit_id').value = data.id;
                        document.getElementById('edit_username').value = data.username;
                        
                        // Kosongkan field password baru
                        editPassword.value = '';
                        editConfirmPassword.value = '';
                        editErrorMsg.style.display = 'none';
                        submitEditBtn.disabled = false;
                        
                        // Tampilkan modal
                        modalEdit.style.display = "block";
                    } else {
                        alert("Gagal memuat data guru: " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                    alert("Terjadi kesalahan saat mengambil data guru. Cek console untuk detail.");
                });
        });
    });

    // 4. Logika penutupan Modal Edit
    closeEditBtn.onclick = function() {
        modalEdit.style.display = "none";
        formEdit.reset();
    }

    // Ketika user mengklik di luar modal, tutup modal edit
    window.onclick = function(event) {
        if (event.target == modalEdit) {
            modalEdit.style.display = "none";
            formEdit.reset();
        }
    }

    // 5. Validasi Password Match pada Modal Edit
    formEdit.onsubmit = function(e) {
        // Hanya validasi jika user mengisi field password baru
        if (editPassword.value !== '' || editConfirmPassword.value !== '') {
            if (editPassword.value !== editConfirmPassword.value) {
                e.preventDefault(); 
                editErrorMsg.style.display = 'block';
                return false;
            }
        }
        return true; // Lanjutkan submit ke proses_edit_guru.php
    };
    
    // Pengecekan real-time pada modal edit
    editConfirmPassword.onkeyup = editPassword.onkeyup = function() {
        if (editPassword.value !== editConfirmPassword.value && editConfirmPassword.value !== '') {
            editErrorMsg.style.display = 'block';
            submitEditBtn.disabled = true;
        } else {
            editErrorMsg.style.display = 'none';
            submitEditBtn.disabled = false;
        }
    };
    
</script>

</body>
</html>

