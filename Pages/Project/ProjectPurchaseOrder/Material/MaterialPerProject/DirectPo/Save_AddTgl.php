<?php
session_start();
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

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
$TabWindow = 5;
$TabDpo = 1;

//content
$TglDoc_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc'])));
$TglSekarang = date('Y-m-d');

$TglTerakhir = date('Y-m-d', strtotime("-30 day", strtotime(date("Y-m-d"))));


if ($TglDoc_FormAdd != '--') {
    if ($TglDoc_FormAdd >= $TglTerakhir)
        if ($IdProject != '' and $TglDoc_FormAdd != '--') {
            if ($TglDoc_FormAdd <= $TglSekarang) {
                //cek apa tgl yg sama sudah ada
                $q1 = mysqli_query($koneksi, "SELECT
                                            IdDpo1 
                                        FROM
                                            tr_dpo_1
                                        WHERE
                                            TglDpo1 = '" . $TglDoc_FormAdd . "' AND
                                            IdProject = '" . $IdProject . "' AND
                                            StatusDpo1 != 'v'
                                        ");
                $ada_q1 = mysqli_num_rows($q1);

                if ($ada_q1 == 0) {
                    //ambil max id number
                    $qmax = mysqli_query($koneksi, "SELECT
                                                    MAX(IdDpo1) as MaxId
                                                FROM
                                                    tr_dpo_1
                                            ");
                    $DataMax = mysqli_fetch_assoc($qmax);
                    $MaxId = $DataMax['MaxId'] + 1;


                    //insert

                    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                    mysqli_begin_transaction($koneksi);

                    try {
                        $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_dpo_1
                                                (IdDpo1, TglDpo1, IdProject, StatusDpo1, LastUpdateBy, LastUpdateDate)
                                                VALUES
                                                ('" . $MaxId . "', '" . $TglDoc_FormAdd . "','" . $IdProject . "','a','" . $UserId . "',now())
                                            ");

                        if ($q2) {
                            mysqli_commit($koneksi);

                            ob_start();
                            include "../View_HoPoDet.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => 'New Date has been added successfully.',
                                'html' => $html
                            );
                        } else {
                            mysqli_rollback($koneksi);
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                            );
                        }
                    } catch (Exception $e) {
                        mysqli_rollback($koneksi);

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tanggal yang dipilih sudah ada pada list !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maximal Penambahan tanggal adalah ' . datetoindo($TglSekarang) . ' !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
            );
        }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tanggal document yang dipilih tidak boleh lebih kecil dari <br>tgl ' . datetoindo($TglTerakhir),
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}






/*

*/



echo json_encode($response);
