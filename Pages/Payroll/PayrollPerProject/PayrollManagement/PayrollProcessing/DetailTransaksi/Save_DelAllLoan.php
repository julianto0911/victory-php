<?php
session_start();
date_default_timezone_set('Asia/Jakarta');


// Ambil session
$UserId           = $_SESSION['UserId'];
$UserName         = $_SESSION['UserName'];
$IdUserLevel      = $_SESSION['IdUserLevel'];
$IdSysUserLoc     = $_SESSION['IdSysUserLoc'];
$IdMenu           = $_SESSION['IdMenu'];
$ValidasiAccess   = $_SESSION['ValidasiAccess'];
$ValidasiInput    = $_SESSION['ValidasiInput'];
$ValidasiPost     = $_SESSION['ValidasiPost'];
$ValidasiApprove  = $_SESSION['ValidasiApprove'];
$IdProjectAccess  = $_SESSION['IdProjectAccess'];

// Include file koneksi dan fungsi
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

// Ambil POST
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));
$TabWindow        = mysqli_real_escape_string($koneksi, trim($_POST['b_TabWindow']));
$LastIdPay        = mysqli_real_escape_string($koneksi, trim($_POST['b_LastIdPay']));
$NmProject        = mysqli_real_escape_string($koneksi, trim($_POST['b_NmProject']));
$TglAwal          = mysqli_real_escape_string($koneksi, trim($_POST['a_TglAwal']));
$TglAkhir         = mysqli_real_escape_string($koneksi, trim($_POST['a_TglAkhir']));
$Periode_Hd       = mysqli_real_escape_string($koneksi, trim($_POST['b_Periode_Hd']));
$TglCutoff_Hd     = mysqli_real_escape_string($koneksi, trim($_POST['b_TglCutoff_Hd']));


if ($IdProjectDefault && $LastIdPay && $Periode_Hd) {
    //cek status induk
    $q00 = mysqli_query($koneksi, "SELECT 
                                        tr_payroll_hd.StatusHd
                                    FROM 
                                        tr_payroll_hd 
                                    WHERE 
                                        IdPayroll = '$LastIdPay'
                                    ");

    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusHd = $data_q00['StatusHd'];

    if ($StatusHd == 'a') {
        $AllSuksesq1 = true;
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "SELECT
                                        NoReffHutang
                                    FROM
                                        rpt_emploan
                                    WHERE
                                        IdPayroll = '$LastIdPay'
                                    GROUP BY
                                        NoReffHutang
                                    ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $NoReffHutang = $data_q1['NoReffHutang'];

                $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_employee_loan_dt
                                            SET
                                                StatusLoanDt = 'e'
                                            WHERE
                                                StatusLoanDt = 'f' AND
                                                IdLoanHd = '$NoReffHutang'
                                        ");
                if (!$q2) {
                    $AllSuksesq1 = false;
                    break;
                }
            }

            $q3 = mysqli_query($koneksi, "DELETE FROM 
                                                rpt_emploan 
                                            WHERE 
                                                IdPayroll = '$LastIdPay' AND
                                                KeluarMasuk = 'B'
                                        ");

            if ($AllSuksesq1 && $q3) {
                mysqli_commit($koneksi);

                ob_start();
                include "view_DetailPayroll.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = [
                    'status' => 'sukses',
                    'pesan' => 'Employee loan deductions has been deleted successfully.',
                    'html' => $html
                ];
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1 . <br> 交易失败。请重试',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1 . <br> 交易失败。请重试',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = [
        'status' => 'gagal',
        'pesan'  => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。'
    ];
}

echo json_encode($response);
