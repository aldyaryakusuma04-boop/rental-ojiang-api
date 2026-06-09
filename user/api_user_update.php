<?php
header("Content-Type: application/json");
include "../koneksi.php";

/** @var mysqli $conn */

$id_user      = $_POST['id_user']      ?? '';
$nama_lengkap = $_POST['nama_lengkap'] ?? '';
$nik          = $_POST['nik']          ?? '';
$no_telepon   = $_POST['no_telepon']   ?? '';
$alamat       = $_POST['alamat']       ?? '';
$email        = $_POST['email']        ?? '';
$role         = $_POST['role']         ?? '';

if ($id_user === '') {
    echo json_encode([
        "status"  => false,
        "message" => "ID User wajib diisi untuk melakukan update"
    ], JSON_PRETTY_PRINT);
    exit;
}

$stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, nik = ?, no_telepon = ?, alamat = ?, email = ?, role = ? WHERE id_user = ?");
$stmt->bind_param("sssssss", $nama_lengkap, $nik, $no_telepon, $alamat, $email, $role, $id_user);

if ($stmt->execute()) {
    echo json_encode([
        "status"  => true,
        "message" => "Data user berhasil diupdate"
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "status"  => false,
        "message" => "Data gagal diupdate: " . $conn->error
    ], JSON_PRETTY_PRINT);
}

$stmt->close();
$conn->close();
?>
