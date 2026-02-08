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
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');
include('../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdInvHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdInvHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
$IdInvHdRev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdInvHdRev'])); //numerik
$RevKeBawah = mysqli_real_escape_string($koneksi, trim($_POST['a_RevKeBawah']));
$TabWindow = $RevKeBawah;

if ($IdInvHdRev) {
    //cek status inv 
    $q00 = mysqli_query($koneksi, "SELECT
                                        tr_inv_hd.StatusInvHd AS StatusInvHd_Induk
                                    FROM
                                        tr_inv_hd
                                    WHERE
                                        tr_inv_hd.IdInvHd  = '$IdInvHd'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusInvHd_Induk = $data_q00['StatusInvHd_Induk'];

    $q10 = mysqli_query($koneksi, "SELECT
                                        tr_inv_hd_rev.StatusInvHdRev AS StatusInvHdRev_Rev
                                    FROM
                                        tr_inv_hd_rev
                                    WHERE
                                        tr_inv_hd_rev.IdInvHdRev  = '$IdInvHdRev'
                                ");
    $data_q10 = mysqli_fetch_assoc($q10);
    $StatusInvHdRev_Rev = $data_q10['StatusInvHdRev_Rev'];

    if ($StatusInvHd_Induk == 'd' && $StatusInvHdRev_Rev == 'a') {
        try {
            $q20 = mysqli_query($koneksi, "DELETE FROM
                                                tr_inv_dt_rev
                                            WHERE
                                                IdInvHdRev = '$IdInvHdRev'
                                        ");
            $q21 = mysqli_query($koneksi, "DELETE FROM
                                                tr_inv_hd_rev
                                            WHERE
                                                IdInvHdRev = '$IdInvHdRev' AND
                                                StatusInvHdRev = 'a'
                                        ");

            if ($q20 && $q21) {
                mysqli_commit($koneksi);

                ob_start();
                include "NewInvoice_View.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been deletted successfully.',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
    );
}

echo json_encode($response);
