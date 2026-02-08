<?php
ini_set('session.cookie_lifetime', 0);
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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['a_CheckDulu'])) {
    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectAsal']));

    //contetnt
    $IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmployee']));
    $IdTrTransfer = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrTransfer']));

    //cel status 
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusTrTransaksi 
                                    FROM
                                        payroll_tr_transfer
                                    WHERE
                                        IdTrTransfer = '" . $IdTrTransfer . "'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrTransaksi = $data_q1['StatusTrTransaksi'];

    if ($StatusTrTransaksi == 'A') {
        //payroll_tr_transfer  A --> D
        $q2 = mysqli_query($koneksi, "UPDATE
                                            payroll_tr_transfer
                                        SET
                                            StatusTrTransaksi = 'D',
                                            InputBy = '" . $UserId . "',
                                            InputDate = now()
                                        WHERE
                                            IdTrTransfer  = '" . $IdTrTransfer . "' AND
                                            StatusTrTransaksi = 'A'
                                    ");
        if ($q2) {
            ob_start();
            include "View_EmpTransfer.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Data Transfer ID ' . $IdTrTransfer . ' dengan employee id ' . $IdEmployee . ' berhasil disubmit',
                'html' => $html
            );
        } else {
            $G2 = mysqli_query($koneksi, "UPDATE
                                                payroll_tr_transfer
                                            SET
                                                StatusTrTransaksi = 'A',
                                                InputBy = '" . $UserId . "',
                                                InputDate = now()
                                            WHERE
                                                IdTrTransfer  = '" . $IdTrTransfer . "' AND
                                                StatusTrTransaksi = 'D'
                                        ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi ini gagal Silahkan ulangi kembali  !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi ini gagal disubmit karena status transaksi sudah berubah  !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataan dulu !',
    );
}

echo json_encode($response);
