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


if (isset($_POST['CheckDulu_FormApproveTerimaBarangSewa'])) {
    //defaulat
    $IdSpkSewaHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSewaHdDefault_FormApproveTerimaBarangSewa']));
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApproveTerimaBarangSewa']));

    //kontent
    $NmSupplier_FormApproveTerimaBarangSewa = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_FormApproveTerimaBarangSewa']));
    $IdMsAlat_FormApproveTerimaBarangSewa  = mysqli_real_escape_string($koneksi, trim($_POST['IdMsAlat_FormApproveTerimaBarangSewa']));

    //telegram
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormApproveTerimaBarangSewa']));
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApproveTerimaBarangSewa']));

    //cek dulu tr_spk_finalsewaalat_hd == d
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

    if ($StatusSpkSewaHd == 'd') {
        //ubah status tr_spk_finalsewaalat_hd d ==> e
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_finalsewaalat_hd
                                        SET
                                            StatusSpkSewaHd = 'e',
                                            GrApproveBy = '" . $UserId . "',
                                            GrApproveDate = now()
                                        WHERE
                                            StatusSpkSewaHd = 'd' AND
                                            tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '" . $IdSpkSewaHd . "' AND
                                            tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "'
                                        ");
        if ($q2) {
            //insert tr_asset_sewa
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_asset_sewa
                                                (IdMsAlat, IdSpkSewaHd, IdProject, StatusAssetSewa, LastUpdateBy, LastUpdateDate)
                                                VALUES
                                                ('" . $IdMsAlat_FormApproveTerimaBarangSewa . "','" . $IdSpkSewaHd . "','" . $IdProjectDefault . "','a','" . $UserId . "',now())
                                            ");
            if ($q3) {
                if ($TelegramNotif == 'y') {
                    //mengirim notif ke telegram
                    $Pesan = '🤖 [#' . $IdProjectDefault . '-' . $NmProjectDefault . '] Penerimaan alat sewa No [' . $IdSpkSewaHd . '] sudah diapprove oleh [' . $UserName . ']. Data sewa ini telah masuk dalam daftar sewa';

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
                                                Penerimaan alat sewa dari SPK ' . $IdSpkSewaHd . ' berhasil diapprove.',
                    'html' => $html
                );
            } else {
                $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_asset_sewa
                                                        WHERE
                                                            IdMsAlat = '" . $IdMsAlat_FormApproveTerimaBarangSewa . "' AND
                                                            IdSpkSewaHd  = '" . $IdSpkSewaHd . "' AND
                                                            StatusAssetSewa  = 'a' AND
                                                            LastUpdateBy  = '" . $UserId . "'
                                                    ");

                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_finalsewaalat_hd
                                                    SET
                                                        StatusSpkSewaHd = 'c',
                                                        GrBy = null,
                                                        GrDate = null
                                                    WHERE
                                                        StatusSpkSewaHd = 'd' AND
                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '" . $IdSpkSewaHd . "' AND
                                                        tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "'
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penerimaan barang gagal, silahkan ulangi kembali !',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_finalsewaalat_hd
                                                    SET
                                                        StatusSpkSewaHd = 'c',
                                                        GrBy = null,
                                                        GrDate = null
                                                    WHERE
                                                        StatusSpkSewaHd = 'd' AND
                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '" . $IdSpkSewaHd . "' AND
                                                        tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "'
                                                    ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penerimaan barang gagal, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penerimaan barang gagal karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataan dulu !',
    );
}

echo json_encode($response);
