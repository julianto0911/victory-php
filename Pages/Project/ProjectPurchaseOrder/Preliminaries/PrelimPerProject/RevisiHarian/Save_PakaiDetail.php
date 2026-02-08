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


//nilai validasi
$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

//defaulat
$IdPrelim1_Rev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Lama'])); //lama
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLama']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdIndukBawah']));

//content
$IdPrelimReqDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimReqDt']));

//echo 'IdPrelim1_Rev = ' . $IdPrelim1_Rev . '<br>';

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

    //mengambil kode tr_prelim_1.IdPrelim1 yang baru
    $q01 = mysqli_query($koneksi, "SELECT
                                        IdPrelim1 AS IdPrelim1_Baru
                                    FROM
                                        tr_prelim_1
                                    WHERE
                                        IdPrelim1_Induk = '" . $IdPrelim1_Rev . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");
    $data_q01 = mysqli_fetch_assoc($q01);
    $IdPrelim1_Baru = $data_q01['IdPrelim1_Baru'];

    if ($StatusPrelim1 == 'x') {
        if ($NilaiValidasi == 1) {
            //cek apa sudah ada data
            $q11 = mysqli_query($koneksi, "SELECT
                                                IdPrelimReqDt
                                            FROM
                                                tr_prelim_request_dt
                                            WHERE
                                                IdPrelimReqDt_Induk = '" . $IdPrelimReqDt . "' AND
                                                StatusPrelimReq = 'n' AND
                                                IdProject = '" . $IdProject . "'
                                        ");
            $ada_q11 = mysqli_num_rows($q11);

            if ($ada_q11 <= 0) {
                //mengaambil detail data lama dari tr_prelim_request_dt
                $q10 = mysqli_query($koneksi, "SELECT
                                                    IdPrelim1,
                                                    IdMsPrelim,
                                                    JumlahKeluar,
                                                    SumberDana,
                                                    IdSumberDanaDetail,
                                                    KetPrelimReq,
                                                    NilaiDpp,
                                                    IdPpn,
                                                    IdPph,
                                                    NilaiPpn,
                                                    NilaiPph
                                                FROM
                                                    tr_prelim_request_dt
                                                WHERE
                                                    IdPrelimReqDt = '" . $IdPrelimReqDt . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    StatusPrelimReq = 'a'
                                            ");
                $data_q10 = mysqli_fetch_assoc($q10);
                $IdPrelim1 = $data_q10['IdPrelim1'];
                $IdMsPrelim = $data_q10['IdMsPrelim'];
                $JumlahKeluar = $data_q10['JumlahKeluar'];
                $SumberDana = $data_q10['SumberDana'];
                $IdSumberDanaDetail = $data_q10['IdSumberDanaDetail'];
                $KetPrelimReq = $data_q10['KetPrelimReq'];
                $NilaiDpp = $data_q10['NilaiDpp'];
                $IdPpn = $data_q10['IdPpn'];
                $IdPph = $data_q10['IdPph'];
                $NilaiPpn = $data_q10['NilaiPpn'];
                $NilaiPph = $data_q10['NilaiPph'];

                //imnsert StatusPrelimReq ==> n
                $q12 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_prelim_request_dt
                                                    (IdPrelim1, IdProject, IdMsPrelim, KdMsCoaProjectHd, JumlahKeluar, SumberDana, IdSumberDanaDetail, KetPrelimReq, StatusPrelimReq, lastUpdateBy, LastUpdateDate, NilaiDpp, IdPpn, IdPph, NilaiPpn, NilaiPph, IdPrelimReqDt_Induk)
                                                    VALUES
                                                    ('" . $IdPrelim1_Baru . "', '" . $IdProject . "', '" . $IdMsPrelim . "', 1, '" . $JumlahKeluar . "', '" . $SumberDana . "', '" . $IdSumberDanaDetail . "', '" . $KetPrelimReq . "', 'n', '" . $UserId . "', now(),  '" . $NilaiDpp . "', '" . $IdPpn . "', '" . $IdPph . "', '" . $NilaiPpn . "', '" . $NilaiPph . "', '" . $IdPrelimReqDt . "')
                                            ");
                if ($q12) {
                    echo "<script>window.alert ('Data Transfered Successfully !'); window.location.reload()</script>";
                } else {
                    $gagal_q12 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_prelim_request_dt
                                                            WHERE
                                                                IdPrelim1 = '" . $IdPrelim1_Baru . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                IdMsPrelim = '" . $IdMsPrelim . "' AND
                                                                KdMsCoaProjectHd = 1 AND
                                                                JumlahKeluar = '" . $JumlahKeluar . "' AND
                                                                SumberDana = '" . $SumberDana . "' AND
                                                                IdSumberDanaDetail = '" . $IdSumberDanaDetail . "' AND
                                                                KetPrelimReq = '" . $KetPrelimReq . "' AND
                                                                StatusPrelimReq = 'n' AND
                                                                NilaiDpp = '" . $NilaiDpp . "' AND
                                                                IdPpn = '" . $IdPpn . "' AND
                                                                IdPph = '" . $IdPph . "' AND
                                                                NilaiPpn = '" . $NilaiPpn . "' AND
                                                                NilaiPph = '" . $NilaiPph . "' AND
                                                                IdPrelimReqDt_Induk = '" . $IdPrelimReqDt . "'
                                                        ");
                    echo "<script>window.alert ('Data Transfered Failed !'); window.location.reload()</script>";
                }
            } else {
                echo "<script>window.alert ('Transaksi sudah memiliki bukti baru, silahkan refresh browser anda !'); window.location.reload()</script>";
            }
        } else if ($NilaiValidasi == 0) {
            $q13 = mysqli_query($koneksi, "DELETE FROM
                                                tr_prelim_request_dt
                                            WHERE
                                                IdProject = '" . $IdProject . "' AND
                                                KdMsCoaProjectHd = 1 AND
                                                StatusPrelimReq = 'n' AND
                                                IdPrelimReqDt_Induk = '" . $IdPrelimReqDt . "'
                                        ");

            echo "<script>window.alert ('Data Remove Successfully !'); window.location.reload()</script>";
        }
    } else {
        echo "<script>window.alert ('Bukti tidak dapat dirubah karena status bukti sudah berubah !'); window.location.reload()</script>";
    }

    //echo 'IdPrelim1_Baru = ' . $IdPrelim1_Baru . '<br>';
}
