<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include './config/koneksi.php';
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['email']) && !empty($data['password']) && !empty($data['name'])) {
    $email = $data['email'];
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $name = $data['name'];

    // Cek apakah email sudah terdaftar
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["isSuccess" => false, "message" => "Email sudah terdaftar"]);
        exit;
    }

    // Simpan user baru
    $insert = $conn->prepare("INSERT INTO users (email, password, name) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $email, $password, $name);

    if ($insert->execute()) {
        echo json_encode(["isSuccess" => true, "message" => "Registrasi berhasil"]);
    } else {
        echo json_encode(["isSuccess" => false, "message" => "Gagal registrasi"]);
    }

} else {
    echo json_encode(["isSuccess" => false, "message" => "Data tidak lengkap"]);
}
?>
