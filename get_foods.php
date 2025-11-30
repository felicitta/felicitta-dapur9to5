<?php
include "db.php";

header("Content-Type: application/json");

$query = $conn->query("SELECT id, name, price, COALESCE(image, '') AS image FROM foods");

$data = [];

while ($row = $query->fetch_assoc()) {
    $row["id"] = (int) $row["id"];
    $row["price"] = (int) $row["price"];
    $data[] = $row;
}

echo json_encode($data);
?>
