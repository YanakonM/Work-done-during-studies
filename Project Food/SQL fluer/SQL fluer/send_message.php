<?php
$host = 'localhost';
$db = 'cant_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับข้อมูลจาก Flutter
$content = $_POST['content'] ?? ''; // ข้อความ
$currentUserId = $_POST['currentUserId'] ?? 0; // ID ผู้ส่ง
$otherUserId = $_POST['otherUserId'] ?? 0; // ID ผู้รับ
$mediaType = $_POST['media_type'] ?? null; // ชนิดของไฟล์ (image หรือ video)
$mediaUrl = $_POST['media_url'] ?? null; // URL ของไฟล์มีเดีย
$timestamp = date("Y-m-d H:i:s"); // Timestamp

$sql = "INSERT INTO messages (content, media_type, media_url, sender_id, receiver_id, created_at) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssiis", $content, $mediaType, $mediaUrl, $currentUserId, $otherUserId, $timestamp); // เปลี่ยนประเภทของตัวแปรใน bind_param

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}

$stmt->close();
$conn->close();
?>
