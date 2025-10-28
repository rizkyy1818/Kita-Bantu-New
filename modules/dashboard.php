<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - KitaBantu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f8f8;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      padding-bottom: 80px;
    }

    .container {
      max-width: 400px;
      margin: 0 auto;
      background: #ffffff;
      min-height: 100vh;
      position: relative;
      overflow: hidden;
      padding: 0;
    }

    .header-bottom {
      background: #ffe7e7;
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 300px;
      z-index: 0;
    }

    .header-top {
      background: #fe9aa0;
      padding: 20px 15px 10px;
      z-index: 2;
      position: relative;
      width: 100%;
      left: 0;
      right: 0;
    }

    .search-bar {
      background: #fff;
      border-radius: 25px;
      padding: 5px 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .search-bar input {
      border: none;
      outline: none;
      box-shadow: none;
    }

    .header-img {
      position: absolute;
      top: 64px;
      transform: translateX(0%);
      width: 100%;
      max-width: 400px;
      z-index: 3;
    }

    .categories {
      position: relative;
      z-index: 4;
      margin-top: 180px;
      padding: 15px;
      background: #fff;
      border-top-left-radius: 25px;
      border-top-right-radius: 25px;
    }

    .categories .btn {
      border-radius: 20px;
      padding: 5px 10px;
      margin-right: 8px;
      font-size: 14px;
    }

    .categories .btn-active {
      background: #ff4f8b;
      color: #fff;
    }

    .card-custom {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      margin-bottom: 15px;
    }

    .card-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 10px;
    }

    .progress {
      height: 6px;
      border-radius: 5px;
    }

    .progress-bar {
      background-color: #ff4f8b;
    }

    .bottom-nav {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: #fff;
      border-top: 1px solid #ddd;
      display: flex;
      justify-content: space-around;
      padding: 7px 0;
      max-width: 400px;
      margin: 0 auto;
      border-radius: 30px;
      box-shadow: 0 -2px 8px rgba(0,0,0,0.05);
      z-index: 999;
    }

    .bottom-nav a {
      text-decoration: none;
      font-size: 14px;
      color: #888;
      text-align: center;
    }

    .bottom-nav a.active {
      color: #ff4f8b;
      font-weight: bold;
    }

    .bottom-nav a i {
      display: block;
      font-size: 20px;
      margin-bottom: 2px;
    }
  </style>
</head>
<body>

<div class="container">

  <!-- Background pink -->
  <div class="header-bottom"></div>

  <!-- Header-top -->
  <div class="header-top">
    <div class="search-bar d-flex align-items-center">
      <i class="bi bi-search text-muted me-2"></i>
      <input type="text" id="searchInput" class="form-control p-0 bg-transparent" placeholder="Cari Donasi" onkeyup="searchCampaign()">
    </div>
  </div>

  <!-- Gambar melayang -->
  <img src="../public/img/anjaymabar.png" alt="Banner" class="header-img">

  <!-- Categories -->
  <div class="categories">
    <h6 class="fw-bold mb-3">Categories</h6>
    <div class="d-flex mb-3">
      <button class="btn btn-active" onclick="filterCategory('all')">All</button>
      <button class="btn btn-outline-secondary" onclick="filterCategory('kemanusiaan')">Kemanusiaan</button>
      <button class="btn btn-outline-secondary" onclick="filterCategory('zakat')">Zakat</button>
      <button class="btn btn-outline-secondary" onclick="filterCategory('rumah')">Rumah Ibadah</button>
    </div>

    <!-- Cards Dynamic dari DB -->
    <?php
      $conn = new mysqli("127.0.0.1", "root", "", "donasi_app");
      if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

      $sql = "SELECT id, judul, nominal, deskripsi, foto, tanggal, status, created_at, slug FROM posts";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $target = number_format($row['nominal'], 0, ',', '.');
          echo "
          <div class='card card-custom p-2 donation-card' data-category=''>
            <div class='d-flex'>
              <img src='../public/img/{$row['foto']}' alt='{$row['judul']}' class='card-img me-3'>
              <div>
                <small class='text-muted'>Yayasan KitaBantu</small>
                <h6 class='fw-bold'>
            <a href='modules/detail_post.php?slug={$row['slug']}' class='text-decoration-none text-dark'>
              {$row['judul']}
               </a>
               </h6>
                <p class='mb-1 text-danger'><i class='bi bi-hourglass-split'></i> 3 Hari Lagi</p>
                <div class='progress mb-1'>
                  <div class='progress-bar' style='width: 50%;'></div>
                </div>
                <small class='fw-bold text-danger'>Rp{$target}</small>
              </div>
            </div>
          </div>
          ";
        }
      } else {
        echo "<p>Tidak ada kampanye aktif saat ini.</p>";
      }
      $conn->close();
    ?>
  </div>

  <!-- Bottom Navigation -->
  <div class="bottom-nav">
    <a href="home.html" class="active">
      <i class="bi bi-house-fill"></i> Home
    </a>
    <a href="/riwayat">
      <i class="bi bi-clock"></i> Riwayat
    </a>
    <a href="/akun">
      <i class="bi bi-person-circle"></i> Akun
    </a>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function searchCampaign() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let cards = document.querySelectorAll(".donation-card");
    cards.forEach(card => {
      let title = card.querySelector("h6").textContent.toLowerCase();
      card.style.display = title.includes(input) ? "block" : "none";
    });
  }

  function filterCategory(category) {
    let cards = document.querySelectorAll(".donation-card");
    cards.forEach(card => {
      if (category === "all" || card.dataset.category === category) {
        card.style.display = "block";
      } else {
        card.style.display = "none";
      }
    });
    document.querySelectorAll(".categories .btn").forEach(btn => btn.classList.remove("btn-active"));
    event.target.classList.add("btn-active");
  }
</script>
</body>
</html>
