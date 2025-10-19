<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE, POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'config/koneksi.php';

$input = json_decode(file_get_contents("php://input"), true);
$id = isset($input['id']) ? (int)$input['id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $affectedRows = $stmt->affected_rows;
    $stmt->close();
    
    echo json_encode([
        "isSuccess" => $result && $affectedRows > 0,
        "message" => $result && $affectedRows > 0 
            ? "Data pegawai berhasil dihapus" 
            : "ID tidak ditemukan atau gagal menghapus"
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "ID tidak valid atau tidak ditemukan"
    ]);
}
?>
