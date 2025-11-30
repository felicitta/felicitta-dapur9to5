<?php
include "db.php";
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success"=>false,"message"=>"Invalid request"]);
    exit;
}

$username = isset($_POST["username"]) ? $_POST["username"] : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username=? AND password=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    echo json_encode(["success"=>true] + $user);
} else {
    echo json_encode(["success"=>false, "message"=>"Username atau password salah"]);
}
