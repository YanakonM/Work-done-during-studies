<?php
require 'connect.php'; // ตรวจสอบว่ามีไฟล์นี้จริง

$userId = $_GET['userId']; // รับ userId จาก Flutter

// เพิ่มการดึงอีเมลร่วมกับ username และ profile_image
$sql = "SELECT username, email, profile_image FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row); // ส่งข้อมูลกลับไปยัง Flutter รวมถึงอีเมล
} else {
    echo json_encode(["message" => "User not found"]);
}

$stmt->close();
$conn->close();
?>
