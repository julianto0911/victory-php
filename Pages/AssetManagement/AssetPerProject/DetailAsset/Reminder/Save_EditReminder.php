<?php
session_start();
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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//defayult
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAssetProject']));
$TabWindow = 6;

//kontent
$NmAsset = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NmAsset'])));
$IdReminderHd = ucfirst(mysqli_real_escape_string($koneksi, trim($_POST['a_IdReminderHd'])));

$TglReminder = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglReminder'])));
$KetReminder = ucfirst(mysqli_real_escape_string($koneksi, trim($_POST['a_KetReminder'])));
$Aktif = mysqli_real_escape_string($koneksi, trim($_POST['a_Aktif']));

//setting
$Module = 'ASM';
$CariHistory = '(Onsite/' . $IdReminderHd . ')';

if ($TglReminder != '--' && $IdAssetProject && $IdReminderHd) {
    mysqli_begin_transaction($koneksi);
    try {
        $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_reminder_hd
                                        SET
                                            TglReminder = '$TglReminder',
                                            Aktif = '$Aktif',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now(),
                                            CatReminder = '$KetReminder'
                                        WHERE
                                            IdReminderHd = '$IdReminderHd'
                                    ");

        if ($q1) {
            mysqli_commit($koneksi);

            ob_start();
            include "../ViewDetailAsset.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Reminder has been successfully updated. <br> 提醒已成功更新。',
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



    //
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
