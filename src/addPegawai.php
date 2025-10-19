<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'config/koneksi.php';

$input = json_decode(file_get_contents("php://input"), true);

$name     = $conn->real_escape_string($input['name'] ?? '');
$position = $conn->real_escape_string($input['position'] ?? '');
$phone    = $conn->real_escape_string($input['phone'] ?? '');
$email    = $conn->real_escape_string($input['email'] ?? '');
$address  = $conn->real_escape_string($input['address'] ?? '');

if ($name && $position && $phone && $email) {
    $query = "INSERT INTO employees (name, position, phone, email, address) 
              VALUES ('$name', '$position', '$phone', '$email', '$address')";
    $result = $conn->query($query);

    echo json_encode([
        "isSuccess" => $result,
        "message" => $result ? "Pegawai berhasil ditambahkan" : "Gagal menambahkan pegawai"
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Data tidak lengkap. Harap isi semua field yang diperlukan."
    ]);
}
?>
