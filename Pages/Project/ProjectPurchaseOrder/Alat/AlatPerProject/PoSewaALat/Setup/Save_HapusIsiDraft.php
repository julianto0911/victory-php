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
$IdSpkSewaAlatHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSewaAlatHd_FormHapusIsiDraft']));
$Asal = mysqli_real_escape_string($koneksi, trim($_POST['Asal_FormHapusIsiDraft']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormHapusIsiDraft']));
$AvailBudget_05 = mysqli_real_escape_string($koneksi, trim($_POST['AvailBudget_FormHapusIsiDraft']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap_FormHapusIsiDraft']));

//content
$IdSpkSewaDt_FormHapusIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSewaDt_FormHapusIsiDraft']));
$NmAlatSewaDt_FormHapusIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['NmAlatSewaDt_FormHapusIsiDraft']));

if ($IdSpkSewaAlatHd != '' and $Asal != '' and $IdProjectDefault != '' and $IdSpkSewaDt_FormHapusIsiDraft != '' and $NmAlatSewaDt_FormHapusIsiDraft != '') {
    //cek dulu stauts tr_spk_finalsewaalat_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusSpkSewaHd
                                    FROM
                                        tr_spk_finalsewaalat_hd
                                    WHERE
                                        IdSpkSewaHd = '" . $IdSpkSewaAlatHd . "' AND
                                        IdProject = '" . $IdProjectDefault . "' 
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusSpkSewaHd = $data_q1['StatusSpkSewaHd'];

    if ($StatusSpkSewaHd == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_spk_finalsewaalat_dt
                                            WHERE
                                                IdSpkSewaDt = '" . $IdSpkSewaDt_FormHapusIsiDraft . "' AND
                                                StatusSpkSewaDt = 'a'
                                        ");
        if ($q2) {
            ob_start();
            include "View_DetailFinalSpk.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                    ' . $NmAlatSewaDt_FormHapusIsiDraft . ' berhasil dihapus',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Detail item gagal dihapus Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Detail item gagal dihapus karena status PO sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan  !',
    );
}

echo json_encode($response);
