<?php
include "db.php";
header("Content-Type: application/json");

// ===================================
// CEK PARAMETER
// ===================================
if (!isset($_GET["id"])) {
    echo json_encode(["error" => "Missing order ID"]);
    exit;
}

$orderId = intval($_GET["id"]);

// ===================================
// GET DATA ORDER
// ===================================
$orderQuery = $conn->prepare("
    SELECT 
        o.id,
        o.total_price,
        o.created_at
    FROM orders o
    WHERE o.id = ?
");
$orderQuery->bind_param("i", $orderId);
$orderQuery->execute();
$orderResult = $orderQuery->get_result();

if ($orderResult->num_rows === 0) {
    echo json_encode(["error" => "Order not found"]);
    exit;
}

$order = $orderResult->fetch_assoc();

// ===================================
// GET ITEM ORDER
// ===================================
$itemQuery = $conn->prepare("
    SELECT 
        oi.food_id,
        f.name AS food_name,
        f.price,
        oi.quantity
    FROM order_items oi
    JOIN foods f ON oi.food_id = f.id
    WHERE oi.order_id = ?
");
$itemQuery->bind_param("i", $orderId);
$itemQuery->execute();
$itemResult = $itemQuery->get_result();

$items = [];
while ($row = $itemResult->fetch_assoc()) {
    $items[] = $row;
}

// ===================================
// OUTPUT JSON FINAL
// ===================================
echo json_encode([
    "order" => $order,
    "items" => $items
]);
?>
