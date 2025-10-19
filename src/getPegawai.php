<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'config/koneksi.php';

$query = "SELECT id, name, position, phone, email, address FROM employees ORDER BY id DESC";
$result = $conn->query($query);

$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode([
        "isSuccess" => true,
        "message" => "Data pegawai ditemukan",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Tidak ada data pegawai",
        "data" => []
    ]);
}
?>
