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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/DateTigaDigit.php');

//default
$IdDisposalHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdDisposalHd']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));

//content
$AlasanReject = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanReject']));

//echo 'IdDisposalHd = ' . $IdDisposalHd . '<br>';
//echo 'TabWindow = ' . $TabWindow . '<br>';
//echo 'AlasanReject = ' . $AlasanReject . '<br>';


if ($IdDisposalHd && $AlasanReject) {
    //status 
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusDisposalHd
                                    FROM
                                        tr_asset_disposal_hd
                                    WHERE
                                        IdDisposalHd = '$IdDisposalHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusDisposalHd = $data_q1['StatusDisposalHd'];

    if ($StatusDisposalHd == 'b') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_asset_disposal_hd
                                        SET
                                            StatusDisposalHd = 'r',
                                            AlasanReject = '$AlasanReject',
                                            RejectBy = '$UserId',
                                            RejectDate =  now()
                                        WHERE
                                            StatusDisposalHd = 'b' AND
                                            IdDisposalHd  = '$IdDisposalHd'
                                    ");

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'c',
                                                DoneBy = '$UserId',
                                                DoneDate = now()
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                NoTransaksi  = '$IdDisposalHd' AND
                                                TypeTransaksi = 'ASD'
                                            ");

            if ($q2 && $q3) {
                mysqli_commit($koneksi);

                ob_start();
                include "Detail_Outstanding.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been rejected successfully.',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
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
