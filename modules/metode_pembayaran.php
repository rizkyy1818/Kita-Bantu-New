<?php
// --- Mulai session aman ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../models/Donasi.php";
require_once __DIR__ . "/../models/master_bank.php";

$conn = getDBConnection();

// Ambil data metode pembayaran
$metode_pembayaran_flat = getAllMetodePembayaran();

// ------------------------------------------------------------------
// --- PERBAIKAN UTAMA #1: INISIALISASI SESSION MENGGUNAKAN NULL COALESCING (??) ---
// 1. Pastikan array 'donasi' diinisialisasi
if (!isset($_SESSION['donasi'])) {
    $_SESSION['donasi'] = [];
}

// 2. Terapkan nilai default HANYA jika kunci spesifik belum ada.
// Jika nama_donatur sudah disetel di halaman sebelumnya, nilainya akan dipertahankan!
$_SESSION['donasi']['nama_donatur'] = $_SESSION['donasi']['nama_donatur'] ?? 'Anonim';
$_SESSION['donasi']['email'] = $_SESSION['donasi']['email'] ?? '-';
$_SESSION['donasi']['no_wa'] = $_SESSION['donasi']['no_wa'] ?? '-';
$_SESSION['donasi']['doa'] = $_SESSION['donasi']['doa'] ?? '';
$_SESSION['donasi']['jumlah'] = $_SESSION['donasi']['jumlah'] ?? 700000;

$jumlah_donasi = $_SESSION['donasi']['jumlah']; 

// Buat ID order unik kalau belum ada
if (empty($_SESSION['donasi']['id_order'])) {
    $_SESSION['donasi']['id_order'] = 'ORD-' . strtoupper(bin2hex(random_bytes(3))) . time();
}
$id_order = $_SESSION['donasi']['id_order'];
// ------------------------------------------------------------------


// --- LOGIC PENGELOMPOKAN DATA BERDASARKAN KATEGORI_BANK ---
$metode_pembayaran_grouped = [];
$kategori_map = [
    'VA' => 'Virtual Account',
    'Gopay' => 'GoPay/GoPay Later',
    'QRIS' => 'QRIS',
];
$logo_preview = [
    'VA' => ['bca.png', 'mandiri.png', 'bni.png', 'bsi.png', 'bri.png'],
    'Gopay' => ['qris.png', 'gopay.png'],
    'QRIS' => ['qris.png', 'dana.png', 'ovo.png'],
];

foreach ($metode_pembayaran_flat as $row) {
    $db_kategori = trim($row['kategori_bank']);
    $display_kategori = $kategori_map[$db_kategori] ?? $db_kategori;
    if (!isset($metode_pembayaran_grouped[$display_kategori])) {
        $metode_pembayaran_grouped[$display_kategori] = [
            'methods' => [],
            'db_category' => $db_kategori
        ];
    }
    $metode_pembayaran_grouped[$display_kategori]['methods'][] = $row;
}

