<?php
header("Content-Type: application/json");
include "../koneksi.php";

/** @var mysqli $conn */

$id_user = $_POST['id_user'] ?? '';

if ($id_user === '') {
    echo json_encode([
        "status"  => false,
        "message" => "ID User tidak boleh kosong"
    ], JSON_PRETTY_PRINT);
    exit;
}

$stmt = $conn->prepare("DELETE FROM users WHERE id_user = ?");
$stmt->bind_param("s", $id_user);

if ($stmt->execute()) {
    echo json_encode([
        "status"  => true,
        "message" => "Data user berhasil dihapus"
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "status"  => false,
        "message" => "Data gagal dihapus: " . $conn->error
    ], JSON_PRETTY_PRINT);
}

$stmt->close();
$conn->close();
?>
