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
include('../../../../../../../../Function/MixFuncAll.php');
include('../../../../../../../../Function/DateTigaDigit.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormCancelPo']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormCancelPo']));


if ($IdProjectDefault != '' and $IdSpkAlatbeliHd != '') {
    if ($_POST['CheckDulu_FormCancelPo']) {
        //cek tidak ada penerimma
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdGrAlatHd
                                        FROM
                                            tr_gr_alat_hd
                                        WHERE   
                                            IdPoHd = '$IdSpkAlatbeliHd' AND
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
                                                IdSpkSewaHd = '$IdSpkAlatbeliHd' and
                                                StatusSewaPay != 'v'
                                        ");
            $ada_q2 = mysqli_num_rows($q2);

            if ($ada_q2 == 0) {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    $q10 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_alatbeli_dt
                                                    SET
                                                        StatusAlatBeliDt = 'v',
                                                        LastUpdateBy = '$UserId',
                                                        LastUpdateDate = now()
                                                    WHERE
                                                        IdSpkAlatbeliHd = '$IdSpkAlatbeliHd'
                                                ");


                    $q11 = mysqli_query($koneksi, "UPDATE
                                                        tr_alat_cost_dt
                                                    SET
                                                        StatusCostDt = 'v'
                                                    WHERE
                                                        IdSpkAlatbeliHd = '$IdSpkAlatbeliHd'
                                                ");

                    $q12 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_alatbeli_hd
                                                    SET
                                                        StatusSpkAlatbeliHd = 'v',
                                                        LastInputBy = '$UserId',
                                                        LastInputDate = now()
                                                    WHERE
                                                        IdSpkAlatbeliHd  = '$IdSpkAlatbeliHd' AND
                                                        IdProject = '$IdProjectDefault'
                                                ");


                    if ($q10 && $q11 && $q12) {
                        mysqli_commit($koneksi);
                        ob_start();
                        include "../View_MonitoringBeli.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'PO voided successfully.',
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> sudah ada pembayaran alat, silahkan void dulu !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> sudah ada penerimaan alat, silahkan revoke dulu !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataaan dulu !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}


echo json_encode($response);
