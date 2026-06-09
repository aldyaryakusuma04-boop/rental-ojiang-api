<?php
$conn = new mysqli(
    "sql312.infinityfree.com",  
    "if0_42108311",                
    "dShJb6e05GK9",             
    "if0_42108311_mobil_ojing"          
);

if ($conn->connect_error) {
    die(json_encode([
        "status"  => false,
        "message" => "Koneksi gagal: " . $conn->connect_error
    ]));
}
?>