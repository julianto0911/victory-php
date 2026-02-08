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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateMandiri.php');
include('../../../../Function/DateTigaDigit.php');

$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

//default
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRekonHd']));
$TabWindow = 2;

if ($NilaiValidasi == 1) {
    //=======> AMBIL tr_rekon_words
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_rekon_words.StatementWords,
                                        tr_rekon_words.GlWords
                                    FROM
                                        tr_rekon_words
                                    WHERE
                                        tr_rekon_words.StatusRekonWords = 'y'
                                ");
    while ($data_q1 = mysqli_fetch_assoc($q1)) {
        $Words_st = $data_q1['StatementWords'];
        $Words_gl = $data_q1['GlWords'];

        //echo 'Words_st = ' . $Words_st . '<br>';
        //echo 'Words_gl = ' . $Words_gl . '<br>';
        //echo '<br>';

        //STGATEMENT
        $q2 = mysqli_query($koneksi, "SELECT
                                        tr_rekon_rekor.TglRekor AS TglRekor_st,
                                        tr_rekon_rekor.KetRekor AS KetRekor_st,
                                        tr_rekon_rekor.PosisiRekor AS PosisiRekor_st,
                                        tr_rekon_rekor.JumlahRekor AS JumlahRekor_st,
                                        tr_rekon_rekor.IdRekonRekorDt AS IdRekonRekorDt_st
                                    FROM
                                        tr_rekon_rekor
                                    WHERE
                                        tr_rekon_rekor.IdTrRekonHd = '$IdTrRekonHd' AND
                                        tr_rekon_rekor.IdRekonRekorDt not in (SELECT IdRekonRekorDt from tr_rekon_gldt) AND
                                        tr_rekon_rekor.KetRekor like '%$Words_st%';
                                    ");
        while ($data_q2 = mysqli_fetch_assoc($q2)) {
            $TglRekor_st = $data_q2['TglRekor_st'];
            $KetRekor_st = $data_q2['KetRekor_st'];
            $PosisiRekor_st = $data_q2['PosisiRekor_st'];
            $JumlahRekor_st = $data_q2['JumlahRekor_st'];
            $IdRekonRekorDt_st = $data_q2['IdRekonRekorDt_st'];

            echo 'IdRekonRekorDt_st = ' . $IdRekonRekorDt_st . '<br>';
        }

        echo '<br>';

        //GENERAL LEDGER

    }
}
