<?php
// Kết nối đến MySQL theo mô hình thực nghiệm Source 90
$host = "localhost";
$user = "root";
$pass = "";
$db   = "baixe_nhom8";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>