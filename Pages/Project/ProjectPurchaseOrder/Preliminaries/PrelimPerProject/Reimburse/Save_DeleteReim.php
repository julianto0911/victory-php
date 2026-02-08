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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelReim']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdInduk_FormDelReim']));
    $KdMsCoaProjectHd = 1;

    //content
    $Tipe_FormDelReim = mysqli_real_escape_string($koneksi, trim($_POST['Tipe_FormDelReim']));
    $IdPrelimReqHd_FormDelReim = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_FormDelReim']));

    //echo 'IdPrelimReqHd_FormDelReim = ' . $IdPrelimReqHd_FormDelReim . '<br>';
    //echo 'IdProject = ' . $IdProject . '<br>';

    //cek status
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPrelimReqHd,
                                        TotalReim
                                    FROM
                                        tr_prelim_request_hd
                                    WHERE
                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormDelReim . "' AND
                                        IdProject  = '" . $IdProject . "' AND
                                        KdMsCoaProjectHd  = '" . $KdMsCoaProjectHd . "' 
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusPrelimReqHd = $data_q1['StatusPrelimReqHd'];
    $TotalReim  = $data_q1['TotalReim'];

    //echo 'TotalReim = ' . $TotalReim . '<br>';
    if ($StatusPrelimReqHd == 'a') {
        //mengubah status tr_prelim_request_dt c -->b dan  menghapus IdPrelimReqHd ==> topup
        if ($Tipe_FormDelReim == 1) {
            //topup
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_prelim_request_dt
                                        SET
                                            StatusPrelimReq = 'b',
                                            IdPrelimReqHd = null
                                        WHERE
                                            StatusPrelimReq = 'c' AND
                                            IdPrelimReqHd  = '" . $IdPrelimReqHd_FormDelReim . "' AND
                                            IdProject = '" . $IdProject . "' AND
                                            KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "'                                    
                                        ");
        } else if ($Tipe_FormDelReim == 2) {
            //==> reimbnurse ==> tr_prelim g --> f
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_prelim
                                            SET
                                                StatusTrPrelim = 'f',
                                                IdPrelimReqHd = null
                                            WHERE
                                                StatusTrPrelim = 'g' AND
                                                IdProject = '" . $IdProject . "' AND
                                                IdPrelimReqHd = '" . $IdPrelimReqHd_FormDelReim . "' 
            
                                        ");
        }


        if ($q2) {
            //delete hd
            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_prelim_request_hd
                                            WHERE
                                                IdPrelimReqHd  = '" . $IdPrelimReqHd_FormDelReim . "' AND
                                                TotalReim = '" . $TotalReim . "' AND
                                                IdProject = '" . $IdProject . "' AND
                                                KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                StatusPrelimReqHd = 'a' 
                                            ");

            if ($q3) {
                $TotalReimInfo = $TotalReim;
                //input file berhasil
                ob_start();
                include "../View_Prelim.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Reimburse & Topup  dengan no # ' . $IdPrelimReqHd_FormDelReim . ' sebesar total Rp. ' . number_format($TotalReimInfo, 0, ',', '.') . ' berhasil dihapus.',
                    'html' => $html
                );
            } else {
                if ($Tipe_FormDelReim == 1) {
                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim_request_dt
                                                    SET
                                                        StatusPrelimReq = 'b',
                                                        IdPrelimReqHd = null
                                                    WHERE
                                                        StatusPrelimReq = 'c' AND
                                                        IdPrelimReqHd  = '" . $IdPrelimReqHd_FormDelReim . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "'                                    
                                                    ");
                } else if ($Tipe_FormDelReim == 2) {
                    //==> reimbnurse ==> tr_prelim g --> f
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim
                                                    SET
                                                        StatusTrPrelim = 'f',
                                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                                    WHERE
                                                        StatusTrPrelim = 'g' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                                ");
                }


                $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_prelim_request_hd
                                                        WHERE
                                                            IdPrelimReqHd = '" . $IdPrelimReqHd_FormDelReim . "' AND
                                                            TotalReim = '" . $TotalReim . "' AND
                                                            IdProject = '" . $IdProject . "' AND
                                                            KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                            StatusPrelimReqHd = 'a'
                                                        ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali1',
                );
            }
        } else {
            if ($Tipe_FormDelReim == 1) {
                //topup
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim_request_dt
                                                    SET
                                                        StatusPrelimReq = 'b',
                                                        IdPrelimReqHd = null
                                                    WHERE
                                                        StatusPrelimReq = 'c' AND
                                                        IdPrelimReqHd  = '" . $IdPrelimReqHd_FormDelReim . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "'                                    
                                                    ");
            } else if ($Tipe_FormDelReim == 2) {
                //==> reimbnurse ==> tr_prelim g --> f
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim
                                                SET
                                                    StatusTrPrelim = 'f',
                                                    IdPrelimReqHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                                WHERE
                                                    StatusTrPrelim = 'g' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    IdPrelimReqHd = '" . $IdPrelimReqHd_FormDelReim . "' 
                                            ");
            }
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
