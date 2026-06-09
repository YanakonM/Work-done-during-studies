<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_db";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ดึงรายการอาหารจากฐานข้อมูล
$sql = "SELECT * FROM menu";
$result = $conn->query($sql);

$menu_items = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menu_items[] = $row;
    }
}

echo json_encode($menu_items); // ส่งข้อมูลกลับในรูปแบบ JSON

$conn->close();
?>
