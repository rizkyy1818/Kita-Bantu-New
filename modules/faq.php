<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pusat Bantuan (FAQ)</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f8f8;
      font-family: 'Arial', sans-serif;
      margin: 0;
    }

    .wrapper {
      max-width: 400px;
      margin: 0 auto;
      background: #fff;
      min-height: 100vh;
    }

    /* HEADER FIX */
    .header {
      background-color: #ff9ca3;
      color: #fff;
      padding: 12px 15px;
      font-weight: 500;
      display: flex;
      align-items: center;
      justify-content: start;
      gap: 10px;
    }

    .back-btn {
      color: white;
      text-decoration: none;
      display: flex;
      align-items: center;
      font-size: 1.2rem;
    }

    .back-btn:hover {
      opacity: 0.8;
    }

    .content {
      padding: 30px 15px;
    }

    details {
      border-bottom: 1px solid #eee;
      padding: 10px 0;
    }

    summary {
      list-style: none;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 500;
      color: #000;
    }

    summary::after {
      content: "›";
      font-size: 1.2rem;
      color: #999;
      transition: transform 0.2s;
    }

    details[open] summary::after {
      transform: rotate(90deg);
    }

    details p {
      margin: 8px 0 0;
      font-size: 0.9rem;
      color: #555;
    }
  </style>
</head>
<body>

  <div class="wrapper">
    <!-- Header -->
    <div class="header">
      <!-- Tombol kembali -->
      <a href="/akun" class="back-btn">
        <i class="bi bi-arrow-left"></i>
      </a>
      <span class="fw-semibold fs-6">Pusat Bantuan</span>
    </div>

    <!-- Content -->
    <div class="content">
      <h5 class="fw-semibold mb-4">Hi! ada yang bisa kami bantu?</h5>

      <details>
        <summary>Apa yang harus dilakukan ketika lupa kata sandi?</summary>
        <p>Kamu bisa klik tombol "Lupa Kata Sandi" di halaman login, lalu ikuti petunjuk untuk membuat kata sandi baru.</p>
      </details>

      <details>
        <summary>Apakah donasi saya bisa di refund?</summary>
        <p>Donasi yang sudah disalurkan tidak dapat direfund, kecuali terjadi kesalahan sistem atau duplikasi transaksi.</p>
      </details>

      <details>
        <summary>Apakah saya wajib konfirmasi setelah transfer donasi?</summary>
        <p>Ya, kamu disarankan melakukan konfirmasi agar tim kami bisa segera memverifikasi dan mencatat donasimu.</p>
      </details>

      <details>
        <summary>Apakah donasi saya tersalurkan 100%?</summary>
        <p>Ya, seluruh donasi kamu akan disalurkan 100% kepada penerima manfaat sesuai program yang dipilih.</p>
      </details>
    </div>
  </div>

</body>
</html>
