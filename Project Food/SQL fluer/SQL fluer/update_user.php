<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// เชื่อมต่อกับฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "con";

$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("การเชื่อมต่อผิดพลาด: " . $conn->connect_error);
}

// ตรวจสอบว่ามีข้อมูลส่งมา
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['id']) && isset($_POST['name']) && isset($_POST['email'])) {
        $id = intval($_POST['id']);
        $name = $_POST['name'];
        $email = $_POST['email'];
        
        // เริ่มต้นคำสั่ง SQL
        $sql = "UPDATE con SET name = ?, email = ?";
        
        // ตรวจสอบว่ามีการส่งรหัสผ่านมาหรือไม่
        if (isset($_POST['password']) && !empty($_POST['password'])) {
            $password = $_POST['password']; // ใช้รหัสผ่านที่ส่งมาทั้งหมด
            $sql .= ", password = ?"; // เพิ่มฟิลด์รหัสผ่านในคำสั่ง SQL
        }
        
        $sql .= " WHERE id = ?";
        
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare($sql);
        
        if (isset($_POST['password']) && !empty($_POST['password'])) {
            $stmt->bind_param("sssi", $name, $email, $password, $id); // แบ่งพารามิเตอร์รวมถึงรหัสผ่าน
        } else {
            $stmt->bind_param("ssi", $name, $email, $id); // แบ่งพารามิเตอร์ถ้าไม่มีรหัสผ่าน
        }

        // ล็อกข้อมูลที่ใช้ในการอัปเดต
        error_log("ID: $id, Name: $name, Email: $email, Password: " . (isset($_POST['password']) ? $_POST['password'] : 'Not Provided'));

        if ($stmt->execute()) {
            // แสดงข้อความว่าข้อมูลอัปเดตเรียบร้อย พร้อมแสดงรหัสผ่าน
            if (isset($_POST['password'])) {
                echo "อัปเดตข้อมูลผู้ใช้เรียบร้อยแล้ว รหัสผ่าน: " . $_POST['password'];
            } else {
                echo "อัปเดตข้อมูลผู้ใช้เรียบร้อยแล้ว";
            }
        } else {
            echo "ไม่สามารถอัปเดตข้อมูลผู้ใช้: " . $stmt->error; // ข้อความสำหรับข้อผิดพลาด
        }

        $stmt->close();
    } else {
        echo "กรุณาระบุข้อมูล id, name และ email ให้ครบถ้วน";
    }
} else {
    echo "รองรับเฉพาะการร้องขอแบบ POST เท่านั้น";
}

$conn->close();
