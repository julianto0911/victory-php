<?php session_start(); ?>
<div id='Detail_Order_Controller_Div'>
    <?php
    //session_start();
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');


    date_default_timezone_set('Asia/Jakarta');
    

    $KdMsCoaProjectHd = trim($_POST['KdMsCoaProjectHd']);
    $IdProjectDefaultForm_1 = trim($_POST['IdProjectDefaultForm_1']);

    //echo 'KdMsCoaProjectHd = ' . $KdMsCoaProjectHd . '<br>';
    //echo 'IdProjectDefaultForm_1 = ' . $IdProjectDefaultForm_1 . '<br>';

    include 'Detail_Order_2.php';







    ?>
</div>