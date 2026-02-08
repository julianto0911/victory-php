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

//echo 'Periode_Hd = '.$Periode_Hd.'<br>';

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
        // Ambil semua karyawan di proyek yang memiliki loan aktif
        $q1 = mysqli_query($koneksi, "
                                SELECT
                                    tr_employee_loan.IdEmpLoan,
                                    tr_employee_loan.IdEmployee
                                FROM
                                    tr_employee_loan
                                    JOIN payroll_ms_employee ON tr_employee_loan.IdEmployee = payroll_ms_employee.IdEmployee 
                                WHERE
                                    payroll_ms_employee.IdProject = '$IdProjectDefault'
                                    AND tr_employee_loan.StatusEmpLoan = 'a'
                            ");

        if (mysqli_num_rows($q1) > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $allSuccess = true; // Tambahkan ini di sini
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdEmployee = $data_q1['IdEmployee'];

                    // Ambil pinjaman aktif yang belum lunas
                    $qLoan = mysqli_query($koneksi, "SELECT
                                        dt.IdEmpLoanDt,
                                        dt.IdLoanHd AS NoReffHutang,
                                        dt.CicilanPerBulan,
                                        dt.JumlahKasbon,
                                        (
                                            SELECT IFNULL(SUM(Jumlah), 0)
                                            FROM rpt_emploan
                                            WHERE IdEmployee = '$IdEmployee'
                                              AND KeluarMasuk = 'B'
                                              AND NoReffHutang = dt.IdLoanHd
                                        ) AS TotalDibayar,
                                        dt.IdProject AS UnderIdProject
                                    FROM 
                                        tr_employee_loan_dt dt
                                        JOIN tr_employee_loan hd ON hd.IdEmpLoan = dt.IdEmpLoan
                                    WHERE 
                                        hd.IdEmployee = '$IdEmployee'
                                        AND dt.StatusLoanDt = 'e'
                                        AND dt.FirstInstalment <= '$Periode_Hd'
                                    HAVING 
                                        JumlahKasbon > TotalDibayar
                                    ORDER BY 
                                        dt.IdEmpLoanDt ASC
                                    LIMIT 1");

                    if ($loan = mysqli_fetch_assoc($qLoan)) {
                        $JumlahKasbon    = $loan['JumlahKasbon'];
                        $TotalDibayar    = $loan['TotalDibayar'];
                        $SisaHutang      = $JumlahKasbon - $TotalDibayar;
                        $CicilanPerBulan = $loan['CicilanPerBulan'];
                        $JumlahBayar     = min($CicilanPerBulan, $SisaHutang);
                        $UnderIdProject  = $loan['UnderIdProject'];
                        $IdEmpLoanDt     = $loan['IdEmpLoanDt'];
                        $NoReffHutang    = $loan['NoReffHutang'];
                        $tglNow          = date('Y-m-d');

                        // Skip jika jumlah bayar tidak valid
                        if ($JumlahBayar <= 0) {
                            continue;
                        }

                        // Simpan ke rpt_emploan
                        $q2 = mysqli_query($koneksi, "INSERT INTO rpt_emploan (
                                        TglRecord, IdEmployee, IdProject, KeluarMasuk, Jumlah, IdPayroll, NoReffHutang
                                    ) VALUES (
                                        '$tglNow', '$IdEmployee', '$UnderIdProject', 'B', '$JumlahBayar', '$LastIdPay', '$NoReffHutang'
                                    )");

                        // Update jika lunas
                        if ($SisaHutang == $JumlahBayar) {
                            $q3 = mysqli_query($koneksi, "UPDATE tr_employee_loan_dt
                                        SET StatusLoanDt = 'f'
                                        WHERE IdEmpLoanDt = '$IdEmpLoanDt' AND StatusLoanDt = 'e'");
                        } else {
                            $q3 = true;
                        }

                        if (!$q2 || !$q3) {
                            $allSuccess = false;
                            break;
                        }
                    }
                }

                if ($allSuccess) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "view_DetailPayroll.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = [
                        'status' => 'sukses',
                        'pesan' => 'Loan Deduction has been added successfully.',
                        'html' => $html
                    ];
                } else {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2 . <br> 交易失败。请重试',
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
            $response = [
                'status' => 'gagal',
                'pesan'  => '<i class="icon fas fa-exclamation-triangle"></i> Tidak ada kasbon untuk employee di project ini'
            ];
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
