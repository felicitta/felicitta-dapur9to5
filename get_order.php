<?php
include "db.php";
header("Content-Type: application/json");

$user_id = $_GET["user_id"] ?? "";

if ($user_id == "") {
    echo json_encode(["success" => false, "message" => "User ID kosong"]);
    exit;
}

$query = $conn->prepare("
    SELECT id, total_price, created_at 
    FROM orders 
    WHERE user_id = ?
    ORDER BY id DESC
");
$query->bind_param("i", $user_id);
$query->execute();

$result = $query->get_result();

$orders = [];

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode([
    "success" => true,
    "orders" => $orders
]);
?>
