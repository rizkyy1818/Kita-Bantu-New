<?php
// BARIS PENTING YANG DIPERBAIKI:
// 1. Memuat file koneksi database (yang mendefinisikan variabel $pdo)
// ASUMSI: file koneksi.php berada di D:\Boilerplate-PHP-Native\koneksi.php
require_once __DIR__ . '/../config/database.php';
// 2. Memuat file User Model (sesuai kebutuhan Anda)
require_once __DIR__ . '/../models/User.php'; 
// --- AKHIR PERBAIKAN PENTING ---

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil dan bersihkan data input
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 2. Validasi sederhana
    if (empty($nama_lengkap) || empty($email) || empty($password)) {
        $error_message = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Format email tidak valid.';
    } else {
        try {
            // 3. Cek apakah email sudah terdaftar (Penting!)
            // Variabel $pdo sekarang sudah didefinisikan dari file koneksi.php// pastikan file ini mengembalikan PDO


    // 1. Koneksi ke database

$conn = getDBConnection(); // Koneksi MySQLi

// Cek apakah email sudah terdaftar
$sql = "SELECT COUNT(*) FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

if ($count > 0) {
    $error_message = 'Email ini sudah terdaftar. Silakan masuk atau gunakan email lain.';
} else {
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Simpan data ke database
    $sql = "INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nama_lengkap, $email, $hashed_password);
    $stmt->execute();
    $stmt->close();

    // Redirect ke halaman login
    header("Location: /login?status=success");

    exit();
}



        } catch (PDOException $e) {
            // Tampilkan pesan error database jika terjadi kegagalan koneksi atau query
            $error_message = "Terjadi kesalahan database: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - KitaBantu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* CSS Anda yang sebelumnya */
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Poppins', sans-serif;
        }
        body {
          background: #f9f9f9;
          display: flex;
          justify-content: center;
          align-items: center;
          min-height: 50px;
        }
        .container {
          background: #fff;
          width: 400px;
          border-radius: 0px;
          box-shadow: 0 4px 15px rgba(0,0,0,0.1);
          overflow: hidden;
          min-height: 100vh;
        }
        .header {
          background: #ff8b94;
          padding: 15px 20px;
          color: #fff;
          font-weight: 600;
        }
        .content {
          padding: 50px;
        }
        .content h2 {
          font-size: 16px;
          margin-bottom: 20px;
          font-weight: 600;
          color: #333;
        }
        .input-group {
          margin-bottom: 15px;
        }
        .input-group input {
          width: 100%;
          padding: 12px;
          border: 1px solid #ddd;
          border-radius: 8px;
          font-size: 14px;
          outline: none;
        }
        .forgot {
          text-align: right;
          margin-bottom: 20px;
        }
        .forgot a {
          font-size: 12px;
          color: #ff8b94;
          text-decoration: none;
        }
        .google-btn {
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 10px;
          border: 1px solid #ddd;
          border-radius: 25px;
          padding: 10px;
          cursor: pointer;
          margin: 20px 0;
          font-size: 14px;
        }

        .btn-submit {
          width: 100%;
          padding: 12px;
          border: none;
          border-radius: 25px;
          background: #ff8b94;
          color: #fff;
          font-weight: 600;
          cursor: pointer;
          font-size: 15px;
        }
        .login-link {
          text-align: center;
          margin-top: 15px;
          font-size: 13px;
          color: #666;
        }
        .login-link a {
          color: #ff8b94;
          text-decoration: none;
          font-weight: 500;
        }
        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
            text-align: center;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">Daftar</div>
        <div class="content">
            <h2>Daftar untuk menjadi salahsatu donatur di kitabantu</h2>
            
            <?php 
            // Tampilkan pesan error atau sukses
            if ($error_message) {
                echo '<div class="alert alert-danger">' . $error_message . '</div>';
            } 
            ?>

            <!-- Mengubah action kembali ke file sendiri atau ke file pemroses yang sesuai -->
            <form method="POST" action="/register"> 
                <div class="input-group">
                    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required 
                           value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>"> 
                </div>
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                
                <div class="forgot">
                    <a href="lupa kata sandi.html">Lupa Kata Sandi?</a>
                </div>
                
                <p style="text-align:center; font-weight:600; font-size:14px; color:#333;">Atau Lebih Cepat</p>
                
                <div class="google-btn">
                    <i class="bi bi-google"></i>
                    Sign With Google
                </div>
                
                <button type="submit" class="btn-submit">Daftar</button>
            </form>
            
            <div class="login-link">
                Sudah Punya Akun ? <a href="login.php">Masuk Disini</a>
            </div>
        </div>
    </div>

</body>
</html>
