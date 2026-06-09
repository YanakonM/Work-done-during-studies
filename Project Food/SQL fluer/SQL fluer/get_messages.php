<?php
$host = 'localhost';
$db = 'cant_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

if (isset($_GET['currentUserId']) && isset($_GET['otherUserId'])) {
    $currentUserId = $_GET['currentUserId'];
    $otherUserId = $_GET['otherUserId'];

    $sql = "SELECT id, message, created_at, media_url, video_url, media_type, sender_id 
            FROM messages 
            WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY created_at ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiii", $currentUserId, $otherUserId, $otherUserId, $currentUserId);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $messages[] = [
                'id' => $row['id'],
                'message' => $row['message'],
                'created_at' => $row['created_at'],
                'media_url' => $row['media_url'], // URL รูปภาพ
                'video_url' => $row['video_url'], // URL วิดีโอ
                'media_type' => $row['media_type'],
                'sender_id' => $row['sender_id'],
            ];
        }
        echo json_encode($messages);
    } else {
        echo json_encode(['message' => 'No messages found']);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'Invalid parameters']);
}

$conn->close();
?>
