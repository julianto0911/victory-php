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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddTanggal']));

//content
$TglDoc_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglDoc_FormAdd'])));
$TglSekarang = date('Y-m-d');

$TglTerakhir = date('Y-m-d', strtotime("-365 day", strtotime(date("Y-m-d"))));
//echo 'TglTerakhir = ' . $TglTerakhir . '<br>';

if ($TglDoc_FormAdd > $TglTerakhir)
    if ($IdProject != '' and $TglDoc_FormAdd != '--') {
        if ($TglDoc_FormAdd <= $TglSekarang) {
            //cek apa tgl yg sama sudah ada
            $q1 = mysqli_query($koneksi, "SELECT
                                            TglDoc 
                                        FROM
                                            tr_prelim
                                        WHERE
                                            TglDoc = '" . $TglDoc_FormAdd . "' AND
                                            IdProject = '" . $IdProject . "'
                                        ");
            $ada_q1 = mysqli_num_rows($q1);

            if ($ada_q1 == 0) {
                //insert
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_prelim
                                                (TglDoc, IdProject, StatusTrPrelim, InputBy, InputDate)
                                                VALUES
                                                ('" . $TglDoc_FormAdd . "','" . $IdProject . "','a','" . $UserId . "',now())
                                            ");

                if ($q2) {
                    ob_start();
                    include "View_Prelim.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                ' . datetoindo($TglDoc_FormAdd) . ' berhasil ditambahkan pada daily list',
                        'html' => $html
                    );
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_prelim
                                                        WHERE
                                                            TglDoc = '" . $TglDoc_FormAdd . "' AND
                                                            IdProject  = '" . $IdProject . "' AND
                                                            StatusTrPrelim  = 'a' AND
                                                            InputBy  = '" . $UserId . "' 
                    
                    
                                                        ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, Silahkan ulangi kembali !',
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


echo json_encode($response);
