<?php
include "db.php";
header("Content-Type: application/json");

if (!isset($_GET['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = intval($_GET['user_id']);

$q = $conn->query("
    SELECT id, total_price, created_at 
    FROM orders 
    WHERE user_id = $user_id
    ORDER BY id DESC
");

$data = [];

while ($row = $q->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
