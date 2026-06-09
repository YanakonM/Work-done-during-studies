<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cant_db";

// สร้างการเชื่อมต่อฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อฐานข้อมูล
if ($conn->connect_error) {
    die(json_encode(['status' => 'fail', 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// ตรวจสอบว่าคำร้องเป็น POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $content = $_POST['content'];

    // ตรวจสอบว่ามีการอัปโหลดรูปภาพหรือไม่
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $image = $_FILES['image'];
        $imageName = time() . '_' . basename($image['name']);
        $imagePath = 'uploads/' . $imageName;

        // ตรวจสอบชนิดไฟล์รูปภาพ (อนุญาตเฉพาะ jpg, png, gif)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($image['tmp_name']);
        if (!in_array($fileType, $allowedTypes)) {
            echo json_encode(['status' => 'fail', 'message' => 'Invalid image type. Only JPG, PNG, and GIF are allowed.']);
            exit();
        }

        // ตรวจสอบว่ามีโฟลเดอร์ uploads หรือไม่
        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true); // สร้างโฟลเดอร์ถ้าไม่มี
        }

        // ย้ายไฟล์ไปยังโฟลเดอร์ uploads และบันทึกในฐานข้อมูล
        if (move_uploaded_file($image['tmp_name'], $imagePath)) {
            // ตรวจสอบว่ารูปถูกอัปโหลดและบันทึก URL
            error_log("Image uploaded successfully to: " . $imagePath);
            
            // เตรียมคำสั่ง SQL
            $stmt = $conn->prepare("INSERT INTO posts (content, image_url) VALUES (?, ?)");
            $stmt->bind_param("ss", $content, $imagePath);

            // ตรวจสอบว่าบันทึกข้อมูลสำเร็จหรือไม่
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Post created successfully']);
            } else {
                echo json_encode(['status' => 'fail', 'message' => 'Error: ' . $stmt->error]);
            }

            $stmt->close();
        } else {
            echo json_encode(['status' => 'fail', 'message' => 'Failed to move uploaded image']);
        }
    } else {
        // ถ้าไม่มีรูปภาพ ให้บันทึกเฉพาะเนื้อหา
        $stmt = $conn->prepare("INSERT INTO posts (content) VALUES (?)");
        $stmt->bind_param("s", $content);

        // ตรวจสอบว่าบันทึกข้อมูลสำเร็จหรือไม่
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Post created successfully']);
        } else {
            echo json_encode(['status' => 'fail', 'message' => 'Error: ' . $stmt->error]);
        }

        $stmt->close();
    }
}

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
