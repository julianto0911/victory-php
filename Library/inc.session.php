<?php
    if(empty($_SESSION['UserId'])) {
	    echo "<script>alert('Access denied !');</script>";
    	echo "<meta http-equiv='refresh' content='0;url=home.php?page=auth'>";
	    exit;
    }
	if(empty($_SESSION['UserName'])) {
	    echo "<script>alert('Access denied !');</script>";
    	echo "<meta http-equiv='refresh' content='0;url=home.php?page=auth'>";
	    exit;
    }
	if(empty($_SESSION['IdUserLevel'])) {
	    echo "<script>alert('Access denied !');</script>";
    	echo "<meta http-equiv='refresh' content='0;url=home.php?page=auth'>";
	    exit;
    }
	if(empty($_SESSION['IdMenu'])) {
	    echo "<script>alert('Access denied !');</script>";
    	echo "<meta http-equiv='refresh' content='0;url=home.php?page=auth'>";
	    exit;
    }
?>