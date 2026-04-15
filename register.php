<?php
// Menghubungkan ke database
include 'koneksi.php';

// Cek apakah tombol register ditekan
if (isset($_POST['register'])) {

    // Ambil data dari form
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $role     = $_POST['role']; // Ambil role yang dipilih

    // 🔹 Cek apakah password dan konfirmasi sama
    if ($password !== $confirm) {
        header("Location: register.php?error=password_tidak_sama");
        exit;
    }

    // 🔹 Cek apakah username sudah ada
    $check = $conn->prepare("SELECT id FROM user WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        header("Location: register.php?error=username_ada");
        exit;
    }

    // 🔐 Hash password agar lebih aman
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // 🔹 Insert data user ke database
    $stmt = $conn->prepare("INSERT INTO user (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed, $role);

    // Eksekusi query
    if ($stmt->execute()) {
        // Jika berhasil, redirect ke login dengan status sukses
        header("Location: index.php?success=register");
    } else {
        header("Location: register.php?error=gagal");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Agar responsive di semua device -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Restoran</title>

    <!-- CSS (tetap menggunakan file yang sama) -->
    <link rel="stylesheet" href="assets/common.css">
    <link rel="stylesheet" href="assets/login.css">
    
    <style>
        /* Style tambahan hanya untuk pilihan role - tidak mengganggu file utama */
        .form-group-role {
            margin-bottom: 20px;
        }
        
        .form-group-role label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .role-select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            background: white;
            cursor: pointer;
        }
        
        .role-select:focus {
            outline: none;
            border-color: #ff9800;
        }
        
        .role-info {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            color: #999;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Judul halaman -->
        <h2>Daftar Akun Restoran</h2>
        <p>Buat akun untuk mengakses sistem</p>
        
        <!-- Menampilkan pesan error jika ada -->
        <?php if(isset($_GET['error'])): ?>
            <div class="alert-error">
                <?php 
                // Menentukan jenis error
                if($_GET['error'] == 'username_ada') {
                    echo 'Username sudah terdaftar!';
                } elseif($_GET['error'] == 'password_tidak_sama') {
                    echo 'Konfirmasi password tidak cocok!';
                } else {
                    echo 'Registrasi gagal!';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <!-- FORM REGISTER -->
        <form method="POST" action="register.php">
            
            <!-- Input username -->
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autofocus placeholder="Buat username">
            </div>

            <!-- Input password -->
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Buat password">
            </div>

            <!-- Input konfirmasi password -->
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" required placeholder="Ulangi password">
            </div>
            
            <!-- ========== TAMBAHAN KOLOM PILIHAN ROLE ========== -->
            <div class="form-group-role">
                <label>Pilih Role / Posisi</label>
                <select name="role" class="role-select" required>
                    <option value="admin" selected> Admin</option>
                    <option value="user"> User </option>
                </select>
                <small class="role-info">💡 Pilih sesuai posisi Anda di restoran</small>
            </div>
            
            <!-- Tombol submit -->
            <button type="submit" class="btn-primary" name="register">Daftar</button>

            <!-- Link ke halaman login -->
            <div class="register-link">
                <p>Sudah punya akun? <a href="index.php">Login disini</a></p>
            </div>

        </form>

        <!-- Garis pemisah -->
        <div class="divider-line"></div>

        <!-- Informasi pembuat -->
        <div class="demo-info">
            <p>🍽️ Sistem Manajemen Restoran | Dibuat oleh Kirany XII RPL 2 | 2026</p>
        </div>
    </div>

</body>
</html>