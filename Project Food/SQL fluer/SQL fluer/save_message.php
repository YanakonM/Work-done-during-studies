<?php
$host = 'localhost';
$db = 'cant_db'; // ใส่ชื่อฐานข้อมูลที่ถูกต้อง
$user = 'root';
$pass = '';

// เชื่อมต่อกับฐานข้อมูล
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับค่าที่ส่งมาจากแอป
$content = $_POST['content'];
$currentUserId = $_POST['currentUserId'];
$otherUserId = $_POST['otherUserId'];
$createdAt = $_POST['createdAt'];

// ตรวจสอบว่าค่าที่ส่งมามีครบหรือไม่
if (empty($content) || empty($currentUserId) || empty($otherUserId) || empty($createdAt)) {
    die("Error: All fields are required.");
}

// บันทึกข้อความลงในฐานข้อมูล
$sql = "INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiss", $currentUserId, $otherUserId, $content, $createdAt);

if ($stmt->execute()) {
    echo "Message saved";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
