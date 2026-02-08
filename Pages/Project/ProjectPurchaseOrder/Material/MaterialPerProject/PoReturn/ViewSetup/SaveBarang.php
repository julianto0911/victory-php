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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TabWindow = 4;
$IdPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReturHd']));

//content
$QtyPo = mysqli_real_escape_string($koneksi, trim($_POST['a_QtyPo']));
$Qoh = mysqli_real_escape_string($koneksi, trim($_POST['a_Qoh']));
$QtyRetur = mysqli_real_escape_string($koneksi, trim($_POST['a_QtyRetur']));
$IdPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoReturHd']));
$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['a_IdBarang']));
$DppSatuan = mysqli_real_escape_string($koneksi, trim($_POST['a_DppSatuan']));


if ($QtyRetur <= $Qoh) {
    //cek status rtr
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPoReturHd
                                    FROM
                                        tr_po_retur_hd
                                    WHERE
                                        IdPoReturHd = '" . $IdPoReturHd . "' 
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusPoReturHd = $data_q1['StatusPoReturHd'];

    if ($StatusPoReturHd == 'a') {
        //cek apa item yang sama sudah ada
        $q3 = mysqli_query($koneksi, "SELECT
                                            IdPoReturDt
                                        FROM
                                            tr_po_retur_dt
                                        WHERE
                                            IdPoReturHd = '" . $IdPoReturHd . "' and
                                            IdBarang = '" . $IdBarang . "'
                                    ");
        $JumlahDataQ3 = mysqli_num_rows($q3);

        if ($JumlahDataQ3 == 0) {

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //insert tr_po_retur_dt == a
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_po_retur_dt
                                            (IdPoReturHd, IdBarang, QtyRetur, DppSatuan, StatusReturDt, LastUpdateBy, LastUpdateDate, IdOwner)
                                            VALUES
                                            ('$IdPoReturHd', '$IdBarang', '$QtyRetur', '$DppSatuan', 'a', '$UserId', now(), '$IdProject')
                                        ");

                if ($q2) {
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
            echo 'DataDouble';
        }
    } else {
        echo 'StatusBerubah';
    }
} else {
    echo 'Qty1';
}
