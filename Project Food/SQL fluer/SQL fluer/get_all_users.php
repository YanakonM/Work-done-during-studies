<?php
$host = 'localhost'; // เปลี่ยนตามการตั้งค่าของคุณ
$db = 'cant_db';
$user = 'root';
$pass = ''; // กรอกรหัสผ่านถ้ามี

// การเชื่อมต่อฐานข้อมูล
$conn = new mysqli($host, $user, $pass, $db);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL Query ให้ดึงข้อมูล id, username และ profile_image
$sql = "SELECT id, username, profile_image FROM users"; 
$result = $conn->query($sql);

$users = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // ตรวจสอบว่า id ถูกส่งออกเป็นตัวเลข
        $row['id'] = (int) $row['id'];
        $users[] = $row;
    }
}
// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();

// ส่งข้อมูลในรูปแบบ JSON
echo json_encode($users);
?>
