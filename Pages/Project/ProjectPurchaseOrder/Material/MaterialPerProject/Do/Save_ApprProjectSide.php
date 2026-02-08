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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['CheckDulu_FormApp'])) {
    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultView_FormApp']));
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
    $TabWindow = 1;

    //kontent
    $KdMsCoaProjectHd_FormApp = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_FormApp']));
    $TglPasangPoReq_FormApp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglPasangPoReq_FormApp'])));
    $IdBarangView_FormApp = mysqli_real_escape_string($koneksi, trim($_POST['IdBarangView_FormApp']));
    $NmBarangView_FormApp = mysqli_real_escape_string($koneksi, trim($_POST['NmBarangView_FormApp']));
    $QtyPoReqView_FormApp_kotor = mysqli_real_escape_string($koneksi, trim($_POST['QtyPoReqView_FormApp']));
    $QtyPoReqView_FormApp = preg_replace('/\D/', '', $QtyPoReqView_FormApp_kotor);
    $KetPoReqView_FormApp = mysqli_real_escape_string($koneksi, trim($_POST['KetPoReqView_FormApp']));
    $IdPoReqDtView_FormApp  = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDtView_FormApp']));

    if ($IdProject != '' and $PakaiRap != '' and $IdPoReqDtView_FormApp != '') {
        //cek status order
        $q1 = mysqli_query($koneksi, "SELECT 
                                            StatusPoReq
                                        FROM
                                            tr_po_request_dt
                                        WHERE
                                            IdPoReqDt = '" . $IdPoReqDtView_FormApp . "' AND
                                            IdProject = '" . $IdProject . "'
                                    ");

        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusPoReq = $data_q1['StatusPoReq'];

        if ($StatusPoReq == 'a') {
            //approval
            $q2 = mysqli_query($koneksi, "UPDATE  
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'b',
                                                ApprovedBy = '" . $UserId . "',
                                                ApproveDate = now(),
                                                LastMsg = NULL
                                            WHERE
                                                IdPoReqDt = '" . $IdPoReqDtView_FormApp . "' AND
                                                StatusPoReq = 'a' AND
                                                IdProject = '" . $IdProject . "'
                                        ");
            if ($q2) {
                ob_start();
                include "../View_HoPoDet.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Order MATERIAL # ' . $IdBarangView_FormApp . ' - ' . $NmBarangView_FormApp . ' berhasil diapprove. Saat ini DO sedang diproses HO.',
                    'html' => $html
                );
            } else {
                $g2 = mysqli_query($koneksi, "UPDATE  
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'a',
                                                ApprovedBy = '" . $UserId . "',
                                                ApproveDate = now(),
                                                LastMsg = NULL
                                            WHERE
                                                IdPoReqDt = '" . $IdPoReqDtView_FormApp . "' AND
                                                StatusPoReq = 'b' AND
                                                IdProject = '" . $IdProject . "'
                                        ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan refresh browser dan ulangi kembali ()',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status Barang ini sudah berubah.',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Setujui pernyataan dulu',
    );
}

echo json_encode($response);
