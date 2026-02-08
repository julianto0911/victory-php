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


if (isset($_POST['a_CheckDulu'])) {

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefaultView']));
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
    $TabWindow = 1;

    //content
    $IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['a_IdBarangView']));
    $NmBarang = mysqli_real_escape_string($koneksi, trim($_POST['a_NmBarangView']));
    $IdPoReqDt  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoReqDtView']));

    if ($IdProject != '' and $IdBarang != '' and $IdPoReqDt != '') {
        //cek status order
        $q1 = mysqli_query($koneksi, "SELECT 
                                        StatusPoReq
                                    FROM
                                        tr_po_request_dt
                                    WHERE
                                        IdPoReqDt = '" . $IdPoReqDt . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $StatusPoReq = $data_q1['StatusPoReq'];

        if ($StatusPoReq == 'h') {
            //approval
            $q2 = mysqli_query($koneksi, "UPDATE  
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'a',
                                                LastUpdateBy = '" . $UserId . "',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                StatusPoReq = 'h' AND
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
                                Order MATERIAL # ' . $IdBarang . ' - ' . $NmBarang . ' berhasil disubmit. Saat ini DO ini sedang menunggu persetunjuan PM.',
                    'html' => $html
                );
            } else {
                $g2 = mysqli_query($koneksi, "UPDATE  
                                                    tr_po_request_dt
                                                SET
                                                    StatusPoReq = 'h',
                                                    LastUpdateBy = '" . $UserId . "',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                    StatusPoReq = 'a' AND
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i>DO gagal karena Status DO ini sudah berubah.',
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
