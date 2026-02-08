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

    include('../../../Connection/DbaConnection.php');
    include('../../../Library/inc.session.php');
    include('../../../Function/DateToIndo.php');
    include('../../../Function/TglMysql_Vuk.php');
    include('../../../Function/Enkripsi/function.php');
    include('../../../Function/DatePendek.php');
    include '../../../Function/NotifTelegramVuk.php';
    
    date_default_timezone_set('Asia/Jakarta');
    

    if(isset($_POST['Bttn_Proses'])){
        $UserId_Proses = mysqli_real_escape_string($koneksi, trim($_POST['UserId_Proses'])); 
        $UserName_Proses = mysqli_real_escape_string($koneksi, trim($_POST['UserName_Proses'])); 

        if($UserId_Proses != '' AND $UserName_Proses != ''){
            echo"<script>document.location.href='https://t.me/+MbqFsUSjyc05ZWJl';</script>";

            //mengirim notif ke telegram
            $Pesan = '🤖 Welcome to Victory Utama Karya BOT Channel. ['.$UserName_Proses.'].';

            $data = [
                'chat_id' => $chat_id_Vuk,
                'text' => $Pesan,
            ];
            $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
        }
        else {
            session_destroy();
            echo"<script>window.alert ('Access Denied !'); document.location.href='../../../home';</script>";
        }
    }
    


?>