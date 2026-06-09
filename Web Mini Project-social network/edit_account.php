<?php
session_start();
include 'conn.php';

$user_id = $_GET['id'];
$sql = "SELECT * FROM user where user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
$res = mysqli_fetch_array($result);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>ขอเข้มเข้ม</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
	<link rel="stylesheet" type="text/css" href="css.css">
</head>
<body class="main-bg main-ft">
	<div class="row">
		<div class="col-5"></div>
		<div class="col-2">
			<div class="center_div">
				<form action="edit_action.php" method="post" name="form1" enctype="multipart/form-data">
					<h4 class="text-center">แก้ไขโปรไฟล์</h4><br>

					<input type="text" name="user_fname" class="form-control" placeholder="Frist Name" value="<?=$res['user_fname']?>" required><br>
					<input type="text" name="user_lname" class="form-control" placeholder="Last Name" value="<?=$res['user_lname']?>" required><br>
					<input type="file" name="user_image" class="form-control"><br>
					
					<div class="text-center">
						<a href="account.php" class="btn btn-outline-secondary">ย้อนกลับ</a>
						<input type="submit" name="submit" value="บันทึก" class="btn btn-primary"><br>
					</div>
				</form>
			</div>
		</div>
		<div class="col-5"></div>
	</div>

	<?php
		include('footer.php');
	?>

</body>
</html>