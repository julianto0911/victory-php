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
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');

$id = trim($_POST['IdMsPrelim_FormAdd']);
$status = trim($_POST['StatusMsPrelim_FormAdd']);
$name = ucwords(strtolower(trim($_POST['NmMsPrelim_FormAdd'])));
$coaCode = trim($_POST['KdMsCoaProjectDt_FormAdd']);
$coaDetail = 0;
$description = trim($_POST['KetMsPrelim_FormAdd']);

require_once('../../../../API/ProjectApi.php');

$response = ProjectApi::apiUpdatePreliminary($id, $name, $coaCode,$coaDetail, $description,$status);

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
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                    '.$name.' berhasil diupdate ',
        'html' => $html
    );

} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$response['message'],
    );
}

echo json_encode($response); 