<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> <!-- Encoding -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsive -->
    <title>Login - Todo List App</title>

    <!-- Import CSS -->
    <link rel="stylesheet" href="assets/common.css">
    <link rel="stylesheet" href="assets/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Aplikasi To Do List</h2>
        <p>Masuk untuk mengelola tugas Anda</p>
        
        <!-- Menampilkan pesan error dari URL -->
        <?php if(isset($_GET['error'])): ?>
            <div class="alert-error">
                <?php 
                if($_GET['error'] == 'password_salah') {
                    echo ' Password salah!';
                } elseif($_GET['error'] == 'user_tidak_ditemukan') {
                    echo ' Username tidak ditemukan!';
                } else {
                    echo 'Login gagal!';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <!-- Form login -->
        <form method="POST" action="ceklogin.php">

            <!-- Input username -->
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autofocus placeholder="Masukkan username">
            </div>
            
            <!-- Input password -->
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password">
            </div>
            
            <!-- Tombol login -->
            <button type="submit" class="btn-primary">Masuk</button>

            <!-- Link ke halaman register -->
            <div class="register-link">
                <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
            </div>
        </form>

        <!-- Garis pemisah -->
        <div class="divider-line"></div>

        <!-- Info footer -->
        <div class="demo-info">
            <p>Dibuat oleh Kirany XII RPL 2 | 2026 </p>
        </div>
    </div>
</body>
</html>