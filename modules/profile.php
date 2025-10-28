<?php
session_start();

// Mengarahkan ke model
require_once __DIR__ . '/../models/user.php';

// Ambil koneksi global (agar bisa ditutup)
global $conn;

// --- PENGECEKAN ID PENGGUNA YANG Fleksibel ---
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $is_demo = false; // Pengguna asli sedang login
} else {
    // ID default untuk akses tanpa login
    $user_id = 1;
    $is_demo = true; // Mode demo aktif
}

// --- 1. AMBIL DATA PENGGUNA MELALUI MODEL ---
$user = getUserById($user_id);

// --- LOGIKA DATA PLACEHOLDER ---
if (!$user) {
    // Tutup koneksi terlebih dahulu
    if ($conn) {
        mysqli_close($conn);
    }

    // Ganti dengan data placeholder (profil anonim)
    $user = [
        'nama_lengkap' => 'Profil Publik',
        'email' => 'publik@profil.com',
        'tanggal_lahir' => '0000-00-00',
        'bio' => 'Ini adalah profil yang ditampilkan secara default ketika tidak ada sesi login.',
        'file_foto' => null
    ];
    $formatted_dob = '-';
    $is_demo = true; // Pertahankan $is_demo agar tombol edit tetap menjadi Login

} else {
    // Format tanggal lahir hanya jika data berhasil diambil
    $formatted_dob = $user['tanggal_lahir'] ? date('d/m/Y', strtotime($user['tanggal_lahir'])) : '-';

    // WAJIB: Tutup koneksi
    if ($conn) {
        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* CSS Anda */
        body {
            background: #f2f2f2;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .phone-wrapper {
            width: 100%;
            max-width: 425px;
            background: #fff;
            min-height: 100vh;
            border: 1px solid #ddd;
        }

        .header {
            background: #f99ca8;
            color: white;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            font-weight: bold;
            border-radius: 0;
            position: relative;
            height: 170px;
        }

        .header a {
            color: white;
            text-decoration: none;
            font-size: 20px;
            margin-right: 8px;
        }

        .avatar-wrapper {
            position: absolute;
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 42px;
            color: #f99ca8;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background-size: cover;
            background-position: center;
        }

        .profile-content {
            padding: 30px 20px 20px 20px;
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
            background: white;
            margin-top: -20px;
            box-shadow: 0 -5px 10px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 1;
        }

        .info-item {
            border-bottom: 1px solid #eee;
            padding: 12px 0;
        }

        .info-label {
            font-size: 13px;
            font-weight: 600;
            color: #888;
            margin-bottom: 3px;
        }

        .alert-info-custom {
            background: #ffe4e4;
            border: none;
            font-size: 13px;
            color: #f06c6c;
            border-radius: 10px;
            padding: 10px;
            margin-top: 10px;
        }

        .btn-edit {
            background: #f99ca8;
            color: white;
            border-radius: 50px;
            font-weight: bold;
            padding: 12px;
            width: 100%;
            margin-top: 20px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            color: #aaa;
            margin: 20px 0;
        }

        .demo-alert {
            display: none;
        }

        /* <-- Ini yang dihilangkan */
    </style>
</head>

<body>
    <div class="phone-wrapper">
        <div class="header">
            <a href="#" onclick="window.history.back()"><i class="bi bi-arrow-left"></i></a>
            <span>Profile</span>
            <div class="avatar-wrapper"                
                style="<?php echo $user['file_foto'] ? 'background-image: url(uploads/' . htmlspecialchars($user['file_foto']) . ');' : ''; ?>">
                <?php if (empty($user['file_foto'])): ?>
                    <i class="bi bi-person"></i>
                <?php endif; ?>
                </div>
            </div>

        <div class="profile-content">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-check-circle-fill text-danger me-1"></i> Nama
                    Lengkap
                    </div>
                <div class="fw-bold"><?php echo htmlspecialchars($user['nama_lengkap']); ?></div>
                </div>
            <div class="info-item">
                <div class="info-label"><i class="bi bi-check-circle-fill text-danger me-1"></i> Email
                </div>
                <div class="fw-bold"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
            <div class="info-item">
                <div class="info-label"><i class="bi bi-check-circle-fill text-danger me-1"></i> Tanggal
                    Lahir
                    </div>
                <div class="fw-bold"><?php echo $formatted_dob; ?></div>
                </div>
            <div class="info-item">
                <div class="info-label"><i                        
                        class="bi bi-<?php echo $user['bio'] ? 'check' : 'x'; ?>-circle-fill text-<?php echo $user['bio'] ? 'danger' : 'secondary'; ?> me-1"></i>
                    Bio Singkat</div>
                <div class="fw-bold">
                    
                    <?php echo $user['bio'] ? nl2br(htmlspecialchars($user['bio'])) : 'Belum ada bio'; ?></div>
                </div>

            <div class="alert alert-info-custom">
                Informasi berikut hanya dapat dilihat oleh kamu dan tidak akan kami publikasikan
                </div>

            <?php if (!isset($is_demo)): ?>
                <a href="/edite_profile" class="btn btn-edit"> Edit profile</a>
            <?php else: ?>
                <a href="/edite_profile" class="btn btn-edit"> Edit profile</a>
            <?php endif; ?>
            </div>

        <div class="footer-text">
            KitaBantu. v1.0
            </div>
        </div>


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>