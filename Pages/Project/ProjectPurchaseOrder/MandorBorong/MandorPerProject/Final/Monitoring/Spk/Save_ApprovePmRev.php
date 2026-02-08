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

//TO OD
$IdDivTujuanOd = 7; //lapangan HO
$IdJabatanTujuanOd = 5; //Director //userlevel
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

if ($StatusSubkonHd == 'g') {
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
            //membuka task baru PM --> OD
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_task_hd
                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                    VALUES
                                                    ('" . $MyIdDivision . "', '" . $IdDivTujuanOd . "', '" . $IdProjectDefault . "', '" . $TypeTransaksi . "', '" . $IdDraftHd . "', 'Mohon setujui atau tolak revisi SPK ini', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanTujuanOd . "', '" . $UserId . "', now())
                                            ");
            if ($q3) {
                // tr_spk_upah_hd   g --> h
                $q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_upah_hd
                                                    SET
                                                        StatusSpkUpahHd = 'h',
                                                        PostBy = '" . $UserId . "',
                                                        PostDate = now()
                                                    WHERE
                                                        StatusSpkUpahHd = 'g' AND
                                                        IdSpkUpahHd  = '" . $IdDraftHd . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        RevisiKe = '" . $MaxRev . "'
                                                ");
                if ($q4) {
                    //success all
                    ob_start();
                    include "../View_MonitoringUpah.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        SPK Addendum ke ' . $MaxRev . ' berhasil diposting. Saat ini transaksi sudah menuju OD .',
                        'html' => $html
                    );
                } else {
                    $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_spk_upah_hd
                                                        SET
                                                            StatusSpkUpahHd = 'g',
                                                            PostBy = '" . $UserId . "',
                                                            PostDate = now()
                                                        WHERE
                                                            StatusSpkUpahHd = 'h' AND
                                                            IdSpkUpahHd  = '" . $IdDraftHd . "' AND
                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                            RevisiKe = '" . $MaxRev . "'
                                                    ");

                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_task_dt
                                                            WHERE
                                                                IdTaskHd = '" . $IdTaskHd . "' AND
                                                                KetTaskDt = '" . $AlasanKata . "'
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                    );
                }
            } else {
                $gagal_q3 =  mysqli_query($koneksi, "DELETE FROM
                                                            tr_task_hd
                                                        WHERE
                                                            IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                            IdDiv_Tujuan = '" . $IdDivTujuanOd . "' AND
                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                            TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                            NoTransaksi = '" . $IdDraftHd . "' AND
                                                            KetTaskHd = 'Mohon setujui atau tolak revisi SPK ini' AND
                                                            StatusTaskHd = 'a' AND
                                                            IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                            IdJabatan_Tujuan = '" . $IdJabatanTujuanOd . "' AND
                                                            InputBy = '" . $UserId . "'
                                                    ");

                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_task_dt
                                                            WHERE
                                                                IdTaskHd = '" . $IdTaskHd . "' AND
                                                                KetTaskDt = '" . $AlasanKata . "'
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal ditolak karena status sudah berubah !',
    );
}


echo json_encode($response);
