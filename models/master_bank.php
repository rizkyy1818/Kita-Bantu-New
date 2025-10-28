<?php
require_once __DIR__ . '/../config/database.php';

function getAllMetodePembayaran() {
    $conn = getDbConnection(); // ✅ huruf besar kecil harus sama!

    if (!$conn) {
        die("Koneksi database gagal.");
    }

    $sql = "SELECT * FROM master_bank WHERE status = 'aktif'";
    $result = $conn->query($sql);

    if (!$result) {
        die("Query error: " . $conn->error);
    }

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    $conn->close();
    return $data;
}
?>
