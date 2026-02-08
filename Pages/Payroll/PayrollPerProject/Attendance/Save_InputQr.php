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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));

//contetn
$InputQR = mysqli_real_escape_string($koneksi, trim($_POST['InputQR'])); //barcode
$TglHariIni = mysqli_real_escape_string($koneksi, trim($_POST['a_tglHariIni']));
$TimeZoneServer = mysqli_real_escape_string($koneksi, trim($_POST['a_TimeZoneServer']));
date_default_timezone_set($TimeZoneServer);
$jamAbsen = date('H:i:s');

$UmurBarcode = mysqli_real_escape_string($koneksi, trim($_POST['a_umurBarcode']));
$SaatIniString = date('Y-m-d H:i:s');


if ($InputQR) {
    //ambil barcode
    $q0 = mysqli_query($koneksi, "SELECT
                                        tr_barcodegenerate.IdEmployee,
                                        tr_barcodegenerate.IssuedDate
                                    FROM
                                        tr_barcodegenerate
                                    WHERE
                                        tr_barcodegenerate.Barcode = '$InputQR' AND
                                        tr_barcodegenerate.StatusBarGen = 'a' AND
                                        tr_barcodegenerate.IdProject = '$IdProjectDefault'

                                ");
    $ada_q0 = mysqli_num_rows($q0);
    if ($ada_q0 > 0) {
        $data_q0 = mysqli_fetch_assoc($q0);
        $IdEmployee = $data_q0['IdEmployee'];
        $IssuedDate = $data_q0['IssuedDate'];

        $ExpiredDateDt = new DateTime($IssuedDate);
        $ExpiredDateDt->modify("+{$UmurBarcode} seconds");

        $ExpiredDateString = $ExpiredDateDt->format('Y-m-d H:i:s');

        if ($SaatIniString <= $ExpiredDateString) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_absen_dt
                                            (IdEmployee, IdProject, TglAbsen, JamAbsen)
                                            VALUES
                                            ('$IdEmployee', '$IdProjectDefault', '$TglHariIni', '$jamAbsen')
                                    ");
                                    
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_barcodegenerate
                                                SET
                                                    StatusBarGen = 'b'
                                                WHERE
                                                    IdEmployee = '$IdEmployee'
                                            ");
                                    
                if ($q1 && $q2) {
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
            echo 'BarcodeExpired';
        }
    } else {
        echo 'BarcodeNotAvail';
    }
} else {
    echo 'false';
}
