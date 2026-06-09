<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>ขอเข้มเข้ม</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
	<link rel="stylesheet" type="text/css" href="css.css">
	<script language="javascript">

      function CheckPass() {
          if(document.form1.password.value != document.form1.conf_pass.value)
          {
              alert('กรุณาตรวจสอบ "Password" และ "Confrim Password" ให้ตรงกัน');
              document.form1.conf_pass.focus();
              return false;
          } 
          document.form1.submit();
      } 
    </script>
</head>
<body class="main-bg main-ft">
	<div class="row">
		<div class="col-5"></div>
		<div class="col-2">
			<div class="center_div">
				<form action="register_action.php" method="post" name="form1" OnSubmit="return CheckPass();">
					<h4 class="text-center">สมัครสมาชิก</h4><br>

					<input type="text" name="username" class="form-control" placeholder="Username" required><br>
					<input type="password" name="password" id="password" class="form-control" placeholder="Password" required><br>
					<input type="password" name="conf_pass" id="conf_pass" class="form-control" placeholder="Confrim Password" required><br>
					<input type="text" name="user_fname" class="form-control" placeholder="Frist Name" required><br>
					<input type="text" name="user_lname" class="form-control" placeholder="Last Name" required><br>
					
					<div class="text-center">
						<a href="index.php" class="btn btn-outline-secondary">Back</a>
						<input type="submit" name="submit" value="Register" class="btn btn-primary"><br>
					</div>
				</form>
			</div>
		</div>
		<div class="col-5"></div>
	</div>
</body>
</html>