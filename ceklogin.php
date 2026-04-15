<?php
// Memulai session
session_start();

// Menghubungkan ke database
include 'koneksi.php';

// Cek apakah request POST (form login dikirim)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil input username dan password
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Ambil data user berdasarkan username
    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Jika user ditemukan
    if ($user = $result->fetch_assoc()) {

        // Verifikasi password dengan hash
        if (password_verify($password, $user['password'])) {

            // Simpan data user ke session
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            
            // Redirect sesuai role
            if ($user['role'] == 'admin') {
                header('Location: admin/dashboard.php');
            } else {
                header('Location: user/task.php');
            }
            exit;

        } else {
            // Password salah
            header('Location: index.php?error=password_salah');
            exit;
        }

    } else {
        // Username tidak ditemukan
        header('Location: index.php?error=user_tidak_ditemukan');
        exit;
    }
}
?>