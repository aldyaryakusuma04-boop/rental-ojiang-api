<?php
header("Content-Type: application/json");
include "../koneksi.php";

/** @var mysqli $conn */

$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status"  => true,
    "message" => "Data user berhasil diambil",
    "data"    => $data
], JSON_PRETTY_PRINT);

$conn->close();
?>
