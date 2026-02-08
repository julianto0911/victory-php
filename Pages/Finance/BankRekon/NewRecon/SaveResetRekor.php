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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateMandiri.php');
include('../../../../Function/DateTigaDigit.php');

//default
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRekonHd']));

//content
$IdMsBank =  mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsBank']));
$Periode =  mysqli_real_escape_string($koneksi, trim($_POST['a_Periode']));



if ($IdTrRekonHd != '' and $IdMsBank != '' and $Periode != '') {
    $q3 = mysqli_query($koneksi, "SELECT
                                        StatusRekonHd
                                    FROM
                                        tr_rekon_hd
                                    WHERE
                                        IdTrRekonHd = '$IdTrRekonHd'
                                    ");
    $data_q3 = mysqli_fetch_assoc($q3);
    $StatusRekonHd = $data_q3['StatusRekonHd'];

    if ($StatusRekonHd == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q4 = mysqli_query($koneksi, "DELETE FROM
                                                tr_rekon_rekor
                                            WHERE
                                                IdTrRekonHd = '$IdTrRekonHd'
                                        ");
            $q5 = mysqli_query($koneksi, "DELETE FROM
                                                tr_rekon_sa
                                            WHERE
                                                IdTrRekonHd = '$IdTrRekonHd' AND
                                                StatusRekonSa  = 'a'
                                        ");



            if ($q4 && $q5) {
                mysqli_commit($koneksi);
                ob_start();
                include "AddNewRecon_View.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Reset Statemnet berhasil',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silan ulangi kembali',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reset statement gagal karena status sudah berubah',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia',
    );
}

echo json_encode($response);
