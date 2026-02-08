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
error_reporting(0);

//default
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindowIndex']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMvbIndex']));

//content
$NmDetail  = mysqli_real_escape_string($koneksi, trim($_POST['a_NmDetail']));
$KdCoaDetail = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaDetail']));


$IdPpnCek = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpn']));
$PecahPpn = explode(",", $IdPpnCek);
$IdPpn = $PecahPpn[0];


$IdPphCek = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPph']));
$PecahPph = explode(",", $IdPphCek);
$IdPph = $PecahPph[0];

$PosNeg = mysqli_real_escape_string($koneksi, trim($_POST['a_PosNeg']));


$DppCek = mysqli_real_escape_string($koneksi, trim($_POST['a_Dpp']));
$NilaiPpnCek = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPpn']));
$NilaiPphCek = 0 - mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPph']));
$TotalInvCek = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalInv']));

$KdMsCoaProjectDtMix = mysqli_real_escape_string($koneksi, trim($_POST['a_KdMsCoaProjectDtMix']));
$Pecah = explode(",", $KdMsCoaProjectDtMix);
$CoaDt = $Pecah[0];
$CoaHd = $Pecah[1];

$DppNilaiLainCek =  mysqli_real_escape_string($koneksi, trim($_POST['a_DppNilaiLain']));


$IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRapHd']));
if ($IdTrRapHd == 'NoRap') {
    $CoaDt = 0;
    $CoaHd = 0;

    $TotalBudgetTersedia = 1000000000000000;
} else {
    $KdMsCoaProjectDtMix = mysqli_real_escape_string($koneksi, trim($_POST['a_KdMsCoaProjectDtMix']));
    $Pecah = explode(",", $KdMsCoaProjectDtMix);
    $CoaDt = $Pecah[0];
    $CoaHd = $Pecah[1];

    $TotalBudgetTersedia = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalBudgetTersedia']));
}



if ($PosNeg == 'Minus') {
    $Dpp = 0 - $DppCek;
    $NilaiPpn = 0 - $NilaiPpnCek;
    $NilaiPph = 0 - $NilaiPphCek;
    $SubtotalInv = 0 - $TotalInvCek;
    $DppNilaiLain = 0 - $DppNilaiLainCek;
} else {
    $Dpp = $DppCek;
    $NilaiPpn = $NilaiPpnCek;
    $NilaiPph = $NilaiPphCek;
    $SubtotalInv = $TotalInvCek;
    $DppNilaiLain = $DppNilaiLainCek;
}

//echo 'IdTrRapHd = ' . $IdTrRapHd . '<br>';
//echo 'CoaDt = ' . $CoaDt . '<br>';
//echo 'KdMsCoaProjectDtMix = ' . $KdMsCoaProjectDtMix . '<br>';


if ($IdMvb != '' and $NmDetail != '' and $KdCoaDetail != 'null' and $Dpp != 0 and $IdPpn != ''  and $IdPph != ''  and $SubtotalInv != 0  and $KdMsCoaProjectDtMix != 'null' and $DppNilaiLain != '') {
    if ($TotalBudgetTersedia >= $DppCek) {
        //cek status tramnsalsoi
        $q1 = mysqli_query($koneksi, "SELECT
                                        StatusMvb
                                    FROM
                                        tr_manualbill
                                    WHERE
                                        IdMvb = '$IdMvb'
                                ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusMvb = $data_q1['StatusMvb'];

        //echo 'Dpp = ' . $Dpp;
        //echo 'TotalBudgetTersedia = ' . $TotalBudgetTersedia;

        if ($StatusMvb == 'a') {
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                        tr_manualbill_dt
                                        (IdMvb, NmDetailMvb, KdCoaDetail, NilaiDpp, IdPpn, IdPph, NilaiPpn, NilaiPph, Subtotal, KdMsCoaProjectDt, NilaiDppLain)
                                        VALUES
                                        ('$IdMvb', '$NmDetail', '$KdCoaDetail', '$Dpp', '$IdPpn', '$IdPph', '$NilaiPpn', '$NilaiPph', '$SubtotalInv', '$CoaDt', '$DppNilaiLain')
                                    ");
            if ($q2) {
                echo 'true';
            } else {
                $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_manualbill_dt
                                            WHERE
                                                IdMvb = '$IdMvb' AND
                                                NmDetailMvb = '$NmDetail' AND
                                                KdCoaDetail = '$KdCoaDetail' AND
                                                NilaiDpp = '$Dpp' AND
                                                Subtotal = '$SubtotalInv' and
                                                IdPpn = '$IdPpn' and
                                                IdPph = '$IdPph'
                                        ");
                echo 'false';
            }
        } else {
            echo 'StatusBerubah';
        }
    } else {
        echo 'BudgetKurang';
    }
} else {
    echo 'kosong';
}
