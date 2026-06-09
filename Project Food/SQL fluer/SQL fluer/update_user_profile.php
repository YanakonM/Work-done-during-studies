<?php
require 'connect.php'; // ตรวจสอบว่ามีไฟล์นี้จริง

$userId = $_POST['userId'];
$username = $_POST['username'];
$email = $_POST['email']; // รับอีเมลจาก Flutter

// ตรวจสอบว่ามีการอัปโหลดไฟล์หรือไม่
if (isset($_FILES['image'])) {
    $image = $_FILES['image']['name'];
    $target = 'uploads/' . basename($image);
    
    // อัปโหลดไฟล์ไปยังโฟลเดอร์ที่ระบุ
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        // อัปเดตชื่อผู้ใช้, อีเมล และรูปโปรไฟล์
        $sql = "UPDATE users SET username = ?, email = ?, profile_image = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $username, $email, $target, $userId);
    }
} else {
    // ถ้าไม่มีการอัปโหลดไฟล์ก็อัปเดตเฉพาะชื่อและอีเมล
    $sql = "UPDATE users SET username = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $username, $email, $userId);
}

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "failed"]);
}

$stmt->close();
$conn->close();
?>
