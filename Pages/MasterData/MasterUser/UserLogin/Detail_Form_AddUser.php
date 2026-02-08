<?php
    session_start();
    //mengambil session login
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $FormAdd_GenPass = mysqli_real_escape_string($koneksi, trim($_POST['FormAdd_GenPass'])); 

    if($FormAdd_GenPass =='y'){
        ?>
            <input type="text" class="form-control form-control-sm" id='FormAdd_UserPassword' placeholder="Password" value="<?php echo substr(md5(rand()),0,8); ?>" maxlength="8" readonly>
        <?php
    }
?>
















