<?php
$host = 'localhost';
$db = 'cant_db';
$user = 'root';
$pass = '';

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

// ตรวจสอบว่ามีการรับไฟล์หรือไม่
if (isset($_FILES['media']) && isset($_POST['currentUserId']) && isset($_POST['otherUserId']) && isset($_POST['createdAt'])) {
    $currentUserId = $_POST['currentUserId'];
    $otherUserId = $_POST['otherUserId'];
    $createdAt = $_POST['createdAt'];

    // ตั้งค่าโฟลเดอร์สำหรับอัปโหลด
    $uploadDir = 'imag/';
    $fileExt = pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('media_', true) . '.' . $fileExt; // สร้างชื่อไฟล์ที่ไม่ซ้ำ
    $filePath = $uploadDir . $fileName;

    // ย้ายไฟล์ไปยังโฟลเดอร์ที่กำหนด
    if (move_uploaded_file($_FILES['media']['tmp_name'], $filePath)) {
        // ตรวจสอบชนิดของไฟล์ (image หรือ video)
        $mediaType = ($fileExt === 'mp4') ? 'video' : 'image';

        // เพิ่มข้อมูลไฟล์ในฐานข้อมูล
        $sql = "INSERT INTO messages (sender_id, receiver_id, media_url, media_type, created_at, video_url) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // กำหนดค่า media_url และ video_url ตามประเภทไฟล์
        $mediaUrl = ($mediaType === 'image') ? $fileName : null; // เก็บชื่อไฟล์ใน media_url ถ้าเป็นภาพ
        $videoUrl = ($mediaType === 'video') ? $fileName : null; // เก็บชื่อไฟล์ใน video_url ถ้าเป็นวิดีโอ

        // เชื่อมต่อค่าที่ต้องการกับคำสั่ง SQL
        $stmt->bind_param("iissss", $currentUserId, $otherUserId, $mediaUrl, $mediaType, $createdAt, $videoUrl);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'filePath' => $filePath]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save file to database: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload file']);
    }
} else {
    echo json_encode(['error' => 'Invalid parameters or no file uploaded']);
}

$conn->close();
?>
