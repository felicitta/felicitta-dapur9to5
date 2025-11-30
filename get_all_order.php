<?php
include "db.php";
header("Content-Type: application/json");

$sql = "
    SELECT 
        o.id AS order_id,
        o.user_id,
        u.username,
        DATE(o.created_at) AS tanggal,
        o.total_price
    FROM orders o
    LEFT JOIN users u ON u.id = o.user_id
    ORDER BY tanggal DESC, o.user_id ASC
";

$res = $conn->query($sql);

$data = [];

// PROSES PENGELOMPOKKAN
while ($row = $res->fetch_assoc()) {

    $key = $row["user_id"] . "_" . $row["tanggal"];

    if (!isset($data[$key])) {
        $data[$key] = [
            "user_id" => (int)$row["user_id"],
            "username" => $row["username"],
            "tanggal" => $row["tanggal"],
            "total_transaksi" => 0,
            "total_harga" => 0,
            "orders" => []
        ];
    }

    // Tambahkan order
    $data[$key]["orders"][] = [
        "order_id" => (int)$row["order_id"],
        "total_price" => (int)$row["total_price"]
    ];

    $data[$key]["total_transaksi"] += 1;
    $data[$key]["total_harga"] += (int)$row["total_price"];
}

echo json_encode(array_values($data));
