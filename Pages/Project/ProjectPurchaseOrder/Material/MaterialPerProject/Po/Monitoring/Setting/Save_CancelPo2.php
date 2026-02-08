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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormCancelPo']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormCancelPo']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormCancelPo']));
$IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_FormCancelPo']));


if ($IdProjectDefault != '' and $IdPoHd != '' and $AsalTransaksi != '' and $IdDiv_Pengirim != '') {
    if ($_POST['CheckDulu_FormCancelPo']) {
        //cek status PO
        $q4 = mysqli_query($koneksi, "SELECT
                                            StatusPoHd
                                        FROM
                                            tr_po_hd
                                        WHERE
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "'
                                        ");
        $data_q4 = mysqli_fetch_assoc($q4);
        $StatusPoHd = $data_q4['StatusPoHd'];

        $q2 = mysqli_query($koneksi, "SELECT
                                            IdGrHd
                                        FROM
                                            tr_gr_hd
                                        WHERE
                                            tr_gr_hd.IdPoHd = '" . $IdPoHd . "' and
                                            tr_gr_hd.StatusGrHd != 'v'
                                        ");
        $ada_PenerimaanBarang = mysqli_num_rows($q2);

        if (($StatusPoHd == 'c' and $ada_PenerimaanBarang == 0) or ($StatusPoHd == 'e' and $ada_PenerimaanBarang == 0)) {
            //cek apa sudah ada pembayaran untuk spk ini
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_material_payment.IdMaterialPayment
                                            FROM
                                                tr_material_payment
                                            WHERE
                                                tr_material_payment.IdPoHd = '" . $IdPoHd . "'
                                            ");
            $ada_Pembayaran = mysqli_num_rows($q1);


            if ($ada_Pembayaran == 0) {
                //cek sudah ada penerimaan abrang
                /*
                $q2 = mysqli_query($koneksi, "SELECT
                                                        IdGrHd
                                                    FROM
                                                        tr_gr_hd
                                                    WHERE
                                                        tr_gr_hd.IdPoHd = '" . $IdPoHd . "'
                                                ");
                $ada_PenerimaanBarang = mysqli_num_rows($q2);
                */

                if ($ada_PenerimaanBarang == 0) {
                    $q55 = mysqli_query($koneksi, "SELECT
                                                        IdTaskHd
                                                    FROM
                                                        tr_task_hd
                                                    WHERE
                                                        NoTransaksi = '" . $IdPoHd . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        StatusTaskHd != 'c'
                                                    ");
                    $JumlahTaskOpen = mysqli_fetch_row($q55);

                    if ($JumlahTaskOpen == 0) {

                        //menghapus PO tr_po_dt status == a
                        $q3 = mysqli_query($koneksi, "DELETE FROM 
                                                            tr_po_dt
                                                        WHERE
                                                            IdPoHd = '" . $IdPoHd . "' AND
                                                            StatusPoDt = 'a'
                                                    ");

                        if ($q3) {
                            //menghapus tr_spk_material_tc == a
                            $q4 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_spk_material_tc
                                                        WHERE
                                                            IdPoMaterialHd = '" . $IdPoHd . "'
                                                        ");
                            if ($q4) {
                                //delete tr_po_hd ==> c
                                $q5 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_po_hd
                                                                WHERE
                                                                    IdPoHd = '" . $IdPoHd . "' AND
                                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                                    KdMsCoaProjectHd = '2' AND
                                                                    StatusPoHd in ('c','e')
                                                            ");
                                if ($q5) {
                                    //tr_po_request_dt c/b --> a
                                    $q6 = mysqli_query($koneksi, "UPDATE
                                                                        tr_po_request_dt
                                                                    SET
                                                                        StatusPoReq = 'a'
                                                                    WHERE
                                                                        IdPoHd = '" . $IdPoHd . "' AND
                                                                        IdProject = '" . $IdProjectDefault . "'
                                                                ");
                                    if ($q6) {
                                        ob_start();
                                        include "../View_MonitoringMaterial.php";
                                        $html = ob_get_contents();
                                        ob_end_clean();

                                        $response = array(
                                            'status' => 'sukses',
                                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                        ' . $IdPoHd . ' berhasil dihapus. DO barang dalam PO ini sudah kembali ke proyek untuk diedit kembali.',
                                            'html' => $html
                                        );
                                    } else {
                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Cancel PO gagal, Silahkan ulangi kembali !',
                                        );
                                    }
                                } else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Cancel PO gagal, Silahkan ulangi kembali !',
                                    );
                                }
                            } else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Cancel PO gagal, Silahkan ulangi kembali !',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Cancel PO gagal, Silahkan ulangi kembali !',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Masih ada task yang terbuka, silahkan tutup dulu !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini tidak dapat di cancel karena sudah ada penerimaan barang !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini tidak dapat di cancel karena sudah ada pembayaran !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO tidak dapat dicancel karena status PO sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataaan dulu !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
