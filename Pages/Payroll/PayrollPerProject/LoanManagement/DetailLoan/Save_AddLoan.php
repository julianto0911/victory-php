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
$IdProjectDefaultAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/NotifTelegramVuk.php');
include('../../../../../Function/TglMysql_ThnBln.php');
include('../../../../../Function/TglBulanTahun.php');

//default
$IdEmpLoan = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmpLoan']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));

//content
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmployee']));

$JumlahKasbonKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_JumlahKasbon']));
$JumlahKasbonKotor1 = trim(preg_replace("/[^0-9,]/", "", $JumlahKasbonKotor), ".,");
$JumlahKasbon = trim(preg_replace("/[,]/", ".", $JumlahKasbonKotor1), ".,");

$BayarBerapaKali = mysqli_real_escape_string($koneksi, trim($_POST['a_BayarBerapaKali']));

$CicilanPerBulanKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_CicilanPerBulan']));
$CicilanPerBulanKotor1 = trim(preg_replace("/[^0-9,]/", "", $CicilanPerBulanKotor), ".,");
$CicilanPerBulan = trim(preg_replace("/[,]/", ".", $CicilanPerBulanKotor1), ".,");

$TujuanKasbon = mysqli_real_escape_string($koneksi, trim($_POST['a_TujuanKasbon']));

$FirstInstalment = TglMysql_ThnBln(mysqli_real_escape_string($koneksi, trim($_POST['a_FirstInstalment'])));

$TglSkrg = date('Y-m-d');

$SaldoAwal = mysqli_real_escape_string($koneksi, trim($_POST['a_SaldoAwal']));
if ($SaldoAwal) {
    $SaldoAwalPakai = 'Y';
} else {
    $SaldoAwalPakai = 'N';
}


if ($IdEmpLoan && $IdProjectDefault && $IdEmployee  && $JumlahKasbon > 0 && $BayarBerapaKali > 0 && $CicilanPerBulan > 0 && $TujuanKasbon && $FirstInstalment != '--') {
    //cek dulu status karyawan masih harus aktif
    $q0 = mysqli_query($koneksi, "SELECT
                                        StatusEmployee
                                    FROM
                                        payroll_ms_employee
                                    WHERE
                                        IdEmployee = '$IdEmployee'
                                ");
    $data_q0 = mysqli_fetch_assoc($q0);
    $StatusEmployee = $data_q0['StatusEmployee'];

    if ($StatusEmployee == 'A') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_employee_loan_dt
                                                (IdEmpLoan, IdProject, TglInputLoan, JumlahKasbon, BayarBerapaKali, CicilanPerBulan, TujuanKasbon, StatusLoanDt, LastUpdateBy, LastUpdateDate, FirstInstalment, SaldoAwal)
                                                VALUES
                                                ('$IdEmpLoan', '$IdProjectDefault', '$TglSkrg', '$JumlahKasbon', '$BayarBerapaKali', '$CicilanPerBulan', '$TujuanKasbon', 'a', '$UserId', now(), '$FirstInstalment', '$SaldoAwalPakai')
                                        ");
            if ($q1) {
                mysqli_commit($koneksi);

                ob_start();
                include "View_DetailLoan.php";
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Loan creation failed: Employee status is inactive. <br> 无法创建贷款：员工状态为非在职。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
