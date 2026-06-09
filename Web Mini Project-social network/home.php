<?php
session_start();
include 'conn.php';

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
	
		<!-- search -->
		<div class="row" style="padding: 10px 0 0 0;">
			<div class="col-4"></div>
			<div class="col-4">
				
				<input type="text" class="form-control" name="live_search" id="live_search" autocomplete="off" placeholder="ค้นหาผู้คน" onfocus="showsearch()">
				<div id="search_result" class="search-results"></div>
			</div>
			<div class="col-4"></div>
		</div>

		<!-- post -->
		<div class="row">
			<div class="col-4"></div>
			<div class="col-4">
				<?php
        			$sql = "SELECT * FROM post order by time_stamp desc";
    				$result = mysqli_query($conn, $sql);
    				$num = 0;
    				if (mysqli_num_rows($result) > 0) {
				        while ($res = mysqli_fetch_array($result)) {
				        	$userpost = $res['user_id'];
		        			$sql2 = "SELECT * FROM user where user_id = '$userpost'";
		    				$result2 = mysqli_query($conn, $sql2);
		    				$res2 = mysqli_fetch_array($result2);

		    				$heart = "heart_".$num;
		    				$heart_fill = "heart_fill_".$num;
		    				$click_heart = "click_heart_".$num;

		    			?>
							<div class="div_post">
								<table style="margin: 0 0 5px 0;">
									<tr>
									    <td rowspan="2" width="50px">
									    	<a href="account.php?id=<?=$res2['user_id']?>"><img src="<?=$res2['user_image']?>" style="width: 40px; border-radius: 50%;"></a>
									    </td>
									    <td><a href="account.php?id=<?=$res2['user_id']?>" class="text-decoration-none"><label style="color:#5e554f;font-size: 20px;"><?=$res2['user_fname']?> <?=$res2['user_lname']?></label></a></td>
									</tr>

									<tr>
									    <td><small style="font-size: 10px;"><?=$res['time_stamp']?></small></td>
									</tr>
								</table>
		    			<?php
				        	if ($res['post_image'] != "") { // มีรูป
						?>
								<label><?=$res['post_caption']?></label><br>
								<img src="<?=$res['post_image']?>" class="post_image"><br><br>
						<?php
				        	}else{ // ไม่มีรูป
						?>
								<label><?=$res['post_caption']?></label><br><br>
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
				      echo ' - ไม่มีโพสให้แสดง - ';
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">
	var live_search_focus = document.getElementById("live_search");
	var search_result_show = document.getElementById("search_result");
	live_search_focus.addEventListener("focus", function() {
	    search_result_show.style.display = "block";
	});

	document.addEventListener("click", function(event) {
	    if (event.target !== live_search_focus && event.target !== search_result_show) {
	        search_result_show.style.display = "none";
	    }
	});


	$(document).ready(function () {
		load_data();

		function load_data(query){
			$.ajax({
				url: 'search.php',
				method: 'POST',
				data: {
					query: query
				},
				success: function (data) {
					$('#search_result').html(data);
				}
			});
		}
		$("#live_search").keyup(function () {
			var query = $(this).val();
			if (query != "") {
				load_data(query);
			} else {
				load_data();
			}
		});
	});
</script>