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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');



$NilaiValidasi_Form = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_Form']));
if ($NilaiValidasi_Form == 1) {
    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormSubmitReim']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdInduk_FormSubmitReim']));
    $KdMsCoaProjectHd = 1;

    //content
    $Tipe_FormSubmitReim = mysqli_real_escape_string($koneksi, trim($_POST['Tipe_FormSubmitReim']));
    $IdPrelimReqHd_FormSubmitReim = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_FormSubmitReim']));



    if ($Tipe_FormSubmitReim == 1) {
        $IsiTask = 'Setujui/tolak Topup petty cash ini';
    } else if ($Tipe_FormSubmitReim == 2) {
        $IsiTask = 'Proses/Tolak reimbnurse petty cash';
    }

    //cek status
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPrelimReqHd,
                                        TotalReim
                                    FROM
                                        tr_prelim_request_hd
                                    WHERE
                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormSubmitReim . "' AND
                                        IdProject  = '" . $IdProject . "' AND
                                        KdMsCoaProjectHd  = '" . $KdMsCoaProjectHd . "' 
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusPrelimReqHd = $data_q1['StatusPrelimReqHd'];
    $TotalReim  = $data_q1['TotalReim'];

    if ($StatusPrelimReqHd == 'a') {
        //mengmabil max task
        $query = mysqli_query($koneksi, "SELECT MAX(IdTaskHd) as maxid FROM  tr_task_hd");
        $result = mysqli_fetch_array($query);
        $MaxTask = $result['maxid'] + 1;



        //update databnase tr_prelim_request_hd 
        if ($Tipe_FormSubmitReim == 1) {
            $StatusMenjadi = 'h';
        } else if ($Tipe_FormSubmitReim == 2) {
            $StatusMenjadi = 'b';
        }


        $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_prelim_request_hd
                                    SET
                                        StatusPrelimReqHd = '" . $StatusMenjadi . "',
                                        PengajuanBy = '" . $UserId . "',
                                        PengajuanDate = now(),
                                        IdTaskHd = '" . $MaxTask . "'
                                    WHERE
                                        StatusPrelimReqHd = 'a' AND
                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormSubmitReim . "' AND
                                        IdProject = '" . $IdProject . "' AND
                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "'
                                    ");
        if ($q2) {
            //mengirim task 
            if ($Tipe_FormSubmitReim == 1) {
                //TOPUP ==> YANTI TO PM
                $IdDivTujuanPm = 6; //lapangan proyek
                $IdJabatanTujuanPm = 2; //manager //userlevel
                $TypeTransaksi = 'PPO';
                $KeyWords = null;
                $ManualTask = 'n';
            } else  if ($Tipe_FormSubmitReim == 2) {
                //REIMBURSE  ==> yanti ==> diana
                $IdDivTujuanPm = 2; //finance
                $IdJabatanTujuanPm = 100; //all finance //userlevel
                $TypeTransaksi = 'PPO';
                $KeyWords = 'REIM';
                $ManualTask = 'y';
            }


            $SendTask = mysqli_query($koneksi, "INSERT INTO
                                                    tr_task_hd
                                                        (IdTaskHd, IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate, KeyWords, ManualTask)
                                                        VALUES
                                                        ('" . $MaxTask . "','" . $MyIdDivision . "', '" . $IdDivTujuanPm . "', '" . $IdProject . "', '" . $TypeTransaksi . "', '" . $IdPrelimReqHd_FormSubmitReim . "', '" . $IsiTask . "', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanTujuanPm . "', '" . $UserId . "', now(), '" . $KeyWords . "', '" . $ManualTask . "')
                                                ");
            if ($SendTask) {
                //input file berhasil
                $TotalReimTampil = $TotalReim;
                ob_start();
                include "../View_Prelim.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Transakai no # ' . $IdPrelimReqHd_FormSubmitReim . ' sebesar total Rp. ' . number_format($TotalReimTampil, 0, ',', '.') . ' berhasil disubmit.',
                    'html' => $html
                );
            } else {
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim_request_hd
                                                    SET
                                                        StatusPrelimReqHd = 'a',
                                                        PengajuanBy = null,
                                                        PengajuanDate = null
                                                    WHERE
                                                        StatusPrelimReqHd = '" . $StatusMenjadi . "'  AND
                                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormSubmitReim . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                        IdTaskHd = '" . $MaxTask . "'
                                                    ");

                $GagalSendTask = mysqli_query($koneksi, "DELETE FROM tr_task_hd
                                                            WHERE
                                                                IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                                IdDiv_Tujuan  = '" . $IdDivTujuanPm . "' AND
                                                                IdProject  = '" . $IdProject . "' AND
                                                                TypeTransaksi  = '" . $TypeTransaksi . "' AND
                                                                NoTransaksi = '" . $IdPrelimReqHd_FormSubmitReim . "' AND
                                                                KetTaskHd = '" . $IsiTask . "' AND
                                                                StatusTaskHd = 'a' AND
                                                                IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                                IdJabatan_Tujuan  = '" . $IdJabatanTujuanPm . "' AND
                                                                InputBy = '" . $UserId . "' AND
                                                                IdTaskHd = '" . $MaxTask . "'
                                                    ");



                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim_request_hd
                                                SET
                                                    StatusPrelimReqHd = 'a',
                                                    PengajuanBy = null,
                                                    PengajuanDate = null
                                                WHERE
                                                    StatusPrelimReqHd = '" . $StatusMenjadi . "' AND
                                                    IdPrelimReqHd = '" . $IdPrelimReqHd_FormSubmitReim . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "'
                                                ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Status transaksi ini sudah berubah, Silahkan refresh browser dan ulangi kembali',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan buka detail dulu',
    );
}


echo json_encode($response);
