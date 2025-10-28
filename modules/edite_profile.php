<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/user.php';

// ==========================
// ID pengguna yang ingin diedit (sementara tanpa login)
$user_id = 1; // <- ganti sesuai data di tabel users kamu
// ==========================

// Ambil data user lama
$user_data_lama = getUserById($user_id);
if (!$user_data_lama) {
    die("User dengan ID $user_id tidak ditemukan di database.");
}

$message = "";
$error = false;

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'] ?? '';
    $email = $_POST['email'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? null;
    $bio = $_POST['bio'] ?? '';
    $file_foto_path = $user_data_lama['file_foto']; // default lama

    // Upload foto baru jika ada
    if (!empty($_FILES['file_foto']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . basename($_FILES["file_foto"]["name"]);
        if (move_uploaded_file($_FILES["file_foto"]["tmp_name"], $target_file)) {
            $file_foto_path = "uploads/" . basename($_FILES["file_foto"]["name"]);
        } else {
            $error = true;
            $message = "Gagal mengupload foto.";
        }
    }

    // Ambil password lama (karena kita tidak ubah password di form)
    $password_lama = $user_data_lama['password'];

    if (!$error) {
        if (updateUserProfile(
            $user_id,
            $nama_lengkap,
            $email,
            $tanggal_lahir,
            $bio,
            $file_foto_path,
        )) {
            header("Location: /profile?status=updated");
            exit;
        } else {
            $error = true;
            $message = "Gagal memperbarui profil.";
        }
    }
}

$user = getUserById($user_id);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f8f8;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
            font-family: 'Arial', sans-serif;
        }

        .phone-wrapper {
            width: 100%;
            max-width: 425px;
            background: #f88da0;
            min-height: 100vh;
            border: 1px solid #ddd;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: linear-gradient(180deg, #f99ca8, #f88da0);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-weight: 500;
        }

        .avatar-section {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            margin-bottom: 25px;
        }

        .avatar {
            width: 100px;
            height: 100px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 50px;
            color: #f99ca8;
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background-size: cover;
            background-position: center;
        }

        .avatar i.bi-camera-fill {
            position: absolute;
            bottom: 3px;
            right: 3px;
            background: white;
            color: #ff9cad;
            font-size: 13px;
            padding: 6px;
            border-radius: 50%;
            border: 2px solid #ff9cad;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            background: #fff;
            border-radius: 30px 30px 0 0;
            padding: 30px 20px 20px 20px;
            flex-grow: 1;
            box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.05);
        }

        .btn-confirm {
            background: #f99ca8;
            color: white;
            border: none;
            border-radius: 30px;
            padding: 12px;
            width: 100%;
            font-weight: 500;
            margin-top: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="phone-wrapper">
        <div class="header">
            <a href="../profile.php"><i class="bi bi-arrow-left"></i></a>
            <span>Edit Profile</span>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $error ? 'danger' : 'success'; ?> mx-3 mt-3" role="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="avatar-section">
            <input type="file" id="file_foto_input" name="file_foto" style="display: none;" accept="image/*" form="editForm">
            <div class="avatar" onclick="document.getElementById('file_foto_input').click()"
                style="<?php echo $user['file_foto'] ? 'background-image: url(../' . htmlspecialchars($user['file_foto']) . ');' : ''; ?>">
                <?php if (empty($user['file_foto'])): ?>
                    <i class="bi bi-person"></i>
                <?php endif; ?>
                <i class="bi bi-camera-fill"></i>
            </div>
        </div>

        <div class="form-container">
            <form method="POST" action="" id="editForm" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                        value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                        value="<?php echo htmlspecialchars($user['tanggal_lahir']); ?>">
                </div>
                <div class="mb-3">
                    <label for="bio" class="form-label">Bio Singkat</label>
                    <textarea class="form-control" id="bio" name="bio"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                </div>
                <button type="submit" class="btn btn-confirm">Konfirmasi</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('file_foto_input').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const avatarDiv = document.querySelector('.avatar');
                    avatarDiv.style.backgroundImage = `url(${e.target.result})`;
                    const icon = avatarDiv.querySelector('.bi-person');
                    if (icon) icon.style.display = 'none';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
