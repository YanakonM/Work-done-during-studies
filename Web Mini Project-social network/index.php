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
		<div class="col-2 text-center">
			<div class="center_div">
				<form action="check_login.php" method="post" name="form1">
					<h3>ขอเข้มเข้ม</h3><br>
					<input type="text" name="username" class="form-control" placeholder="Username"><br>
					<input type="password" name="password" class="form-control" placeholder="Password"><br>
					<input type="submit" name="submit" value="Login" class="btn btn-success"><br><br>
					ยังไม่มีบัญชี? สมัครสมาชิก <a href="register.php">ที่นี่</a>
				</form>
			</div>
		</div>
		<div class="col-5"></div>
	</div>
</body>
</html>