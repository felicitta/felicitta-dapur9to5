<?php
include "db.php";
header("Content-Type: application/json");

$id       = $_POST["id"];
$name     = $_POST["name"];
$price    = $_POST["price"];
$category = $_POST["category"];

$imageSQL = "";
$imageName = "";

// Jika user upload gambar baru
if (isset($_FILES["image"])) {
    $targetDir = "uploads/";
    $imageName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $imageName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $imageSQL = ", image='$imageName'";
    }
}

$update = "UPDATE foods SET name='$name', price='$price', category='$category' $imageSQL WHERE id='$id'";
if ($conn->query($update)) {
    echo json_encode(["success" => true, "message" => "Berhasil update makanan"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal update makanan"]);
}
?>
