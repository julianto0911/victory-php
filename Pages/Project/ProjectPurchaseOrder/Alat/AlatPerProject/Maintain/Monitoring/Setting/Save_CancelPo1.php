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
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormCancelPo']));

if ($IdProjectDefault != '' and $IdSpkAlatbeliHd != '') {
    if ($_POST['CheckDulu_FormCancelPo']) {

        //cek status spk
        $q4 = mysqli_query($koneksi, "SELECT
                                    StatusSpkAlatMainHd,
                                    IdSupplier
                                    FROM
                                    tr_spk_maintainalat_hd
                                    WHERE
                                    IdSpkMainAlatHd   = '" . $IdSpkAlatbeliHd . "' AND
                                    IdProject = '" . $IdProjectDefault . "'
                                ");

        $data_q4 = mysqli_fetch_assoc($q4);
        $StatusPoHd = $data_q4['StatusSpkAlatMainHd'];
        $IdSupplier = $data_q4['IdSupplier'];

        if ($StatusPoHd == 'e') {
            //cek apa spk ini sudah pernah dibayar
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_sewaalat_payment.IdSewaPayment,
                                                tr_sewaalat_payment.DppTagihan,
                                                tr_sewaalat_payment.TotalTagihan
                                            FROM
                                                tr_sewaalat_payment
                                            WHERE
                                                tr_sewaalat_payment.IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' 
                                            ");

            $ada_Pembayaran = mysqli_num_rows($q1);

            if ($ada_Pembayaran == 0) {
                $q2 = mysqli_query($koneksi, "SELECT
                                                    IdPoHd
                                                FROM
                                                    tr_gr_alat_hd
                                                WHERE
                                                    tr_gr_alat_hd.IdPoHd = '$IdSpkAlatbeliHd' AND
                                                    tr_gr_alat_hd.StatusGrAlatHd != 'v'
                                            ");
                $ada_gr = mysqli_num_rows($q2);

                if ($ada_gr == 0) {
                    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                    mysqli_begin_transaction($koneksi);

                    try {
                        $sql1 = mysqli_query($koneksi, "UPDATE
                                                            tr_alat_cost_dt
                                                        SET
                                                            StatusCostDt = 'a'
                                                        WHERE
                                                            StatusCostDt = 'b' AND
                                                            IdSpkAlatbeliHd = '$IdSpkAlatbeliHd'
                                                    ");

                        $sql2 = mysqli_query($koneksi, "UPDATE
                                                            tr_spk_maintainalat_dt
                                                        SET
                                                            StatusMainAlatDt = 'a',
                                                            LastUpdateBy = '$UserId',
                                                            LastUpdateDate = now()
                                                        WHERE
                                                            StatusMainAlatDt = 'b' AND
                                                            IdSpkMainAlatHd = '$IdSpkAlatbeliHd'
                                                            
                                                        ");

                        $sql3 = mysqli_query($koneksi, "UPDATE
                                                            tr_spk_maintainalat_hd
                                                        SET
                                                            StatusSpkAlatMainHd = 'a',
                                                            LastInputBy = '$UserId',
                                                            LastInputDate = now()
                                                        WHERE
                                                            StatusSpkAlatMainHd = 'e' AND
                                                            IdSpkMainAlatHd = '$IdSpkAlatbeliHd' 
                                                        ");

                        if ($sql1 && $sql2 && $sql3) {
                            mysqli_commit($koneksi);

                            $a = ('detail_1=' . $IdSpkAlatbeliHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=5');

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => $a
                            );
                        } else {
                            mysqli_rollback($koneksi);

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO/SPK tidak bisa dibuka karena sudah ada penerimaan. lakukan revoke penerimaan dulu !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO/SPK tidak bisa dibuka karena sudah ada Pembayaran !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah !',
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
