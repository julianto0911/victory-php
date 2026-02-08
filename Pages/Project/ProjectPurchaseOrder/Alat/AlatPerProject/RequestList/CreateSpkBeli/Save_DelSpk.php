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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelBeli']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 3;

//tele
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormDelBeli']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotifDefault_FormDelBeli']));

//kontent
$IdAlatReqDt_FormDelSewa = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDt_FormDelBeli']));
$IdSpkSewaHd_FormDelSewa = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatbeliHd_FormDelBeli']));
$NmSupplier_FormDelSewa = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_FormDelBeli']));

if ($IdProjectDefault != '' and $IdAlatReqDt_FormDelSewa != '' and $IdSpkSewaHd_FormDelSewa != '' and $NmSupplier_FormDelSewa != '') {
    //ceks tatus StatusSpkSewaHd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusSpkAlatbeliHd
                                    FROM
                                        tr_spk_alatbeli_hd
                                    where
                                        IdSpkAlatbeliHd  = '" . $IdSpkSewaHd_FormDelSewa . "' AND
                                        IdProject = '" . $IdProjectDefault . "' AND
                                        IdAlatReqDt = '" . $IdAlatReqDt_FormDelSewa . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusSpkSewaHd = $data_q1['StatusSpkAlatbeliHd'];

    if ($StatusSpkSewaHd == 'a') {
        //delete term cond
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_spk_alat_tc
                                        WHERE
                                            IdSpkAlatHd = '" . $IdSpkSewaHd_FormDelSewa . "' AND
                                            StatusSpkAlatTc = 'a'
                                        ");

        if ($q2) {
            //rubah status tr_alat_req_dt c --> b
            $q3 = mysqli_query($koneksi, "UPDATE 
                                                tr_alat_req_dt
                                            SET
                                                StatusAlatReqDt = 'b'
                                            WHERE
                                                StatusAlatReqDt = 'c' AND
                                                IdAlatReqDt = '" . $IdAlatReqDt_FormDelSewa . "' AND
                                                IdProject = '" . $IdProjectDefault . "'
                                            ");
            if ($q3) {
                $q4 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_spk_alatbeli_hd
                                                WHERE
                                                    IdSpkAlatbeliHd  = '" . $IdSpkSewaHd_FormDelSewa . "' AND
                                                    IdProject  = '" . $IdProjectDefault . "' AND
                                                    IdAlatReqDt  = '" . $IdAlatReqDt_FormDelSewa . "' AND
                                                    StatusSpkAlatbeliHd  = 'a'
                                                ");
                if ($q4) {
                    //menghapus tr_spk_finalsewaalat_dt status == a
                    $q5 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_spk_alatbeli_dt
                                                    WHERE
                                                        IdSpkAlatbeliHd = '" . $IdSpkSewaHd_FormDelSewa . "' AND
                                                        StatusAlatBeliDt = 'a'                    
                                                    ");

                    $q5 = true;

                    if ($q5) {
                        ob_start();
                        include "../../ViewAlatPerProject.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    SPK Beli alat No ' . $IdSpkSewaHd_FormDelSewa . ' dengan vendor ' . $NmSupplier_FormDelSewa . ' berhasil dihapus',
                            'html' => $html
                        );
                    } else {
                        $gagal_q3 = mysqli_query($koneksi, "UPDATE 
                                                                tr_alat_req_dt
                                                            SET
                                                                StatusAlatReqDt = 'c'
                                                            WHERE
                                                                StatusAlatReqDt = 'b' AND
                                                                IdAlatReqDt = '" . $IdAlatReqDt_FormDelSewa . "' AND
                                                                IdProject = '" . $IdProjectDefault . "'
                                                            ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete SPK gagal, Silahkan ulangi kembali !',
                        );
                    }
                } else {
                    $gagal_q3 = mysqli_query($koneksi, "UPDATE 
                                                                tr_alat_req_dt
                                                            SET
                                                                StatusAlatReqDt = 'c'
                                                            WHERE
                                                                StatusAlatReqDt = 'b' AND
                                                                IdAlatReqDt = '" . $IdAlatReqDt_FormDelSewa . "' AND
                                                                IdProject = '" . $IdProjectDefault . "'
                                                            ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete SPK gagal, Silahkan ulangi kembali !',
                    );
                }
            } else {
                $gagal_q3 = mysqli_query($koneksi, "UPDATE 
                                                        tr_alat_req_dt
                                                    SET
                                                        StatusAlatReqDt = 'c'
                                                    WHERE
                                                        StatusAlatReqDt = 'b' AND
                                                        IdAlatReqDt = '" . $IdAlatReqDt_FormDelSewa . "' AND
                                                        IdProject = '" . $IdProjectDefault . "'
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete SPK gagal, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete SPK gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete SPK gagal karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
