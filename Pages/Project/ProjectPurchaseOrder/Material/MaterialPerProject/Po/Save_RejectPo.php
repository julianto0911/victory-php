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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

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
$TabWindow = 3;

//comtemt
$IdPoHd_form_approve = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_form_approve']));

//telegram

$NmProject_form_approve = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_form_approve']));

$AlasanTolak = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanTolak']));


//echo 'AlasanTolak = ' . $AlasanTolak . '<br>';


if ($AlasanTolak != '') {
    $AlasanTolakKata = 'OD Rejection: ' . ucfirst(strtolower($AlasanTolak));

    if ($IdPoHd_form_approve != '' and $IdProject != '') {
        //cek status hatus masih b
        $q1 = mysqli_query($koneksi, "SELECT
                                                IdPoHd
                                            from
                                                tr_po_hd
                                            where
                                                IdPoHd = '" . $IdPoHd_form_approve . "' AND
                                                IdProject = '" . $IdProject . "' AND
                                                StatusPoHd = 'b'
                                        ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 == 1) {
            //menubah status b --> a
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_po_hd
                                            SET
                                                StatusPoHd = 'a',
                                                LastUpdateBy = '" . $UserId . "',
                                                LastUpdateDate = now(),
                                                SystemNote = '$AlasanTolakKata'
                                            WHERE
                                                IdPoHd = '" . $IdPoHd_form_approve . "' AND
                                                IdProject = '" . $IdProject . "' AND
                                                StatusPoHd = 'b'
                                            ");

            if ($q2) {
                ob_start();
                include "../View_HoPoDet.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Po No ' . $IdPoHd_form_approve . ' berhasil direject ',
                    'html' => $html
                );
            } else {
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_po_hd
                                                        SET
                                                            StatusPoHd = 'b',
                                                            SystemNote = null
                                                        WHERE
                                                            IdPoHd = '" . $IdPoHd_form_approve . "' AND
                                                            IdProject = '" . $IdProject . "' ,
                                                            StatusPoHd = 'a'
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali(10.07)',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status transaksi ini sudah berubah, silahkan refresh browser dan ulangi kembali',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Alasan tolak harus diisi',
    );
}



echo json_encode($response);
