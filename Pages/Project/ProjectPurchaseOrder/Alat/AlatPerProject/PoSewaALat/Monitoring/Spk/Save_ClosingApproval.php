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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['CheckDulu_FormApprovalClosing'])) {
    ////defaulat
    $IdSpkSewaHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSewaHdDefault_FormApprovalClosing']));
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovalClosing']));

    //kontent
    $NmSupplier_FormApprovalClosing = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_FormApprovalClosing']));
    $IdMsAlat_FormApprovalClosing = mysqli_real_escape_string($koneksi, trim($_POST['IdMsAlat_FormApprovalClosing']));

    //telegram
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormApprovalClosing']));
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprovalClosing']));

    //cek dulu tr_spk_finalsewaalat_hd == f
    $q1 = mysqli_query($koneksi, "SELECT 
                                            tr_spk_finalsewaalat_hd.StatusSpkSewaHd
                                        FROM
                                            tr_spk_finalsewaalat_hd
                                        WHERE
                                            tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '" . $IdSpkSewaHd . "' AND
                                            tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusSpkSewaHd = $data_q1['StatusSpkSewaHd'];

    if ($StatusSpkSewaHd == 'f') {
        //ubah status tr_spk_finalsewaalat_hd e ==> f
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_hd
                                        SET
                                            StatusSpkSewaHd = 'z',
                                            CloseApproveBy = '" . $UserId . "',
                                            CloseApproveDate = now()
                                        WHERE
                                            StatusSpkSewaHd = 'f' AND
                                            tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '" . $IdSpkSewaHd . "' AND
                                            tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "'
                                        ");
        if ($q2) {
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_sewa
                                            SET
                                                StatusAssetSewa = 'b'
                                            where
                                                StatusAssetSewa = 'a' AND
                                                IdMsAlat = '" . $IdMsAlat_FormApprovalClosing . "' AND
                                                IdProject  = '" . $IdProjectDefault . "' AND
                                                IdSpkSewaHd = '" . $IdSpkSewaHd . "' 
                                            ");
            if ($q3) {

                if ($TelegramNotif == 'y') {
                    //mengirim notif ke telegram
                    $Pesan = '🤖 [#' . $IdProjectDefault . '-' . $NmProjectDefault . '] SPK Sewa alat No [' . $IdSpkSewaHd . '] Sudah ditutup oleh [' . $UserName . '].';

                    $data = [
                        'chat_id' => $chat_id_Vuk,
                        'text' => $Pesan,
                    ];
                    $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
                }

                ob_start();
                include "../View_MonitoringSewa.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                Alat sewa dari SPK' . $IdSpkSewaHd . ' berhasil ditutup.',
                    'html' => $html
                );
            } else {
                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_asset_sewa
                                                    SET
                                                        StatusAssetSewa = 'a'
                                                    where
                                                        StatusAssetSewa = 'b' AND
                                                        IdMsAlat = '" . $IdMsAlat_FormApprovalClosing . "' AND
                                                        IdProject  = '" . $IdProjectDefault . "' AND
                                                        IdSpkSewaHd = '" . $IdSpkSewaHd . "' 
                                                    ");

                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_finalsewaalat_hd
                                                SET
                                                    StatusSpkSewaHd = 'f',
                                                    CloseApproveBy = null,
                                                    CloseApproveDate = null
                                                WHERE
                                                    StatusSpkSewaHd = 'z' AND
                                                    tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '" . $IdSpkSewaHd . "' AND
                                                    tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "'
                                                ");


                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pengembalian alat gagal, silahkan ulangi kembali !',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_finalsewaalat_hd
                                                SET
                                                    StatusSpkSewaHd = 'f',
                                                    CloseApproveBy = null,
                                                    CloseApproveDate = null
                                                WHERE
                                                    StatusSpkSewaHd = 'z' AND
                                                    tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '" . $IdSpkSewaHd . "' AND
                                                    tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "'
                                                ");


            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pengembalian alat gagal, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pengambalian alat gagal karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataan dulu !',
    );
}

echo json_encode($response);
