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
include('../../../../../Function/TglMysql_ThnBln.php');
include('../../../../../Function/TglBulanTahun.php');

include('../../../../../Function/hitungPeriodeGaji.php');
include('../../../../../Function/DateTigaDigit.php');
include('../../../../../Function/getPeriodePayroll.php');
include('../../../../../Function/TglFinger.php');





date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
$TabWindow = 2;



//content
$NmSlot = mysqli_real_escape_string($koneksi, trim($_POST['a_NmSlot']));
$StartSlot = mysqli_real_escape_string($koneksi, trim($_POST['a_StartSlot']));
$EndSlot = mysqli_real_escape_string($koneksi, trim($_POST['a_EndSlot']));
$KetSlot = mysqli_real_escape_string($koneksi, trim($_POST['a_KetSlot']));
$IdSlot = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSlot']));
$StatusSlot = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusSlot']));

$AsDefaults = mysqli_real_escape_string($koneksi, trim($_POST['a_AsDefault']));
if ($AsDefaults == 1) {
    $AsDefaultPakai = 'Y';
} else {
    $AsDefaultPakai = 'N';
}

if ($IdSlot) {
    if ($AsDefaultPakai == 'Y') {
        //ambil default jadweal di dba
        $q3 = mysqli_query($koneksi, "SELECT
                                            AsDefault as AsDefaultDba
                                        FROM
                                            tr_timeslot
                                        WHERE
                                            IdSlot = '$IdSlot'
                                    ");
        $data_q3 = mysqli_fetch_assoc($q3);
        $AsDefaultDba = $data_q3['AsDefaultDba'];

        if ($AsDefaultDba == $AsDefaultPakai) {
            $SudahAdaDefault = 0;
        } else {
            $q2 = mysqli_query($koneksi, "SELECT
                                        IdSlot 
                                    FROM
                                        tr_timeslot
                                    WHERE
                                        Tipe = '2' AND
                                        AsDefault = 'Y'
                                ");
            $SudahAdaDefault = mysqli_num_rows($q2);
        }
    } else {
        $SudahAdaDefault = 0;
    }



    if ($SudahAdaDefault <= 0) {
        mysqli_begin_transaction($koneksi);
        try {

            $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_timeslot
                                        SET
                                            NmSlot = '$NmSlot',
                                            KetSlot = '$KetSlot',
                                            StatusSlot = '$StatusSlot',
                                            AsDefault = '$AsDefaultPakai'
                                        WHERE
                                            IdSlot = '$IdSlot'
                                    ");

            if ($q1) {
                mysqli_commit($koneksi);

                ob_start();
                include "../view_PayMan.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Data has been updated successfully. <br> 交易已成功保存。',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> A default schedule is already set for this project. Only one default schedule is permitted per projec. <br> 该项目已设置默认排班。每个项目仅允许一个默认排班。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
