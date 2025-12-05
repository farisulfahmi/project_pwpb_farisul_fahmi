<?php
session_start();
require 'config.php';

// Jika belum ada akun → arahkan ke register
$cek_user = mysqli_query($koneksi, "SELECT * FROM users");
if(mysqli_num_rows($cek_user) == 0){
    header("Location: register.php");
    exit;
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($query) == 1){
        $user = mysqli_fetch_assoc($query);

        if(password_verify($password, $user['password'])){
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect sesuai role
            if($user['role'] == "admin"){
                header("Location: halaman_admin.php");
                exit;
            }
            elseif($user['role'] == "guru"){
                header("Location: halaman_guru.php");
                exit;
            }
            elseif($user['role'] == "siswa"){
                header("Location: halaman_siswa.php");
                exit;
            }
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Akun tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Ujian</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="background"></div>

    <div class="login-container">
        <form method="POST" class="login-form">
            <h1 class="login-title">Login</h1>
            <p class="login-subtitle">Welcome back please login to your account</p>

            <?php if(isset($error)): ?>
                <div class="error-message">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="input-group">
                <input type="text" name="username" placeholder="User Name" required>
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-eye-slash show-password-toggle"></i>
            </div>

            <div class="remember-me-section">
                <input type="checkbox" id="rememberMe" name="remember_me">
                <label for="rememberMe"><i class="fas fa-check"></i> Remember me</label>
            </div>

            <button type="submit" name="login" class="login-button">Login</button>

            <div class="signup-link">
                Don't have an account? <a href="register.php">Signup</a>
            </div>

            <div class="creator-info">
                Created by farisulfahmi
            </div>
        </form>
    </div>

    <script>
        // Sederhana JS untuk fungsionalitas show/hide password
        const passwordField = document.querySelector('input[name="password"]');
        const toggleIcon = document.querySelector('.show-password-toggle');

        toggleIcon.addEventListener('click', function() {
            // Ganti tipe input antara 'password' dan 'text'
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            
            // Ganti ikon mata
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>