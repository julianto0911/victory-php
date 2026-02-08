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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['CheckDulu_FormDelPm'])) {
    $IdGrHd = mysqli_real_escape_string($koneksi, trim($_POST['IdGrHd_FormDelPm']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
    $IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier']));
    $TabWindow = 1;

    if ($IdGrHd != '' and $IdProject != '' and $IdSupplier != '') {
        //cek dulu status tr_gr_hd harus masih == a
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdGrHd
                                        FROM
                                            tr_gr_hd
                                        WHERE
                                            IdGrHd = '" . $IdGrHd . "' AND
                                            IdProject = '" . $IdProject . "' AND
                                            IdSupplier = '" . $IdSupplier . "' AND
                                            StatusGrHd = 'a'
                                        ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 == 1) {
            //menghapus dulu foto
            $pathTujuan_fotobarang = "../../../../../UploadFile/Logistik/PenerimaanMaterial/Barang/$IdProject/";

            $q2 = mysqli_query($koneksi, "SELECT 
                                                        FotoBarang
                                                    FROM
                                                        tr_gr_dt
                                                    WHERE
                                                        IdGrHd = '" . $IdGrHd . "' AND
                                                        StatusGrDt = 'a'
                                                ");
            while ($data_q2 = mysqli_fetch_array($q2)) {
                $FotoBarang = $data_q2['FotoBarang'];

                $fileBarang = $pathTujuan_fotobarang . $FotoBarang;
                unlink($fileBarang);
            }
            //menghpus database tr_gr_dt
            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gr_dt
                                                WHERE
                                                    IdGrHd = '" . $IdGrHd . "' AND
                                                    StatusGrDt = 'a'
                                                ");

            if ($q2 and $q3) {
                //delete foto pada tr_gr_hd
                $q4 = mysqli_query($koneksi, "SELECT
                                                            Doc1,
                                                            Doc2,
                                                            Doc3
                                                        FROM
                                                            tr_gr_hd
                                                        WHERE
                                                            IdGrHd = '" . $IdGrHd . "' AND
                                                            StatusGrHd = 'a' AND
                                                            IdProject = '" . $IdProject . "' AND
                                                            IdSupplier = '" . $IdSupplier . "'
                                                        ");
                $data_q4 = mysqli_fetch_array($q4);
                $Doc1 = $data_q4['Doc1'];
                $Doc2 = $data_q4['Doc2'];
                $Doc3 = $data_q4['Doc3'];

                $pathTujuan_fotoDoc = "../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject/";
                $fileBarang1 = $pathTujuan_fotoDoc . $Doc1;
                unlink($fileBarang1);
                $fileBarang2 = $pathTujuan_fotoDoc . $Doc2;
                unlink($fileBarang2);
                $fileBarang3 = $pathTujuan_fotoDoc . $Doc3;
                unlink($fileBarang3);

                //delete database tr_gr_hd
                $q5 = mysqli_query($koneksi, "DELETE FROM tr_gr_hd
                                                            WHERE
                                                                IdGrHd = '" . $IdGrHd . "' AND
                                                                StatusGrHd = 'a' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                IdSupplier = '" . $IdSupplier . "'              
                                                        ");

                if ($q4 and $q5) {
                    ob_start();
                    include "../View_Logistik.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                ' . $IdGrHd . ' berhasil dihapus',
                        'html' => $html
                    );
                } else {
                    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gr_dt
                                                                    WHERE
                                                                        IdGrHd = '" . $IdGrHd . "' AND
                                                                        StatusGrDt = 'a'
                                                                    ");

                    $gagal_q5 = mysqli_query($koneksi, "DELETE FROM tr_gr_hd
                                                            WHERE
                                                                IdGrHd = '" . $IdGrHd . "' AND
                                                                StatusGrHd = 'a' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                IdSupplier = '" . $IdSupplier . "'              
                                                        ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kemali (10.07)',
                    );
                }
            } else {
                $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gr_dt
                                                WHERE
                                                    IdGrHd = '" . $IdGrHd . "' AND
                                                    StatusGrDt = 'a'
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kemali (10.06)',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status transaksi ini sudah berubah',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Terjadi kesalahan, silahkan ulangi lagi (10.05)',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Check dulu pernyataan',
    );
}


echo json_encode($response);
