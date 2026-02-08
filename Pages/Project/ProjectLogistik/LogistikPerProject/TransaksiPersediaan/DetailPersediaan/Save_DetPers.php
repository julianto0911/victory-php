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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

$IdBrand = mysqli_real_escape_string($koneksi, trim($_POST['d_IdBrand']));
$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['d_IdBarang']));
$MasukKeluar = mysqli_real_escape_string($koneksi, trim($_POST['d_MasukKeluar']));
$KetPersDt = mysqli_real_escape_string($koneksi, trim($_POST['d_KetPersDt']));


$QtyKotor = mysqli_real_escape_string($koneksi, trim($_POST['d_Qty']));
$QtyKotor1 = trim(preg_replace("/[^0-9,]/", "", $QtyKotor), ".,");
$QtyCek = trim(preg_replace("/[,]/", ".", $QtyKotor1), ".,");

$HppKotor = mysqli_real_escape_string($koneksi, trim($_POST['d_Hpp']));
$HppKotor1 = trim(preg_replace("/[^0-9,]/", "", $HppKotor), ".,");
$Hpp = trim(preg_replace("/[,]/", ".", $HppKotor1), ".,");

$IdHd = mysqli_real_escape_string($koneksi, trim($_POST['d_IdHd']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['d_IdProject']));

$IdLogSet = mysqli_real_escape_string($koneksi, trim($_POST['d_IdLogSet']));
$IdOwner = mysqli_real_escape_string($koneksi, trim($_POST['d_IdOwner']));


if ($MasukKeluar == 'M') {
    $Qty = $QtyCek;
} else {
    $Qty = 0 - $QtyCek;
}


if ($IdBrand && $IdBarang && $MasukKeluar && $IdHd  && $Qty  && $Hpp && $IdOwner) {
    //oppening balace = id 1
    if ($IdLogSet == '1' && $MasukKeluar == 'M') {
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_persediaan_dt.IdDt,
                                        tr_persediaan_hd.StatusPersHd
                                    FROM
                                        tr_persediaan_dt
                                        JOIN tr_persediaan_hd ON tr_persediaan_dt.IdHd = tr_persediaan_hd.IdHd
                                    WHERE
                                        tr_persediaan_dt.IdBarang = '$IdBarang' AND
                                        tr_persediaan_hd.IdHd = '$IdHd' 
                                ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 <= 0) {
            //cek sudah ada kada di kartu srtock
            $q3 = mysqli_query($koneksi, "SELECT
                                            IdStockcard
                                        from
                                            rpt_stockcard
                                        WHERE
                                            IdBarang = '$IdBarang' and
                                            IdProject = '$IdProject' AND
                                            IdOwner = '$IdOwner'
                                    ");
            $ada_q3 = mysqli_num_rows($q3);

            if ($ada_q3 == 0) {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_persediaan_dt
                                            (IdHd, IdBarang, Qty, Hpp, LastUpdateBy, LastUpdateDate, StatusPersDt, KetPersDt, MasukKeluar, IdOwner)
                                            VALUE
                                            ('$IdHd', '$IdBarang', '$Qty', '$Hpp', '$UserId', now(), 'a', '$KetPersDt', '$MasukKeluar', '$IdOwner')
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
                echo 'AdaDiStockcard';
            }
        } else {
            echo 'SudahAda';
        }
    } else {
        echo 'SaOut';
    }
} else {
    echo 'false';
}