// --- LOGIC SAAT TOMBOL KONFIRMASI DIKLIK ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode_pembayaran = $_POST['metode_pembayaran'] ?? null;
    $jumlah_donasi_post = $_POST['jumlah_donasi'] ?? 0;
    $id_order_post = $_POST['id_order'] ?? '';

    // PERBAIKAN UTAMA #2: Ambil data dari session yang SUDAH PASTI BENAR (non-Anonim)
    $nama_donatur = $_SESSION['donasi']['nama_donatur'] ?? 'Anonim';
    $email = $_SESSION['donasi']['email'] ?? '-';
    $no_wa = $_SESSION['donasi']['no_wa'] ?? '-';
    $doa = $_SESSION['donasi']['doa'] ?? '';
    
    // Gunakan jumlah dari POST jika ada, jika tidak, gunakan dari session
    $jumlah_donasi_save = $jumlah_donasi_post > 0 ? $jumlah_donasi_post : $jumlah_donasi;
    
    $created_by = $_SESSION['user_id'] ?? null; 
    $created_by_param = $created_by !== null ? (int)$created_by : null;

    if ($metode_pembayaran && $jumlah_donasi_post > 0 && $id_order_post) {
        // Cek apakah id_order sudah ada di DB
        $cek = $conn->prepare("SELECT COUNT(*) FROM donasi WHERE id_order = ?");
        $cek->bind_param("s", $id_order_post);
        $cek->execute();
        $cek->bind_result($ada);
        $cek->fetch();
        $cek->close();

        if ($ada > 0) {
            // Update jika sudah ada
            $stmt = $conn->prepare("UPDATE donasi 
                SET nama_donatur=?, jumlah=?, doa=?, no_wa=?, email=?, metode_pembayaran=?, updated_at=NOW()
                WHERE id_order=?");
            // sdsssss (7 tipe data) => 7 placeholders
            $stmt->bind_param("sdsssss", $nama_donatur, $jumlah_donasi_save, $doa, $no_wa, $email, $metode_pembayaran, $id_order_post);
        } else {
            // Insert baru lengkap
            // Query memiliki 8 placeholders (?). Status di hardcode 'pending'
            $stmt = $conn->prepare("INSERT INTO donasi 
                (nama_donatur, jumlah, tanggal_donasi, doa, no_wa, email, metode_pembayaran, status, id_order, created_at, created_by)
                VALUES (?, ?, NOW(), ?, ?, ?, ?, 'pending', ?, NOW(), ?)"); 
            
            // String Tipe Data HARUS 8 karakter: "sdsssssi"
            // Variabel HARUS 8 buah: nama, jumlah(POST), doa, no_wa, email, metode, id_order(POST), created_by
            $stmt->bind_param("sdsssssi", 
                $nama_donatur, 
                $jumlah_donasi_save, 
                $doa, 
                $no_wa, 
                $email, 
                $metode_pembayaran, 
                $id_order_post, 
                $created_by_param
            );
        }

        if ($stmt->execute()) {
            $_SESSION['donasi']['metode_pembayaran'] = $metode_pembayaran;
            header("Location: /pembayaran_berhasil");
            exit;
        } else {
            echo "<div style='color:red;text-align:center;margin-top:20px'>
                Gagal menyimpan data donasi: " . htmlspecialchars($stmt->error) . "</div>";
        }
        $stmt->close();
    } else {
        echo "<div style='color:red;text-align:center;margin-top:20px'>
            Data donasi tidak lengkap. Silakan kembali ke halaman sebelumnya.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ... (Style CSS Anda tetap sama) ... */
        body {
            background: #f8f8f8;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 400px;
            margin: 0 auto;
            background: #fff;
            min-height: 100vh;
            padding-bottom: 20px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #fe9aa0;
            color: #fff;
            padding: 12px 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
            max-width: 400px;
            width: 100%;
            justify-self: center;
        }

        .header a {
            color: white;
            font-size: 18px;
            text-decoration: none;
        }

        .total-section {
            padding: 20px 15px 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 1px solid #eee;
        }

        .total-section h1 {
            color: #fe9aa0;
            font-weight: bold;
            font-size: 28px;
            margin-bottom: 0;
        }

        .rincian-link {
            color: #fe9aa0;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .countdown {
            background: #fe9aa0;
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 10px 0;
            font-size: 15px;
        }

        .payment-list {
            padding: 15px;
        }

        .accordion-item {
            border: none;
            border-bottom: 1px solid #eee;
        }

        .accordion-button {
            padding: 15px 0;
            font-weight: bold;
            background-color: white;
            color: black;
            font-size: 15px;
            border-radius: 0 !important;
        }

        .accordion-body {
            padding: 5px 0 15px;
        }

        .logo-group img {
            height: 20px;
            margin-right: 15px;
        }

        .method-item:hover {
            background-color: #f7f7f7;
        }

        .method-item input[type="radio"] {
            margin-right: 10px;
            accent-color: #fe9aa0;
        }

        .powered {
            text-align: center;
            margin: 30px 0 15px;
            color: #888;
            font-size: 12px;
        }

        .powered img {
            height: 15px;
            vertical-align: middle;
            margin-left: 5px;
        }

        .confirm-btn {
            background: #fe9aa0;
            color: white;
            font-weight: bold;
            border-radius: 25px;
            padding: 12px;
            width: 90%;
            display: block;
            margin: 0 auto;
            border: none;
            transition: background 0.2s;
        }

        .confirm-btn:hover {
            background: #f67c83;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="home.php"><i class="bi bi-arrow-left"></i></a>
        <span>Pembayaran</span>
        <span></span>
    </div>

    <div class="container">
        <div class="total-section">
            <div>
                <h1>Rp<?= number_format($jumlah_donasi, 0, ',', '.') ?></h1>
                <small>ID Order#<?= htmlspecialchars($id_order) ?></small>
            </div>
            <a href="#" class="rincian-link">Rincian</a>
        </div>

        <div class="countdown" id="countdown">Pilih dalam 23:59:43</div>

        <form method="POST" class="payment-list">
            <input type="hidden" name="id_order" value="<?= htmlspecialchars($id_order) ?>">
            <input type="hidden" name="jumlah_donasi" value="<?= htmlspecialchars($jumlah_donasi) ?>">

            <p class="fw-bold mb-3">Semua Metode Pembayaran</p>

            <div class="accordion" id="paymentAccordion">
                <?php $i = 0;
                foreach ($metode_pembayaran_grouped as $display_category => $group_data):
                    $collapse_id = 'collapse' . $i;
                    $heading_id = 'heading' . $i;
                    $db_category = $group_data['db_category'];
                    $methods = $group_data['methods'];
                ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="<?= $heading_id ?>">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#<?= $collapse_id ?>" aria-expanded="false"
                                aria-controls="<?= $collapse_id ?>">
                                <?= htmlspecialchars($display_category) ?>
                            </button>
                        </h2>
                        <div id="<?= $collapse_id ?>" class="accordion-collapse collapse"
                            aria-labelledby="<?= $heading_id ?>" data-bs-parent="#paymentAccordion">
                            <div class="accordion-body">
                                <div class="logo-group mb-2">
                                    <?php if (isset($logo_preview[$db_category])): ?>
                                        <?php foreach ($logo_preview[$db_category] as $logo_name): ?>
                                            <img src="../img/<?= htmlspecialchars($logo_name) ?>" alt="<?= htmlspecialchars($db_category) ?>">
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <hr>
                                <p class="small text-muted mb-2">Pilih salah satu metode:</p>
                                <?php foreach ($methods as $method): ?>
                                    <div class="method-item">
                                        <label class="w-100 d-flex align-items-center">
                                            <input type="radio" name="metode_pembayaran"
                                                value="<?= htmlspecialchars($method['nama']) ?>" required>
                                            <div class="d-flex flex-column">
                                                <strong><?= htmlspecialchars($method['nama']) ?></strong>
                                                <small class="text-muted">No. Rek:
                                                    <?= htmlspecialchars($method['no_rekening'] ?? '-') ?></small>
                                                <small class="text-muted">Ket:
                                                    <?= htmlspecialchars($method['keterangan'] ?? '-') ?></small>
                                            </div>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php $i++; endforeach; ?>
            </div>

            <div class="powered">
                Powered by <img src="../img/logo midtrans.jpg" alt="Midtrans">
            </div>

            <button type="submit" class="confirm-btn">Konfirmasi</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let timeLeft = (23 * 3600) + (59 * 60) + 43;
        const countdownElement = document.getElementById("countdown");
        function updateCountdown() {
            const h = String(Math.floor(timeLeft / 3600)).padStart(2, '0');
            const m = String(Math.floor((timeLeft % 3600) / 60)).padStart(2, '0');
            const s = String(timeLeft % 60).padStart(2, '0');
            countdownElement.textContent = `Pilih dalam ${h}:${m}:${s}`;
            if (timeLeft > 0) timeLeft--;
            else countdownElement.textContent = "Waktu habis!";
        }
        updateCountdown();
        setInterval(updateCountdown, 1000);
    </script>
</body>
</html>