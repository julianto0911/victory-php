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

date_default_timezone_set('Asia/Jakarta');



$NilaiValidasi_Form = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_Form']));
if ($NilaiValidasi_Form == 1) {
    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormSubmitReim']));
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
    $TabWindow = 5;
    $TabDpo = 2;


    //content
    $KdMsCoaProjectHd = 2;
    $IdPrelimReqHd_FormSubmitReim = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_FormSubmitReim']));




    //cek status
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusDpoReimHd,
                                        TotalReim
                                    FROM
                                        tr_dpo_reim_hd
                                    WHERE
                                        IdDpoReimHd = '" . $IdPrelimReqHd_FormSubmitReim . "' AND
                                        IdProject  = '" . $IdProject . "' AND
                                        KdMsCoaProjectHd  = '" . $KdMsCoaProjectHd . "' 
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusPrelimReqHd = $data_q1['StatusDpoReimHd'];
    $TotalReim  = $data_q1['TotalReim'];

    if ($StatusPrelimReqHd == 'a') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_dpo_reim_hd
                                    SET
                                        StatusDpoReimHd = 'b',
                                        PengajuanBy = '" . $UserId . "',
                                        PengajuanDate = now()
                                    WHERE
                                        StatusDpoReimHd = 'a' AND
                                        IdDpoReimHd  = '" . $IdPrelimReqHd_FormSubmitReim . "' AND
                                        IdProject = '" . $IdProject . "' AND
                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "'
                                    ");
        if ($q2) {
            //input file berhasil
            $TotalReimTampil = $TotalReim;
            ob_start();
            include "../../../View_HoPoDet.php";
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
                                                    tr_dpo_reim_hd
                                                SET
                                                    StatusDpoReimHd = 'a',
                                                    PengajuanBy = null,
                                                    PengajuanDate = null
                                                WHERE
                                                    StatusDpoReimHd = 'b' AND
                                                    IdDpoReimHd  = '" . $IdPrelimReqHd_FormSubmitReim . "' AND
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
