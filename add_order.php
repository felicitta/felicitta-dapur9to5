<?php
include "db.php";
header("Content-Type: application/json");

$user_id  = $_POST["user_id"] ?? "";
$food_id  = $_POST["food_id"] ?? "";
$quantity = $_POST["quantity"] ?? "";

if ($user_id == "" || $food_id == "" || $quantity == "") {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
    exit;
}

// ========= GET FOOD PRICE ===========
$getPrice = $conn->prepare("SELECT price FROM foods WHERE id=?");
$getPrice->bind_param("i", $food_id);
$getPrice->execute();
$result = $getPrice->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "Makanan tidak ditemukan"]);
    exit;
}

$food = $result->fetch_assoc();
$price = $food["price"];
$total_price = $price * $quantity;

// ========= INSERT TO ORDERS =========
$insertOrder = $conn->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
$insertOrder->bind_param("ii", $user_id, $total_price);

if (!$insertOrder->execute()) {
    echo json_encode(["success" => false, "message" => "Gagal membuat order"]);
    exit;
}

$order_id = $insertOrder->insert_id;

// ========= INSERT TO ORDER ITEMS =========
$insertItem = $conn->prepare("
    INSERT INTO order_items (order_id, food_id, quantity, price) 
    VALUES (?, ?, ?, ?)
");
$insertItem->bind_param("iiii", $order_id, $food_id, $quantity, $price);
$insertItem->execute();

echo json_encode([
    "success" => true,
    "message" => "Order berhasil",
    "order_id" => $order_id
]);
?>
