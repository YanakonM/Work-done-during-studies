<?php
require 'connect.php'; // เชื่อมต่อฐานข้อมูล

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT id FROM users WHERE username = ? AND password = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode([
        "status" => "success",
        "userId" => $user['id']
    ]);
} else {
    echo json_encode([
        "status" => "failed",
        "message" => "Invalid username or password"
    ]);
}
?>
