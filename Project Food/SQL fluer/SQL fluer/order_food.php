<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include 'db.php'; // เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่าได้รับค่าจาก POST request หรือไม่
if (isset($_POST['food_name']) && isset($_POST['order_time'])) {
    $food_name = $_POST['food_name'];
    $order_time = $_POST['order_time'];

    // สร้างคำสั่ง SQL สำหรับบันทึกข้อมูลการสั่งอาหารพร้อมเวลา
    $sql = "INSERT INTO orders (food_name, order_time) 
            VALUES ('$food_name', '$order_time')";

    // ดำเนินการคำสั่ง SQL
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["message" => "Order successful"]);
    } else {
        echo json_encode(["message" => "Error: " . $conn->error]);
    }
} else {
    echo json_encode(["message" => "Required fields missing"]);
}

$conn->close();
?>
