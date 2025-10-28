<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Jabatan.php';
require_once __DIR__ . '/models/posts.php';
require_once __DIR__ . '/models/Donasi.php';
require_once __DIR__ . '/models/master_bank.php';


$request = $_SERVER['REQUEST_URI'];
$request = parse_url($request, PHP_URL_PATH);

// Routing sederhana
switch ($request) {
    case '/':
    case '/index.php':
        require_once __DIR__ . '/modules/login.php';
        break;

    // Modul User
    case '/user':
    case '/user/index':
        require_once __DIR__ . '/modules/user.php';
        break;

    // Modul Jabatan
    case '/jabatan':
    case '/jabatan/index':
        require_once __DIR__ . '/modules/jabatan.php';
        break;

    case '/login':
    case '/login/index':
        require_once __DIR__ . '/modules/login.php';
        break;

    case '/dashboard':
    case '/dashboard/index':
        require_once __DIR__ . '/modules/dashboard.php';
        break;

    case '/proses':
    case '/proses/index':
        require_once __DIR__ . '/modules/proses.php';
        break;

    case '/kategori':
    case '/kategori/index':
        require_once __DIR__ . '/modules/kategori.php';
        break;
    
    case '/detail_post':
    case '/detail_post/index':
        require_once __DIR__ . '/modules/detail_post.php';
        break;
    case '/donasi':
    case '/donasi/index':
        require_once __DIR__ . '/modules/donasi.php';
        break;
    case '/konfirmasi_donasi':
    case '/konfirmasi_donasi/index':
        require_once __DIR__ . '/modules/konfirmasi_donasi.php';
        break;
    case '/register':
    case '/register/index':
        require_once __DIR__ . '/modules/register.php';
        break;
    case '/sebelum_login':
    case '/sebelum_login/index':
        require_once __DIR__ . '/modules/sebelum_login.php';
        break;
    case '/metode_pembayaran':
    case '/metode_pembayaran/index':
        require_once __DIR__ . '/modules/metode_pembayaran.php';
        break;
    case '/ubah_kata_sandi':
    case '/ubah_kata_sandi/index':
        require_once __DIR__ . '/modules/ubah_kata_sandi.php';
        break;
    case '/lupa_kata_sandi':
    case '/lupa_kata_sandi/index':
        require_once __DIR__ . '/modules/lupa_kata_sandi.php';
        break;
    case '/akun':
    case '/akun/index':
        require_once __DIR__ . '/modules/akun.php';
        break;
    case '/riwayat':
    case '/riwayat/index':
        require_once __DIR__ . '/modules/riwayat.php';
        break;
    case '/cerita_penggalangan_dana':
    case '/cerita_penggalangan_dana/index':
        require_once __DIR__ . '/modules/cerita_penggalangan_dana.php';
        break;
    case '/faq':
    case '/faq/index':
        require_once __DIR__ . '/modules/faq.php';
        break;
    case '/syarat_dan_ketentuan':
    case '/syarat_dan_ketentuan/index':
        require_once __DIR__ . '/modules/syarat_dan_ketentuan.php';
        break;
    case '/tentang_kita_bantu':
    case '/tentang_kita_bantu/index':
        require_once __DIR__ . '/modules/tentang_kita_bantu.php';
        break;
    case '/edite_profile':
    case '/edite_profile/index':
        require_once __DIR__ . '/modules/edite_profile.php';
        break;
    case '/profile':
    case '/profile/index':
        require_once __DIR__ . '/modules/profile.php';
        break;
    case '/pembayaran_berhasil':
    case '/pembayaran_berhasil/index':
        require_once __DIR__ . '/modules/pembayaran_berhasil.php';
        break;

    case '/admin/dashboard':
    case '/admin/dashboard/index':
        require_once __DIR__ . '/modules/admin/dashboard.php';
        break;


    default:
        http_response_code(404);
        echo "Halaman tidak ditemukan!";
        break;
}
