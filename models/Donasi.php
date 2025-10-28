<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nama_donatur'])) {
    return; // hentikan eksekusi kalau bukan dari form donasi
}
require_once __DIR__ . "/../config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_donatur = $_POST['nama_donatur'];
    $jumlah = $_POST['jumlah'];
    $tanggal_donasi = date('Y-m-d');
    $doa = $_POST['doa'];
    $no_wa = $_POST['no_wa'];
    $email = $_POST['email'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $status = "Pending";
    $id_order = "ORD" . date("YmdHis");
    $created_by = 1;

    $sql = "INSERT INTO donasi 
            (nama_donatur, jumlah, tanggal_donasi, doa, no_wa, email, metode_pembayaran, status, id_order, created_at, updated_at, created_by)
            VALUES 
            ('$nama_donatur', '$jumlah', '$tanggal_donasi', '$doa', '$no_wa', '$email', '$metode_pembayaran', '$status', '$id_order', NOW(), NOW(), '$created_by')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
            alert('Terima kasih! Donasi kamu berhasil disimpan.');
            window.location.href = 'konfirmasi_donasi.php?id_order=$id_order';
        </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
