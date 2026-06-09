<?php
include('conn.php');
$username = $_POST['username'];
$password = $_POST['password'];
$user_fname = $_POST['user_fname'];
$user_lname = $_POST['user_lname'];
$user_image = "image/src/profile.png";

$sql = "SELECT username FROM user where username = '$username'";
$result = mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0){
	?>
		<script type="text/javascript">
		    alert('มี Username นี้ในระบบแล้ว, กรุณาลองอีกครั้ง');
		    window.location.href = 'register.php';
		</script>
	<?php
}

$sql2 = "INSERT INTO user(username, password, user_fname, user_lname, user_image) values ('$username', '$password', '$user_fname', '$user_lname', '$user_image')";
$result = mysqli_query($conn,$sql2);

$conn->close();
?>
<script language='javascript'>
    alert('บันทึกข้อมูลเรียบร้อย');
    parent.window.location='index.php';
</script>