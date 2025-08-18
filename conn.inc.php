<?php
   $mysqli=@new mysqli("localhost", "root", "111llh119", "qrlabel");
	if(mysqli_connect_errno()){
		echo "连接数据库失败：".mysqli_connect_error();
		exit;
	}