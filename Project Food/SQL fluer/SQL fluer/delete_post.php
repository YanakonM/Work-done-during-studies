<?php
$host = 'localhost';
$db = 'cant_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

// เช็คการเชื่อมต่อกับฐานข้อมูล
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับ ID ของโพสต์ที่จะลบ
$postId = $_GET['postId'];

// ลบโพสต์จากฐานข้อมูล
$sql = "DELETE FROM posts WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $postId);
$stmt->execute();

// ตรวจสอบว่ามีการลบโพสต์หรือไม่
if ($stmt->affected_rows > 0) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete post']);
}

// ปิดการเชื่อมต่อ
$stmt->close();
$conn->close();
?>
