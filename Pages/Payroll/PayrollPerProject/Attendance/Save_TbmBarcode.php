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
include('../../../../Function/CompressImage.php');

//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['d_IdEmpProjectLocation']));

//cpntent
$ZonaWaktu = mysqli_real_escape_string($koneksi, trim($_POST['d_ZonaWaktu']));
$UmurBarcodeTbm = mysqli_real_escape_string($koneksi, trim($_POST['d_UmurBarcodeTbm']));
$BarcodeAutoRefresh = mysqli_real_escape_string($koneksi, trim($_POST['d_BarcodeAutoRefresh']));

date_default_timezone_set("$ZonaWaktu");

$sekarang = date('Y-m-d H:i:s');

$timestamp_expired = strtotime($sekarang) + $UmurBarcodeTbm;
$WaktuExpired = date("Y-m-d H:i:s", $timestamp_expired);

if ($IdProjectDefault) {
    //tutup barcode yang sebelumnnya a --> a
    $q0 = mysqli_query($koneksi, "DELETE FROM 
                                        tr_tbm_barcode
                                    WHERE
                                        IdProject = '$IdProjectDefault'
                                ");

    //random barcode
    function generateRandomString($length = 100)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    $Barcode = 'TBM/' . $IdProjectDefault . '/' . $WaktuExpired . '/' . generateRandomString();

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);

    try {
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_tbm_barcode
                                            (TbmBarcode, IssuedBy, IssuedDate, StatusTbmBarcode, IdProject)
                                            VALUES
                                            ('$Barcode', '$UserId', '$sekarang', 'a', '$IdProjectDefault')
                                    ");
        if ($q1) {
            mysqli_commit($koneksi);
            echo 'true';
        } else {
            mysqli_rollback($koneksi);
            echo 'false';
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        echo 'false';
    }
} else {
    echo 'false';
}
