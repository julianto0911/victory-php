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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdPrelim1 = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1']));
$TglDoc = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc']));
$IdProject  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));

if (isset($_POST['CheckDulu_form_Post'])) {

    if ($IdPrelimTgl != '' and $TglDoc != '' and $IdProject != '' and $IdPrelim1 != '') {
        //tr_prelim_1 status  == a
        $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPrelim1
                                    FROM
                                        tr_prelim_1
                                    WHERE
                                        IdPrelim1 = '" . $IdPrelim1 . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusPrelim1 = $data_q1['StatusPrelim1'];

        if ($StatusPrelim1 == 'a') {
            //cek status tr_prelim == a
            $q2 = mysqli_query($koneksi, "SELECT
                                                StatusTrPrelim
                                            FROM
                                                tr_prelim
                                            WHERE
                                                IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                IdProject = '" . $IdProject . "'
                                            ");

            $data_q2 = mysqli_fetch_assoc($q2);
            $StatusTrPrelim = $data_q2['StatusTrPrelim'];

            if ($StatusTrPrelim == 'a') {
                //delete  tr_prelim_request_dt status == a
                $q3 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_prelim_request_dt
                                                WHERE
                                                    IdPrelim1 = '" . $IdPrelim1 . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    KdMsCoaProjectHd = 1 AND
                                                    StatusPrelimReq = 'a'
                                            ");
                if ($q3) {
                    //mengambil file foto untuk dihap7us
                    $q4 = mysqli_query($koneksi, "SELECT
                                                    FotoPrelim1
                                                FROM
                                                    tr_prelim_1
                                                WHERE
                                                    IdPrelim1 = '" . $IdPrelim1 . "' AND
                                                    StatusPrelim1 = 'a'
                                                ");
                    $data_q4 = mysqli_fetch_assoc($q4);
                    $FotoPrelim1 = $data_q4['FotoPrelim1'];

                    //hapus foro
                    $LokasiFoto = "../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject/";
                    $file_Foto = $LokasiFoto . $FotoPrelim1;
                    unlink($file_Foto);

                    //delete tr_prelim_1 == status = a
                    $q5 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_prelim_1
                                                    WHERE
                                                        IdPrelim1 = '" . $IdPrelim1 . "' AND
                                                        IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                        StatusPrelim1 = 'a'
                                                ");
                    if ($q5) {
                        ob_start();
                        include "View_AddHarian.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Picture ID #' . $IdPrelim1 . ' berhasil dihapus',
                            'html' => $html
                        );
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan ulangi kembali !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status tanggal sudah berubah !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status foto sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete data gagal, Silahkan ulangi kembali !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan baca dab setujui syarat dan ketentuan dulu !',
    );
}


echo json_encode($response);
