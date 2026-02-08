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

$KdMsCoaProjectHd = trim($_POST['KdMsCoaProjectHd']); 
$KdMsCoaProjectDt = trim($_POST['KdMsCoaProjectDt']); 
$NmMsCoaProjectDt = ucwords(strtolower(trim($_POST['NmMsCoaProjectDt']))); 
$KetMsCoaProjectDt = trim($_POST['KetMsCoaProjectDt']); 

//call api to create coa detail
require __DIR__ . '/../../../../API/ProjectApi.php';
$response = ProjectApi::apiCreateCOADetail($KdMsCoaProjectDt, $KdMsCoaProjectHd, $NmMsCoaProjectDt, $KetMsCoaProjectDt);
if($response['code'] == 200){
    $data = ProjectApi::apiGetCOA();
    $coaMaster = $data['data']['master'];
    $coaDetail = $data['data']['detail'];

    $KdMsCoaProjectDt_show = $KdMsCoaProjectDt;
    $NmMsCoaProjectDt_show = $NmMsCoaProjectDt;
    ob_start();
    include "View_CoaProject.php";
    $html = ob_get_contents();
    ob_end_clean();

    $response = array(
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i>  Input terakhir @ '.date("Y-m-d H:i:s").' : <br>
                    '.$KdMsCoaProjectDt_show.'('.$NmMsCoaProjectDt_show.') berhasil disimpan pada master project chart of account ..',
        'html' => $html
    );
} else{
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$response['message'],
    );
} 

echo json_encode($response);