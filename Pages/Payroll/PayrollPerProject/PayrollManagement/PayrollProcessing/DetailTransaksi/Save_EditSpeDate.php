<?php
session_start();
date_default_timezone_set('Asia/Jakarta');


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
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/DateTigaDigit.php');
include('../../../../../../Function/TglFinger.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/TglBulanTahun.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/hitungPeriodeGaji.php');

// Get POST data
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['b_TabWindow']));
$LastIdPay = mysqli_real_escape_string($koneksi, trim($_POST['b_LastIdPay']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['b_NmProject']));

//coenten
$IdPaySpeDay = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPaySpeDay']));
$TglSpecial = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglSpecial'])));
$KetDate = mysqli_real_escape_string($koneksi, trim($_POST['a_KetDate']));

$TglAwal = mysqli_real_escape_string($koneksi, trim($_POST['a_TglAwal']));
$TglAkhir = mysqli_real_escape_string($koneksi, trim($_POST['a_TglAkhir']));


if ($TglSpecial != '--' && $KetDate) {
    if (($TglSpecial <= $TglAkhir) and ($TglSpecial >= $TglAwal)) {
        //cek status
        $q00 = mysqli_query($koneksi, "SELECT
                                            StatusPaySpeDay
                                        FROM
                                            tr_payroll_specday
                                        WHERE
                                            IdPaySpeDay  = '$IdPaySpeDay' AND
                                            IdProject = '$IdProjectDefault'
                                        ");
        $data_q00 = mysqli_fetch_assoc($q00);
        $StatusPaySpeDay = $data_q00['StatusPaySpeDay'];

        /*
        echo 'IdPaySpeDay = ' . $IdPaySpeDay . '<br>';
        echo 'TglSpecial = ' . $TglSpecial . '<br>';
        echo 'KetDate = ' . $KetDate . '<br>';
        */

        if ($StatusPaySpeDay == 'a') {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "UPDATE
                                                    tr_payroll_specday
                                                SET
                                                    SpecialDay = '$TglSpecial',
                                                    KetPaySpeDay = '$KetDate',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdPaySpeDay  = '$IdPaySpeDay' AND
                                                    StatusPaySpeDay = 'a' AND
                                                    IdProject = '$IdProjectDefault'
                                            ");
                if ($q1) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "view_DetailPayroll.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = [
                        'status' => 'sukses',
                        'pesan' => 'Special Date has been updated successfully.',
                        'html' => $html
                    ];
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tanggal spesial harus diantara ' . DateTigaDigit($TglAwal) . ' dan ' . DateTigaDigit($TglAkhir),
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
