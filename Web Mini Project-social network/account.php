<?php
session_start();
include 'conn.php';
error_reporting(0);

$user_id = $_GET['id'];
if ($user_id != '') {
	$profile = $user_id;
}else{
	$profile = $_SESSION['user_id'];
}

$sql = "SELECT * FROM user where user_id = '$profile'";
$result = mysqli_query($conn, $sql);
$res = mysqli_fetch_array($result);

$sql2 = "SELECT * FROM post where user_id = '$profile' order by time_stamp desc";
$result2 = mysqli_query($conn, $sql2);
$post_num = mysqli_num_rows($result2);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>ขอเข้มเข้ม</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" type="text/css" href="css.css">
	<style>
	</style>
</head>
<body class="main-bg main-ft">
	<div class="content">
		<div class="row" style="padding: 10px 0 0 0;">
			<div class="col-7"></div>
			<div class="col-1"><a href="logout.php" class="btn btn_logout">ออกจากระบบ</a></div>
			<div class="col-4"></div>
		</div>

		<!-- profile -->
		<div class="row">
			<div class="col-4"></div>
			<div class="col-4 text-center">
				<br>
				<table width="100%" >
					<tr>
						<td colspan="2"><img src="<?=$res['user_image']?>" width="150px" style="border-radius: 50%; margin: 0 0 10px 0;"></td>
					</tr>
					<tr>
						<td colspan="2"><h3><?=$res['user_fname']?> <?=$res['user_lname']?></h3></td>
					</tr>

					<tr>
						<td colspan="2" align="center"><?=$post_num?> โพสต์</td>
					</tr>
					
					<?php
						if ($profile == $_SESSION['user_id']) {
					?>
					<tr>
						<td align="center" width="50%"><a href="home.php" class="link-underline link-underline-opacity-0" style="color:#5e554f;">หน้าหลัก</a></td>
						<td align="center" width="50%"><a href="edit_account.php?id=<?=$profile?>" class="link-underline link-underline-opacity-0" style="color:#5e554f;">แก้ไขโปรไฟล์</a></td>
					</tr>
					<?php
						}
					?>
				</table>
				
			</div>
			<div class="col-4"></div>
		</div>

		<!-- post -->
		<div class="row">
			<div class="col-4"></div>
			<div class="col-4">
				<?php
    				$num = 0;
    				if (mysqli_num_rows($result2) > 0) {
				        while ($res2 = mysqli_fetch_array($result2)) {
		    				$heart = "heart_".$num;
		    				$heart_fill = "heart_fill_".$num;
		    				$click_heart = "click_heart_".$num;

		    			?>
							<div class="div_post">
								<table style="margin: 0 0 5px 0;">
									<tr>
									    <td rowspan="2" width="50px">
									    	<a href="account.php?id=<?=$res['user_id']?>"><img src="<?=$res['user_image']?>" style="width: 40px; border-radius: 50%;"></a>
									    </td>
									    <td><a href="account.php?id=<?=$res['user_id']?>" class="text-decoration-none"><label style="color:#5e554f;font-size: 20px;"><?=$res['user_fname']?> <?=$res['user_lname']?></label></a></td>
									</tr>

									<tr>
									    <td><small style="font-size: 10px;"><?=$res2['time_stamp']?></small></td>
									</tr>
								</table>
		    			<?php
				        	if ($res2['post_image'] != "") { // มีรูป
						?>
							

								<label><?=$res2['post_caption']?></label><br>
								<img src="<?=$res2['post_image']?>" class="post_image"><br><br>
						<?php
				        	}else{ // ไม่มีรูป
						?>
								<label><?=$res2['post_caption']?></label><br><br>
						<?php
				        	}

				     ?>
								<i class="fa-regular fa-heart fa-xl" id="<?=$heart?>" style="display:flex; color:#7b8066;" onclick="<?=$click_heart?>()"></i>
								<i class="fa-solid fa-heart fa-xl" id="<?=$heart_fill?>" style="display:none; color:#d97f73;" onclick="<?=$click_heart?>()"></i>
							</div>
						<script type="text/javascript">
							function <?=$click_heart?>() {
							    var heart = document.getElementById('<?=$heart?>');
							    var heart_fill = document.getElementById('<?=$heart_fill?>');

							    if (heart.style.display === 'none') {
							        heart.style.display = 'flex';
							        heart_fill.style.display = 'none';
							    } else {
							        heart.style.display = 'none';
							        heart_fill.style.display = 'flex';
							    }
							}
						</script>
					<?php
						$num++;
				        }
				    } else {
				      echo '<br><h5 class="text-center"> - ไม่มีโพสให้แสดง - <h5>';
				    }
				?>
			</div>
			<div class="col-4"></div>
		</div>
	</div>

	<div style="margin: 100px 0 0 0;">
	<?php
		include('footer.php');
	?>
	</div>
</body>
</html>