<?php
include "db.php";
header("Content-Type: application/json");

// Ambil input
$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";
$role     = $_POST["role"] ?? "user";

// Validasi input
if ($username == "" || $password == "") {
    echo json_encode(["success" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

// Cek username sudah ada atau belum
$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Username sudah digunakan"]);
    exit;
}

// Simpan user baru
$query = $conn->prepare("INSERT INTO users(username, password, role) VALUES (?, ?, ?)");
$query->bind_param("sss", $username, $password, $role);

if ($query->execute()) {
    echo json_encode(["success" => true, "message" => "User berhasil ditambahkan"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal menambahkan user"]);
}
?>
