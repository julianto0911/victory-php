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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include '../../../../../../../Function/NotifTelegramVuk.php';

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormPost']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPost']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormPost']));

//header
$IdOpnameUpahHd_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPost']));
$TotalOpname_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['TotalOpname_FormPost']));
$SisaTagihan_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['SisaTagihan_FormPost']));
$JumlahPekerja_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPekerja_FormPost']));

//notif
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormPost']));
$TelegramNotif_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormPost']));

//hutang ,mandior
$GrandTotalHutangMandor_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotalHutangMandor_FormPost']));

//sisa tagihan yang akan dibayar
$SisaTagihan_table = $SisaTagihan_FormPost - $GrandTotalHutangMandor_FormPost;

//TO PM
$DivTujuanPm = 6; //lapangan proyek
$IdJabatanPm = 2; //manager
$TypeTransaksi = 'SOU';



if (isset($_POST['CheckDulu_FormApprove'])) {
    if ($IdProjectDefault != '' and $IdSpkUpahHd != '' and $TabWindow != '' and $IdOpnameUpahHd_FormPost != '' and $TotalOpname_FormPost != ''  and $TotalOpname_FormPost != 'undefined' and $GrandTotalHutangMandor_FormPost != ''  and $GrandTotalHutangMandor_FormPost != 'undefined') {
        //cek status tr_spk_upah_hd == c
        $q1 = mysqli_query($koneksi, "SELECT
                                                StatusSpkUpahHd 
                                            FROM
                                                tr_spk_upah_hd
                                            WHERE
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                IdProject = '" . $IdProjectDefault . "' AND
                                                KdMsCoaProjectHd = '" . $TabWindow . "' 
                                            ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];

        if ($StatusSpkUpahHd == 'c') {
            //update status tr_spk_upah_hd c-->d
            $q2 = mysqli_query($koneksi, "UPDATE 
                                                    tr_spk_upah_hd
                                                SET
                                                    StatusSpkUpahHd = 'd'
                                                WHERE
                                                    StatusSpkUpahHd = 'c' AND
                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                    KdMsCoaProjectHd = '" . $TabWindow . "' 
                                                ");
        } else if ($StatusSpkUpahHd == 'd') {
            $q2 = true;
        } else {
            //status bkan c/d
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status untuk SPK upah no ' . $IdSpkUpahHd . ' sudah berubah, silahkan refresh browser dan ulangi kembali !',
            );
        }

        if ($q2) {
            //cek status tr_opname_upah_hd == a
            $q3 = mysqli_query($koneksi, "SELECT
                                                    StatusOpnameUpahHd
                                                FROM
                                                    tr_opname_upah_hd
                                                WHERE
                                                    IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormPost . "' AND
                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                ");
            $data_q3 = mysqli_fetch_array($q3);
            $StatusOpnameUpahHd = $data_q3['StatusOpnameUpahHd'];

            if ($StatusOpnameUpahHd == 'a') {
                //update
                $q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_opname_upah_hd
                                                        SET
                                                            StatusOpnameUpahHd = 'd',
                                                            InputBy = '" . $UserId . "',
                                                            InputDate = now(),
                                                            TotalOpname = '" . $TotalOpname_FormPost . "',
                                                            TotalPotongCn = '" . $GrandTotalHutangMandor_FormPost . "',
                                                            SisaTagihan = '" . $SisaTagihan_table . "'
                                                        WHERE
                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormPost . "' AND
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            StatusOpnameUpahHd = 'a'                
                                                    ");
                if ($q4) {
                    //mengirim task ke pm
                    $q5 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_task_hd
                                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                    VALUES
                                                                    ('" . $MyIdDivision . "', '" . $DivTujuanPm . "', '" . $IdProjectDefault . "', '" . $TypeTransaksi . "', '" . $IdSpkUpahHd . "', 'Silahkan Setujui atau tolak Opname mandor ini', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanPm . "', '" . $UserId . "', now())
                                                                ");
                    if ($q5) {
                        //mengirim notif ke telegram
                        /*
                                    if($TelegramNotif_FormPost == 'y'){
                                        $Pesan = '🤖 [#'.$IdProjectDefault.'-'.$NmProjectDefault.'] Opname No ['.$IdOpnameUpahHd_FormPost.'] untuk SPK upah No ['.$IdSpkUpahHd.'] telah disubmit oleh ['.$UserName.']. Saat ini opname sedang menunggu Approval dari PM';

                                        $data = [
                                            'chat_id' => $chat_id_Vuk,
                                            'text' => $Pesan,
                                        ];
                                        $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
                                    }
                                        */

                        ob_start();
                        include "View_OpnameUpah.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                        Opname SPK Upah No ' . $IdOpnameUpahHd_FormPost . ' Untuk SPK No ' . $IdSpkUpahHd . ' berhasil disubmit. Saat ini opname ini sedang menunggu approval PM',
                            'html' => $html
                        );
                    } else {
                        $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_opname_upah_hd
                                                    SET
                                                        StatusOpnameUpahHd = 'a',
                                                        TotalOpname = null
                                                    WHERE
                                                        IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormPost . "' AND
                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                        StatusOpnameUpahHd = 'd'                
                                                ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> posting opname no ' . $IdOpnameUpahHd_FormPost . ' gagal. Silahkan ulangi kembali !',
                        );
                    }
                } else {
                    $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_opname_upah_hd
                                                    SET
                                                        StatusOpnameUpahHd = 'a',
                                                        TotalOpname = null
                                                    WHERE
                                                        IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormPost . "' AND
                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                        StatusOpnameUpahHd = 'd'                
                                                ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> posting opname no ' . $IdOpnameUpahHd_FormPost . ' gagal. Silahkan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status opname no ' . $IdOpnameUpahHd_FormPost . ' sudah berubah. Silahkan ulangi kembali !',
                );
            }
        } else {
            //gagal q2
            $gagal_q2 = mysqli_query($koneksi, "UPDATE 
                                                            tr_spk_upah_hd
                                                        SET
                                                            StatusSpkUpahHd = 'd'
                                                        WHERE
                                                            StatusSpkUpahHd = 'c' AND
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                            KdMsCoaProjectHd = '" . $TabWindow . "' 
                                                        ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan 1!',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
    );
}

echo json_encode($response);
