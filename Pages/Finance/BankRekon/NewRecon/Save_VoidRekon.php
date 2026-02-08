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
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateMandiri.php');
include('../../../../Function/DateTigaDigit.php');


//default
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRekonHd']));
$TabWindow = 2;

//cek tr_rekon_hd == b
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusRekonHd
                                FROM
                                    tr_rekon_hd
                                WHERE
                                    IdTrRekonHd = '$IdTrRekonHd'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusRekonHd = $data_q1['StatusRekonHd'];

if ($StatusRekonHd == 'c') {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);
    try {

        //tr_rekon_sa b --> a
        $q1 = mysqli_query($koneksi, "UPDATE
                                        tr_rekon_sa
                                    SET
                                        StatusRekonSa = 'a'
                                    WHERE
                                        IdTrRekonHd = '$IdTrRekonHd' AND
                                        StatusRekonSa = 'b'
                                ");

        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_rekon_hd
                                        SET
                                            StatusRekonHd = 'b',
                                            NilaiSaldoAwal = null,
                                            NilaiSaldoAkhir = null
                                        WHERE
                                            StatusRekonHd = 'c' AND
                                            IdTrRekonHd = '$IdTrRekonHd' 
                                    ");

        if ($q1 && $q2) {
            mysqli_commit($koneksi);
            ob_start();
            include "AddNewRecon_View.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Transaction has been opened successfully.',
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


echo json_encode($response);
