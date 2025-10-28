<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Akun Saya - KitaBantu</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f8f8f8;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
    }

    .phone-wrapper {
      max-width: 425px;
      margin: auto;
      min-height: 100vh;
      position: relative;
      background-color: #fca4b4;
      overflow-x: hidden;
    }

    .top-bg {
      background: linear-gradient(180deg, #fca4b4 0%, #fca4b4 100%);
      padding-bottom: 20px;
    }

    .header {
      color: #fff;
      font-weight: 600;
      font-size: 18px;
      padding: 16px;
    }

    .profile-section {
      text-align: center;
      color: white;
      padding: 10px 20px 20px;
    }

    .profile-img {
      width: 70px;
      height: 70px;
      background-color: #fff;
      border-radius: 50%;
      margin: auto;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      color: #f26880;
    }

    .profile-name {
      font-size: 18px;
      margin-top: 12px;
      font-weight: 600;
    }

    .edit-btn {
      font-size: 12px;
      color: #f26880;
      background-color: #fff;
      border: none;
      padding: 4px 14px;
      border-radius: 20px;
      margin-top: 8px;
      text-decoration: none;
      display: inline-block;
    }

    .form-container {
      background: #ffffff;
      border-radius: 30px 30px 0 0;
      padding: 25px 20px 0 20px;
      margin-top: -20px;
      height: 100vh;
    }

    .menu-item {
      border-bottom: 1px solid #f0f0f0;
      padding: 14px 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 14px;
      font-weight: 500;
    }

    .menu-left {
      display: flex;
      align-items: center;
      color: #444;
    }

    .menu-icon {
      color: #f26880;
      margin-right: 12px;
      font-size: 16px;
    }

    .menu-right {
      color: #ccc;
      font-size: 14px;
    }

    .illustration-box {
      background-color: #fff;
      border-radius: 16px;
      padding: 20px;
      text-align: left;
      margin-top: 25px;
    }

    .illustration-box img {
      width: 100%;
      border-radius: 12px;
      margin-bottom: 12px;
    }

    .illustration-text {
      font-size: 14px;
      color: #444;
    }

    .illustration-text strong {
      color: #000;
    }

    .footer-version {
      text-align: center;
      font-size: 12px;
      color: #bbb;
      margin: 15px 0 80px; /* cukup ruang di bawah nav */
    }

    .bottom-nav {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      display: flex;
      justify-content: space-around;
      padding: 6px 0;
      max-width: 430px;
      margin: auto;
      z-index: 99;
      background-color: #ffffff;
      border: 1px solid #eee;
      border-radius: 25px;
    }

    .bottom-nav a {
      text-decoration: none;
      color: #bbb;
      font-size: 11px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .bottom-nav a.active {
      color: #f26880;
    }

    .bottom-nav i {
      font-size: 18px;
      margin-bottom: 2px;
    }
  </style>
</head>
<body>

  <div class="phone-wrapper">

    <!-- Top Section -->
    <div class="top-bg">
      <div class="header">Akun Saya</div>
      <div class="profile-section">
        <div class="profile-img"><i class="bi bi-person-fill"></i></div>
        <div class="profile-name">Light Knight</div>
        <a href="/edite_profile" class="edit-btn">Edit Profile</a>
      </div>
    </div>

    <!-- Form Container -->
    <div class="form-container">
      <!-- Menu Items -->
      <div class="menu-item">
        <div class="menu-left">
          <i class="bi bi-shield-lock menu-icon"></i>
          Ubah Kata Sandi
        </div>
        <a href="/ubah_kata_sandi" class="menu-right"><i class="bi bi-chevron-right"></i></a>
      </div>
      <div class="menu-item">
        <div class="menu-left">
          <i class="bi bi-question-circle menu-icon"></i>
          Frequently Asked Questions
        </div>
        <a href="/faq" class="menu-right"><i class="bi bi-chevron-right"></i></a>
      </div>
      <div class="menu-item">
        <div class="menu-left">
          <i class="bi bi-book menu-icon"></i>
          Syarat & Ketentuan
        </div>
        <a href="/syarat_dan_ketentuan" class="menu-right"><i class="bi bi-chevron-right"></i></a>
      </div>
      <div class="menu-item">
        <div class="menu-left">
          <i class="bi bi-info-circle menu-icon"></i>
          Tentang Kita Bantu
        </div>
        <a href="/tentang_kita_bantu" class="menu-right"><i class="bi bi-chevron-right"></i></a>
      </div>

      <!-- Illustration Section -->
      <div class="illustration-box">
        <img src="/public/img/anjaymabar.png" alt="Ilustrasi KitaBantu" />
      </div>

      <!-- Footer Version -->
      <div class="footer-version">KitaBantu. v1.0</div>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
      <a href="/dashboard">   
        <i class="bi bi-house-door-fill"></i>
        <span>Home</span>
      </a>
      <a href="/riwayat">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat</span>
      </a>
      <a href="#" class="active">
        <i class="bi bi-person-circle"></i>
        <span>Akun</span>
      </a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
