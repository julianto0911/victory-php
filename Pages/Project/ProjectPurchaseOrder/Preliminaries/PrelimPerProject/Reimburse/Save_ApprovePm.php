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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormResponPm']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdInduk_FormResponPm']));
    $KdMsCoaProjectHd = 1;

    //content
    $Tipe_FormResponPm = mysqli_real_escape_string($koneksi, trim($_POST['Tipe_FormResponPm']));
    $IdPrelimReqHd_FormResponPm = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_FormResponPm']));
    $IdTaskHdDetail_FormResponPm = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDetail_FormResponPm']));




    $IdDivTujuanOd = 7; //lapangan HO
    $IdJabatanTujuanOd = 5; //Director //userlevel
    $TypeTransaksi = 'PPO';

    if ($Tipe_FormResponPm == 1) {
        $IsiTask = 'Setujui/tolak Topup petty cash ini';
    } else if ($Tipe_FormResponPm == 2) {
        $IsiTask = 'Setujui/tolak reimbursement petty cash ini';
    }

    //=== harus dari my task
    if ($IdTaskHd != 0) {
        if ($IdTaskHd == $IdTaskHdDetail_FormResponPm) {

            //===== cek status
            $q1 = mysqli_query($koneksi, "SELECT
                                            StatusPrelimReqHd,
                                            TotalReim
                                        FROM
                                            tr_prelim_request_hd
                                        WHERE
                                            IdPrelimReqHd = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                            IdProject  = '" . $IdProject . "' AND
                                            KdMsCoaProjectHd  = '" . $KdMsCoaProjectHd . "' 
                                        ");

            $data_q1 = mysqli_fetch_array($q1);
            $StatusPrelimReqHd = $data_q1['StatusPrelimReqHd'];
            $TotalReim  = $data_q1['TotalReim'];

            //echo 'StatusPrelimReqHd = ' . $StatusPrelimReqHd;

            if ($StatusPrelimReqHd == 'h') {
                //=====  MENGECEK APA TASK MASIH ADA
                $q00 = mysqli_query($koneksi, "SELECT
                                                        StatusTaskHd
                                                    FROM
                                                        tr_task_hd
                                                    WHERE
                                                        IdTaskHd = '" . $IdTaskHd . "'
                                                    ");
                $data_q00 = mysqli_fetch_assoc($q00);
                $StatusTaskHd = $data_q00['StatusTaskHd'];

                if ($StatusTaskHd == 'a') {
                    //CHANGE STATUS tr_prelim_request_hd h --> j
                    $q1 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim_request_hd
                                                    SET
                                                        StatusPrelimReqHd = 'j',
                                                        PostingPengajuanBy = '" . $UserId . "',
                                                        PostingPengajuanDate = now()
                                                    WHERE
                                                        StatusPrelimReqHd = 'h' AND
                                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                        IdTaskHd = '" . $IdTaskHd . "'
                                                    ");

                    if ($q1) {
                        //==== MENUTUP TASK LAMA
                        $q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'c',
                                                            DoneBy = '" . $UserId . "',
                                                            DoneDate = now()
                                                        WHERE
                                                            StatusTaskHd = 'a' AND
                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                    ");
                        if ($q2) {
                            //mengmabil max task
                            $query = mysqli_query($koneksi, "SELECT MAX(IdTaskHd) as maxid FROM  tr_task_hd");
                            $result = mysqli_fetch_array($query);
                            $MaxTask = $result['maxid'] + 1;

                            //==== MENGIRIM TASK BARU PM --> OD
                            $SendTask = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_task_hd
                                                                        (IdTaskHd, IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                        VALUES
                                                                        ('" . $MaxTask . "','" . $MyIdDivision . "', '" . $IdDivTujuanOd . "', '" . $IdProject . "', '" . $TypeTransaksi . "', '" . $IdPrelimReqHd_FormResponPm . "', '" . $IsiTask . "', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanTujuanOd . "', '" . $UserId . "', now())
                                                                ");
                            if ($SendTask) {
                                ob_start();
                                include "../View_Prelim.php";
                                $html = ob_get_contents();
                                ob_end_clean();

                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                    Transaksi no # ' . $IdPrelimReqHd_FormResponPm . ' sebesar total Rp. ' . number_format($TotalReim, 0, ',', '.') . ' berhasil diapprove, Saat ini transaksi sudah ada di operational director untuk approval.',
                                    'html' => $html
                                );
                            } else {
                                //g SendTask
                                $gagal_q1 = mysqli_query($koneksi, "UPDATE
                                                                            tr_prelim_request_hd
                                                                        SET
                                                                            StatusPrelimReqHd = 'h',
                                                                            PengajuanBy = '" . $UserId . "',
                                                                            PengajuanDate = now()
                                                                        WHERE
                                                                            StatusPrelimReqHd = 'a' AND
                                                                            IdPrelimReqHd = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                                                            IdProject = '" . $IdProject . "' AND
                                                                            KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                                        ");

                                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                            tr_task_hd
                                                                        SET
                                                                            StatusTaskHd = 'a',
                                                                            DoneBy = '" . $UserId . "',
                                                                            DoneDate = now()
                                                                        WHERE
                                                                            StatusTaskHd = 'c' AND
                                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                                    ");

                                $GagalSendTask = mysqli_query($koneksi, "DELETE FROM tr_task_hd
                                                                        WHERE
                                                                            IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                                            IdDiv_Tujuan  = '" . $IdDivTujuanOd . "' AND
                                                                            IdProject  = '" . $IdProject . "' AND
                                                                            TypeTransaksi  = '" . $TypeTransaksi . "' AND
                                                                            NoTransaksi = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                                                            KetTaskHd = '" . $IsiTask . "' AND
                                                                            StatusTaskHd = 'a' AND
                                                                            IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                                            IdJabatan_Tujuan  = '" . $IdJabatanTujuanOd . "' AND
                                                                            InputBy = '" . $UserId . "' AND
                                                                            IdTaskHd = '" . $MaxTask . "'
                                                                ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal, Silahkan ulangi kembali',
                                );
                            }
                        } else {
                            //g q2
                            $gagal_q1 = mysqli_query($koneksi, "UPDATE
                                                                        tr_prelim_request_hd
                                                                    SET
                                                                        StatusPrelimReqHd = 'h',
                                                                        PengajuanBy = '" . $UserId . "',
                                                                        PengajuanDate = now()
                                                                    WHERE
                                                                        StatusPrelimReqHd = 'a' AND
                                                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                                                        IdProject = '" . $IdProject . "' AND
                                                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                                        IdTaskHd = '" . $IdTaskHd . "'
                                                                    ");

                            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'a',
                                                                    DoneBy = '" . $UserId . "',
                                                                    DoneDate = now()
                                                                WHERE
                                                                    StatusTaskHd = 'c' AND
                                                                    IdTaskHd = '" . $IdTaskHd . "'
                                                            ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal, Silahkan ulangi kembali',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal, Silahkan ulangi kembali',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Task sudah tidak tersedia, Silahkan refresh browser anda',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> reject gagal karena status sudah berubah, Silahkan refresh browser anda',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Anda sedang dalam task #' . $IdTaskHd . '. Silahkan hanya mengerjakan task yang sesuai.',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan respon hanya dari my task',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan buka detail dulu',
    );
}


echo json_encode($response);
