<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konfirmasi Donasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f8f8f8;
      margin: 0;
      padding: 0;
      font-family: 'Arial', sans-serif;
    }

    .donation-container {
      background: #fe9aa0;
      min-height: 100vh;
      max-width: 600px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 20px;
      position: relative;
    }

    .brand {
      position: absolute;
      top: 20px;
      font-weight: bold;
      font-size: 18px;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    h4 {
      color: #fff;
      font-weight: bold;
      margin-bottom: 15px;
    }

    p {
      color: #fff;
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 30px;
    }

    .btn-finish {
      background: #fff;
      color: #fe9aa0;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      padding: 10px 40px;
      font-size: 16px;
      transition: all 0.3s ease;
    }

    .btn-finish:hover {
      background: #ffe5e7;
      color: #fe9aa0;
    }

    /* ✅ Centang putih polos */
    .check-icon {
      width: 120px;
      height: 120px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    svg {
      width: 100px;
      height: 100px;
    }

    .checkmark {
      stroke: #fff;
      stroke-width: 12;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
      stroke-dasharray: 100;
      stroke-dashoffset: 100;
      animation: drawCheck 0.6s ease-out forwards;
    }

    /* Animasi garis muncul tanpa zoom */
    @keyframes drawCheck {
      from {
        stroke-dashoffset: 100;
        opacity: 0;
      }
      to {
        stroke-dashoffset: 0;
        opacity: 1;
      }
    }
  </style>
</head>
<body>

  <div class="donation-container">
    <div class="brand">
      <i class="bi bi-heart-fill"></i> KitaBantu
    </div>

    <h4>Terimakasih</h4>

    <!-- ✅ Centang polos tanpa efek zoom -->
    <div class="check-icon">
      <svg viewBox="0 0 100 100">
        <polyline class="checkmark" points="20,55 45,75 80,25" />
      </svg>
    </div>

    <p>Donasi Kamu Sudah<br>Kami terima</p>

    <a href="/dashboard" class="btn btn-finish">Selesai</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
