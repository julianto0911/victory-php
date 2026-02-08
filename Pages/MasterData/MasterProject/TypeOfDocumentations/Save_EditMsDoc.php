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
include('../../../../Function/DateToIndo.php');

date_default_timezone_set('Asia/Jakarta');

$IdMsDoc_FormEdit = trim($_POST['IdMsDoc_FormEdit']); 
$NmMsDoc_FormEdit = ucfirst(strtolower(trim($_POST['NmMsDoc_FormEdit']))); 
$KetMsDoc_FormEdit = ucfirst(strtolower(trim($_POST['KetMsDoc_FormEdit']))); 
$StatusMsDoc_FormEdit = trim($_POST['StatusMsDoc_FormEdit']); 

//call api to update documentation
require __DIR__ . '/../../../../API/ProjectApi.php';
$response = ProjectApi::apiUpdateDocumentation($IdMsDoc_FormEdit, $NmMsDoc_FormEdit, $KetMsDoc_FormEdit, $StatusMsDoc_FormEdit);
if($response['code'] == 200){
    ob_start();
    include "View_MsDoc.php";
    $html = ob_get_contents();
    ob_end_clean();

    $response = array(
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                    Jenis Document '.$NmMsDoc_FormEdit.' berhasil diedit.',
        'html' => $html
    );        
} else{
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$response['message'],
    );
} 

echo json_encode($response); 