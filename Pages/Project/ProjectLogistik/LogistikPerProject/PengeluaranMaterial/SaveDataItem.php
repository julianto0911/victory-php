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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TabWindow = 2;
$IdTaskHd  = 0;
$IdProjectStockOut = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectStockOut']));

//contgent
$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['a_IdBarang']));
$IdMsItemSat = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsItemSat']));
$Qoh = mysqli_real_escape_string($koneksi, trim($_POST['a_Qoh']));
$QtyMinta = mysqli_real_escape_string($koneksi, trim($_POST['a_QtyMinta']));
$Keterangan = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['a_Keterangan']))));

$MaxKeluar = mysqli_real_escape_string($koneksi, trim($_POST['a_MaxKeluar']));
$KdCoaDetail = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaDetail']));

if ($QtyMinta <= $MaxKeluar) {
    //cek status tr_stockout_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                    StatusStockOut
                                FROM
                                    tr_stockout_hd
                                WHERE
                                    IdProjectStockOut = '" . $IdProjectStockOut . "' AND
                                    IdProject = '" . $IdProject . "'
                            ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusStockOut = $data_q1['StatusStockOut'];

    if ($StatusStockOut == 'a') {
        //cek apa barang yang sama sudah ada di pengerluaran yg sama
        $q2 = mysqli_query($koneksi, "SELECT
                                        IdStockoutDt
                                    FROM
                                        tr_stockout_dt
                                    WHERE
                                        IdBarang = '" . $IdBarang . "' AND
                                        IdProjectStockOut = '" . $IdProjectStockOut . "' 
                                    ");
        $adaQ2 = mysqli_num_rows($q2);

        if ($adaQ2 == 0) {
        } else {
            echo 'DoubleItem';
        }

        //insert tr_stockout_dt
        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_stockout_dt
                                        (IdProjectStockOut, IdBarang, IdMsItemSat, QtyMinta, KetStockOut, KdCoaDetail)
                                        VALUES
                                        ('" . $IdProjectStockOut . "','" . $IdBarang . "','" . $IdMsItemSat . "','" . $QtyMinta . "','" . $Keterangan . "','" . $KdCoaDetail . "')
                                ");
        if ($q1) {
            if ($adaQ2 == 0) {
                echo 'true';
            } else {
                $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_stockout_dt
                                            WHERE
                                                IdProjectStockOut = '" . $IdProjectStockOut . "' AND
                                                IdBarang = '" . $IdBarang . "' AND
                                                IdMsItemSat = '" . $IdMsItemSat . "' AND
                                                QtyMinta = '" . $QtyMinta . "' AND
                                                KetStockOut = '" . $Keterangan . "' AND
                                                KdCoaDetail = '" . $KdCoaDetail . "'
                                        ");
            }
        } else {
            $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_stockout_dt
                                            WHERE
                                                IdProjectStockOut = '" . $IdProjectStockOut . "' AND
                                                IdBarang = '" . $IdBarang . "' AND
                                                IdMsItemSat = '" . $IdMsItemSat . "' AND
                                                QtyMinta = '" . $QtyMinta . "' AND
                                                KetStockOut = '" . $Keterangan . "' AND
                                                KdCoaDetail = '" . $KdCoaDetail . "'
                                        ");
            echo 'false';
        }
    } else {
        echo 'StatusBerubah';
    }
} else {
    echo 'OverMinta';
}
