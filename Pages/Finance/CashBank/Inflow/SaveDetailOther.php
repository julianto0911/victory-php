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

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//dedfault
$IdFinInvTag = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['IdFinInvTag'])));
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['IdNcbHd']));
$TipeTransaksi = 'O';
$IdSumberDana = mysqli_real_escape_string($koneksi, trim($_POST['IdSumberDana']));
$IdSumberDanaDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSumberDanaDetail']));
$KdCoaDetail = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail']));
$KetNcbDt = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetNcbDt']))));
$InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDate'])));
$e_IdProject = mysqli_real_escape_string($koneksi, trim($_POST['e_IdProject']));

$AmountKotor = mysqli_real_escape_string($koneksi, trim($_POST['Amount']));
$AmountKotor1 = trim(preg_replace("/[^0-9,]/", "", $AmountKotor), ".,");
$Amount = trim(preg_replace("/[,]/", ".", $AmountKotor1), ".,"); //harga koma

$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['e_IdSupplier']));

//echo 'IdSupplier = ' . $IdSupplier . '<br>';

if ($IdFinInvTag != 'null' and $IdNcbHd != '' and $TipeTransaksi != '' and $IdFinInvTag != '' and $KdCoaDetail != 'null' and $KdCoaDetail != '' and $KdCoaDetail != '' and $Amount > 0 and $IdSupplier != 'null') {
    //cek status tr_ncb_hd == a
    $q5 = mysqli_query($koneksi, "SELECT
                                        StatusNcbHd
                                    FROM
                                        tr_ncb_hd
                                    WHERE
                                        IdNcbHd  = '$IdNcbHd'
                                ");
    $data_q5 = mysqli_fetch_assoc($q5);
    $StatusNcbHd = $data_q5['StatusNcbHd'];

    //echo 'StatusNcbHd = ' . $StatusNcbHd . '<br>';
    if ($StatusNcbHd == 'a' or $StatusNcbHd == 'g') {

        //echo 'TipeTransaksi = ' . $TipeTransaksi . '<br>';

        //Other
        if ($TipeTransaksi == 'O') {
            //cek IdSupplier sama ga
            $q7 = mysqli_query($koneksi, "SELECT
                                                IdSupplier AS IdSupplierDba
                                            FROM
                                                tr_ncb_hd
                                            WHERE
                                                IdNcbHd  = '$IdNcbHd'
                                        ");
            $data_q7 = mysqli_fetch_assoc($q7);
            $IdSupplierDba = $data_q7['IdSupplierDba'];

            //echo 'IdSupplierDba = ' . $IdSupplierDba . '<br>';

            if ($IdSupplierDba == '' or $IdSupplierDba == $IdSupplier) {

                //cek apa item yg sama sudah ada
                $q2 = mysqli_query($koneksi, "SELECT
                                                    IdNcbDt 
                                                FROM
                                                    tr_ncb_dt
                                                WHERE
                                                    IdNcbHd  = '$IdNcbHd' AND
                                                    NoDetailTrans = '$IdFinInvTag' AND
                                                    e_amount = 'Amount' AND
                                                    TipeTrans = '$TipeTransaksi' AND
                                                    KdCoaDetail = '$KdCoaDetail'
                                            ");
                $ada_q2 = mysqli_num_rows($q2);

                if ($ada_q2 == 0) {
                    $q4 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_ncb_dt
                                                        (IdNcbHd, TipeTrans, NoDetailTrans, KdCoaDetail,  LastUpdateBy, LastUpdateDate, e_KetNcbDt, e_InvDate, e_amount, e_IdProject)
                                                        VALUES
                                                        ('$IdNcbHd', '$TipeTransaksi', '$IdFinInvTag', '$KdCoaDetail', '$UserId', now(), '$KetNcbDt', '$InvDate', '$Amount', '$e_IdProject')
                                                ");

                    if ($q4 == true) {
                        //update id supplier tr_ncb_hd
                        $q6 = mysqli_query($koneksi, "UPDATE
                                                            tr_ncb_hd
                                                        set
                                                            IdSupplier = '$IdSupplier'
                                                        where
                                                            IdNcbHd  = '$IdNcbHd' AND
                                                            StatusNcbHd in ('a','g') AND
                                                            TipeTransHd = '$TipeTransaksi'
                                                    ");
                        if ($q6) {
                            echo 'true';
                        } else {
                            $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_ncb_dt
                                                                WHERE
                                                                    IdNcbHd = '$IdNcbHd' AND
                                                                    TipeTrans= '$TipeTransaksi' AND
                                                                    NoDetailTrans= '$IdFinInvTag' AND
                                                                    LastUpdateBy= '$UserId' AND
                                                                    e_InvDate= '$InvDate' AND
                                                                    e_amount= '$Amount'
                                                            ");

                            echo 'false';
                        }
                    } else {
                        $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_ncb_dt
                                                                WHERE
                                                                    IdNcbHd = '$IdNcbHd' AND
                                                                    TipeTrans= '$TipeTransaksi' AND
                                                                    NoDetailTrans= '$IdFinInvTag' AND
                                                                    LastUpdateBy= '$UserId' AND
                                                                    e_InvDate= '$InvDate' AND
                                                                    e_amount= '$Amount'
                                                            ");

                        echo 'false';
                    }
                } else {
                    echo 'DataDoubleDt';
                }
            } else {
                echo 'SupplierTidakSama';
            }
        }
    } else {
        echo 'StatusTagihanBerubah';
    }
} else {
    echo 'kosong';
}
