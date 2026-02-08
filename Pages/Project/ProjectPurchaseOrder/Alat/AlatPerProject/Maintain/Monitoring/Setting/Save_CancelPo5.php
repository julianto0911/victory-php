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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormCancelPo']));
$IdSpkSewaHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormCancelPo']));
$IdSpkAlatbeliHd = $IdSpkSewaHd;


if ($IdProjectDefault != '' and $IdSpkSewaHd != '') {
    if ($_POST['CheckDulu_FormCancelPo']) {
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdGrAlatHd
                                        FROM
                                            tr_gr_alat_hd
                                        WHERE   
                                            IdPoHd = '$IdSpkSewaHd' AND
                                            IdProject = '$IdProjectDefault' and
                                            StatusGrAlatHd != 'v'
                                    ");

        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 == 0) {
            $q2 = mysqli_query($koneksi, "SELECT
                                                IdSewaPayment 
                                            FROM
                                                tr_sewaalat_payment
                                            WHERE
                                                IdSpkSewaHd = '$IdSpkSewaHd' and
                                                StatusSewaPay != 'v'
                                        ");
            $ada_q2 = mysqli_num_rows($q2);

            if ($ada_q2 == 0) {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    $q10 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_maintainalat_dt
                                                    SET
                                                        StatusMainAlatDt = 'v'
                                                    WHERE
                                                        IdSpkMainAlatHd = '$IdSpkSewaHd'
                                                    ");

                    $q20 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_maintainalat_hd
                                                    SET
                                                        StatusSpkAlatMainHd = 'v'
                                                    WHERE
                                                        IdSpkMainAlatHd  = '$IdSpkSewaHd'AND
                                                        IdProject = '$IdProjectDefault'
                                                    ");

                    $q30 = mysqli_query($koneksi, "UPDATE
                                                        tr_alat_cost_dt
                                                    SET
                                                        StatusCostDt = 'v'
                                                    WHERE
                                                        IdSpkAlatbeliHd = '$IdSpkSewaHd'
                                                ");

                    if ($q10 && $q20 && $q30) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../View_MonitoringMaintain.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'PO successfully voided.',
                            'html' => $html
                        );
                    } else {
                        mysqli_rollback($koneksi);

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again2. <br> 交易失败。请重试',
                        );
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1. <br> 交易失败。请重试',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> sudah ada pembayaran, silahkan void dulu !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> sudah ada penerimaan alat, silahkan void dulu !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
    );
}



echo json_encode($response);
