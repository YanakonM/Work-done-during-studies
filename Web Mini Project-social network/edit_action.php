<?php
session_start();
include('conn.php');
date_default_timezone_set('Asia/Bangkok');

error_reporting(0);

$user_id = $_SESSION['user_id'];
$user_fname = $_POST['user_fname'];
$user_lname = $_POST['user_lname'];
 
$destination = "image/".date('Ymd_His_');
$user_image = basename($_FILES['user_image']['name']);

if ($user_image != "") {
	$destination_folder = $destination.$user_image;
	if(move_uploaded_file($_FILES['user_image']['tmp_name'], $destination_folder)){
        $sql = "UPDATE user SET user_fname = '$user_fname', user_lname = '$user_lname', user_image = '$destination_folder' where user_id = '$user_id'";
    }else{
        ?>
        <script type="text/javascript">
            alert('ไม่สามารถอัพโหลดไฟล์ภาพได้');
            window.location.href = 'home.php';
        </script>
        <?php
    }
}else{
        $sql = "UPDATE user SET user_fname = '$user_fname', user_lname = '$user_lname' where user_id = '$user_id'";
}
$res = mysqli_query($conn,$sql);

$conn->close();
?>

<script language='javascript'>
    alert('บันทึกข้อมูลเรียบร้อย');
    parent.window.location='account.php';
</script>