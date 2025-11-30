<?php
include "db.php";
header("Content-Type: application/json");

$id = $_POST["id"] ?? "";

if ($id == "") {
    echo json_encode(["success" => false, "message" => "ID kosong"]);
    exit;
}

$query = $conn->query("DELETE FROM users WHERE id='$id'");

if ($query) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal delete"]);
}
?>
