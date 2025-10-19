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

if (!empty($data['email']) && !empty($data['password'])) {
    $email = $data['email'];
    $password = $data['password'];

    // Ambil data user dari database
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Cek apakah password cocok
        if (password_verify($password, $user['password'])) {
            echo json_encode([
                "isSuccess" => true,
                "message" => "Login berhasil",
                "data" => [
                    "id" => $user['id'],
                    "name" => $user['name'],
                    "email" => $user['email']
                ]
            ]);
        } else {
            echo json_encode(["isSuccess" => false, "message" => "Password salah"]);
        }
    } else {
        echo json_encode(["isSuccess" => false, "message" => "Email tidak ditemukan"]);
    }

} else {
    echo json_encode(["isSuccess" => false, "message" => "Data tidak lengkap"]);
}
?>
