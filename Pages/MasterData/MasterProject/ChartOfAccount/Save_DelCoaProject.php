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

$KdMsCoaProjectDt_FormDel = trim($_POST['KdMsCoaProjectDt_FormDel']); 
$NmMsCoaProjectDt_FormDel = trim($_POST['NmMsCoaProjectDt_FormDel']); 

//call api to delete coa detail
require __DIR__ . '/../../../../API/ProjectApi.php';
$response = ProjectApi::apiDeleteCOADetail(1*$KdMsCoaProjectDt_FormDel);
if($response['code'] == 200){
    $data = ProjectApi::apiGetCOA();
    $coaMaster = $data['data']['master'];
    $coaDetail = $data['data']['detail'];

    ob_start();
    include "View_CoaProject.php";
    $html = ob_get_contents();
    ob_end_clean();

    $response = array(
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i>  Input terakhir @ '.date("Y-m-d H:i:s").' : <br>
                    '.$KdMsCoaProjectDt_FormDel.'('.$NmMsCoaProjectDt_FormDel.') berhasil dihapus pada master project chart of account ..',
        'html' => $html
    );
} else{        $data = ProjectApi::apiGetCOA();
    $coaMaster = $data['data']['master'];
    $coaDetail = $data['data']['detail'];

    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$response['message'],
    );
}

echo json_encode($response);