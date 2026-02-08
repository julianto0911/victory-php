<?php
    session_start();
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');
    include('../../../../../Function/Terbilang.php');

    if(!in_array('36_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = '../../../../../logout';</script>");
        exit();
    }
    else {
        date_default_timezone_set('Asia/Jakarta');
        

        //memotong request url depan
        $var4 = substr(($_SERVER['REQUEST_URI']),0,25);
        //echo 'var4 = '.$var4.'<br>';
        
        $IdProject = $_GET['detail_1'];
        $NoReferensi =  $_GET['detail_2'];
        $IdInv =  $_GET['detail_3'];
        $TypeTransaksi =  $_GET['detail_4'];

        //echo 'IdProject = '.$IdProject.'<br>';
        //echo 'NoReferensi = '.$NoReferensi.'<br>';
        //echo 'IdInv = '.$IdInv.'<br>';
        //echo 'TypeTransaksi = '.$TypeTransaksi.'<br>';

        if($TypeTransaksi == 'WIR'){
            //from progress project
            include ('Report_WIR.php');
        }



    }
?>