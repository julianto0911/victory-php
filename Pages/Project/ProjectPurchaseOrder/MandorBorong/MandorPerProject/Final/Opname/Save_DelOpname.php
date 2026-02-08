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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormDel']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormDel']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormDel']));

//header
$IdOpnameUpahHd_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormDel']));

if (isset($_POST['CheckDulu_FormApprove'])) {
    if ($IdProjectDefault != '' and $IdSpkUpahHd != '' and $TabWindow != '' and $TabWindow != '') {
        //cek status tr_opname_upah_hd == a
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusOpnameUpahHd
                                        FROM
                                            tr_opname_upah_hd
                                        WHERE
                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormDel . "' AND
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                        ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];

        if ($StatusOpnameUpahHd == 'a' or $StatusOpnameUpahHd == 'f') {
            //delete detail
            $q2 = mysqli_query($koneksi, "DELETE FROM tr_opname_upah_dt
                                                        WHERE
                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormDel . "'
                                                    ");

            $q3 = mysqli_query($koneksi, "DELETE FROM tr_opname_upah_hd
                                                            WHERE
                                                                IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormDel . "' AND
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' and
                                                                StatusOpnameUpahHd in ('a','f')
                                                        ");

            if ($q2 and $q3) {
                //delete tr_upah_cn_pay
                $q5 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_upah_cn_pay
                                                WHERE
                                                    IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                    NoTransaksi = '$IdOpnameUpahHd_FormDel' AND
                                                    StatusUpahCnPay = 'a'
                                            ");

                if ($q5 == true) {
                    ob_start();
                    include "View_OpnameUpah.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Opname SPK Upah No ' . $IdOpnameUpahHd_FormDel . ' Untuk SPK No ' . $IdSpkUpahHd . ' berhasil dihapus.',
                        'html' => $html
                    );
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_opname_upah_dt
                                                WHERE
                                                    IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormDel . "'
                                            ");

                    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM tr_opname_upah_hd
                                                                WHERE
                                                                    IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormDel . "' AND
                                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' and
                                                                    StatusOpnameUpahHd = 'a'
                                                            ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan refresh browser dan ulangi kembali !',
                    );
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_opname_upah_dt
                                                WHERE
                                                    IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormDel . "'
                                            ");

                $gagal_q3 = mysqli_query($koneksi, "DELETE FROM tr_opname_upah_hd
                                                            WHERE
                                                                IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormDel . "' AND
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' and
                                                                StatusOpnameUpahHd = 'a'
                                                        ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan refresh browser dan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
    );
}

echo json_encode($response);
