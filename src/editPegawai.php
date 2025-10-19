<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'config/koneksi.php';

$input = json_decode(file_get_contents("php://input"), true);

$id       = $input['id'] ?? '';
$name     = $conn->real_escape_string($input['name'] ?? '');
$position = $conn->real_escape_string($input['position'] ?? '');
$phone    = $conn->real_escape_string($input['phone'] ?? '');
$email    = $conn->real_escape_string($input['email'] ?? '');
$address  = $conn->real_escape_string($input['address'] ?? '');

if ($id && $name && $position && $phone && $email) {
    $query = "UPDATE employees SET 
                name='$name', 
                position='$position', 
                phone='$phone', 
                email='$email', 
                address='$address'
              WHERE id=$id";

    $result = $conn->query($query);

    echo json_encode([
        "isSuccess" => $result,
        "message" => $result ? "Data pegawai berhasil diubah" : "Gagal mengubah data pegawai"
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Data tidak lengkap untuk update pegawai."
    ]);
}
?>
