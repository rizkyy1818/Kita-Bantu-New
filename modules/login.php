<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - KitaBantu</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Google Fonts (Poppins) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      font-size: 14px;
      min-height: 100vh;
    }

    .login-box {
      max-width: 400px;
      margin: auto;
      background: white;
      border-radius: 0px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      min-height: 100vh;
    }

    .login-header {
      background-color: #f97f8d;
      color: white;
      text-align: left;
      padding: 15px;
      font-weight: bold;
      font-size: 1.2rem;
    }

    .login-body {
      padding: 30px 20px;
      font-size: 1rem;
    }

    .btn-login {
      background-color: #f97f8d;
      color: white;
      border-radius: 40px;
      padding: 13px;
      font-weight: bold;
      border: none;
      margin-top: 40px;
    }

    .btn-login:hover {
      background-color: #ff99a5;
    }

    .btn-google {
      border-radius: 50px;
      border: 1px solid #ddd;
      padding: 10px;
      font-weight: 500;
      background: white;
    }

    .btn-google:hover {
      background-color: #f8f9fa;
    }

    .forgot-link {
      font-size: 0.8rem;
      color: #f97f8d;
      text-decoration: none;
      float: right;
      margin-top: 10px;
    }

    .register-text {
      font-size: 0.9rem;
      text-align: center;
      margin-top: 15px;
    }

    .register-text a {
      color: #f97f8d;
      font-weight: bold;
      text-decoration: none;
    }

    .input-group-text {
      background: transparent;
      border-left: none;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="login-box">
      <div class="login-header">Login</div>

      <div class="login-body">
        <p class="mb-4 fw-semibold">Silahkan masukkan Email dan Password kamu di sini</p>
        
        <!-- Form Login -->
        <form action="/proses" method="POST">
          <!-- Email -->
          <div class="mb-3">
            <input type="email" class="form-control" placeholder="Email" name="email" required>
          </div>

          <!-- Password -->
          <div class="mb-2 position-relative">
            <div class="input-group">
              <input type="password" id="password" class="form-control" placeholder="Password" name="password" required>
              <span class="input-group-text" onclick="togglePassword()">
                <i class="bi bi-eye-slash" id="toggleIcon"></i>
              </span>
            </div>
            <a href="/lupa_kata_sandi" class="forgot-link">Lupa Kata Sandi?</a>
          </div>

          <!-- Divider -->
          <p class="mt-4 fw-semibold text-left">Atau Masuk Lebih Cepat</p>

          <!-- Google Button -->
          <button type="button" class="btn btn-google w-100 mb-4">
            <i class="bi bi-google"></i> Sign In with Google
          </button>

          <!-- Tombol Login -->
          <button type="submit" class="btn btn-login w-100">Masuk Sekarang</button>
        </form>

        <!-- Register -->
        <p class="register-text">Belum Punya Akun? <a href="/register">Daftar Disini</a></p>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Toggle Password -->
  <script>
    function togglePassword() {
      const passwordField = document.getElementById("password");
      const toggleIcon = document.getElementById("toggleIcon");
      if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.replace("bi-eye-slash", "bi-eye");
      } else {
        passwordField.type = "password";
        toggleIcon.classList.replace("bi-eye", "bi-eye-slash");
      }
    }
  </script>
</body>
</html>
