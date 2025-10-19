<?php
$host = "db"; // sesuai nama service MySQL di docker-compose.yml
$user = "app_user";
$pass = "password123";
$db   = "db_uts";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die(json_encode(["isSuccess" => false, "message" => "Koneksi gagal: " . $conn->connect_error]));
}
?>
