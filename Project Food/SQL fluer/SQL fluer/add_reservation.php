<?php
include 'db.php';

$table_number = $_POST['table_number'];
$customer_name = $_POST['customer_name'];
$reservation_time = $_POST['reservation_time'];

$sql = "INSERT INTO reservations (table_number, customer_name, reservation_time) 
        VALUES ('$table_number', '$customer_name', '$reservation_time')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["message" => "Reservation successful"]);
} else {
    echo json_encode(["message" => "Error: " . $conn->error]);
}
?>
