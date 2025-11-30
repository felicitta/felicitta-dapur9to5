<?php
header("Content-Type: application/json");
include "db.php";

// Pastikan method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request"
    ]);
    exit;
}

// Ambil ID
$id = $_POST["id"] ?? "";

if ($id == "") {
    echo json_encode([
        "success" => false,
        "message" => "ID tidak ditemukan"
    ]);
    exit;
}

// Ambil nama file gambar untuk dihapus dari folder uploads/
$check = $conn->query("SELECT image FROM foods WHERE id='$id'");
if ($check->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Data tidak ditemukan"
    ]);
    exit;
}

$data = $check->fetch_assoc();
$imageFile = $data["image"];

// Hapus data di database
$query = $conn->query("DELETE FROM foods WHERE id='$id'");

if ($query) {

    // Hapus file gambar jika ada
    if (!empty($imageFile) && file_exists("uploads/" . $imageFile)) {
        unlink("uploads/" . $imageFile);
    }

    echo json_encode([
        "success" => true,
        "message" => "Menu berhasil dihapus"
    ]);

} else {
    echo json_encode([
        "success" => false,
        "message" => "Gagal menghapus data"
    ]);
}
?>
