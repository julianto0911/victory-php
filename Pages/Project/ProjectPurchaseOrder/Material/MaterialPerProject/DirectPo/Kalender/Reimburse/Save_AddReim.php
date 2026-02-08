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


//setting nomor document
$SetNoDoc = 'DPO'; //prelim purchase order

//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormReim']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
$TabWindow = 5;
$TabDpo = 2;

//content
$JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));

$TotalJumlahCheck = 0;
for ($i = 1; $i <= $JumlahData; $i++) {
    $IdPrelimReqDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqDt' . $i]));

    if ($IdPrelimReqDt != '') {
        $JumlahCheck = 1;
        $TotalJumlahCheck = $TotalJumlahCheck + $JumlahCheck;
    }
}

if ($TotalJumlahCheck > 0) {
    //cek status harus masih 'a'
    $JumlahTotalStatusA = 0;
    $JumlahTotalKeluar = 0;

    for ($i = 1; $i <= $JumlahData; $i++) {
        $IdPrelimReqDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqDt' . $i]));
        $JumlahKeluar = mysqli_real_escape_string($koneksi, trim($_POST['JumlahKeluar' . $i]));

        //echo 'IdPrelimReqDt = ' . $IdPrelimReqDt . '<br>';

        if ($IdPrelimReqDt != '') {
            $q1 = mysqli_query($koneksi, "SELECT
                                                StatusDpo1
                                            FROM
                                                tr_dpo_1
                                            WHERE
                                                IdDpo1   = '" . $IdPrelimReqDt . "' AND
                                                IdProject = '" . $IdProject . "' 
                                            ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusPrelimReq = $data_q1['StatusDpo1'];

            if ($StatusPrelimReq == 'd') {
                $JumlahTotalStatusA++;
                $JumlahTotalKeluar = $JumlahKeluar + $JumlahTotalKeluar;
            }
        }
    }

    if ($JumlahTotalStatusA == $TotalJumlahCheck) {
        //membuat nomor otomatis untuk tr_prelim_request_hd
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdDpoReimHd) as maxid FROM  tr_dpo_reim_hd WHERE IdDpoReimHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdPrelimReqHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //insesert tr_prelim_request_hd
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_dpo_reim_hd
                                            (IdDpoReimHd, TglReim, TotalReim, IdProject, KdMsCoaProjectHd, StatusDpoReimHd, PengajuanBy, PengajuanDate)
                                            VALUES
                                            ('" . $IdPrelimReqHd . "','" . date('Y-m-d') . "','" . $JumlahTotalKeluar . "','" . $IdProject . "',2,'a','" . $UserId . "',now())
                                        ");

        if ($q2) {
            //update table tr_prelim_request_dt  
            $JumlahBerhasilQ3 = 0;
            for ($i = 1; $i <= $JumlahData; $i++) {
                $IdPrelimReqDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqDt' . $i]));

                if ($IdPrelimReqDt != '') {
                    $q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_dpo_1
                                                    SET
                                                        StatusDpo1 = 'g',
                                                        IdDpoReimHd = '" . $IdPrelimReqHd . "'
                                                    WHERE
                                                        IdDpo1 = '" . $IdPrelimReqDt . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        StatusDpo1 = 'd'
                                                    ");

                    if ($q3) {
                        $JumlahBerhasilQ3++;
                    }
                }
            }

            //echo 'JumlahBerhasilQ3 = ' . $JumlahBerhasilQ3 . '<br>';
            //echo 'TotalJumlahCheck = ' . $TotalJumlahCheck . '<br>';
            //echo 'JumlahTotalStatusA = ' . $JumlahTotalStatusA . '<br>';

            if ($JumlahBerhasilQ3 == $TotalJumlahCheck and $JumlahBerhasilQ3 == $JumlahTotalStatusA) {
                //input file berhasil
                ob_start();
                include "../../../View_HoPoDet.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Pengajuan Reimburse dengan no # ' . $IdPrelimReqHd . ' sebesar total Rp. ' . number_format($JumlahTotalKeluar, 2, ',', '.') . ' berhasil dibuat.',
                    'html' => $html
                );
            } else {
                for ($i = 1; $i <= $JumlahData; $i++) {
                    $IdPrelimReqDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqDt' . $i]));

                    if ($IdPrelimReqDt != '') {
                        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                tr_dpo_1
                                                            SET
                                                                StatusDpo1 = 'd',
                                                                IdDpoReimHd = null
                                                            WHERE
                                                                IdDpo1  = '" . $IdPrelimReqDt . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                StatusDpo1 = 'g'
                                                        ");
                    }
                }

                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_dpo_reim_hd
                                                    WHERE
                                                        IdDpoReimHd = '" . $IdPrelimReqHd . "' AND
                                                        TglReim = '" . date('Y-m-d') . "' AND
                                                        TotalReim = '" . $JumlahTotalKeluar . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        StatusDpoReimHd = 'a' AND
                                                        PengajuanBy = '" . $UserId . "' 
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali ',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_dpo_reim_hd
                                                    WHERE
                                                        IdDpoReimHd = '" . $IdPrelimReqHd . "' AND
                                                        TglReim = '" . date('Y-m-d') . "' AND
                                                        TotalReim = '" . $JumlahTotalKeluar . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        StatusDpoReimHd = 'a' AND
                                                        PengajuanBy = '" . $UserId . "' 
                                                ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan coba kembali ',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i>Ada status yang sudah berubah, Silahkan refresh browser anda dan ulangi kembali ',
        );
    }
} else {
    //belum ada yang dipilih
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Minimal pilih 1 data ',
    );
}

echo json_encode($response);
