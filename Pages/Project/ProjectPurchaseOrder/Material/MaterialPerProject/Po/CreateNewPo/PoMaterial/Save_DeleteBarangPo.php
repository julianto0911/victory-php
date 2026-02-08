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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdBarang_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_FormDel']));
$IdPoReqDt_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDt_FormDel']));
$IdPoDt_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdPoDt_FormDel']));
$HargaSatuan_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuan_FormDel']));

$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormDel']));  //default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDel'])); //default
$Ppn_dba  = mysqli_real_escape_string($koneksi, trim($_POST['Ppn_Default_FormDel']));  //default
$PphId  = mysqli_real_escape_string($koneksi, trim($_POST['PphId_FormDel']));  //default
$KoefDpp  = mysqli_real_escape_string($koneksi, trim($_POST['KoefDpp_FormDel']));  //default

//cek status po harus masih a tr_po_hd
$q1 = mysqli_query($koneksi, "SELECT
                                        StatusPoHd
                                    FROM
                                        tr_po_hd
                                    WHERE
                                        IdProject = '" . $IdProject . "' and
                                        IdPoHd = '" . $IdPoHd . "'
                                ");
$data_q1 = mysqli_fetch_array($q1);
$StatusPoHd = $data_q1['StatusPoHd'];

if ($StatusPoHd == 'a') {
    //merubah styatus komparasi
    $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_po_komparasi
                                    SET
                                        Dipilih = 'n',
                                        IdPoHd = null
                                    WHERE
                                        Dipilih = 'y' AND
                                        IdPoHd = '" . $IdPoHd . "' AND
                                        IdBarang = '" . $IdBarang_FormDel . "' 
                                    ");
    if ($q2) {
        //mengubah status tr_po_request_dt  c-->b
        $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'b',
                                                IdPoHd = null
                                            WHERE
                                                IdPoHd = '" . $IdPoHd . "' AND
                                                IdBarang = '" . $IdBarang_FormDel . "' AND
                                                IdPoReqDt = '" . $IdPoReqDt_FormDel . "'
                                        ");
        if ($q3) {
            //delete from tr_po_hd
            $q4 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_po_dt
                                                        WHERE
                                                            IdPoHd = '" . $IdPoHd . "' AND
                                                            IdPoDt = '" . $IdPoDt_FormDel . "' AND
                                                            IdBarang = '" . $IdBarang_FormDel . "'
                                                    ");
            if ($q4) {
                ob_start();
                include "View_PoMaterial.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : 
                                Barang ' . $IdBarang_FormDel . ' berhasil dihapus',
                    'html' => $html
                );
            } else {
                $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_po_dt
                                                        WHERE
                                                            IdPoHd = '" . $IdPoHd . "' AND
                                                            StatusPoDt = 'a' AND
                                                            IdPoDt = '" . $IdPoDt_FormDel . "' AND
                                                            IdBarang = '" . $IdBarang_FormDel . "'
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali(10.13)',
                );
            }
        } else {
            $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'b',
                                                IdPoHd = null
                                            WHERE
                                                IdPoHd = '" . $IdPoHd . "' AND
                                                IdBarang = '" . $IdBarang_FormDel . "' AND
                                                IdPoReqDt = '" . $IdPoReqDt_FormDel . "'
                                        ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali(10.12)',
            );
        }
    } else {
        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_po_komparasi
                                                SET
                                                    Dipilih = 'n',
                                                    IdPoHd = null
                                                WHERE
                                                    Dipilih = 'y' AND
                                                    IdPoHd = '" . $IdPoHd . "' AND
                                                    IdBarang = '" . $IdBarang_FormDel . "' 
                                                ");
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali(10.11)',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status barang ini sudah berubah. Silahkan refresh browser dan ulangi kembali',
    );
}


echo json_encode($response);
