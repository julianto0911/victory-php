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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/DateTigaDigit.php');

//default
$IdDisposalHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdDisposalHd']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$KetGl = 'ASD/' . $IdDisposalHd;

//content
$IdProjectOwner = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectOwner']));
$AccTglDisposal = mysqli_real_escape_string($koneksi, trim($_POST['a_AccTglDisposal']));


if ($IdDisposalHd) {
    //status 
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusDisposalHd,
                                        AccAction,
                                        DppFull,
                                        NilaiPpn,
                                        NetAmount,
                                        IdAssetProject,
                                        TglDisposal,
                                        IdPpn,
                                        DppLain
                                    FROM
                                        tr_asset_disposal_hd
                                    WHERE
                                        IdDisposalHd = '$IdDisposalHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusDisposalHd = $data_q1['StatusDisposalHd'];
    $AccAction = $data_q1['AccAction']; //1:sell; 2:penghapapusan
    $DppFull = $data_q1['DppFull'];
    $NilaiPpn = $data_q1['NilaiPpn'];
    $NetAmount = $data_q1['NetAmount'];
    $IdAssetProject = $data_q1['IdAssetProject'];
    $TglDisposal = $data_q1['TglDisposal'];
    $KetGlHdReal = 'Asset Disposal ' . $IdAssetProject;

    $IdPpn = $data_q1['IdPpn'];
    $DppLain = $data_q1['DppLain'];


    //=====> ambil IdSupplier
    $q7 = mysqli_query($koneksi, "SELECT
                                        IdSupplier
                                    from
                                        ms_asset_coa
                                    where
                                        Tipe = 'AssetDisposal' AND
                                        StatusAssetCoa = 'y'
                                ");
    $data_q7 = mysqli_fetch_assoc($q7);
    $IdSupplier = $data_q7['IdSupplier'];


    if ($StatusDisposalHd == 'd') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //====> NOMOR TRANSAKSI ASSET DISPOSAL
            $SetNoDoc = 'ASD';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(TransaksiNo) as maxid FROM  tr_asset_disposal_hd WHERE TransaksiNo LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $TransaksiNo = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


            //====> JURNAL NUMBER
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
            $IdGlHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

            //====> JOURNAL HEADER
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$TglDisposal', '$TransaksiNo', 'y', '$KetGlHdReal', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");

            //====> AMBIL JURNAL DRAFT
            $q1 = mysqli_query($koneksi, "SELECT
                                            tr_gl_draft_dt.KdCoaDetailDraftDt,
                                            tr_gl_draft_dt.IdProjectDraftDt,
                                            tr_gl_draft_dt.PosisiDraftDt,
                                            tr_gl_draft_dt.NilaiDraftDt,
                                            tr_gl_draft_dt.NoRefDraftDt,
                                            tr_gl_draft_dt.KetGlDraftDt,
                                            tr_gl_draft_dt.IdTaskHd
                                        FROM
                                            tr_gl_draft_hd
                                            JOIN tr_gl_draft_dt ON tr_gl_draft_hd.IdGlDraftHd = tr_gl_draft_dt.IdGlDraftHd
                                        WHERE
                                            tr_gl_draft_hd.StatusGlDraftHd = 'a' AND
                                            tr_gl_draft_hd.NoRef = '$KetGl' AND
                                            tr_gl_draft_hd.TipeTransaksi = 'ASD'
                                    ");
            $qGlDt = true;
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $KdCoaDetailDraftDt = $data_q1['KdCoaDetailDraftDt'];
                $IdProjectDraftDt = $data_q1['IdProjectDraftDt'];
                $PosisiDraftDt = $data_q1['PosisiDraftDt'];
                $NilaiDraftDt = $data_q1['NilaiDraftDt'];
                $NoRefDraftDt = $data_q1['NoRefDraftDt'];
                $KetGlDraftDt = $data_q1['KetGlDraftDt'];
                $IdTaskHd = $data_q1['IdTaskHd'];

                $query_qGlDt = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoaDetailDraftDt', '$IdProjectDraftDt', '$PosisiDraftDt', '$NilaiDraftDt', '$NoRefDraftDt', '$KetGlDraftDt', '$IdTaskHd')
                                            ");
                if (!$query_qGlDt) {
                    $qGlDt = false;
                    break;
                }
            }


            //====> UPDATE GL DRAFT
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_gl_draft_hd
                                            SET
                                                IdGlHd = '$IdGlHd',
                                                StatusGlDraftHd = 'b'
                                            WHERE
                                                NoRef = '$NoRefDraftDt' AND
                                                TipeTransaksi = 'ASD'
                                        ");

            //====> UPDATE tr_asset_disposal_hd d --> e
            if ($AccAction == '1') {
                $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_disposal_hd
                                            SET
                                                StatusDisposalHd = 'e',
                                                TransaksiNo = '$TransaksiNo'
                                            WHERE
                                                StatusDisposalHd = 'd' AND
                                                IdAssetProject = '$IdAssetProject' AND
                                                IdDisposalHd = '$IdDisposalHd'
                                        ");
            } else if ($AccAction == '2') {
                $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_disposal_hd
                                            SET
                                                StatusDisposalHd = 'f',
                                                TransaksiNo = '$TransaksiNo'
                                            WHERE
                                                StatusDisposalHd = 'd' AND
                                                IdAssetProject = '$IdAssetProject' AND
                                                IdDisposalHd = '$IdDisposalHd'
                                        ");
            }

            //=====> Update asset
            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_project_hd
                                            SET
                                                StatusAssetHd = 'x'
                                            WHERE
                                                StatusAssetHd = 'a' AND
                                                IdAssetProject = '$IdAssetProject'
                                        ");

            //=====> ass asset history
            $q5 = mysqli_query($koneksi, "INSERT INTO
                                                tr_history_asset
                                                (IdAssetProject, DescHistory)
                                                VALUES
                                                ('$IdAssetProject','ASD/$TransaksiNo')
                                            ");

            //======> Inflow
            if ($AccAction == 1) {
                $q6 = mysqli_query($koneksi, "INSERT INTO
                                            tr_invoice_inflow
                                            (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                            VALUES
                                            ('$TransaksiNo', '$NetAmount', 'a', '$IdProjectOwner', '$IdSupplier', '$UserId', now(), '$TransaksiNo', '$AccTglDisposal', '$AccTglDisposal', 'ASD')
                                    ");
            } else {
                $q6 = true;
            }

            //=====> tax
            if ($AccAction == '1' && $NilaiPpn > 0) {
                $q7 = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                            (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, PostingBy, PostingDate, Dpp, DppNilaiLain)
                                            VALUES
                                            ('0', '$AccTglDisposal', '$IdPpn', 'o', '$TransaksiNo', '$NilaiPpn', '0', '$TransaksiNo', 'a', '$UserId', now(), '$UserId', now(), '$DppFull', '$DppLain')
                                        ");
            } else {
                $q7 = true;
            }

            //===> task
            $q8 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'c',
                                                DoneBy = '$UserId',
                                                DoneDate = now()
                                            WHERE
                                                StatusTaskHd = 'b' AND
                                                NoTransaksi  = '$IdDisposalHd' AND
                                                TypeTransaksi = 'ASD'
                                            ");


            if ($qGlHd && $qGlDt && $q2 && $q3 && $q4 && $q5 && $q6 && $q7 && $q8) {
                mysqli_commit($koneksi);

                ob_start();
                include "Detail_Outstanding.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been Posted successfully.',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
