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
include('../../../../../../../Function/NotifTelegramVuk.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelItem']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatbeliHd_FormDelItem']));
$Asal = mysqli_real_escape_string($koneksi, trim($_POST['Asal_FormDelItem']));
$IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormDelItem']));

//content
$IdAlatBeliDt_FormDelItem = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatBeliDt_FormDelItem']));
$IdAssetProject_FormDelItem = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormDelItem']));
$NmAsset_FormDelItem = mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_FormDelItem']));

//echo '$IdSpkAlatbeliHd = '.$IdSpkAlatbeliHd.'<br>';
//echo '$IdProjectDefault = '.$IdProjectDefault.'<br>';
//echo 'IdSpkAlatbeliHd_FormDelItem = '.$IdSpkAlatbeliHd_FormDelItem.'<br>';

if ($IdAlatBeliDt_FormDelItem != '') {
    //cek apa status po alat masih tr_spk_maintainalat_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                            StatusSpkAlatMainHd
                                        FROM
                                            tr_spk_maintainalat_hd
                                        WHERE
                                            IdSpkMainAlatHd = '" . $IdSpkAlatbeliHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "'
                                        ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusSpkAlatbeliHd = $data_q1['StatusSpkAlatMainHd'];

    //echo 'StatusSpkAlatbeliHd = '.$StatusSpkAlatbeliHd.'<br>';

    if ($StatusSpkAlatbeliHd == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_spk_maintainalat_dt
                                        WHERE
                                            IdMainAlatDt = '" . $IdAlatBeliDt_FormDelItem . "' AND
                                            IdSpkMainAlatHd = '" . $IdSpkAlatbeliHd . "' AND
                                            IdAssetProject = '" . $IdAssetProject_FormDelItem . "' AND
                                            StatusMainAlatDt = 'a' 
                                        ");

        if ($q2) {
            ob_start();
            include "View_IsiPoBeli.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Maintanance untuk ' . $IdAssetProject_FormDelItem . ' (' . $NmAsset_FormDelItem . ') berhasil dihapus',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal karena status po sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
