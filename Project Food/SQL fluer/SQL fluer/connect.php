<?php
$servername = "localhost"; // ชื่อโฮสต์
$username = "root"; // ชื่อผู้ใช้ของฐานข้อมูล (โดยปกติ MySQL จะเป็น 'root')
$password = ""; // รหัสผ่านของฐานข้อมูล (หากไม่มีให้ใส่เป็น "")
$dbname = "cant_db"; // ชื่อฐานข้อมูลที่คุณใช้

// สร้างการเชื่อมต่อกับฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
