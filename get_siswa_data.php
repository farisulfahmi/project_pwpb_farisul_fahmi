<?php
// Koneksi Database
// Pastikan kredensial di bawah ini sama dengan yang ada di kelola_guru.php
$db = mysqli_connect("localhost", "root", "", "db_ujian"); 

// Set header ke JSON agar JavaScript bisa memprosesnya
header('Content-Type: application/json');

// Pastikan parameter ID ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'ID Siswa tidak ditemukan.']);
    exit;
}

$id_guru = mysqli_real_escape_string($db, $_GET['id']);

// Ambil data guru
$query = "SELECT id, username FROM siswa WHERE id = '$id_guru'";
$result = mysqli_query($db, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    // Kirim data ke JavaScript
    echo json_encode([
        'status' => 'success',
        'id' => $data['id'],
        'username' => $data['username']
        // Password tidak disertakan demi keamanan
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Data siswa tidak ditemukan.']);
}

mysqli_close($db);
?>