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
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$IdProjectAccess = $_SESSION['IdProjectAccess'];
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//defaulat
$IdPrelim1_Rev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Lama'])); //lama
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdInduk']));

//content
$IdPrelimReqDtPgt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimReqDtPgt']));
$IdMsPrelimPgt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsPrelim_Pgt']));
$NmMsPrelimPgt = mysqli_real_escape_string($koneksi, trim($_POST['a_NmMsPrelim_Pgt']));
$IdPrelim1_Pgt1 = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1_Pgt1']));

if ($IdPrelimReqDtPgt != '' and $IdMsPrelimPgt != '' and $NmMsPrelimPgt != '') {
    //===CEK STATUS tr_prelim_1 
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPrelim1
                                    FROM
                                        tr_prelim_1
                                    WHERE
                                        IdPrelim1 = '" . $IdPrelim1_Pgt1 . "' AND
                                        IdProject = '" . $IdProject . "' 
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusPrelim1 = $data_q1['StatusPrelim1'];

    if ($StatusPrelim1 == 'n') {
        //delete tr_prelim_request_dt 
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                        tr_prelim_request_dt
                                        WHERE
                                        IdPrelimReqDt = '" . $IdPrelimReqDtPgt . "' AND
                                        IdProject = '" . $IdProject . "' AND
                                        StatusPrelimReq = 'n'
                                    ");
        if ($q2) {
            ob_start();
            include "View_Revision.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            ' . $IdMsPrelimPgt . ' - ' . $NmMsPrelimPgt . ' berhasil dihapus',
                'html' => $html
            );
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_prelim_request_dt
                                                    WHERE
                                                    IdPrelimReqDt = '" . $IdPrelimReqDtPgt . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    StatusPrelimReq = 'n'
                                                ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status bukti sudah berubah, Silahkan refresh browser anda !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
