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
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultDetail']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefaultDetail']));
$TabWindow = '2';
$TipePayrollAdj = mysqli_real_escape_string($koneksi, trim($_POST['TipePayrollAdj']));


$IdJobdescMain_Header = mysqli_real_escape_string($koneksi, trim($_POST['IdJobdescMain']));

//kontent
$LastId  = mysqli_real_escape_string($koneksi, trim($_POST['IdHd']));
$NilaiValidasi  = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee']));

//slot
$SelectedSlots = mysqli_real_escape_string($koneksi, trim($_POST['SelectedSlots']));
$totalJamLembur = mysqli_real_escape_string($koneksi, trim($_POST['totalJamLembur']));

//default
$IdHd = $LastId;


if ($NilaiValidasi == 1 or $NilaiValidasi == 0) {
    //cek status tr_overtime_hd == a
    $q0 = mysqli_query($koneksi, "SELECT
                                    StatuslPayrollAdj
                                FROM
                                    tr_payroll_adjustment
                                WHERE
                                    IdHd  = '$LastId'
                                ");
    $data_q0 = mysqli_fetch_assoc($q0);
    $StatusOvertimeHd = $data_q0['StatuslPayrollAdj'];

    if ($StatusOvertimeHd == 'a') {
        //check
        if ($NilaiValidasi == 1) {
            //cek apa ada adata yang double
            $q2 = mysqli_query($koneksi, "SELECT
                                                IdEmpAdjDt AS IdDt
                                            FROM
                                                tr_emp_adj_dt
                                            WHERE
                                                IdHd = '$LastId' AND
                                                IdEmployee = '$IdEmployee'
                                        ");
            $ada_q2 = mysqli_num_rows($q2);
            if ($ada_q2 == 0) {

                //mengambil total jam  tr_timeslot
                mysqli_begin_transaction($koneksi);
                try {
                    $q1 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_emp_adj_dt
                                                        (IdHd, IdEmployee, IdEvenDt, TotalJam)
                                                        VALUES
                                                        ('$LastId','$IdEmployee','$SelectedSlots','$totalJamLembur')
                                                ");
                    if ($q1) {
                        mysqli_commit($koneksi);
                        ob_start();
                        include "View_DetailSelectedWorker.php";
                        $html = ob_get_clean();

                        header('Content-Type: application/json');
                        echo json_encode([
                            'status' => 'sukses',
                            'html' => $html,
                            'pesan' => 'Success 成功',
                        ]);
                    } else {
                        mysqli_rollback($koneksi);

                        header('Content-Type: application/json');
                        echo json_encode([
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                        ]);
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);

                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                    ]);
                }
            } else {
                ob_start();
                include "View_DetailSelectedWorker.php";
                $html = ob_get_clean();

                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'gagal',
                    'html' => $html,
                    'pesan' => $IdEmployee . ' This employee is already on list. 此员工已在加班名单中',
                ]);
            }
        }

        //uncheck
        else if ($NilaiValidasi == 0) {
            mysqli_begin_transaction($koneksi);
            try {
                $q1 = mysqli_query($koneksi, "DELETE FROM 
                                                    tr_emp_adj_dt
                                                WHERE
                                                    IdHd = '$LastId' AND
                                                    IdEmployee = '$IdEmployee'
                                            ");

                if ($q1) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "View_DetailSelectedWorker.php";
                    $html = ob_get_clean();

                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'sukses',
                        'html' => $html,
                        'pesan' => 'Success 成功',
                    ]);
                } else {
                    mysqli_rollback($koneksi);

                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                    ]);
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);

                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                ]);
            }
        }
    } else {
        header('Content-Type: application/json');

        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        ]);
    }
} else {
    header('Content-Type: application/json');

    echo json_encode([
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
    ]);
}
