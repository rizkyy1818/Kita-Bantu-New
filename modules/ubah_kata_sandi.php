<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Pastikan user sampai ke halaman ini lewat lupa_kata_sandi
if (!isset($_SESSION['reset_user_id'])) {
    // Kalau belum ada session reset, arahkan balik ke lupa kata sandi
    header("Location: /lupa_kata_sandi");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $user_id = $_SESSION['reset_user_id'];

    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $message = "<div class='alert alert-danger'>Semua kolom wajib diisi.</div>";
    } elseif ($new_password !== $confirm_password) {
        $message = "<div class='alert alert-danger'>Konfirmasi kata sandi tidak cocok.</div>";
    } else {
        $conn = getDBConnection();

        // Ambil password lama dari database
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Cek apakah password lama cocok
            if (password_verify($old_password, $user['password'])) {
                $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

                // Update password baru
                $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update_stmt->bind_param("si", $hashed_new_password, $user_id);

                if ($update_stmt->execute()) {
                    // ✅ Setelah berhasil ubah password → hapus session dan arahkan ke login
                    unset($_SESSION['reset_user_id']);
                    header("Location: /login?status=password_updated");
                    exit;
                } else {
                    $message = "<div class='alert alert-danger'>Gagal memperbarui kata sandi. Coba lagi.</div>";
                }

                $update_stmt->close();
            } else {
                $message = "<div class='alert alert-danger'>Kata sandi lama tidak sesuai.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Data pengguna tidak ditemukan.</div>";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ubah Kata Sandi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card-form {
      max-width: 420px;
      margin: 0 auto;
      background: white;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      border-top-right-radius: 0px;
      border-bottom-left-radius: 0px;
      min-height: 100vh;
    }
    .card-header-custom {
      background-color: #fe9aa0;
      color: #fff;
      padding: 14px 20px;
      font-weight: 500;
      display: flex;
      align-items: center;
      font-size: 14px;
    }
    .card-header-custom i {
      color: white;
      text-decoration: none;
      font-size: 1rem;
    }
    .card-body-custom {
      padding: 20px;
    }
    .form-control {
      border-radius: 8px;
      padding: 12px;
    }
    .input-group-text {
      background: none;
      border-left: none;
      cursor: pointer;
    }
    .input-group .form-control {
      border-right: none;
    }
    .btn-confirm {
      background: #fe9aa0;
      color: white;
      border: none;
      border-radius: 30px;
      padding: 12px;
      width: 100%;
      font-weight: 500;
      margin-top: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <div class="card-form">
    <div class="card-header-custom">
      <a href="akun.php"><i class="bi bi-arrow-left me-2"></i></a>
      <span>Ubah Kata Sandi</span>
    </div>

    <div class="card-body-custom">
      <?php echo $message; ?>
      <p class="mb-4 fw-semibold">
        Masukan kata sandi lama dan kata sandi baru akun kamu
      </p>
      
      <form method="POST">
        <div class="input-group mb-3">
          <input type="password" name="old_password" class="form-control" placeholder="Kata Sandi Lama" required>
          <span class="input-group-text"><i class="bi bi-eye"></i></span>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="new_password" class="form-control" placeholder="Kata Sandi Baru" required>
          <span class="input-group-text"><i class="bi bi-eye-slash"></i></span>
        </div>

        <div class="input-group mb-4">
          <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi Kata Sandi Baru" required>
          <span class="input-group-text"><i class="bi bi-eye-slash"></i></span>
        </div>

        <button type="submit" class="btn btn-confirm">Konfirmasi</button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
