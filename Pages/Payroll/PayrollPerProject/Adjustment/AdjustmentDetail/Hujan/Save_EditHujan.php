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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');



//default
$IdHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdHd']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));

//content
$IdEvenDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEvenDt']));
$StartEven = mysqli_real_escape_string($koneksi, trim($_POST['a_StartEven']));
$EndEven = mysqli_real_escape_string($koneksi, trim($_POST['a_EndEven']));
$KetEven = mysqli_real_escape_string($koneksi, trim($_POST['a_KetEven']));


if ($IdHd && $IdProjectDefault && $IdEvenDt && $StartEven && $EndEven) {
    if ($StartEven < $EndEven) {
        //cek dulu tr_payroll_adjustment == a
        $q00 = mysqli_query($koneksi, "SELECT
                                        StatuslPayrollAdj
                                    FROM
                                        tr_payroll_adjustment
                                    WHERE
                                        IdHd = '$IdHd'
                                ");

        $data_q00 = mysqli_fetch_assoc($q00);
        $StatuslPayrollAdj = $data_q00['StatuslPayrollAdj'];

        if ($StatuslPayrollAdj == 'a') {
            //cek dulu isi tr_emp_adj_dt harus kosong
            $q2 = mysqli_query($koneksi, "SELECT
                                                IdEmpAdjDt
                                            FROM
                                                tr_emp_adj_dt
                                            WHERE
                                                IdHd = '$IdHd'
                                        ");

            $data_q2 = mysqli_num_rows($q2);

            if ($data_q2 == 0) {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_even_dt
                                            SET
                                                StartEven = '$StartEven',
                                                EndEven = '$EndEven',
                                                KetEven = '$KetEven',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdEvenDt = '$IdEvenDt' AND
                                                IdHd = '$IdHd' AND
                                                StatusEvenDt = 'a'
                                            ");

                    if ($q1) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../view_AdjustmentDetail.php";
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please delete all data on Employees affected by force majeure before changing this force majeure status. <br> 在更改此不可抗力状态之前，请先删除所有有关受不可抗力影响员工的数据。',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The start time must be later than the end time. <br> 开始时间必须晚于结束时间。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
