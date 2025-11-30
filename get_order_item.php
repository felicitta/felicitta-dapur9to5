<?php
include "db.php";
header("Content-Type: application/json");

$order_id = $_GET["order_id"] ?? "";

if ($order_id == "") {
    echo json_encode(["success" => false, "message" => "Order ID kosong"]);
    exit;
}

$query = $conn->prepare("
    SELECT oi.quantity, oi.price, f.name
    FROM order_items oi
    JOIN foods f ON oi.food_id = f.id
    WHERE oi.order_id = ?
");
$query->bind_param("i", $order_id);
$query->execute();

$result = $query->get_result();
$items = [];

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode([
    "success" => true,
    "items" => $items
]);
?>
