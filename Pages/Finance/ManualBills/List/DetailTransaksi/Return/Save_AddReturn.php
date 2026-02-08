<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

//default
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMvb']));


//content
$JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataKirim']));
$RtrDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_RtrDate'])));
$KetReturBill = mysqli_real_escape_string($koneksi, trim($_POST['a_KetReturBill']));

$DppRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_DppReturKirim']));
$NilaiPpnRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPpnReturKirim']));
$NilaiPphRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPphReturKirim']));
$DppLainRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_DppLainReturKirim']));
$TotalRefund = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalRefundKirim']));

//cek statuis
$q00 = mysqli_query($koneksi, "SELECT
                                    StatusMvb
                                FROM
                                    tr_manualbill
                                WHERE
                                    IdMvb = '$IdMvb'
                            ");
$data_q00 = mysqli_fetch_assoc($q00);
$StatusMvb = $data_q00['StatusMvb'];


if ($StatusMvb == 'd') {
    $AdaData = 0;
    for ($i = 0; $i < $JumlahData; $i++) {
        $IdReturDtKirim = mysqli_real_escape_string($koneksi, trim($_POST['IdReturDtKirim' . $i]));
        if ($IdReturDtKirim != 'undefined') {
            $AdaData++;
        }
    }

    if ($KetReturBill && $RtrDate != '--') {
        if ($AdaData > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_returbill_hd
                                                (IdMvb, RtrDate, StatusReturBill, KetReturBill, InputBy, InputDate, TotalDpp, TotalPpn, TotalPph, TotalInv, TotalDppNilaiLain)
                                                VALUES
                                                ('$IdMvb', '$RtrDate', 'a', '$KetReturBill', '$UserId', now(), '$DppRetur', '$NilaiPpnRetur', '$NilaiPphRetur', '$TotalRefund', '$DppLainRetur')
                                        ");

                if ($q1) {
                    $IdReturBillHd = mysqli_insert_id($koneksi);
                    if (!$IdReturBillHd) {
                        throw new Exception("Gagal mengambil ID header retur");
                    }

                    $all_success_q2 = true;
                    for ($i = 0; $i < $JumlahData; $i++) {
                        $IdReturDtKirim = mysqli_real_escape_string($koneksi, trim($_POST['IdReturDtKirim' . $i]));
                        $DppReturDtKirim = mysqli_real_escape_string($koneksi, trim($_POST['DppReturDtKirim' . $i]));
                        $KdCoaDetailKirim = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetailKirim' . $i]));
                        $NmDetailMvbKirim = mysqli_real_escape_string($koneksi, trim($_POST['NmDetailMvbKirim' . $i]));
                        $IdPpnKirim = mysqli_real_escape_string($koneksi, trim($_POST['IdPpnKirim' . $i]));
                        $IdPphKirim = mysqli_real_escape_string($koneksi, trim($_POST['IdPphKirim' . $i]));
                        $NilaiPpnKirim = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPpnKirim' . $i]));
                        $NilaiPphKirim = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPphKirim' . $i]));
                        $SubtotalReturKirim = mysqli_real_escape_string($koneksi, trim($_POST['SubtotalReturKirim' . $i]));
                        $KdMsCoaProjectDtKirim = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDtKirim' . $i]));
                        $DppLainReturDtKirim = mysqli_real_escape_string($koneksi, trim($_POST['DppLainReturDtKirim' . $i]));


                        if ($IdReturDtKirim != 'undefined') {
                            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_returbill_dt
                                                                (IdReturBillHd, IdMvbDt, KdCoaDetail, NmDetailMvb, NilaiDpp, IdPpn, IdPph, NilaiPpn, NilaiPph, Subtotal, KdMsCoaProjectDt, NilaiDppLain)
                                                                VALUES
                                                                ('$IdReturBillHd', '$IdReturDtKirim', '$KdCoaDetailKirim', '$NmDetailMvbKirim', '$DppReturDtKirim', '$IdPpnKirim', '$IdPphKirim', '$NilaiPpnKirim', '$NilaiPphKirim', '$SubtotalReturKirim', '$KdMsCoaProjectDtKirim', '$DppLainReturDtKirim')
                                                        ");



                            if (!$q2) {
                                $all_success_q2 = false;
                                break; // keluar dari loop, tidak perlu lanjut
                            }
                        }
                    }

                    if ($q1 && $all_success_q2) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../View_DetailTransaksi.php";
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
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                        );
                    }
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> No return detail found',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
    );
}


echo json_encode($response);
