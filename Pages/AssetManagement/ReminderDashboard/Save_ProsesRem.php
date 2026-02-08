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
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');
include('../../../Function/NotifTelegramVuk.php');
include('../../../Function/DateTigaDigit.php');


//defauilt
$IdReminderHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdReminderHd']));
$IdAsset = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAsset']));
$NmMsReminder = mysqli_real_escape_string($koneksi, trim($_POST['a_NmMsReminder']));
$NmAsset = mysqli_real_escape_string($koneksi, trim($_POST['a_NmAsset']));
$DueDate = mysqli_real_escape_string($koneksi, trim($_POST['a_DueDate']));
$IdProjectLokasiAlat = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLokasiAlat']));


$KetHistory = "(Reminder/$IdReminderHd)";
$KeteranganDo = $KetHistory . '||' . $NmMsReminder . ' untuk kode asset ' . $IdAsset . ' (' . $NmAsset . '). <br> Mohon sudah dibayar paling lambat tanggal ' . $DueDate;

$TglSekarang = date('Y-m-d');


if ($IdAsset && $IdProjectLokasiAlat != 'null') {
    //cek dulu tr_reminder_hd is_paid = 0
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_reminder_hd.IdReminderHd 
                                    FROM
                                        tr_reminder_hd
                                    WHERE
                                        tr_reminder_hd.IdReminderHd = '$IdReminderHd' AND
                                        tr_reminder_hd.is_paid = 0
                                    ");
    $ada_q1 = mysqli_num_rows($q1);
    if ($ada_q1 == 1) {
        //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_alat_req_dt
                                                (TglAlatReqDt, TglAlatInstallDt, IdProject, TypeProses, KetAlatReqDt, StatusAlatReqDt, lastUpdateBy, LastUpdateDate)
                                                VALUES
                                                ('$TglSekarang', '$TglSekarang', '$IdProjectLokasiAlat', 'M', '$KeteranganDo', 'b', '$UserId', now())
                                        ");

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_reminder_hd
                                            SET
                                                is_paid = 1,
                                                DoneBy = '$UserId',
                                                DoneDate = now()
                                            WHERE
                                                is_paid = 0 AND
                                                IdReminderHd = '$IdReminderHd'
                                        ");

            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                tr_history_asset
                                                (IdAssetProject, DescHistory)
                                            VALUES
                                                ('$IdAsset','$KetHistory')
                                        ");

            if ($q2 && $q3 && $q4) {
                mysqli_commit($koneksi);

                ob_start();
                include "../view_Dashboard.php";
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1. <br> 交易失败。请重试',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1. <br> 交易失败。请重试',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> This asset has not been assigned an operational location. <br> 该资产尚未分配运营地点。',
    );
}

echo json_encode($response);
