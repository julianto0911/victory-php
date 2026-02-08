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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');

//default
$IdSpkSewaAlatHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSewaAlatHd']));
$Asal = mysqli_real_escape_string($koneksi, trim($_POST['a_Asal']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$AvailBudget_05 = mysqli_real_escape_string($koneksi, trim($_POST['a_AvailBudget']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));

//content
$IdSpkSewaDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSewaDt']));
$UrutanDt = mysqli_real_escape_string($koneksi, trim($_POST['a_UrutanDt']));
$NmAlatSewaDt = mysqli_real_escape_string($koneksi, trim($_POST['a_NmAlatSewaDt']));

if ($UrutanDt > 0) {
    $q1 = mysqli_query($koneksi, "SELECT
                                    StatusSpkSewaHd
                                FROM
                                    tr_spk_finalsewaalat_hd
                                WHERE
                                    IdSpkSewaHd  = '$IdSpkSewaAlatHd' AND
                                    IdProject = '$IdProjectDefault'
                                ");

    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusSpkSewaHd = $data_q1['StatusSpkSewaHd'];

    if ($StatusSpkSewaHd == 'a') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_dt
                                        SET
                                            UrutanDt = '$UrutanDt'
                                        WHERE
                                            IdSpkSewaDt  = '$IdSpkSewaDt' AND
                                            IdSpkSewaHd = '$IdSpkSewaAlatHd' AND
                                            StatusSpkSewaDt = 'a'
                                    ");
            if ($q2) {
                mysqli_commit($koneksi);

                ob_start();
                include "View_DetailFinalSpk.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been saved successfully',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试.',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor urut sudah terpakai di spk ini.',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
