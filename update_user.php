<?php
include "db.php";
header("Content-Type: application/json");

$id       = $_POST["id"] ?? "";
$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";
$role     = $_POST["role"] ?? "";

if ($id == "" || $username == "" || $role == "") {
    echo json_encode(["success" => false, "message" => "Data kurang"]);
    exit;
}

if ($password == "") {
    // update tanpa ganti password
    $query = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
    $query->bind_param("ssi", $username, $role, $id);
} else {
    // update dengan password baru
    $query = $conn->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
    $query->bind_param("sssi", $username, $password, $role, $id);
}

if ($query->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Update gagal"]);
}
?>
