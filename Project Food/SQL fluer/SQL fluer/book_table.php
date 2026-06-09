<?php
header("Access-Control-Allow-Origin: *"); // อนุญาตให้เชื่อมต่อจากแหล่งที่มาต่าง ๆ
header("Content-Type: application/json; charset=UTF-8");

include 'db.php'; // เชื่อมต่อฐานข้อมูล

// รับข้อมูลจาก POST request
$table_number = $_POST['table_number'];
$customer_name = $_POST['customer_name'];
$reservation_time = $_POST['reservation_time'];

// สร้างคำสั่ง SQL สำหรับการบันทึกการจองโต๊ะ
$sql = "INSERT INTO reservations (table_number, customer_name, reservation_time) 
        VALUES ('$table_number', '$customer_name', '$reservation_time')";

// ดำเนินการคำสั่ง SQL
if ($conn->query($sql) === TRUE) {
    echo json_encode(["message" => "Reservation successful"]);
} else {
    echo json_encode(["message" => "Error: " . $conn->error]);
}

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
