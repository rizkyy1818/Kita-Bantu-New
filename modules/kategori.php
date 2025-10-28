<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kategori</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f8f8;
      font-family: 'Arial', sans-serif;
      display: flex;
      justify-content: center;
      margin: 0;
      padding: 0;
    }

    /* Container utama */
    .container {
      max-width: 400px;
      width: 100%;
      background: #ffffff;
      min-height: 100vh;
      padding: 0; /* supaya header nempel ke container */
    }

    /* Header sekarang bagian dari container */
    .header {
      background-color: #f9a5ab;
      padding: 10px 15px;
      display: flex;
      align-items: center;
      border-top-left-radius: 0; 
      border-top-right-radius: 0; 
    }
    .header a {
      color: white;
      text-decoration: none;
      font-size: 1rem;
    }

    /* Kartu kategori */
    .category-card {
      background-color: #f8f8f8;
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      box-shadow: none;
      border: none;
      transition: 0.2s ease;
    }
    .category-card:hover {
      transform: scale(1.05);
    }
    .category-card i {
      font-size: 2rem;
      color: #f9a5ab;
      margin-bottom: 10px;
    }
    .category-card p {
      margin: 0;
      font-weight: 500;
      color: #333;
      font-size: 0.95rem;
    }

    /* Wrapper kategori */
    .category-wrapper {
      padding: 20px 15px;
    }
  </style>
</head>
<body>
<div class="container">

  <!-- Header -->
  <div class="header">
    <a href="home.html"><i class="bi bi-arrow-left me-2"></i>Kategori</a>
  </div>

  <!-- Categories -->
  <div class="category-wrapper">
    <div class="row g-3">
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-mortarboard"></i>
          <p>Bantuan Pendidikan</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-flower3"></i>
          <p>Bantuan Lingkungan</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-gift"></i>
          <p>Kegiatan Sosial</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-building"></i>
          <p>Bantuan Infrastruktur</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-cash"></i>
          <p>Bantuan Modal Usaha</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-heart"></i>
          <p>Menolong Hewan</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-bank"></i>
          <p>Bantuan Rumah Ibadah</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-heart-pulse"></i>
          <p>Bantuan Kesehatan</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-cash-stack"></i>
          <p>Zakat</p>
        </div>
      </div>
      <div class="col-6">
        <div class="category-card">
          <i class="bi bi-exclamation-triangle"></i>
          <p>Bencana Alam</p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>