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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//defayult
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAssetProject']));
$TabWindow = 7;

//kontent
$NmAsset = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NmAsset'])));
$KetReq = ucfirst(mysqli_real_escape_string($koneksi, trim($_POST['a_KetReq'])));


if ($KetReq) {
    //cek dulu apa alat sudah didisposal
    $q1 = mysqli_query($koneksi, "SELECT
                                        IdDisposalHd
                                    FROM
                                        tr_asset_disposal_hd
                                    WHERE
                                        IdAssetProject = '$IdAssetProject' AND
                                        StatusDisposalHd not in ('v','r')
                                ");
    $ada_q1  = mysqli_num_rows($q1);

    if ($ada_q1 <= 0) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_asset_disposal_hd
                                                (IdAssetProject, StatusDisposalHd, LastUpdateBy, LastUpdateDate, KetReqHd)
                                                VALUES
                                                ('$IdAssetProject', 'a', '$UserId', now(), '$KetReq')
                                        ");
            if ($q2) {
                mysqli_commit($koneksi);

                ob_start();
                include "../ViewDetailAsset.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Disposal Request has been saved successfully. <br> 交易已成功保存。',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ID Asset sudah pernah di disposal',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}
echo json_encode($response);
