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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
//include '../../../../../../../Function/NotifTelegramTest.php';


date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormSubmitRetensi']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHdDefault_FormSubmitRetensi']));

//header
$IdOpnameUpahHd_FormSubmitRetensi = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormSubmitRetensi']));
$CatatanHd_FormSubmitRetensi = mysqli_real_escape_string($koneksi, trim($_POST['CatatanHd_FormSubmitRetensi']));
$TotalBayarNetto = mysqli_real_escape_string($koneksi, trim($_POST['TotalBayarNetto']));

//setting task
$DivTujuanPm = 6; //lapangan proyek
$IdJabatanTujuanPm = 2; //manager //userlevel
$TypeTransaksi = 'SOU';

if ($TotalBayarNetto != 'undefined') {
    if ($TotalBayarNetto > 0) {
        //cek status
        $q1 = mysqli_query($koneksi, "SELECT
                                    tr_spk_upah_hd.StatusSpkUpahHd,
                                    tr_spk_upah_hd.TglMulai,
                                    tr_spk_upah_hd.TglSelesai
                                FROM
                                    tr_spk_upah_hd
                                WHERE
                                    tr_spk_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                            ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];
        $TglMulai  = $data_q1['TglMulai'];
        $TglSelesai  = $data_q1['TglSelesai'];

        if ($StatusSpkUpahHd == 'd') {
            //cek satu tr_opname_upah_hd hanya 1 retensi di ketereganbgan
            $q2 = mysqli_query($koneksi, "SELECT
                                            StatusOpnameUpahHd
                                        FROM
                                            tr_opname_upah_hd
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                            CatatanHd = 'retensi' AND
                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormSubmitRetensi . "'
                                    ");
            $data_q2 = mysqli_fetch_assoc($q2);
            $StatusOpnameUpahHd = $data_q2['StatusOpnameUpahHd'];

            if ($StatusOpnameUpahHd == 'a') {
                //mengirim task QS --> PM
                $q5 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_task_hd
                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                    VALUES
                                                    ('" . $MyIdDivision . "', '" . $DivTujuanPm . "', '" . $IdProjectDefault . "', '" . $TypeTransaksi . "', '" . $IdSpkUpahHd . "', 'Setujui atau tolak pengeluran retensi ini', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanTujuanPm . "', '" . $UserId . "', now())
                                            ");

                if ($q5) {
                    //status  tr_opname_upah_hd a --> d
                    $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_opname_upah_hd
                                                SET
                                                    StatusOpnameUpahHd = 'd',
                                                    InputBy = '" . $UserId . "',
                                                    InputDate = now()
                                                WHERE
                                                    IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormSubmitRetensi . "' AND
                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                    StatusOpnameUpahHd = 'a'
                                            ");
                    if ($q4) {
                        ob_start();
                        include "../View_OpnameUpah.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Pengajuan retensi no ' . $IdOpnameUpahHd_FormSubmitRetensi . ' Untuk SPK No ' . $IdSpkUpahHd . ' berhasil disubmit. Saat ini sedang menunggu approval PM',
                            'html' => $html
                        );
                    } else {
                        $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_opname_upah_hd
                                                        SET
                                                            StatusOpnameUpahHd = 'a',
                                                            InputBy = null,
                                                            InputDate = null
                                                        WHERE
                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormSubmitRetensi . "' AND
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            StatusOpnameUpahHd = 'd'
                                                    ");


                        $gagal_q5 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_task_hd
                                                        WHERE
                                                            IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                            IdDiv_Tujuan = '" . $DivTujuanPm . "' AND
                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                            TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                            NoTransaksi = '" . $IdSpkUpahHd . "' AND
                                                            KetTaskHd = 'Setujui atau tolak pengeluran retensi ini' AND
                                                            StatusTaskHd = 'a' AND
                                                            IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                            IdJabatan_Tujuan = '" . $IdJabatanTujuanPm . "' AND
                                                            InputBy = '" . $UserId . "'
                                                        ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                        );
                    }
                } else {
                    //delete task
                    $gagal_q5 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_task_hd
                                                    WHERE
                                                        IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                        IdDiv_Tujuan = '" . $DivTujuanPm . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                        NoTransaksi = '" . $IdSpkUpahHd . "' AND
                                                        KetTaskHd = 'Setujui atau tolak pengeluran retensi ini' AND
                                                        StatusTaskHd = 'a' AND
                                                        IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                        IdJabatan_Tujuan = '" . $IdJabatanTujuanPm . "' AND
                                                        InputBy = '" . $UserId . "'
                                                    ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> total bayar harus lebih besar dari Rp. 1 !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lihat detail dulu !',
    );
}


echo json_encode($response);
