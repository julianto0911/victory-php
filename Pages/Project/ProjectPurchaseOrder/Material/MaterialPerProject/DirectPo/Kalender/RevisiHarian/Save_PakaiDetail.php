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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//nilai validasi
$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

//defaulat
$IdPrelim1_Rev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Lama'])); //lama
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLama']));

//content
$IdPrelimReqDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimReqDt']));

//echo 'IdPrelimReqDt = ' . $IdPrelimReqDt . '<br>';


if ($NilaiValidasi != '') {
    //cek status lama
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusDpo2
                                    FROM
                                        tr_dpo_2
                                    WHERE
                                        IdDpo2 = '" . $IdPrelim1_Rev . "' AND
                                        IdProject = '" . $IdProject . "'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusPrelim1 = $data_q00['StatusDpo2'];

    //mengambil kode tr_prelim_1.IdPrelim1 yang baru
    $q01 = mysqli_query($koneksi, "SELECT
                                        IdDpo2  AS IdPrelim1_Baru
                                    FROM
                                        tr_dpo_2
                                    WHERE
                                        IdDpo2_Induk = '" . $IdPrelim1_Rev . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");
    $data_q01 = mysqli_fetch_assoc($q01);
    $IdPrelim1_Baru = $data_q01['IdPrelim1_Baru'];

    //echo 'StatusPrelim1 = ' . $StatusPrelim1 . '<br>';
    //echo 'IdPrelim1_Baru = ' . $IdPrelim1_Baru . '<br>';


    if ($StatusPrelim1 == 'x') {
        if ($NilaiValidasi == 1) {
            //cek apa sudah ada data
            $q11 = mysqli_query($koneksi, "SELECT
                                                IdDpo3
                                            FROM
                                                tr_dpo_3
                                            WHERE
                                                IdDpo3_Induk = '" . $IdPrelimReqDt . "' AND
                                                StatusDpo3 = 'n' AND
                                                IdProject = '" . $IdProject . "'
                                        ");
            $ada_q11 = mysqli_num_rows($q11);

            if ($ada_q11 <= 0) {
                //mengaambil detail data lama dari tr_dpo_3
                $q10 = mysqli_query($koneksi, "SELECT
                                                    IdDpo2,
                                                    IdBarang,
                                                    Totalkeluar,
                                                    KetDpo3,
                                                    NilaiDpp,
                                                    IdPpn,
                                                    IdPph,
                                                    NilaiPpn,
                                                    NilaiPph,
                                                    Qty,
                                                    SubtotalDpp,
                                                    FotoBarang AS FotoBarangLama
                                                FROM
                                                    tr_dpo_3
                                                WHERE
                                                    IdDpo3 = '" . $IdPrelimReqDt . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    StatusDpo3 = 'a'
                                            ");
                $data_q10 = mysqli_fetch_assoc($q10);
                $IdPrelim1 = $data_q10['IdDpo2'];
                $IdMsPrelim = $data_q10['IdBarang'];
                $JumlahKeluar = $data_q10['Totalkeluar'];
                $KetPrelimReq = $data_q10['KetDpo3'];
                $NilaiDpp = $data_q10['NilaiDpp'];
                $IdPpn = $data_q10['IdPpn'];
                $IdPph = $data_q10['IdPph'];
                $NilaiPpn = $data_q10['NilaiPpn'];
                $NilaiPph = $data_q10['NilaiPph'];
                $Qty = $data_q10['Qty'];
                $SubtotalDpp = $data_q10['SubtotalDpp'];
                $FotoBarangLama = $data_q10['FotoBarangLama'];

                //imnsert StatusPrelimReq ==> n
                $q12 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_dpo_3
                                                    (IdDpo2, IdProject, IdBarang, KdMsCoaProjectHd, Totalkeluar, KetDpo3, StatusDpo3, LastUpdateBy, LastUpdateDate, NilaiDpp, IdPpn, IdPph, NilaiPpn, NilaiPph, IdDpo3_Induk, Qty, SubtotalDpp, FotoBarang)
                                                    VALUES
                                                    ('" . $IdPrelim1_Baru . "', '" . $IdProject . "', '" . $IdMsPrelim . "', 2, '" . $JumlahKeluar . "', '" . $KetPrelimReq . "', 'n', '" . $UserId . "', now(),  '" . $NilaiDpp . "', '" . $IdPpn . "', '" . $IdPph . "', '" . $NilaiPpn . "', '" . $NilaiPph . "', '" . $IdPrelimReqDt . "', '" . $Qty . "', '" . $SubtotalDpp . "', '$FotoBarangLama')
                                            ");
                if ($q12) {
                    echo "<script>window.alert ('Data Transfered Successfully !'); window.location.reload()</script>";
                } else {
                    $gagal_q12 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_dpo_3
                                                            WHERE
                                                                IdDpo2 = '" . $IdPrelim1_Baru . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                IdBarang = '" . $IdMsPrelim . "' AND
                                                                KdMsCoaProjectHd = 2 AND
                                                                Totalkeluar = '" . $JumlahKeluar . "' AND
                                                                KetDpo3 = '" . $KetPrelimReq . "' AND
                                                                StatusDpo3 = 'n' AND
                                                                NilaiDpp = '" . $NilaiDpp . "' AND
                                                                IdPpn = '" . $IdPpn . "' AND
                                                                IdPph = '" . $IdPph . "' AND
                                                                NilaiPpn = '" . $NilaiPpn . "' AND
                                                                NilaiPph = '" . $NilaiPph . "' AND
                                                                IdDpo3_Induk = '" . $IdPrelimReqDt . "'
                                                        ");
                    echo "<script>window.alert ('Data Transfered Failed !'); window.location.reload()</script>";
                }
            } else {
                echo "<script>window.alert ('Transaksi sudah memiliki bukti baru, silahkan refresh browser anda !'); window.location.reload()</script>";
            }
        } else if ($NilaiValidasi == 0) {
            $q13 = mysqli_query($koneksi, "DELETE FROM
                                                tr_dpo_3
                                            WHERE
                                                IdProject = '" . $IdProject . "' AND
                                                KdMsCoaProjectHd = 2 AND
                                                StatusDpo3 = 'n' AND
                                                IdDpo3_Induk = '" . $IdPrelimReqDt . "'
                                        ");

            echo "<script>window.alert ('Data Remove Successfully !'); window.location.reload()</script>";
        }
    } else {
        echo "<script>window.alert ('Bukti tidak dapat dirubah karena status bukti sudah berubah !'); window.location.reload()</script>";
    }
}
