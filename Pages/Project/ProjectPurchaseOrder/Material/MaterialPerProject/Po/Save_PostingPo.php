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


if (isset($_POST['CheckDulu_form_posting'])) {
    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
    $TabWindow = 3;

    //cpmtetm
    $IdPoHd_form_posting = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_form_posting']));

    //telegram
    $TelegramNotif_form_posting = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_form_posting']));
    $NmProject_form_posting = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_form_posting']));

    //cek dulu barang harus sudah punya detail
    $q3 = mysqli_query($koneksi, "SELECT
                                                IdPoDt
                                            FROM
                                                tr_po_dt
                                            WHERE
                                                IdPoHd = '" . $IdPoHd_form_posting . "' AND
                                                StatusPoDt = 'a'
                                        ");
    $ada_q3 = mysqli_num_rows($q3);
    //$data_q3 = mysqli_fetch_array($q3);
    //$Subtotal_update = $data_q3['Subtotal_update'];
    // /SUM(Subtotal) AS Subtotal_update


    if ($ada_q3 > 0) {
        if ($IdPoHd_form_posting != '' and $IdProject != '') {
            //cek status hatus masih na
            $q1 = mysqli_query($koneksi, "SELECT
                                                        IdPoHd,
                                                        GrandTotalPoHd,
                                                        TotalDpp
                                                    from
                                                        tr_po_hd
                                                    where
                                                        IdPoHd = '" . $IdPoHd_form_posting . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        StatusPoHd = 'a'
                                                ");
            $ada_q1 = mysqli_num_rows($q1);

            $data_q1 = mysqli_fetch_array($q1);
            $GrandTotalPoHd = $data_q1['GrandTotalPoHd'];
            $TotalDpp  = $data_q1['GrandTotalPoHd'];

            if ($ada_q1 == 1) {
                //mengambil data dari tr_po_dt
                $q4 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_po_dt.Subtotal) AS SubTotalPoDt,
                                                        SUM(tr_po_dt.TotalNilaiPpn) AS SubTotalNilaiPpn
                                                    FROM
                                                        tr_po_dt
                                                    WHERE
                                                        tr_po_dt.IdPoHd = '" . $IdPoHd_form_posting . "' 
                                                    ");

                $data_q4 = mysqli_fetch_array($q4);
                $SubTotalPoDt = $data_q4['SubTotalPoDt'];
                $SubTotalNilaiPpn = $data_q4['SubTotalNilaiPpn'];
                $GrandTotalPoDt = $SubTotalPoDt + $SubTotalNilaiPpn;



                if ($GrandTotalPoDt == $GrandTotalPoHd or $TotalDpp = $GrandTotalPoDt) {
                    //menubah status a-->b
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_po_hd
                                                            SET
                                                                StatusPoHd = 'b',
                                                                PostingBy = '" . $UserId . "',
                                                                PostingDate = now(),
                                                                SystemNote = null
                                                            WHERE
                                                                IdPoHd = '" . $IdPoHd_form_posting . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                StatusPoHd = 'a'                                                 
                                                        ");

                    if ($q2) {
                        ob_start();
                        include "../View_HoPoDet.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Po No ' . $IdPoHd_form_posting . ' berhasil diposting ',
                            'html' => $html
                        );
                    } else {
                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                                    tr_po_hd
                                                                                SET
                                                                                    StatusPoHd = 'a',
                                                                                    PostingBy = null,
                                                                                    PostingDate = null
                                                                                WHERE
                                                                                    IdPoHd = '" . $IdPoHd_form_posting . "' AND
                                                                                    IdProject = '" . $IdProject . "' 
                                                                            ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali(10.06)',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi ini belum di submit, silahkan submit dulu baru dapat melakukan posting',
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
        //velum ada barang pada detail po
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Belum ada detail barang..',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu',
    );
}

echo json_encode($response);
