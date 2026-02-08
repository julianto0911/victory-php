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

    if(!in_array('38_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = '../../../../../logout';</script>");
        exit();
    }
    else {
        date_default_timezone_set('Asia/Jakarta');
        

        $IdTrCashBankHd = $_GET['detail_1'];
        $IdReferensi = $_GET['detail_2'];
        $Cek_IdReferensi = $_GET['detail_3'];
        $TotalCashBank = $_GET['detail_4'];
        $ApproveDate = $_GET['detail_5'];
        $ApproveBy = $_GET['detail_6'];

        $q3 = mysqli_query($koneksi,"SELECT
                                        UserName AS NamaYangApprove
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '".$ApproveBy."'
                                    ");
        $data_q3 = mysqli_fetch_array($q3);
        $NamaYangApprove = $data_q3['NamaYangApprove'];

        if($Cek_IdReferensi == 'INV'){
            //from progress project
            include ('Report_INV.php');
        }







    }
?>