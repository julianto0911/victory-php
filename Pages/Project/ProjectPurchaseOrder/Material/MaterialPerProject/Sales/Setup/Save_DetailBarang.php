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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/DateTigaDigit.php');

//defaiult
$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['d_IdBarang']));
$Qoh = mysqli_real_escape_string($koneksi, trim($_POST['d_Qoh']));
$QtyOrder = mysqli_real_escape_string($koneksi, trim($_POST['d_QtyOrder']));
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['d_IdDraftHd']));
$UnitPrice = mysqli_real_escape_string($koneksi, trim($_POST['d_UnitPrice']));

$Subtotal = $QtyOrder * $UnitPrice;
$Subtotal = number_format($Subtotal, 2, '.', '');


if ($IdBarang && $Qoh > 0 && $QtyOrder > 0) {
    if ($QtyOrder > $Qoh) {
        echo 'QohGakCukup';
    } else {
        //start script disini
        //====> Status tr_material_sales_hd == a
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusSalesHd
                                        FROM
                                            tr_material_sales_hd
                                        WHERE
                                            IdDraftHd  = '$IdDraftHd'
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusSalesHd = $data_q1['StatusSalesHd'];


        if ($StatusSalesHd == 'a') {
            $q3 = mysqli_query($koneksi, "SELECT
                                                IdSalesDt
                                            FROM
                                                tr_material_sales_dt
                                            WHERE
                                                IdDraftHd = '$IdDraftHd' AND
                                                IdBarang = '$IdBarang'
                                            ");
            $AdaBarang = mysqli_num_rows($q3);

            if ($AdaBarang == 0) {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);
                try {
                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_material_sales_dt
                                                (IdDraftHd, IdBarang, QtyOrder, UnitPrice, Subtotal, LastUpdateBy, LastUpdateDate)
                                                VALUES
                                                ('$IdDraftHd', '$IdBarang', '$QtyOrder', '$UnitPrice', '$Subtotal', '$UserId', now())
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
                echo 'BarangDouble';
            }
        } else {
            echo 'StatusHdBerubah';
        }
    }
} else {
    echo 'false';
}
