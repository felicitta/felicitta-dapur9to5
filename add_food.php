<?php
include "db.php";
header("Content-Type: application/json");

$name      = $_POST["name"] ?? "";
$price     = $_POST["price"] ?? "";
$category  = $_POST["category"] ?? "";
$imageName = "";

if (!isset($_FILES["image"])) {
    echo json_encode(["success" => false, "message" => "Gambar belum diupload"]);
    exit;
}

// Folder upload
$targetDir = "uploads/";
$imageName = time() . "_" . basename($_FILES["image"]["name"]);
$targetFile = $targetDir . $imageName;

if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {

    $query = $conn->prepare("INSERT INTO foods(name, price, image, category) VALUES (?, ?, ?, ?)");
    $query->bind_param("siss", $name, $price, $imageName, $category);

    if ($query->execute()) {
        echo json_encode(["success" => true, "message" => "Menu berhasil ditambahkan"]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal menyimpan ke database"]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Gagal upload file"]);
}
?>
