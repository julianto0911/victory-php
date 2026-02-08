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

date_default_timezone_set('Asia/Jakarta');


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

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['b_TabWindow']));
$LastIdPay = mysqli_real_escape_string($koneksi, trim($_POST['b_LastIdPay']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['b_NmProject']));

$PeriodeHd = mysqli_real_escape_string($koneksi, trim($_POST['b_Periode_Hd']));
$TglCutoffHd = mysqli_real_escape_string($koneksi, trim($_POST['b_TglCutoff_Hd']));




if ($IdProjectDefault && $PeriodeHd && $TglCutoffHd && $LastIdPay && $NmProject) {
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
        list($tahun, $bulan, $tgl_dummy) = explode('-', $PeriodeHd);

        $periode = hitungPeriodeGaji($tahun, $bulan, $TglCutoffHd);
        $tglAwal = $periode['awal'];
        $tglAkhir = $periode['akhir'];

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $sql = "
                    SELECT 
                        masuk.IdEmployee,
                        emp.NmEmployee,
                        masuk.TglAbsen,
                        masuk.JamAbsen AS JamAbsen_Masuk,
                        pulang.JamAbsen AS JamAbsen_Pulang
                    FROM (
                        SELECT IdEmployee, TglAbsen, MIN(JamAbsen) AS JamAbsen
                        FROM tr_absen_dt
                        WHERE TglAbsen BETWEEN '$tglAwal' AND '$tglAkhir'
                        AND IdProject = '$IdProjectDefault'
                        GROUP BY IdEmployee, TglAbsen
                    ) AS masuk
                    LEFT JOIN (
                        SELECT IdEmployee, TglAbsen, MAX(JamAbsen) AS JamAbsen
                        FROM tr_absen_dt
                        WHERE TglAbsen BETWEEN '$tglAwal' AND '$tglAkhir'
                        AND IdProject = '$IdProjectDefault'
                        GROUP BY IdEmployee, TglAbsen
                    ) AS pulang
                    ON masuk.IdEmployee = pulang.IdEmployee 
                    AND masuk.TglAbsen = pulang.TglAbsen
                    AND masuk.JamAbsen <> pulang.JamAbsen

                    JOIN payroll_ms_employee emp
                    ON masuk.IdEmployee = emp.IdEmployee

                    ORDER BY masuk.TglAbsen, masuk.IdEmployee
                ";

            $q1 = mysqli_query($koneksi, $sql);
            $AllSukses_q1 = true;
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdEmployee = $data_q1['IdEmployee'];
                $NmEmployee = $data_q1['NmEmployee'];
                $TglAbsen = $data_q1['TglAbsen'];
                $JamAbsen_Masuk = $data_q1['JamAbsen_Masuk'];
                //$JamAbsen_Pulang = $data_q1['JamAbsen_Pulang'];
                $JamAbsen_Pulang = isset($data_q1['JamAbsen_Pulang']) && $data_q1['JamAbsen_Pulang'] !== null
                    ? "'" . $data_q1['JamAbsen_Pulang'] . "'"
                    : "NULL";


                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_payroll_dt
                                                    (IdPayroll, IdFinger, NmDiMesin, ScanDate, ClockIn, ClockOut)
                                                    VALUES
                                                    ('$LastIdPay', '$IdEmployee', '$NmEmployee', '$TglAbsen', '$JamAbsen_Masuk', $JamAbsen_Pulang)
                                            ");
                if (!$q2) {
                    $AllSukses_q1 = false;
                    break;
                }
            }

            $q3 = mysqli_query($koneksi, "UPDATE 
                                                tr_payroll_hd 
                                            SET 
                                                FileAsli = 'Qr_$PeriodeHd' 
                                            WHERE 
                                                IdPayroll = '$LastIdPay'
                                            ");

            if ($AllSukses_q1 && $q3) {
                mysqli_commit($koneksi);

                ob_start();
                include "view_DetailPayroll.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = [
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been saved successfully.',
                    'html' => $html
                ];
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
    );
}


echo json_encode($response);
