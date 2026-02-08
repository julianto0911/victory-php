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


//default
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRekonHd']));
$TabWindow = 2;

//cek tr_rekon_hd == b
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusRekonHd
                                FROM
                                    tr_rekon_hd
                                WHERE
                                    IdTrRekonHd = '$IdTrRekonHd'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusRekonHd = $data_q1['StatusRekonHd'];

if ($StatusRekonHd == 'b') {

    $NilaiStatement = mysqli_real_escape_string($koneksi, trim($_POST['JumlahRekorRight_ManualForm'])); //total Gl
    $TglStatement = mysqli_real_escape_string($koneksi, trim($_POST['TglRekor_Statement'])); //tgl gl
    $IdRekor = mysqli_real_escape_string($koneksi, trim($_POST['IdRekonRekorDt_Statement'])); //id GLDT
    $KetGl = mysqli_real_escape_string($koneksi, trim($_POST['KetGl_Statement'])); //keternagan jurnal
    $IdGlHd_Gl  = mysqli_real_escape_string($koneksi, trim($_POST['IdGlHd_Gl'])); //nomor jurnal


    $JumlahCheck = 0;
    $TotalNilaiCheck = 0;
    $JumlahDataManual = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataManual']));

    for ($k = 1; $k <= $JumlahDataManual; $k++) {
        $IdGlDt_Manual = mysqli_real_escape_string($koneksi, trim($_POST['IdGlDt_Manual' . $k])); //id rekening koran
        $KetGL_Manual = mysqli_real_escape_string($koneksi, trim($_POST['KetGL_Manual' . $k]));
        $TglStatementDetail = mysqli_real_escape_string($koneksi, trim($_POST['TglStatementDetail' . $k]));

        if ($IdGlDt_Manual) {
            $NilaiDt_Manual = mysqli_real_escape_string($koneksi, trim($_POST['NilaiDt_Manual' . $k]));
            $JumlahCheck++;
            $TotalNilaiCheck = $TotalNilaiCheck + $NilaiDt_Manual;
        }
    }

    //echo 'JumlahDataManual = '.$JumlahDataManual.'<br>';
    //echo 'TotalNilaiCheck = '.$TotalNilaiCheck.'<br>';
    //var_dump($TotalNilaiCheck, $NilaiStatement);

    if ($JumlahCheck > 0) {
        //if ($TotalNilaiCheck == $NilaiStatement) {
        if (bccomp($TotalNilaiCheck, $NilaiStatement, 2) == 0) {

            $BerhasilQ2 = 0;

            for ($i = 1; $i <= $JumlahDataManual; $i++) {
                $IdGlDt_Manual = mysqli_real_escape_string($koneksi, trim($_POST['IdGlDt_Manual' . $i])); //id rekening koran
                $KetGL_Manual = mysqli_real_escape_string($koneksi, trim($_POST['KetGL_Manual' . $i]));
                $TglStatementDetail = mysqli_real_escape_string($koneksi, trim($_POST['TglStatementDetail' . $i]));

                if ($IdGlDt_Manual) {

                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_rekon_gldt
                                                        (IdRekonRekorDt, IdGlDt, KetGl, TipeMatching)
                                                        VALUES
                                                        ('$IdGlDt_Manual','$IdRekor','$KetGl','2')
                                                ");

                    $q3 = mysqli_query($koneksi, "UPDATE 
                                                        tr_gl_hd
                                                    SET
                                                        TglGlHd = '$TglStatementDetail'
                                                    WHERE
                                                        IdGlHd  = '$IdGlHd_Gl'
                                                ");

                    if ($q2 and $q3) {
                        $BerhasilQ2++;
                    }

                    if ($JumlahCheck == $BerhasilQ2) {
                        ob_start();
                        include "AddNewRecon_View.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'Rekon berhasil. Transaksi sudah pindah ke match area',
                            'html' => $html
                        );
                    } else {
                        $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_rekon_gldt
                                                            WHERE
                                                                IdRekonRekorDt = '$IdRekor'
                                                            ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Rekon gagal, Silahkan ulangi kembali !',
                        );
                    }
                }
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Total Nilai yang anda pilih tidak sama dengan rekening koran1 !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pilih minimal 1 data !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi tidak bisa direkon karena status sudah berubah !',
    );
}



echo json_encode($response);
