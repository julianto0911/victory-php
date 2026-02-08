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

$IdProjectAccess = $_SESSION['IdProjectAccess'];
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//defaulat
$IdPrelim1_Rev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Lama'])); //lama
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLama']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdIndukLama']));

//content
$FotoPrelim1Lama = mysqli_real_escape_string($koneksi, trim($_POST['a_FotoPrelim1Lama']));
$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));
$TglDocLama = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDocLama']));
$NmPenerimaLama = mysqli_real_escape_string($koneksi, trim($_POST['a_NmPenerima']));
$IdPrelimTglLama = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));


if ($NilaiValidasi != '') {
    //cek status
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusPrelim1
                                    FROM
                                        tr_prelim_1
                                    WHERE
                                        IdPrelim1 = '" . $IdPrelim1_Rev . "' AND
                                        IdProject = '" . $IdProject . "'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusPrelim1 = $data_q00['StatusPrelim1'];

    if ($StatusPrelim1 == 'x') {
        if ($NilaiValidasi == 1) {
            //cek apa sudah ada data
            $q11 = mysqli_query($koneksi, "SELECT
                                                IdPrelim1
                                            FROM
                                                tr_prelim_1
                                            WHERE
                                                IdPrelim1_Induk = '" . $IdPrelim1_Rev . "' AND
                                                StatusPrelim1 = 'n' AND
                                                IdProject = '" . $IdProject . "'
                                        ");
            $ada_q11 = mysqli_num_rows($q11);

            if ($ada_q11 <= 0) {
                //insert new row tr_prelim_1 status == n
                $q1 = mysqli_query($koneksi, "INSERT INTO   
                                                tr_prelim_1
                                                (IdPrelimTgl, FotoPrelim1, StatusPrelim1, InputBy, InputDate, IdProject, NmPenerima, IdPrelim1_Induk)
                                                VALUES
                                                ('" . $IdPrelimTglLama . "', '" . $FotoPrelim1Lama . "', 'n', '" . $UserId . "', now(), '" . $IdProject . "', '" . $NmPenerimaLama . "', '" . $IdPrelim1_Rev . "')
                                                ");

                echo "<script>window.alert ('Photo Added Successfully !'); window.location.reload()</script>";
            } else {
                echo "<script>window.alert ('Transaksi sudah memiliki bukti baru, silahkan refresh browser anda !'); window.location.reload()</script>";
            }
        } else if ($NilaiValidasi == 0) {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_prelim_1
                                                    WHERE
                                                        IdPrelimTgl = '" . $IdPrelimTglLama . "' AND
                                                        StatusPrelim1 = 'n' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        IdPrelim1_Induk = '" . $IdPrelim1_Rev . "'
                                                    ");

            echo "<script>window.alert ('Photo Removed Successfully !'); window.location.reload()</script>";
        }
    } else {
        echo "<script>window.alert ('Bukti tidak dapat dirubah karena status bukti sudah berubah !'); window.location.reload()</script>";
    }
}
