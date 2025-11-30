<?php
include "db.php";
header("Content-Type: application/json");

$q = $conn->query("SELECT id, username, role FROM users ORDER BY id DESC");

$data = [];
while ($row = $q->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
