<?php
include 'conn.php';
    if (isset($_POST['query'])) {
        $search_key = $_POST['query'];
        $sql = "SELECT * FROM user WHERE user_fname LIKE '%$search_key%'";
    }else{
        $sql = "SELECT * FROM user order by user_id desc";
    }

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($res = mysqli_fetch_array($result)) {
            echo '<div style="padding:5px 0 5px 0"><a href="account.php?id='.$res['user_id'].'" class="link-underline link-underline-opacity-0" style="color:#000;">
                <img src="'.$res['user_image'].'" style="width: 30px; border-radius: 50%;">&nbsp;&nbsp;'.$res['user_fname'].'  '.$res['user_lname'].'</a></div>';
        }
    } else {
      echo ' - ไม่พบรายการค้นหา - ';
    }

?>