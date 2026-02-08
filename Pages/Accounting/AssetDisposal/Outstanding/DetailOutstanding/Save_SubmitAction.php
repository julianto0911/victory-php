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

//content
$BookValue = mysqli_real_escape_string($koneksi, trim($_POST['a_BookValue']));
$HargaPerolehan = mysqli_real_escape_string($koneksi, trim($_POST['a_HargaPerolehan']));
$IdProjectOwner = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectOwner']));
$Coa_AkumPenyusutan = mysqli_real_escape_string($koneksi, trim($_POST['a_Coa_AkumPenyusutan']));
$TotalAkumulasiPenyusutan = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalAkumulasiPenyusutan']));
$Coa_Aktiva = mysqli_real_escape_string($koneksi, trim($_POST['a_Coa_Aktiva']));
$AccTglDisposal = mysqli_real_escape_string($koneksi, trim($_POST['a_AccTglDisposal']));

/*
echo 'BookValue = ' . $BookValue . '<br>';
echo 'HargaPerolehan = ' . $HargaPerolehan . '<br>';
echo 'Coa_AkumPenyusutan = ' . $Coa_AkumPenyusutan . '<br>';
echo 'TotalAkumulasiPenyusutan = ' . $TotalAkumulasiPenyusutan . '<br>';
echo 'Coa_Aktiva = ' . $Coa_Aktiva . '<br>';
/*
action = 1 = sale
action = 1 = penghapusan
*/

