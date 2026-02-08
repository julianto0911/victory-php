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

include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');

$IdMsDoc_FormAdd = trim($_POST['IdMsDoc_FormAdd']); 
$NmTermCondDt_FormAdd = trim($_POST['NmTermCondDt_FormAdd']); 

require_once __DIR__ . '/../../../../API/ProjectApi.php';
$res = ProjectApi::apiCreateLegalDocument($IdMsDoc_FormAdd, $NmTermCondDt_FormAdd); 

if($res['code'] == 200){
    ob_start();
    $result = ProjectApi::apiGetLegalDocuments();
    if($result['code'] == 200){
        $docs = $result['data']['list'];
        $types = $result['data']['type'];
    }

    include "View_Tc.php";    
    $html = ob_get_contents();
    ob_end_clean();
                    
    $response = array(
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
        '.$NmTermCondDt_FormAdd.' berhasil disimpan',
        'html' => $html
    );
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$res['message'],
    );
} 

echo json_encode($response);