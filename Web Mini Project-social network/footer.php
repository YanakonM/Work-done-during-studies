<div class="menu_bar">
    <div class="row">
        <div class="col-3 text-center"></div>
        <div class="col-2 text-center"><a href="home.php"><img src="image/src/home_fill.jpg" style="padding: 15px 0 0 0;width: 30px;"></a></div>
        <div class="col-2 text-center" onclick="openModal()" style="cursor: pointer;"><img src="image/src/logo.jpg" width="60px"></div>
        <div class="col-2 text-center"><a href="account.php"><img src="image/src/user.jpg" style="padding: 15px 0 0 0;width: 30px;"></a></div>
        <div class="col-3 text-center"></div>
    </div>
</div>

<div id="myModal" class="modal">
    <div class="modal-content">
        <form action="post_action.php" method="post" name="form1" enctype="multipart/form-data">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3 class="text-center">สร้างโพสต์</h3>
            <input type="text" name="post_caption" class="form-control" placeholder="คุณคิดอะไรอยู่"><br>
            <input type="file" name="post_image" class="form-control"><br>
            <input type="submit" name="submit" value="POST" class="btn btn_green">
        </form>
    </div>
</div>

<script type="text/javascript">
    function openModal() {
        var modal = document.getElementById("myModal");
        modal.style.display = "block";
    }

    function closeModal() {
        var modal = document.getElementById("myModal");
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        var modal = document.getElementById("myModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>