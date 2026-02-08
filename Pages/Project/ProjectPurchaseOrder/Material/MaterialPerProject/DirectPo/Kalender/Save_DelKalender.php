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

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['Check_FormDelKalender'])) {

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
    $TabWindow = 5;
    $TabDpo = 1;

    //content
    $TglDoc_FormDelKalender = mysqli_real_escape_string($koneksi, trim($_POST['TglDoc_FormDelKalender']));
    $IdPrelimTgl_FormDelKalender = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_FormDelKalender']));

    //foto location
    $uploadPath = "../../../../../../../UploadFile/Project/Material/Dpo/$IdProject/";

    //echo 'IdPrelimTgl_FormDelKalender = ' . $IdPrelimTgl_FormDelKalender . '<br>';
    //echo 'IdProject = ' . $IdProject . '<br>';


    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusDpo1 
                                    FROM
                                        tr_dpo_1
                                    WHERE
                                        IdDpo1 = '" . $IdPrelimTgl_FormDelKalender . "' AND
                                        IdProject = '" . $IdProject . "'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrPrelim = $data_q1['StatusDpo1'];

    if ($StatusTrPrelim == 'a') {
        //delete FOTO pada tr_prelim_1
        $q3 = mysqli_query($koneksi, "SELECT
                                        FotoDpo2,
                                        IdDpo2
                                    FROM
                                        tr_dpo_2
                                    WHERE
                                        IdDpo1  = '" . $IdPrelimTgl_FormDelKalender . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");
        while ($data_q3 = mysqli_fetch_assoc($q3)) {
            $FotoPrelim1 = $data_q3['FotoDpo2'];
            $IdPrelim1 = $data_q3['IdDpo2'];

            //delete tr_prelim_request_dt
            $q5 = mysqli_query($koneksi, "DELETE FROM
                                                tr_dpo_3
                                            WHERE
                                                IdDpo2 = '" . $IdPrelim1 . "' AND
                                                IdProject =  '" . $IdProject . "' AND
                                                StatusDpo3 = 'a'
                                        ");

            $imageUploadPath = $uploadPath . $FotoPrelim1;
            unlink($imageUploadPath);
        }

        //delete tr_prelim_1
        $q4 = mysqli_query($koneksi, "DELETE FROM
                                            tr_dpo_2
                                        WHERE
                                            IdDpo1  = '" . $IdPrelimTgl_FormDelKalender . "' AND
                                            IdProject = '" . $IdProject . "'
                                        ");
        if ($q4) {
            //delete tr_prelim
            $q5 = mysqli_query($koneksi, "DELETE FROM tr_dpo_1
                                            WHERE
                                                IdDpo1 = '" . $IdPrelimTgl_FormDelKalender . "' AND
                                                IdProject = '" . $IdProject . "' AND
                                                StatusDpo1 = 'a'
                                        ");

            if ($q5) {
                ob_start();
                include "../../View_HoPoDet.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Data tanggal' . datetoindo($TglDoc_FormDelKalender) . ' berhasil dihapus.',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal dihapus, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal dihapus, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal dihapus, karena status transaksi sudah berubah, silahkan ulangi kembali !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check Syarat dan ketentuan dulu !',
    );
}
echo json_encode($response);
