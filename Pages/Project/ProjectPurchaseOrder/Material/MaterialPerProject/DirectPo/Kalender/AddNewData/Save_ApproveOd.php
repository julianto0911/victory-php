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


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdPrelim1 = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1']));
$TglDoc  = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));

$NoRef = 'VUK/DPO/' . $IdProject . '/' . $IdPrelimTgl;

//cek status tr_prelim == c
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusDpo1
                                FROM
                                    tr_dpo_1
                                WHERE
                                    IdDpo1 = '" . $IdPrelimTgl . "' AND
                                    IdProject = '" . $IdProject . "'
                                ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusTrPrelim = $data_q1['StatusDpo1'];

if ($StatusTrPrelim == 'c') {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);
    try {
        //INSERT STOCK CARD
        $q20 = mysqli_query($koneksi, "SELECT
                                        tr_dpo_3.IdDpo3,
                                        tr_dpo_3.IdBarang,
                                        tr_dpo_3.NilaiDpp,
                                        tr_dpo_3.Qty,
                                        tr_dpo_3.SubtotalDpp,
                                        tr_dpo_3.IdPpn,
                                        tr_dpo_3.IdPph,
                                        tr_dpo_3.NilaiPpn,
                                        tr_dpo_3.NilaiPph,
                                        tr_dpo_1.Total AS TotalKeluar
                                    FROM
                                        tr_dpo_1,
                                        tr_dpo_2,
                                        tr_dpo_3
                                    WHERE
                                        tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1 AND
                                        tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2  AND
                                        tr_dpo_1.IdDpo1 = '$IdPrelimTgl' AND
                                        tr_dpo_1.StatusDpo1 = 'c' AND
                                        tr_dpo_1.IdProject = '$IdProject' AND
                                        tr_dpo_3.StatusDpo3 = 'a' AND
                                        tr_dpo_2.StatusDpo2 = 'a'
                                    ");
        $JumlahQ20 = mysqli_num_rows($q20);
        $BerhasilQ21 = true;

        $Gt_Dpp = 0;
        $Gt_Ppn = 0;
        $Gt_Pph = 0;

        while ($data_q20 = mysqli_fetch_assoc($q20)) {
            $IdDpo3 = $data_q20['IdDpo3'];
            $IdBarang = $data_q20['IdBarang'];
            $NilaiDpp = $data_q20['NilaiDpp'];
            $Qty = $data_q20['Qty'];
            $SubtotalDpp = $data_q20['SubtotalDpp'];

            $Gt_Dpp = $Gt_Dpp + $SubtotalDpp;

            $IdPpn = $data_q20['IdPpn'];
            $IdPph = $data_q20['IdPph'];
            $NilaiPpn = $data_q20['NilaiPpn'];
            $NilaiPph = $data_q20['NilaiPph'];

            $NoRefStockcard = 'VUK/DPO/' . $IdProject . '/' . $IdDpo3;

            //untuk jurmnal
            $TotalKeluar  = $data_q20['TotalKeluar'];
            if ($IdPpn != 100) {
                $Gt_Ppn = $Gt_Ppn +  $NilaiPpn;
            }
            if ($IdPph != 101) {
                $Gt_Pph = $Gt_Pph +  $NilaiPph;
            }

            $q21 = mysqli_query($koneksi, "INSERT INTO
                                            rpt_stockcard
                                            (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty, LastUpdateBy, lastUpdateDate, Adjustment, IdOwner)
                                        VALUES
                                            ('" . date('Y-m-d') . "','$IdBarang','$IdProject','i','$Qty','$NilaiDpp','y','$NoRefStockcard','$Qty','$UserId',now(), 'n', '$IdProject')
                                ");

            if (!$q21) {
                $BerhasilQ21 = false;
                break;
            }
        }


        //JOURNAL
        //Jurnal Setting
        $Coa_Persediaan = '10007000';
        $Coa_PpnMasukan = '10009100';
        $Coa_Pph = '10009101';
        $Coa_GrIr = '10007999';

        $SetNoDoc = 'TGL';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdTrJurnalHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //HEADER
        $q30 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                            VALUES
                                                ('" . $IdTrJurnalHd . "','" . date('Y-m-d') . "', '" . $NoRef . "', 'y', 'Good Receiving', 'c', '" . $UserId . "', now(), 0)
                                    ");

        //PERSEDIAAN
        $q31 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('" . $IdTrJurnalHd . "','" . $Coa_Persediaan . "','" . $IdProject . "','D','" . $Gt_Dpp . "','" . $NoRef . "','Good Reveiving',0)
                                        ");

        //PPN
        if ($Gt_Ppn > 0) {
            //ada ppn
            $q32 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdTrJurnalHd . "','" . $Coa_PpnMasukan . "','" . $IdProject . "','D','" . $Gt_Ppn . "','" . $NoRef . "','Good Reveiving',0)
                                            ");
        } else {
            $q32 = true;
        }

        //PPH
        if ($Gt_Pph != 0) {
            //ada ppn
            $q33 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdTrJurnalHd . "','" . $Coa_Pph . "','" . $IdProject . "','D','" . ($Gt_Pph) . "','" . $NoRef . "','Good Reveiving',0)
                                            ");
        } else {
            $q33 = true;
        }

        //GR IR
        $q34 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('" . $IdTrJurnalHd . "','" . $Coa_GrIr . "','" . $IdProject . "','C','" . $TotalKeluar . "','" . $NoRef . "','Good Reveiving',0)
                                        ");

        $q4 = mysqli_query($koneksi, "UPDATE
                                            tr_dpo_1
                                        SET
                                            StatusDpo1 = 'd',
                                            ApproveBy = '" . $UserId . "',
                                            ApproveDate = now()
                                        WHERE
                                            StatusDpo1 = 'c' AND
                                            IdDpo1  = '" . $IdPrelimTgl . "' AND
                                            IdProject = '" . $IdProject . "'
                                        ");

        if ($BerhasilQ21 && $q30 && $q31 && $q32 && $q33 && $q34 && $q4) {
            mysqli_commit($koneksi);
            ob_start();
            include "View_AddHarian.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        Pembelian langsung harian tanggal ' . DateToIndo($TglDoc) . ' berhasil diapprove.',
                'html' => $html
            );
        } else {
            mysqli_rollback($koneksi);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
            );
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> reject gagal karena status sudah berubah, Silahkan refresh browser anda',
    );
}


echo json_encode($response);
