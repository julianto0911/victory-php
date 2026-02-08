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

$IdTermCondDt_FormEdit = trim($_POST['IdTermCondDt_FormEdit']); 
$StatusTermCondDt_FormEdit = trim($_POST['StatusTermCondDt_FormEdit']); 
$IdMsDoc_FormEdit = trim($_POST['IdMsDoc_FormEdit']); 
$NmTermCondDt_FormEdit = trim($_POST['NmTermCondDt_FormEdit']); 

require_once __DIR__ . '/../../../../API/ProjectApi.php';
$res = ProjectApi::apiUpdateLegalDocument($IdTermCondDt_FormEdit, $IdMsDoc_FormEdit, $NmTermCondDt_FormEdit, $StatusTermCondDt_FormEdit);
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
            ID # '.$IdTermCondDt_FormEdit.' berhasil diedit',
        'html' => $html
    );
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$res['message'],
    );
} 

echo json_encode($response); 