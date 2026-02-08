<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddSpkBeli']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 3;

//tele
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormAddSpkBeli']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotifDefault_FormAddSpkBeli']));

//content
$PakaiBudgeting_FormAddSpkBeli = mysqli_real_escape_string($koneksi, trim($_POST['PakaiBudgeting_FormAddSpkBeli']));
$IdTrRapHd_FormAddSpkBeli = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddSpkBeli']));
$TglSpkBeliHd_FormAddSpkBeli = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSpkBeliHd_FormAddSpkBeli'])));
$IdSupplier_FormAddSpkBeli = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAddSpkBeli']));
$IdCurrency_FormAddSpkBeli = mysqli_real_escape_string($koneksi, trim($_POST['IdCurrency_FormAddSpkBeli']));
$KetAlatbeliHd_FormAddSpkBeli = mysqli_real_escape_string($koneksi, trim($_POST['KetAlatbeliHd_FormAddSpkBeli']));
$IdAlatReqDt_FormAddSpkBeli = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDt_FormAddSpkBeli']));
$KdMsCoaProjectHd_FormAddSpkBeli = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_FormAddSpkBeli']));

//term
$IdPaymentTerm = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPaymentTerm']));
$KetPayTerm = mysqli_real_escape_string($koneksi, trim($_POST['a_KetPayTerm']));

//echo 'IdPaymentTerm = ' . $IdPaymentTerm . '<br>';
//echo 'KetPayTerm = ' . $KetPayTerm . '<br>';


if ($IdProjectDefault != '' and $NmProject != '' and $TelegramNotif != '' and $IdTrRapHd_FormAddSpkBeli != 'null' and $TglSpkBeliHd_FormAddSpkBeli != '--' and $IdSupplier_FormAddSpkBeli != 'null' and $IdCurrency_FormAddSpkBeli != 'null' and $IdAlatReqDt_FormAddSpkBeli != ''  and $IdPaymentTerm != '') {
    //cek budgeting setting
    $q5 = mysqli_query($koneksi, "SELECT
                                        PakaiRap
                                    FROM
                                        tr_project_setting
                                    WHERE
                                        IdProject = '" . $IdProjectDefault . "'
                                ");
    $data_q5 = mysqli_fetch_array($q5);
    $PakaiRap = $data_q5['PakaiRap'];

    if ($PakaiRap == $PakaiBudgeting_FormAddSpkBeli) {
        //new auto number
        $SetNoDoc = 'SBA';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdSpkAlatbeliHd) as maxid FROM  tr_spk_alatbeli_hd WHERE IdSpkAlatbeliHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_assoc($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdSpkAlatbeliHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        //mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_spk_alatbeli_hd
                                                    (IdSpkAlatbeliHd, TgkSpkAlatbeliHd, IdSupplier, KetAlatbeliHd, IdProject, IdTrRapHd, KdMsCoaProjectHd, StatusSpkAlatbeliHd, IdCurrency, LastInputBy, LastInputDate, IdAlatReqDt, IdPaymentTerm, KetPayTerm)
                                                    VALUES
                                                    ('$IdSpkAlatbeliHd','$TglSpkBeliHd_FormAddSpkBeli','$IdSupplier_FormAddSpkBeli','$KetAlatbeliHd_FormAddSpkBeli','$IdProjectDefault','$IdTrRapHd_FormAddSpkBeli','$KdMsCoaProjectHd_FormAddSpkBeli','a','$IdCurrency_FormAddSpkBeli','$UserId',now(),'$IdAlatReqDt_FormAddSpkBeli','$IdPaymentTerm','$KetPayTerm')
                                                ");

            //merubah status tr_alat_req_dt b --> c
            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_alat_req_dt
                                            SET
                                                StatusAlatReqDt = 'c',
                                                TypeProses = 'B'
                                            WHERE
                                                IdAlatReqDt = '$IdAlatReqDt_FormAddSpkBeli' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatusAlatReqDt = 'b'
                                    ");


            if ($q1 && $q4) {
                mysqli_commit($koneksi);
                $a = ('detail_1=' . $IdSpkAlatbeliHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=3');
                $response = array(
                    'status' => 'sukses',
                    'pesan' => $a
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Project ini telah disetting harus menggunakan budget, Silahkan pilih yang sesuai !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
