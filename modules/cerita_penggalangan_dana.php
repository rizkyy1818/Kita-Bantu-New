<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cerita Penggalangan Dana</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f8f8f8;
      font-family: 'Segoe UI', sans-serif;
      max-width: 400px;
      margin: 0 auto;
      position: relative;
      padding-bottom: 80px; /* beri ruang untuk bottom nav */
    }

    /* HEADER LEBAR PENUH */
    .header {
      background-color: #fe9aa0;
      color: white;
      padding: 12px 16px;
      position: relative;
      text-align: center;
      font-weight: 500;
      font-size: 15px;
      width: 100%;
      max-width: 400px;
      margin: 0 auto;
    }

    .header i {
      font-size: 20px;
    }

    .header .back-btn,
    .header .heart-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      color: white;
    }

    .header .back-btn {
      left: 16px;
    }

    .header .heart-btn {
      right: 16px;
    }

    .container {
      max-width: 400px;
      margin: 0 auto;
      background: #fff;
      min-height: 100vh;
    }

    .img-rounded {
      border-radius: 15px;
      width: 100%;
      object-fit: cover;
    }

    .verified-icon {
      width: 16px;
      margin-left: 0px;
      margin-bottom: 3px;
    }

    .text-muted-small {
      font-size: 14px;
      padding-top: 1rem;
    }

    .content-wrapper {
      padding: 0 1rem 1rem 1rem;
    }

    h6 {
      margin-top: 1rem;
    }

    /* Bottom Navigation */
    .bottom-nav {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 12px 20px;
      width: 90%;
      max-width: 360px;
      background-color: #fe9aa0;
      border-radius: 25px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      z-index: 99;
    }

    .bottom-nav a {
      color: #fff;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 6px;
      font-weight: 500;
      font-size: 16px;
    }
  </style>
</head>
<body>

  <!-- HEADER DI LUAR CONTAINER -->
  <div class="header">
    <a href="#" class="back-btn"><i class="bi bi-arrow-left"></i></a>
    Cerita Penggalangan Dana
    <a href="#" class="heart-btn"><i class="bi bi-share-fill"></i></a>
  </div>

  <!-- CONTAINER ISI -->
  <div class="container">
    <div class="content-wrapper">

      <!-- Yayasan dan Judul -->
      <div class="mb-2">
        <small class="text-muted text-muted-small d-block mt-0">
          Yayasan Kita Bantu
          <i class="bi bi-patch-check-fill text-primary"></i>
        </small>
        <h6 class="text-start">
          Sedekah Subuh Bantu Nutrisi Santri dan Tahfidz
        </h6>
      </div>

      <!-- Gambar 1 -->
      <div class="mb-3">
        <img src="../img/anak.png" alt="santri 1" class="img-fluid img-rounded" />
      </div>

      <!-- Paragraf -->
      <p class="text-secondary" style="font-size: 14px;">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec suscipit enim non felis fringilla convallis. Sed dui diam, 
        aliquet quis pellentesque rutrum, varius a augue. Etiam sed condimentum mauris. Integer dictum tristique nulla, non 
        mattis odio dignissim nec. Curabitur ultricies, nisi nec semper vulputate, nisi dolor porttitor purus, vel scelerisque 
        odio sem vel elit. Donec
      </p>
      <p class="text-secondary" style="font-size: 14px;">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec suscipit enim non felis fringilla convallis. Sed dui diam, 
        aliquet quis pellentesque rutrum, varius a augue. Etiam sed condimentum mauris. Integer dictum tristique nulla, non 
        mattis odio dignissim nec. Curabitur ultricies, nisi nec semper vulputate, nisi dolor porttitor purus, vel scelerisque 
        odio sem vel elit. Donec
      </p>

      
      <!-- Gambar 2 -->
      <div class="mb-3">
        <img src="../img/ngaji.png" alt="santri 2" class="img-fluid img-rounded" />
      </div>

      <!-- Paragraf Lagi -->
      <p class="text-secondary" style="font-size: 14px;">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec suscipit enim non felis fringilla convallis. Sed dui diam, 
        aliquet quis pellentesque rutrum, varius a augue. Etiam sed condimentum mauris. Integer dictum tristique nulla, non 
        mattis odio dignissim nec. Curabitur ultricies, nisi nec semper vulputate, nisi dolor porttitor purus, vel scelerisque 
        odio sem vel elit. Donec
      </p>
      <p class="text-secondary" style="font-size: 14px;">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec suscipit enim non felis fringilla convallis. Sed dui diam, 
        aliquet quis pellentesque rutrum, varius a augue. Etiam sed condimentum mauris. Integer dictum tristique nulla, non 
        mattis odio dignissim nec. Curabitur ultricies, nisi nec semper vulputate, nisi dolor porttitor purus, vel scelerisque 
        odio sem vel elit. Donec
      </p>

    </div>
  </div>

  <!-- Bottom Navigation -->
  <div class="bottom-nav">
    <a href="/donasi">
      <i class="bi bi-gift"></i>
      <span>Donasi Sekarang</span>
    </a>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
