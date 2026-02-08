<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');

//defauilt
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdOnsiteReq = mysqli_real_escape_string($koneksi, trim($_POST['a_IdOnsiteReq']));
$IdSolusi = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSolusi']));


//content
$IdProjectLokasiAlat = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLokasiAlat']));
$KetAlatReqDt = mysqli_real_escape_string($koneksi, trim($_POST['a_KetAlatReqDt']));
$TglSekarang = date('Y-m-d');

$IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAssetProject']));
$NmAsset = mysqli_real_escape_string($koneksi, trim($_POST['a_NmAsset']));

$KetAlatReqDt = mysqli_real_escape_string($koneksi, trim($_POST['a_KetAlatReqDt']));

$KeteranganDo = "(Onsite/$IdOnsiteReq) ($IdAssetProject:$NmAsset) ($KetAlatReqDt)";


if ($TabWindow && $IdOnsiteReq &&  $IdProjectLokasiAlat && $KetAlatReqDt) {
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusOnsiteReq
                                    FROM
                                        tr_onsitereq_hd
                                    WHERE
                                        IdOnsiteReq = '$IdOnsiteReq'
                                    ");

    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusOnsiteReq = $data_q00['StatusOnsiteReq'];

    if ($StatusOnsiteReq == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_alat_req_dt
                                                (TglAlatReqDt, TglAlatInstallDt, IdProject, TypeProses, KetAlatReqDt, StatusAlatReqDt, lastUpdateBy, LastUpdateDate)
                                                VALUES
                                                ('$TglSekarang', '$TglSekarang', '$IdProjectLokasiAlat', 'M', '$KeteranganDo', 'a', '$UserId', now())
                                        ");

            if ($q1) {
                mysqli_commit($koneksi);

                ob_start();
                include "View_ProsesRequest.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been saved successfully. <br> 交易已成功保存。',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试 ',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}


echo json_encode($response);
