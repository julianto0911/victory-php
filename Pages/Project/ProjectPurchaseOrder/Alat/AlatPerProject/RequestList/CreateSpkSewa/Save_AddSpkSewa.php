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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddSpkSewa']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 4;

//tele
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormAddSpkSewa']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotifDefault_FormAddSpkSewa']));

//kontent

$TglSpkSewaHd_FormAddSpkSewa = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSpkSewaHd_FormAddSpkSewa'])));
$IdSupplier_FormAddSpkSewa = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAddSpkSewa']));
$IdMsAlat_FormAddSpkSewa = ucfirst(mysqli_real_escape_string($koneksi, trim($_POST['IdMsAlat_FormAddSpkSewa'])));
$AwalSewa_FormAddSpkSewa = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['AwalSewa_FormAddSpkSewa'])));
$AkhirSewa_FormAddSpkSewa = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['AkhirSewa_FormAddSpkSewa'])));
$KetSpkSewaHd_FormAddSpkSewa = mysqli_real_escape_string($koneksi, trim($_POST['KetSpkSewaHd_FormAddSpkSewa']));
$IdAlatReqDt_FormAddSpkSewa = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDt_FormAddSpkSewa']));

$IdPaymentTerm = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPaymentTerm']));
$KetPayTerm = mysqli_real_escape_string($koneksi, trim($_POST['a_KetPayTerm']));

//cek budget
if ($PakaiRap == 'n') {
    $IdTrRapHd_FormAddSpkSewa = '0';
    $KdMsCoaProjectDt  = '0';
} else if ($PakaiRap == 'y') {
    $IdTrRapHd_FormAddSpkSewa = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddSpkSewa']));
    $KdMsCoaProjectDt = mysqli_real_escape_string($koneksi, trim($_POST['a_KdMsCoaProjectDt']));
}


if ($IdProjectDefault != '' and $NmProject != '' and $TelegramNotif != '' and $TglSpkSewaHd_FormAddSpkSewa != '--' and $IdSupplier_FormAddSpkSewa != 'null' and $IdMsAlat_FormAddSpkSewa != 'null' and $AwalSewa_FormAddSpkSewa != '--' and $AkhirSewa_FormAddSpkSewa != '--' and $IdAlatReqDt_FormAddSpkSewa != '' and $KdMsCoaProjectDt != 'null' and $IdTrRapHd_FormAddSpkSewa != 'null'  and $IdPaymentTerm != '') {
    //cek pada tr_spk_finalsewaalat_hd tidak ada IdAlatReqDt yang sama (sewa)
    $q1 = mysqli_query($koneksi, "SELECT
                                        IdSpkSewaHd
                                    FROM
                                        tr_spk_finalsewaalat_hd
                                    WHERE
                                        IdAlatReqDt = '" . $IdAlatReqDt_FormAddSpkSewa . "'
                                    ");
    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 == 0) {
        //new auto number
        $SetNoDoc = 'SSA';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdSpkSewaHd) as maxid FROM tr_spk_finalsewaalat_hd WHERE IdSpkSewaHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdSpkSewaHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_spk_finalsewaalat_hd
                                                (IdSpkSewaHd, TglSpKSewaHd, IdProject, IdTrRapHd, IdMsAlat, AwalSewa, AkhirSewa, StatusSpkSewaHd, KetSpkSewaHd, IdSupplier, InputBy, InputDate, IdAlatReqDt, KdMsCoaProjectDt, IdPaymentTerm, KetPayTerm)
                                                VALUES
                                                ('$IdSpkSewaHd','$TglSpkSewaHd_FormAddSpkSewa','$IdProjectDefault','$IdTrRapHd_FormAddSpkSewa','$IdMsAlat_FormAddSpkSewa','$AwalSewa_FormAddSpkSewa','$AkhirSewa_FormAddSpkSewa','a','$KetSpkSewaHd_FormAddSpkSewa','$IdSupplier_FormAddSpkSewa','$UserId',now(),'$IdAlatReqDt_FormAddSpkSewa' ,'$KdMsCoaProjectDt','$IdPaymentTerm','$KetPayTerm')
                                            ");

            //merubah status tr_alat_req_dt b --> c
            $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_alat_req_dt
                                                SET
                                                    StatusAlatReqDt = 'c',
                                                    TypeProses = 'S'
                                                WHERE
                                                    IdAlatReqDt = '$IdAlatReqDt_FormAddSpkSewa' AND
                                                    IdProject = '$IdProjectDefault' AND
                                                    StatusAlatReqDt = 'b'
                                            ");

            if ($q3 && $q4) {
                mysqli_commit($koneksi);
                $a = ('detail_1=' . $IdSpkSewaHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=4');
                $response = array(
                    'status' => 'sukses',
                    'pesan' => $a
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1. ',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again2. ',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ID Request ini sudah pernah dibuatkan SPK sewa alat !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
