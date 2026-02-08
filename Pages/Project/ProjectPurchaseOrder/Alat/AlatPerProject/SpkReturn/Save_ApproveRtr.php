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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include '../../../../../../Function/NotifTelegramVuk.php';

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$TabWindow = 6;
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));


//content
$IdSpk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpk']));
$IdAlatReturHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatReturHd']));
$HasilValidasi = mysqli_real_escape_string($koneksi, trim($_POST['a_HasilValidasi']));

if ($HasilValidasi == 1) {
    $q00 = mysqli_query($koneksi, "SELECT 
                                        StatusAlatReturHd
                                    FROM 
                                        tr_alat_retur_hd
                                    WHERE
                                        IdAlatReturHd = '$IdAlatReturHd'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusAlatReturHd = $data_q00['StatusAlatReturHd'];

    if ($StatusAlatReturHd == 'a') {
        //tr_alat_retur_hd a--> b
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_alat_retur_hd
                                            SET
                                                StatusAlatReturHd = 'b',
                                                PostingBy = '$UserId',
                                                PostingDate = now()
                                            WHERE
                                                StatusAlatReturHd = 'a' AND
                                                IdAlatReturHd = '$IdAlatReturHd'
                                        ");
            if ($q10) {
                mysqli_commit($koneksi);

                ob_start();
                include "../ViewAlatPerProject.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been approved successfully',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please show the detail first',
    );
}

echo json_encode($response);
