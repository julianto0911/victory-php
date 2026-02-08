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

//TUJUAN PM
$IdDivTujuanPm = 6; //lapangan proyek
$IdJabatanTujuanPm = 2; //manager //userlevel
$TypeTransaksi = 'MSU';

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

if ($StatusSubkonHd == 'f') {
    //mmengirim task DEBY --> PM
    $AddTask = mysqli_query($koneksi, "INSERT INTO
                                        tr_task_hd
                                            (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                            VALUES
                                            ('" . $MyIdDivision . "', '" . $IdDivTujuanPm . "', '" . $IdProjectDefault . "', '" . $TypeTransaksi . "', '" . $IdDraftHd . "', 'Tolak atau setujui Revisi ini', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanTujuanPm . "', '" . $UserId . "', now())
                                    ");

    if ($AddTask) {
        //udate tr_spk_subkon_hd f --> g
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_upah_hd
                                        SET
                                            StatusSpkUpahHd = 'g',
                                            lastUpdateBy = '" . $UserId . "',
                                            LastUpdateDate = now()
                                        WHERE
                                            StatusSpkUpahHd = 'f' AND
                                            IdSpkUpahHd  = '" . $IdDraftHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "' AND
                                            RevisiKe = '" . $MaxRev . "'
                                    ");
        if ($q2) {
            //success all
            ob_start();
            include "../View_MonitoringUpah.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            SPK Addendum ke ' . $MaxRev . ' berhasil disumbit. Saat ini sedang menunggu posting PM .',
                'html' => $html
            );
        } else {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_upah_hd
                                        SET
                                            StatusSpkUpahHd = 'f',
                                            lastUpdateBy = '" . $UserId . "',
                                            LastUpdateDate = now()
                                        WHERE
                                            StatusSpkUpahHd = 'g' AND
                                            IdSpkUpahHd  = '" . $IdDraftHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "' AND
                                            RevisiKe = '" . $MaxRev . "'
                                    ");

            $GagalAddTask = mysqli_query($koneksi, "DELETE FROM
                                                    tr_task_hd
                                                WHERE
                                                    IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                    IdDiv_Tujuan = '" . $IdDivTujuanPm . "' AND
                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                    TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                    NoTransaksi = '" . $IdDraftHd . "' AND
                                                    KetTaskHd = 'Tolak atau setujui Revisi ini' AND
                                                    StatusTaskHd = 'a' AND
                                                    IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                    IdJabatan_Tujuan = '" . $IdJabatanTujuanPm . "' AND
                                                    InputBy = '" . $UserId . "'
                                            ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal disubmit, Silahkan ulangi kembali !',
            );
        }
    } else {
        $GagalAddTask = mysqli_query($koneksi, "DELETE FROM
                                                    tr_task_hd
                                                WHERE
                                                    IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                    IdDiv_Tujuan = '" . $IdDivTujuanPm . "' AND
                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                    TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                    NoTransaksi = '" . $IdDraftHd . "' AND
                                                    KetTaskHd = 'Tolak atau setujui Revisi ini' AND
                                                    StatusTaskHd = 'a' AND
                                                    IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                    IdJabatan_Tujuan = '" . $IdJabatanTujuanPm . "' AND
                                                    InputBy = '" . $UserId . "'
                                            ");
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal disubmit, Silahkan ulangi kembali !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal disubmit karena status sudah berubah !',
    );
}

echo json_encode($response);
