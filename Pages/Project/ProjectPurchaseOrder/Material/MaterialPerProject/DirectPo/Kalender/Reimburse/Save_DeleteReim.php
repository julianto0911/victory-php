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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelReim']));
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
    $TabWindow = 5;
    $TabDpo = 2;


    //content
    $IdPrelimReqHd_FormDelReim = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_FormDelReim']));
    $KdMsCoaProjectHd = 2;

    //echo 'IdPrelimReqHd_FormDelReim = ' . $IdPrelimReqHd_FormDelReim . '<br>';
    //echo 'IdProject = ' . $IdProject . '<br>';

    //cek status
    $q1 =  mysqli_query($koneksi, "SELECT
                                        StatusDpoReimHd,
                                        TotalReim
                                    FROM
                                        tr_dpo_reim_hd
                                    WHERE
                                        IdDpoReimHd = '" . $IdPrelimReqHd_FormDelReim . "' AND
                                        IdProject  = '" . $IdProject . "' AND
                                        KdMsCoaProjectHd  = '" . $KdMsCoaProjectHd . "' 
                                    ");

    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusPrelimReqHd = $data_q1['StatusDpoReimHd'];
    $TotalReim  = $data_q1['TotalReim'];

    //echo 'TotalReim = ' . $TotalReim . '<br>';
    if ($StatusPrelimReqHd == 'a') {
        //==> reimbnurse ==> tr_dpo_1 g --> d
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_dpo_1
                                        SET
                                            StatusDpo1 = 'd',
                                            IdDpoReimHd = null
                                        WHERE
                                            StatusDpo1 = 'g' AND
                                            IdProject = '" . $IdProject . "' AND
                                            IdDpoReimHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                        ");

        if ($q2) {
            //delete hd
            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_dpo_reim_hd
                                            WHERE
                                                IdDpoReimHd  = '" . $IdPrelimReqHd_FormDelReim . "' AND
                                                TotalReim = '" . $TotalReim . "' AND
                                                IdProject = '" . $IdProject . "' AND
                                                KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                StatusDpoReimHd = 'a' 
                                            ");

            if ($q3) {
                $TotalReimInfo = $TotalReim;
                //input file berhasil
                ob_start();
                include "../../../View_HoPoDet.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Reimburse no # ' . $IdPrelimReqHd_FormDelReim . ' sebesar total Rp. ' . number_format($TotalReimInfo, 0, ',', '.') . ' berhasil dihapus.',
                    'html' => $html
                );
            } else {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_dpo_1
                                            SET
                                                StatusDpo1 = 'g',
                                                IdDpoReimHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                            WHERE
                                                StatusDpo1 = 'd' AND
                                                IdProject = '" . $IdProject . "' AND
                                                IdDpoReimHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                        ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali1',
                );
            }
        } else {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_dpo_1
                                            SET
                                                StatusDpo1 = 'g',
                                                IdDpoReimHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                            WHERE
                                                StatusDpo1 = 'd' AND
                                                IdProject = '" . $IdProject . "' AND
                                                IdDpoReimHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                        ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali2',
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