if ($IdDisposalHd) {
    //status 
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusDisposalHd,
                                        AccAction,
                                        DppFull,
                                        NilaiPpn,
                                        NetAmount,
                                        IdAssetProject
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

    if ($StatusDisposalHd == 'c') {
        //ambil jurnal setting
        $q3 = mysqli_query($koneksi, "SELECT
                                            Disposal_Gain AS Coa_Gain,
                                            Disposal_Gain_Posision AS Pos_Gain,
                                            Disposal_Loss AS Coa_Loss,
                                            Disposal_Loss_Posision AS Pos_Loss,
                                            Piutang AS Coa_Piutang
                                        FROM
                                            ms_asset_coa
                                        WHERE
                                            Tipe = 'AssetDisposal' AND
                                            StatusAssetCoa = 'y'
                                    ");
        $data_q3 = mysqli_fetch_assoc($q3);
        $Coa_Gain = $data_q3['Coa_Gain'];
        $Pos_Gain = $data_q3['Pos_Gain'];
        $Coa_Loss = $data_q3['Coa_Loss'];
        $Pos_Loss = $data_q3['Pos_Loss'];
        $Coa_Piutang = $data_q3['Coa_Piutang'];
        $Coa_PpnKeluaran = '20004002';

        $KetGl = 'ASD/' . $IdDisposalHd;

        //UNTUNG RUGI
        //Jual untung
        if ($DppFull > $BookValue) {
            $HasilJual = 'Gain';
        }

        //jual rugi
        else if ($DppFull < $BookValue) {
            $HasilJual = 'Loss';
        }

        //impas
        else {
            $HasilJual = 'Impas';
        }

        if ($HasilJual == 'Loss') {
            $PosisiGainLoss = $Pos_Loss;
            $Coa_GainLoss_Pakai = $Coa_Loss;
            $HargaGainLoss = $BookValue - $DppFull;
        } else if ($HasilJual == 'Gain') {
            $PosisiGainLoss = $Pos_Gain;
            $Coa_GainLoss_Pakai = $Coa_Gain;
            $HargaGainLoss = $DppFull - $BookValue;
        }




        //Jurnal clasify
        if ($AccAction == '1') {
            $NmAction = 'Jual';
        }

        //penghapusan aset
        else  if ($AccAction == '2') {
            $NmAction = 'Hapus';
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_disposal_hd
                                            SET
                                                AccInputBy = '$UserId',
                                                AccInputDate = now(),
                                                StatusDisposalHd = 'd'
                                            WHERE
                                                StatusDisposalHd = 'c' AND
                                                IdDisposalHd  = '$IdDisposalHd'
                                        ");

            //Header Draft GL
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_draft_hd
                                                    (TglGlDraftHd, NoRef, AutoJurnal, KetGlDraftHd, StatusGlDraftHd, IdTaskHd, TipeTransaksi)
                                                    VALUES
                                                    ('$AccTglDisposal', '$KetGl', 'y', 'Asset Disposal $IdAssetProject', 'a', '0', 'ASD')
                                            ");
            $IdGlDraftHd = mysqli_insert_id($koneksi);

            //DRAFT GL JUAL
            if ($NmAction == 'Jual') {
                //PIUTANG
                $qDt_1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_draft_dt
                                                    (IdGlDraftHd, KdCoaDetailDraftDt, IdProjectDraftDt, PosisiDraftDt, NilaiDraftDt, NoRefDraftDt, KetGlDraftDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlDraftHd','$Coa_Piutang','$IdProjectOwner','D','$NetAmount','$KetGl','Asset Disposal $IdAssetProject','0')
                                                ");

                //AKUM PENYUSUTAN
                $qDt_2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_draft_dt
                                                    (IdGlDraftHd, KdCoaDetailDraftDt, IdProjectDraftDt, PosisiDraftDt, NilaiDraftDt, NoRefDraftDt, KetGlDraftDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlDraftHd','$Coa_AkumPenyusutan','$IdProjectOwner','D','$TotalAkumulasiPenyusutan','$KetGl','Asset Disposal $IdAssetProject','0')
                                                ");

                //GAIN LOSS


                if ($HasilJual != 'Impas') {
                    $qDt_3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_draft_dt
                                                    (IdGlDraftHd, KdCoaDetailDraftDt, IdProjectDraftDt, PosisiDraftDt, NilaiDraftDt, NoRefDraftDt, KetGlDraftDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlDraftHd','$Coa_GainLoss_Pakai','$IdProjectOwner','$PosisiGainLoss','$HargaGainLoss','$KetGl','Asset Disposal $IdAssetProject','0')
                                                ");
                } else {
                    $qDt_3 = true;
                }

                //Asset tetap aktiva
                $qDt_4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_draft_dt
                                                    (IdGlDraftHd, KdCoaDetailDraftDt, IdProjectDraftDt, PosisiDraftDt, NilaiDraftDt, NoRefDraftDt, KetGlDraftDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlDraftHd','$Coa_Aktiva','$IdProjectOwner','C','$HargaPerolehan','$KetGl','Asset Disposal $IdAssetProject','0')
                                                ");

                //PPN
                if ($NilaiPpn > 0) {
                    $qDt_5 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_draft_dt
                                                    (IdGlDraftHd, KdCoaDetailDraftDt, IdProjectDraftDt, PosisiDraftDt, NilaiDraftDt, NoRefDraftDt, KetGlDraftDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlDraftHd','$Coa_PpnKeluaran','$IdProjectOwner','C','$NilaiPpn','$KetGl','Asset Disposal $IdAssetProject','0')
                                                ");
                } else {
                    $qDt_5 = true;
                }
            }

            //DRAFT GL HAPUS ASSET
            if ($NmAction == 'Hapus') {

                //PIUNTNAG
                $qDt_1 = true;

                //AKUM PENYUSUTAN
                $qDt_2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_draft_dt
                                                    (IdGlDraftHd, KdCoaDetailDraftDt, IdProjectDraftDt, PosisiDraftDt, NilaiDraftDt, NoRefDraftDt, KetGlDraftDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlDraftHd','$Coa_AkumPenyusutan','$IdProjectOwner','D','$TotalAkumulasiPenyusutan','$KetGl','Asset Disposal $IdAssetProject','0')
                                                ");

                //GAIN LOSS
                if ($HasilJual != 'Impas') {
                    $qDt_3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_draft_dt
                                                        (IdGlDraftHd, KdCoaDetailDraftDt, IdProjectDraftDt, PosisiDraftDt, NilaiDraftDt, NoRefDraftDt, KetGlDraftDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlDraftHd','$Coa_GainLoss_Pakai','$IdProjectOwner','$PosisiGainLoss','$HargaGainLoss','$KetGl','Asset Disposal $IdAssetProject','0')
                                                    ");
                } else {
                    $qDt_3 = true;
                }

                //Asset tetap aktiva
                $qDt_4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_draft_dt
                                                    (IdGlDraftHd, KdCoaDetailDraftDt, IdProjectDraftDt, PosisiDraftDt, NilaiDraftDt, NoRefDraftDt, KetGlDraftDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlDraftHd','$Coa_Aktiva','$IdProjectOwner','C','$HargaPerolehan','$KetGl','Asset Disposal $IdAssetProject','0')
                                                ");

                //PPN
                $qDt_5 = true;
            }


            /*
            echo 'q2 = ' . $q2 . '<br>';
            echo 'qGlHd = ' . $qGlHd . '<br>';
            echo 'qDt_1 = ' . $qDt_1 . '<br>';
            echo 'qDt_2 = ' . $qDt_2 . '<br>';
            echo 'qDt_3 = ' . $qDt_3 . '<br>';
            echo 'qDt_4 = ' . $qDt_4 . '<br>';


            echo 'NmAction =' . $NmAction . '<br>';
            echo 'HasilJual =' . $HasilJual . '<br>';

            echo 'AccAction = ' . $AccAction . '<br>';
            */

            if ($q2 && $qGlHd && $qDt_1 && $qDt_2 && $qDt_3 && $qDt_4  && $qDt_5) {
                mysqli_commit($koneksi);

                ob_start();
                include "Detail_Outstanding.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been submitted successfully.',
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
