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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['c_IdPrelimReqDt'])) {
    $c_IdPrelimReqDt = mysqli_real_escape_string($koneksi, trim($_POST['c_IdPrelimReqDt']));
    $IdPrelim1 = mysqli_real_escape_string($koneksi, trim($_POST['c_IdPrelim1']));
    $IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['c_IdPrelimTgl']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProject']));
    $FotoBarang = mysqli_real_escape_string($koneksi, trim($_POST['c_FotoBarang']));

    if ($c_IdPrelimReqDt) {
        //cek status tr_prelim_1 == a
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusDpo2
                                        FROM
                                            tr_dpo_2
                                        WHERE
                                            IdDpo2 = '" . $IdPrelim1 . "'
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusPrelim1 = $data_q1['StatusDpo2'];

        if ($StatusPrelim1 == 'a') {
            //cek data tr_prelim == a
            $q2 = mysqli_query($koneksi, "SELECT
                                            StatusDpo1
                                        FROM
                                            tr_dpo_1
                                        WHERE
                                            IdDpo1 = '" . $IdPrelimTgl . "'
                                    ");

            $data_q2 = mysqli_fetch_assoc($q2);
            $StatusTrPrelim = $data_q2['StatusDpo1'];

            if ($StatusTrPrelim == 'a') {
                $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_dpo_3
                                            WHERE
                                                IdDpo3 = '" . $c_IdPrelimReqDt . "' AND
                                                StatusDpo3 = 'a'
                                            ");
                if ($q3) {
                    //hapus foto
                    $pathTujuan = "../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject/";
                    $fileBarang = $pathTujuan . $FotoBarang;
                    unlink($fileBarang);

                    echo 'true';
                } else {
                    echo 'false';
                }
            } else {
                echo 'StatusTr_prelim_Berubah';
            }
        } else {
            echo 'StatusTr_prelim_1Berubah';
        }
    } else {
        echo 'false';
    }
}
