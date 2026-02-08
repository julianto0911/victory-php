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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$AlasanTolak = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanTolak']));
if ($AlasanTolak != '') {

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultView_FormRejectOrder']));
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
    $TabWindow = 2;

    //alasan
    $AlasanKata = $UserId . ': ' . $AlasanTolak;

    //contetn
    $IdPoReqDtView_FormRejectOrder = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDtView_FormRejectOrder']));
    $IdBarang_FormRejectOrder = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_FormRejectOrder']));
    $NmBarangView_FormRejectOrder = mysqli_real_escape_string($koneksi, trim($_POST['NmBarangView_FormRejectOrder']));

    //telegram
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormRejectOrder']));
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormRejectOrder']));

    //echo '$IdPoReqDtView_FormRejectOrder = '.$IdPoReqDtView_FormRejectOrder;

    //cek status tr_po_request_dt == b
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPoReq
                                    FROM
                                        tr_po_request_dt
                                    WHERE
                                        IdPoReqDt = '" . $IdPoReqDtView_FormRejectOrder . "' AND
                                        IdProject = '" . $IdProject . "' 
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusPoReq = $data_q1['StatusPoReq'];

    if ($StatusPoReq == 'b') {
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdKomparasi
                                        FROM
                                            tr_po_komparasi
                                        WHERE
                                            IdBarang = '" . $IdBarang_FormRejectOrder . "' AND
                                            IdPoReqDt = '" . $IdPoReqDtView_FormRejectOrder . "' 
                                        ");
        $ada_q2 = mysqli_num_rows($q2);

        if ($ada_q2 == 0) {
            //Mengaambil keteragan barang
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'h',
                                                LastUpdateBy = '" . $UserId . "',
                                                LastUpdateDate = now(),
                                                LastMsg = '" . $AlasanKata . "'
                                            WHERE
                                                IdPoReqDt = '" . $IdPoReqDtView_FormRejectOrder . "' AND
                                                StatusPoReq = 'b' AND
                                                IdProject = '" . $IdProject . "'
                                            ");

            if ($q3) {
                ob_start();
                include "../View_HoPoDet.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    DO Barang ' . $IdBarang_FormRejectOrder . ' - ' . $NmBarangView_FormRejectOrder . ' telah dikembalikan ke project ',
                    'html' => $html
                );
            } else {
                $g3 = mysqli_query($koneksi, "UPDATE
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'b',
                                                LastUpdateBy = '" . $UserId . "',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdPoReqDt = '" . $IdPoReqDtView_FormRejectOrder . "' AND
                                                StatusPoReq = 'h' AND
                                                IdProject = '" . $IdProject . "'
                                            ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject DO gagal, Silahkan ulangi kembali.',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> DO tidak dapat direject karena Do ini sudah ada data komparasi. Silahkan hapus dulu komparasi data yang terhubung dengan DO ini',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> DO tidak dapat direject karena status do sudah berubah ',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Alasan penolakan harus diisi ',
    );
}

echo json_encode($response);
