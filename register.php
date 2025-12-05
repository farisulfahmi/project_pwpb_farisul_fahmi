<?php
require 'config.php';

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $pass = $_POST['password'];
    $cpass = $_POST['confirm'];
    $role = $_POST['role'];

    // Cek apakah username sudah ada
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek_user) > 0){
        $error = "Username sudah terdaftar!";
    } 
    // Cek konfirmasi password
    elseif($pass != $cpass){
        $error = "Konfirmasi password tidak sama!";
    } 
    // Jika semua lolos
    else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        // Masukkan ke tabel users
        $insert_users = mysqli_query($koneksi, "INSERT INTO users(username, password, role) 
            VALUES('$username', '$hashed', '$role')");

        // Masukkan ke tabel sesuai role
        if($role == "guru"){
            $insert_role = mysqli_query($koneksi, "INSERT INTO guru(username, password)
                VALUES('$username', '$hashed')");
        } else {
            // Default role adalah siswa jika bukan guru
            $insert_role = mysqli_query($koneksi, "INSERT INTO siswa(username, password)
                VALUES('$username', '$hashed')");
        }

        // Cek apakah berhasil di-insert
        if($insert_users && $insert_role){
             // Jika berhasil, arahkan ke login
             header("Location: login.php");
             exit;
        } else {
             $error = "Gagal mendaftar. Silakan coba lagi!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Ujian</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="background"></div>

    <div class="login-container">
        <form method="POST" class="login-form">
            <h1 class="login-title">Register</h1>
            <p class="login-subtitle">Create a new account</p>

            <?php if(isset($error)): ?>
                <div class="error-message">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="input-group">
                <input type="text" name="username" placeholder="User Name" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-eye-slash show-password-toggle password-1"></i>
            </div>

            <div class="input-group">
                <input type="password" name="confirm" placeholder="Confirm Password" required>
                <i class="fas fa-eye-slash show-password-toggle password-2"></i>
            </div>

            <div class="input-group select-group">
                <select name="role" required class="custom-select">
                    <option value="siswa" <?php echo (isset($_POST['role']) && $_POST['role'] == 'siswa') ? 'selected' : ''; ?>>Siswa</option>
                    <option value="guru" <?php echo (isset($_POST['role']) && $_POST['role'] == 'guru') ? 'selected' : ''; ?>>Guru</option>
                </select>
                <i class="fas fa-user-tag select-icon"></i>
            </div>
            
            <button type="submit" name="register" class="login-button" style="margin-top: 25px;">Daftar Akun</button>

            <div class="signup-link">
                Already have an account? <a href="login.php">Login</a>
            </div>

            <div class="creator-info">
                Created by farisulfahmi
            </div>
        </form>
    </div>

    <script>
        // JS sederhana untuk fungsionalitas show/hide password
        // Targetkan semua ikon toggle
        const toggleIcons = document.querySelectorAll('.show-password-toggle');

        toggleIcons.forEach(icon => {
            icon.addEventListener('click', function() {
                // Tentukan field password yang terkait (input sebelumnya)
                const passwordField = this.previousElementSibling;

                // Ganti tipe input antara 'password' dan 'text'
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                
                // Ganti ikon mata
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });
    </script>
</body>
</html>