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

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSubkonHd'])); //IdSpkSubkonHd
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));
$TabWindow = 2;
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));
$IdSpkUpahHd = $IdDraftHd;

//content
$MaxRev = mysqli_real_escape_string($koneksi, trim($_POST['a_MaxRev'])); //revisi terakhir yang akan direvisi
$RevSebelumnya = $MaxRev - 1; //mengambalikan revisi sebelumbya ke data awal


//CEK tr_spk_subkon_hd == f and Rev == $MaxRev
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusSpkUpahHd
                                FROM
                                    tr_spk_upah_hd
                                WHERE
                                    IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                    IdProject = '" . $IdProjectDefault . "' AND
                                    RevisiKe = '" . $MaxRev . "'
                            ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusSubkonHd = $data_q1['StatusSpkUpahHd'];

//echo 'StatusSubkonHd = ' . $StatusSubkonHd . '<br>';

if ($StatusSubkonHd == 'h') {
    if ($IdTaskHd != 0 and $IdTaskHd != '') {
        //menutup task lama
        $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_task_hd
                                    SET
                                        StatusTaskHd = 'c',
                                        DoneBy = '" . $UserId . "',
                                        DoneDate = now()
                                    WHERE
                                        StatusTaskHd = 'a' AND
                                        IdTaskHd  = '" . $IdTaskHd . "' AND
                                        NoTransaksi = '" . $IdDraftHd . "'
                                    ");

        if ($q2) {
            //tr_spk_subkon_rev_hd  a --> b
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_upah_rev_hd
                                            SET
                                                StatusSpkUpahHd = 'b'
                                            WHERE
                                                StatusSpkUpahHd = 'a' AND
                                                IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                RevKe = '" . $RevSebelumnya . "' AND
                                                IdProject = '" . $IdProjectDefault . "'
                                          ");


            if ($q3) {
                $q33 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_upah_rev_dt
                                                SET
                                                    StatusSpkUpahDt = 'b'
                                                WHERE
                                                    StatusSpkUpahDt = 'a' AND
                                                    Rev = '" . $RevSebelumnya . "' AND
                                                    IdSpkUpahHd = '" . $IdDraftHd . "'
                                            ");
                if ($q33) {
                    $q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_upah_hd
                                                    SET
                                                        StatusSpkUpahHd = 'd',
                                                        LastUpdateBy = '" . $UserId . "',
                                                        LastUpdateDate = now()
                                                    WHERE
                                                        StatusSpkUpahHd = 'h' AND
                                                        IdSpkUpahHd  = '" . $IdDraftHd . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        RevisiKe = '" . $MaxRev . "'
                                                ");
                    if ($q4) {
                        ob_start();
                        include "../View_MonitoringUpah.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        SPK Addendum ke ' . $MaxRev . ' berhasil diapprove. Saat ini spk final sudah berubah .',
                            'html' => $html
                        );
                    } else {
                        $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                                tr_spk_upah_hd
                                                            SET
                                                                StatusSpkUpahHd = 'h',
                                                                LastUpdateBy = '" . $UserId . "',
                                                                LastUpdateDate = now()
                                                            WHERE
                                                                StatusSpkUpahHd = 'd' AND
                                                                IdSpkUpahHd  = '" . $IdDraftHd . "' AND
                                                                IdProject = '" . $IdProjectDefault . "' AND
                                                                RevisiKe = '" . $MaxRev . "'
                                                        ");

                        $gagal_q33 = mysqli_query($koneksi, "UPDATE
                                                            tr_spk_upah_rev_hd
                                                        SET
                                                            StatusSpkUpahHd = 'a'
                                                        WHERE
                                                            StatusSpkUpahHd = 'b' AND
                                                            IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                            RevKe = '" . $RevSebelumnya . "' AND
                                                            IdProject = '" . $IdProjectDefault . "'
                                                        ");

                        $GAGAL_q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_upah_rev_hd
                                                SET
                                                    StatusSpkUpahHd = 'a'
                                                WHERE
                                                    StatusSpkUpahHd = 'b' AND
                                                    IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                    RevKe = '" . $RevSebelumnya . "' AND
                                                    IdProject = '" . $IdProjectDefault . "'
                                                ");

                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                        tr_task_hd
                                    SET
                                        StatusTaskHd = 'a',
                                        DoneBy = null,
                                        DoneDate = null
                                    WHERE
                                        StatusTaskHd = 'c' AND
                                        IdTaskHd  = '" . $IdTaskHd . "' AND
                                        NoTransaksi = '" . $IdDraftHd . "'
                                    ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 2!',
                        );
                    }
                } else {
                    $gagal_q33 = mysqli_query($koneksi, "UPDATE
                                                            tr_spk_upah_rev_hd
                                                        SET
                                                            StatusSpkUpahHd = 'a'
                                                        WHERE
                                                            StatusSpkUpahHd = 'b' AND
                                                            IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                            RevKe = '" . $RevSebelumnya . "' AND
                                                            IdProject = '" . $IdProjectDefault . "'
                                                        ");

                    $GAGAL_q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_upah_rev_hd
                                                SET
                                                    StatusSpkUpahHd = 'a'
                                                WHERE
                                                    StatusSpkUpahHd = 'b' AND
                                                    IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                    RevKe = '" . $RevSebelumnya . "' AND
                                                    IdProject = '" . $IdProjectDefault . "'
                                                ");

                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                        tr_task_hd
                                    SET
                                        StatusTaskHd = 'a',
                                        DoneBy = null,
                                        DoneDate = null
                                    WHERE
                                        StatusTaskHd = 'c' AND
                                        IdTaskHd  = '" . $IdTaskHd . "' AND
                                        NoTransaksi = '" . $IdDraftHd . "'
                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 2!',
                    );
                }
            } else {
                $GAGAL_q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_upah_rev_hd
                                                    SET
                                                        StatusSpkUpahHd = 'a'
                                                    WHERE
                                                        StatusSpkUpahHd = 'b' AND
                                                        IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                        RevKe = '" . $RevSebelumnya . "' AND
                                                        IdProject = '" . $IdProjectDefault . "'
                                                    ");

                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                SET
                                                    StatusTaskHd = 'a',
                                                    DoneBy = null,
                                                    DoneDate = null
                                                WHERE
                                                    StatusTaskHd = 'c' AND
                                                    IdTaskHd  = '" . $IdTaskHd . "' AND
                                                    NoTransaksi = '" . $IdDraftHd . "'
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 3!',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                        tr_task_hd
                                    SET
                                        StatusTaskHd = 'a',
                                        DoneBy = null,
                                        DoneDate = null
                                    WHERE
                                        StatusTaskHd = 'c' AND
                                        IdTaskHd  = '" . $IdTaskHd . "' AND
                                        NoTransaksi = '" . $IdDraftHd . "'
                                    ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 4!',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan proses hanya melalui my task !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal karena status sudah berubah !',
    );
}

echo json_encode($response);
