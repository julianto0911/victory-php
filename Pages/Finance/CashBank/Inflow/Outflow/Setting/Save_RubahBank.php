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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');
include('../../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = 2;
$KeluarMasuk = 'K';
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbHd']));
$StatusNcbHd_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusNcbHd']));
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['a_TipeTransHd']));



$CashBank_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCashBankSetting']));
$IdCashBankDetail_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_IdDetailCashBankSetting']));

if ($IdNcbHd != '' and $CashBank_Index != 'null' and $IdCashBankDetail_Index != 'undefined' and $IdCashBankDetail_Index != 'null') {
    //cek status tr_ncb_hd == 'c'
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusNcbHd
                                    FROM
                                        tr_ncb_hd
                                    WHERE
                                        IdNcbHd = '$IdNcbHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusNcbHd = $data_q1['StatusNcbHd'];

    if ($StatusNcbHd == 'c') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_ncb_hd
                                    SET
                                        CashBank = '$CashBank_Index',
                                        IdCashBankDetail = '$IdCashBankDetail_Index' 
                                    WHERE
                                        IdNcbHd = '$IdNcbHd' AND
                                        StatusNcbHd = 'c'
                                    ");

        if ($q2 == true) {
            ob_start();
            include "../AddNewOutflow_View.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Void : Source of fund updated. ',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void gagal.',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void tidak dapat dilakukan',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan)',
    );
}

echo json_encode($response);
