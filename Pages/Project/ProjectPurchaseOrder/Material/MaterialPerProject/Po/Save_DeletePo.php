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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['CheckDulu_form_DeletePo'])) {
    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
    $TabWindow = 3;

    $IdPoHd_form_DeletePo = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_form_DeletePo']));

    //status tr_po_hd harus masih = a 
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPoHd
                                    FROM
                                        tr_po_hd
                                    WHERE
                                        IdPoHd = '" . $IdPoHd_form_DeletePo . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusPoHd_cek = $data_q1['StatusPoHd'];

    if ($StatusPoHd_cek == 'a') {
        //merubah status dipilih tr_po_komparasi
        $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_po_komparasi
                                        SET
                                            Dipilih = 'n',
                                            IdPoHd = null
                                        WHERE
                                            Dipilih = 'y' and
                                            IdPoHd = '" . $IdPoHd_form_DeletePo . "'  
                                    ");
        if ($q1) {
            //mengubah status tr_po_request_dt  c-->b
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'b',
                                                IdPoHd = null
                                            WHERE
                                                StatusPoReq = 'c' AND
                                                IdPoHd = '" . $IdPoHd_form_DeletePo . "' 
                                            ");
            if ($q2) {
                //delete from tr_po_hd
                $q3 = mysqli_query($koneksi, "DELETE FROM tr_po_hd
                                                    WHERE
                                                        IdPoHd = '" . $IdPoHd_form_DeletePo . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        StatusPoHd = 'a'
                                                ");
                if ($q3) {
                    //delete from tr_po_dt
                    $q4 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_po_dt
                                                        WHERE
                                                            IdPoHd = '" . $IdPoHd_form_DeletePo . "' AND
                                                            StatusPoDt = 'a'
                                                    ");
                    if ($q4) {
                        //delete
                        $q5 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_po_cost_dt
                                                            WHERE
                                                                IdPoHd = '" . $IdPoHd_form_DeletePo . "' AND
                                                                StatusCostDt = 'a'
                                                        ");
                        if ($q5) {
                            ob_start();
                            include "../View_HoPoDet.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Po No ' . $IdPoHd_form_DeletePo . ' berhasil dihapus ',
                                'html' => $html
                            );
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. silahkan refresh browser dan ulangi kembali (10.11)',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. silahkan refresh browser dan ulangi kembali (10.10)',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. silahkan refresh browser dan ulangi kembali (10.09)',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. silahkan refresh browser dan ulangi kembali (10.08)',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. silahkan refresh browser dan ulangi kembali (10.07)',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status transaksi sudah berubah, silahkan ulangi kembali',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu',
    );
}

echo json_encode($response);
