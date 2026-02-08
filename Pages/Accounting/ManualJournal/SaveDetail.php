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

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');
include('../../../Function/CompressImage.php');



date_default_timezone_set('Asia/Jakarta');


//default
$IdGlHd = mysqli_real_escape_string($koneksi, trim($_POST['IdGlHd_view']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow']));

//content
$KdCoaDetail = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));

$KetGlDt = mysqli_real_escape_string($koneksi, trim($_POST['KetGlDt']));

$PosisiRadio_D = mysqli_real_escape_string($koneksi, trim($_POST['PosisiRadio1']));
$PosisiRadio_C = mysqli_real_escape_string($koneksi, trim($_POST['PosisiRadio2']));

$NilaiDtKotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiDt']));
$NilaiDtKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDtKotor), ".,");
$NilaiDt = trim(preg_replace("/[,]/", ".", $NilaiDtKotor1), ".,");

if ($PosisiRadio_D == 1 and $PosisiRadio_C == '') {
    $Posisi = 'D';
} else if ($PosisiRadio_D == '' and $PosisiRadio_C == 1) {
    $Posisi = 'C';
}

if ($KdCoaDetail != 'null' and $Posisi != '' and $IdProject != 'null' and $NilaiDt > 0) {
    //cek no gl masih satatus a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusGlHd
                                    FROM
                                        tr_gl_hd
                                    WHERE
                                        tr_gl_hd.IdGlHd = '$IdGlHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusGlHd = $data_q1['StatusGlHd'];

    if ($StatusGlHd == 'a' or $StatusGlHd == 'b') {
        $q2 = mysqli_query($koneksi, "INSERT INTO tr_gl_dt
                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, KetGlDt, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '$KdCoaDetail', '$IdProject', '$Posisi', '$NilaiDt', '$KetGlDt', '0')
                                    ");

        if ($q2 == true) {
            echo 'true';
        } else {
            echo 'false';
        }
    } else {
        echo 'StatusBerubah';
    }
} else {
    echo 'kosong';
}
