<?php
session_start();
include('conn.php');

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn,$sql);
$rs = mysqli_fetch_array($result);

if ($result->num_rows == 1) { 

    $_SESSION['user_id'] = $rs['user_id'];
    $_SESSION['username'] = $rs['username'];
    header("Location: home.php");

} else {
?>
    <script language='javascript'>
        alert('username หรือ password ไม่ถูกต้อง');
        parent.window.location='index.php';
    </script>
<?php
}

$conn->close();
?>
