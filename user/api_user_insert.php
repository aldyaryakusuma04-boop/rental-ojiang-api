<?php
header("Content-Type: application/json");
include "../koneksi.php";

/** @var mysqli $conn */

$id_user      = $_POST['id_user']      ?? uniqid('user_');
$nama_lengkap = $_POST['nama_lengkap'] ?? '';
$nik          = $_POST['nik']          ?? '';
$no_telepon   = $_POST['no_telepon']   ?? '';
$alamat       = $_POST['alamat']       ?? '';
$email        = $_POST['email']        ?? '';
$role         = $_POST['role']         ?? 'pelanggan';
$created_at   = date('Y-m-d H:i:s');

if ($nama_lengkap === '' || $nik === '' || $no_telepon === '') {
    echo json_encode([
        "status"  => false,
        "message" => "Nama Lengkap, NIK, dan No Telepon wajib diisi"
    ], JSON_PRETTY_PRINT);
    exit;
}

$stmt = $conn->prepare("INSERT INTO users (id_user, nama_lengkap, nik, no_telepon, alamat, email, role, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $id_user, $nama_lengkap, $nik, $no_telepon, $alamat, $email, $role, $created_at);

if ($stmt->execute()) {
    echo json_encode([
        "status"  => true,
        "message" => "Data user berhasil ditambahkan"
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "status"  => false,
        "message" => "Data gagal ditambahkan: " . $conn->error
    ], JSON_PRETTY_PRINT);
}

$stmt->close();
$conn->close();
?>
