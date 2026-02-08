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
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/DateTigaDigit.php');
include('../../../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['b_TabWindow']));
$LastIdShift = mysqli_real_escape_string($koneksi, trim($_POST['b_LastIdShift']));


//contern
$IdEmp = mysqli_real_escape_string($koneksi, trim($_POST['b_IdEmp']));
$KetDt = mysqli_real_escape_string($koneksi, trim($_POST['b_KetDt']));

if ($IdEmp != 'null') {
    //cek status tr_shiftassign_hd == a
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'a') {
        //cek apa nama orang udsdah da di shift aktif
        $q02 = mysqli_query($koneksi, "SELECT
                                            tr_shiftassign_dt.IdDt 
                                        FROM
                                            tr_shiftassign_dt
                                            JOIN tr_shiftassign_hd ON tr_shiftassign_dt.IdShiftAssign = tr_shiftassign_hd.IdShiftAssign
                                        WHERE
                                            tr_shiftassign_hd.StatusShiftAssign NOT IN ('d','v') AND
                                            tr_shiftassign_dt.IdEmployee ='$IdEmp'
                                    ");
        $adaq2 = mysqli_num_rows($q02);
        if ($adaq2 <= 0) {

            mysqli_begin_transaction($koneksi);

            try {
                $q01 = mysqli_query($koneksi, "INSERT INTO  
                                                tr_shiftassign_dt
                                                (IdShiftAssign, IdEmployee, KetDt)
                                                VALUES
                                                ('$LastIdShift','$IdEmp','$KetDt')
                                        ");

                if ($q01) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "view_DetailShiftAssign.php";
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The selected employee is already assigned to an active shift schedule. <br> 所选员工已分配至一个有效的班次排程',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}


echo json_encode($response);
