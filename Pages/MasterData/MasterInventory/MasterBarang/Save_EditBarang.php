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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');

date_default_timezone_set('Asia/Jakarta');


$IdBarangForm = mysqli_real_escape_string($koneksi, trim($_POST['IdBarangForm']));
$NmBarangForm = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmBarangForm']))));
$IdMsItemSatForm  = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSatForm']));
$KdMsCoaProjectDtForm  = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDtForm']));
$KetBarangForm = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetBarangForm']))));
$StatusBarangForm = mysqli_real_escape_string($koneksi, trim($_POST['StatusBarangForm']));

if ($IdBarangForm != '' and $NmBarangForm != '' and $IdMsItemSatForm != 'null' and $KdMsCoaProjectDtForm != 'null' and $StatusBarangForm != '') {
    //cek data asudha ada dipo atau belum
    $q2 = mysqli_query($koneksi, "SELECT
                                            IdPoDt 
                                        FROM
                                            tr_po_dt
                                        WHERE
                                            IdBarang = '" . $IdBarangForm . "'
                                        ");
    $ada_q2 = mysqli_fetch_array($q2);

    //cek dari dop
    $q200 = mysqli_query($koneksi, "SELECT
                                        tr_dpo_1.IdDpo1 
                                    FROM
                                        tr_dpo_3,
                                        tr_dpo_1,
                                        tr_dpo_2
                                    WHERE
                                        tr_dpo_3.IdBarang = '$IdBarangForm' AND
                                        tr_dpo_3.IdDpo2 = tr_dpo_2.IdDpo2 AND
                                        tr_dpo_2.IdDpo1 = tr_dpo_1.IdDpo1 AND
                                        tr_dpo_1.StatusDpo1 != 'a' AND
                                        tr_dpo_2.StatusDpo2 not in('x','z')
                                    ");
    $ada_q200 = mysqli_fetch_array($q200);

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);

    try {
        if ($ada_q2 == 0 and $ada_q200 == 0) {
            $q1 = mysqli_query($koneksi, "UPDATE 
                                                ms_inventory_barang
                                                    SET
                                                        NmBarang = '" . $NmBarangForm . "',
                                                        IdMsItemSat = '" . $IdMsItemSatForm . "',
                                                        KdMsCoaProjectDt = '" . $KdMsCoaProjectDtForm . "',
                                                        StatusBarang = '" . $StatusBarangForm . "',
                                                        KetBarang = '" . $KetBarangForm . "',
                                                        LastUpdateBy = '" . $UserId . "'
                                                    WHERE
                                                        IdBarang = '" . $IdBarangForm . "'
                                            ");
        } else {
            $q1 = mysqli_query($koneksi, "UPDATE 
                                                ms_inventory_barang
                                                    SET
                                                        StatusBarang = '" . $StatusBarangForm . "',
                                                        KetBarang = '" . $KetBarangForm . "',
                                                        LastUpdateBy = '" . $UserId . "'
                                                    WHERE
                                                        IdBarang = '" . $IdBarangForm . "'
                                            ");
        }

        if ($q1) {
            mysqli_commit($koneksi);

            ob_start();
            include "View_Barang.php";
            $html = ob_get_contents();
            ob_end_clean();

            if ($ada_q2 == 0 and $ada_q200 == 0) {
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    ' . $IdBarangForm . ' - ' . $NmBarangForm . ' berhasil diedit ',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    ' . $IdBarangForm . ' - ' . $NmBarangForm . ' hanya dapat diedit bagian keterangan dan status saja karena barang ini sudah terpakai di program.',
                    'html' => $html
                );
            }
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
    );
}

echo json_encode($response);
