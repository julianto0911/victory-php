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

//setting
$Module = 'ASM';
$CariHistory = '(Onsite/' . $IdReminderHd . ')';

//echo 'CariHistory= ' . $CariHistory . '<br>';
//echo 'IdReminderHd= ' . $IdReminderHd . '<br>';

if ($IdProject && $IdAssetProject && $IdReminderHd) {
    //cek dulu reminder apa sudah pernah dipakai di 
    $q2 = mysqli_query($koneksi, "SELECT
                                        IdHistoryAsset
                                    from
                                        tr_history_asset
                                    WHERE
                                        DescHistory = '$CariHistory'
                                ");
    $ada_q2 = mysqli_fetch_assoc($q2);

    if ($ada_q2 <= 0) {
        mysqli_begin_transaction($koneksi);
        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                            tr_reminder_hd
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
                    'pesan' => 'Reminder has been saved successfully. <br> 交易已成功保存。',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> This transaction cannot be deleted because it is already used in the asset history. <br> 交易无法删除，因为已在资产历史中使用。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
