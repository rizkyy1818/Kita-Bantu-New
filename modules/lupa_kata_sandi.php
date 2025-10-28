<?php
require_once __DIR__ . '/../config/database.php'; // pastikan path-nya sesuai

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = trim($_POST['email_or_phone']); // input email / nomor HP

    if (empty($input)) {
        $message = "<div class='alert alert-danger mt-3'>Masukkan email kamu.</div>";
    } else {
        $conn = getDBConnection();

        // ✅ Cek hanya berdasarkan email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $input);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            session_start();
            $user = $result->fetch_assoc();
            $_SESSION['reset_user_id'] = $user['id'];

            header("Location: /ubah_kata_sandi");
            exit;
        } else {
            $message = "<div class='alert alert-danger mt-3'>Email tidak ditemukan di sistem.</div>";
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
  <title>Lupa Kata Sandi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
    }
    .phone-wrapper {
      width: 100%;
      max-width: 425px;
      background: #fff;
      border: 1px solid #ddd;
      min-height: 100vh;
    }
    .header {
      background-color: #F79DAE;
      color: white;
      padding: 12px 15px;
      display: flex;
      align-items: center;
      font-weight: bold;
    }
    .header a {
      color: white;
      text-decoration: none;
      margin-right: 8px;
      font-size: 18px;
    }
    .content {
      padding: 20px;
    }
    .content p {
      font-weight: 600;
      margin-bottom: 20px;
      font-size: 15px;
    }
    .form-control {
      border-radius: 10px;
      height: 45px;
    }
    .btn-custom {
      background-color: #F79DAE;
      color: white;
      border-radius: 50px;
      padding: 15px;
      font-weight: bold;
      width: 100%;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
      margin-top: 400px;
    }
  </style>
</head>
<body>

  <div class="phone-wrapper">
    <div class="header">
      <a href="/login">&larr;</a>
      <span>Lupa Kata Sandi</span>
    </div>

    <div class="content">
      <p>Masukan Email atau Nomor HP Kamu</p>

      <form method="POST">
        <input type="text" name="email_or_phone" class="form-control" placeholder="No ponsel atau email" required>
        <button type="submit" class="btn btn-custom">Ubah Kata Sandi</button>
      </form>

      <?php echo $message; ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
