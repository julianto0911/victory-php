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
 
    include('../../../../Library/inc.session.php');
    
    date_default_timezone_set('Asia/Jakarta'); 

    $name = ucwords(strtolower(trim($_POST['NmMsPrelim']))); 
    $code = trim($_POST['KdMsCoaProjectDt']); 
    $description = ucfirst(strtolower(trim($_POST['KetMsPrelim']))); 
 
    require_once('../../../../API/ProjectApi.php');

    $response = ProjectApi::apiCreatePreliminary($name, $code, $description);

    if($response['code'] == 200){
        ob_start();
        $resp = ProjectApi::apiGetPreliminaries();
        $coas = $resp['data']["coa"];
        $accounts = $resp['data']["account"];
        $preliminaries = $resp['data']["preliminaries"];

        include "View_Prelim.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                        '.$name.' berhasil dibuat ',
            'html' => $html
        );
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$response['message'],
        );
    }

    echo json_encode($response);