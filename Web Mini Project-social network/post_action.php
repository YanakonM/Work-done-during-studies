<?php
session_start();
include('conn.php');
date_default_timezone_set('Asia/Bangkok');

error_reporting(0);

$user_id = $_SESSION['user_id'];
$post_caption = $_POST['post_caption'];
$date_now = date('Y-m-d H:i:s');
 
$destination = "image/".date('Ymd_His_');
$post_image = basename($_FILES['post_image']['name']);

if ($post_image != "") {
	$destination_folder = $destination.$post_image;
	if(move_uploaded_file($_FILES['post_image']['tmp_name'], $destination_folder)){
        $sql = "INSERT INTO post(post_caption, post_image, user_id, time_stamp) values ('$post_caption', '$destination_folder', '$user_id', '$date_now')";
    }else{
        ?>
        <script type="text/javascript">
            alert('ไม่สามารถอัพโหลดไฟล์ภาพได้');
            window.location.href = 'home.php';
        </script>
        <?php
    }
}else{
    $sql = "INSERT INTO post(post_caption, user_id, time_stamp) values ('$post_caption', '$user_id', '$date_now')";
}
$res = mysqli_query($conn,$sql);

$conn->close();
?>

<script language='javascript'>
    alert('บันทึกข้อมูลเรียบร้อย');
    parent.window.location='home.php';
</script>