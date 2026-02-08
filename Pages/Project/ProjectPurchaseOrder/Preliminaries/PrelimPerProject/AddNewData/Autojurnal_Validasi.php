<?php
//setting
$KdCoaPpnMasukan = '10010000';
$KdCoaPph = '20004001';

//mengambil coa kas kecil
$q5 = mysqli_query($koneksi, "SELECT
                                    KdCoaDetail AS KdCoaDetail_PC
                                FROM
                                    ms_kas
                                WHERE
                                    IdProject = '" . $IdProject . "' AND
                                    PosisiKas = 'branch' AND
                                    StatusMsKas = 'y' 
                            ");
$data_q5 = mysqli_fetch_assoc($q5);
$KdCoaDetail_PC = $data_q5['KdCoaDetail_PC'];

//NOMOR JURNAL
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
$IdGlHd  = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

//echo 'IdProject = ' . $IdProject . '<br>';
//echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';
//echo 'KdCoaDetail_PC = ' . $KdCoaDetail_PC . '<br>';


//MEMBUAT JURNAL HEADER
$Q_GlHd = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_hd
                                        (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                        VALUES
                                        ('" . $IdGlHd . "', '" . $TglDoc . "', '" . $IdVoucherHd . "', 'y', '" . $IdTrCashBankHd . "', 'c', '" . $UserId . "', now(), '" . $IdTaskHdDetailKalender . "')
                                    ");

if ($Q_GlHd) {
    $Gt_PcKeluar = 0;
    $Gt_BerhasilJurnal_Dt = 0;
    $q4 = mysqli_query($koneksi, "SELECT
                                    tr_prelim_1.IdPrelim1,
                                    tr_prelim_request_dt.IdPrelimReqDt,
                                    ms_project_prelim.KdCoaDetail AS KdCoa_Biaya,
                                    tr_prelim_request_dt.NilaiDpp,
                                    tr_prelim_request_dt.NilaiPpn,
                                    tr_prelim_request_dt.NilaiPph
                                FROM
                                    tr_prelim,
                                    tr_prelim_1,
                                    tr_prelim_request_dt,
                                    ms_project_prelim
                                WHERE
                                    tr_prelim.IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                    tr_prelim.IdProject = '" . $IdProject . "' AND
                                    tr_prelim.StatusTrPrelim = 'f' AND
                                    tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl AND
                                    tr_prelim_1.StatusPrelim1 = 'a' AND
                                    tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1 AND
                                    tr_prelim_request_dt.StatusPrelimReq = 'a' AND
                                    ms_project_prelim.IdMsPrelim = tr_prelim_request_dt.IdMsPrelim
                            ");
    while ($data_q4 = mysqli_fetch_assoc($q4)) {
        $IdPrelim1 = $data_q4['IdPrelim1'];
        $IdPrelimReqDt = $data_q4['IdPrelimReqDt'];
        $KdCoa_Biaya = $data_q4['KdCoa_Biaya'];
        $NilaiDpp = $data_q4['NilaiDpp'];
        $NilaiPpn = $data_q4['NilaiPpn'];
        $NilaiPph = $data_q4['NilaiPph'];

        $NilaiPphPlus = 0 - $NilaiPph;

        //jurnal biaya DPP
        $Q_GlDt_D = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('" . $IdGlHd . "', '" . $KdCoa_Biaya . "', '" . $IdProject . "', 'D', '" . $NilaiDpp . "', 'IdPrelim1/$IdPrelim1', 'DPP', '" . $IdTaskHdDetailKalender . "')
                                            ");

        //jurnal PPN
        if ($NilaiPpn > 0) {
            $Q_GlDt_D_Ppn = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdGlHd . "', '" . $KdCoaPpnMasukan . "', '" . $IdProject . "', 'D', '" . $NilaiPpn . "', 'IdPrelim1/$IdPrelim1', 'PPN', '" . $IdTaskHdDetailKalender . "')
                                                ");
        }

        //jurnal PPH
        if ($NilaiPph < 0) {
            $Q_GlDt_C_Pph = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdGlHd . "', '" . $KdCoaPph . "', '" . $IdProject . "', 'C', '" . $NilaiPphPlus . "', 'IdPrelim1/$IdPrelim1', 'PPH', '" . $IdTaskHdDetailKalender . "')
                                                ");
        }

        //total bayar
        $TotalPcKeluar = $NilaiDpp + $NilaiPpn + $NilaiPph;
        $Gt_PcKeluar = $Gt_PcKeluar + $TotalPcKeluar;
    }

    //jurnal PC keluar
    $Q_GlDt_C_Pc = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdGlHd . "', '" . $KdCoaDetail_PC . "', '" . $IdProject . "', 'C', '" . $Gt_PcKeluar . "', 'IdPrelimTgl/$IdPrelimTgl', 'All Pc Out', '" . $IdTaskHdDetailKalender . "')
                                                ");



    if ($Q_GlDt_C_Pc) {
        ob_start();
        include "View_AddHarian.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Posting validasi untuk proyek ' . $NmProject . 'untuk tanggal ' . $TglDocKata . ' berhasil di approve.',
            'html' => $html
        );
    } else {
        $G_GlDt = mysqli_query($koneksi, "DELETE FROM
                                                tr_gl_dt
                                            WHERE
                                                IdGlHd = '" . $IdGlHd . "' AND
                                                IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                        ");
        //gagal jurnal HD
        $G_GlHd = mysqli_query($koneksi, "DELETE FROM tr_gl_hd
                                                WHERE
                                                    IdGlHd = '" . $IdGlHd . "' AND
                                                    IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                            ");

        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'b'
                                            WHERE
                                                StatusTaskHd = 'c' AND
                                                IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                            ");

        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                tr_prelim
                                            SET
                                                StatusTrPrelim = 'e',
                                                PostValidateBy = null,
                                                PostValidateDate = null
                                            WHERE
                                                StatusTrPrelim = 'f' AND
                                                IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                IdProject = '" . $IdProject . "'
                                            ");
        $gagal_q12 = mysqli_query($koneksi, "DELETE FROM 
                                            tr_finance_voucher_hd
                                        WHERE
                                            IdVoucherHd = '" . $IdVoucherHd . "' AND
                                            IdSupplier '" . $IdSupplier . "' AND
                                            DateVoucherHd '" . $TglDoc . "' AND
                                            StatusVoucherHd 'b' AND
                                            InputBy '" . $UserId . "' AND
                                            TypeVoucher '2' 
                                        ");
        $gagal_q10 = mysqli_query($koneksi, "DELETE FROM 
                                            tr_finance_invtagihan
                                        WHERE
                                            IdTransaksi = 'IdPrelimTgl/" . $IdPrelimTgl . "' AND
                                            InvNo = 'PPOPC' AND
                                            InvDate  = '" . $TglDoc . "' AND
                                            TotalInv = '" . $TotalRupiahPengajuan . "' AND
                                            InputBy = '" . $UserId . "' AND
                                            StatusFinInvTag = 'd' AND
                                            IdTaskHd = '" . $IdTaskHdDetailKalender . "' AND
                                            IdSupplier = '" . $IdSupplier . "' AND
                                            IdProject = '" . $IdProject . "' AND
                                            IdVoucherHd = '" . $IdVoucherHd . "' 
                                    ");
        $gagal_q14 = mysqli_query($koneksi, "DELETE FROM 
                                    tr_cashbank_hd
                                WHERE
                                    IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                    TglCashBank = '" . $TglDoc . "' AND
                                    TypeCashBank = 'kas' AND
                                    IdMasukDana = '" . $IdMsKas . "' AND
                                    IdReferensi = '" . $IdVoucherHd . "' AND
                                    TotalCashBank = '" . $TotalRupiahPengajuan . "' AND
                                    IdProject = '" . $IdProject . "' AND
                                    StatusCashBank = 'a'
                                ");
        $gagal_q13 = mysqli_query($koneksi, "DELETE FROM 
                                tr_cashbank_dt
                            WHERE
                                IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                IdMsCashBank = '" . $IdMsCashBank . "' AND
                                TotalDt = '" . $TotalRupiahPengajuan . "' AND
                                KetDt = 'Pembayaran biaya dari pettycash' AND
                                NoRefDt = '" . $IdVoucherHd . "'                                 
                        ");

        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali3',
        );
    }
} else {
    //gagal jurnal HD
    $G_GlHd = mysqli_query($koneksi, "DELETE FROM tr_gl_hd
                                        WHERE
                                            IdGlHd = '" . $IdGlHd . "' AND
                                            IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                    ");

    $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                            tr_task_hd
                                        SET
                                            StatusTaskHd = 'b'
                                        WHERE
                                            StatusTaskHd = 'c' AND
                                            IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                        ");

    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                            tr_prelim
                                        SET
                                            StatusTrPrelim = 'e',
                                            PostValidateBy = null,
                                            PostValidateDate = null
                                        WHERE
                                            StatusTrPrelim = 'f' AND
                                            IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                            IdProject = '" . $IdProject . "'
                                        ");
    $gagal_q12 = mysqli_query($koneksi, "DELETE FROM 
                                        tr_finance_voucher_hd
                                    WHERE
                                        IdVoucherHd = '" . $IdVoucherHd . "' AND
                                        IdSupplier '" . $IdSupplier . "' AND
                                        DateVoucherHd '" . $TglDoc . "' AND
                                        StatusVoucherHd 'b' AND
                                        InputBy '" . $UserId . "' AND
                                        TypeVoucher '2' 
                                    ");
    $gagal_q10 = mysqli_query($koneksi, "DELETE FROM 
                                        tr_finance_invtagihan
                                    WHERE
                                        IdTransaksi = 'IdPrelimTgl/" . $IdPrelimTgl . "' AND
                                        InvNo = 'PPOPC' AND
                                        InvDate  = '" . $TglDoc . "' AND
                                        TotalInv = '" . $TotalRupiahPengajuan . "' AND
                                        InputBy = '" . $UserId . "' AND
                                        StatusFinInvTag = 'd' AND
                                        IdTaskHd = '" . $IdTaskHdDetailKalender . "' AND
                                        IdSupplier = '" . $IdSupplier . "' AND
                                        IdProject = '" . $IdProject . "' AND
                                        IdVoucherHd = '" . $IdVoucherHd . "' 
                                ");
    $gagal_q14 = mysqli_query($koneksi, "DELETE FROM 
                                tr_cashbank_hd
                            WHERE
                                IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                TglCashBank = '" . $TglDoc . "' AND
                                TypeCashBank = 'kas' AND
                                IdMasukDana = '" . $IdMsKas . "' AND
                                IdReferensi = '" . $IdVoucherHd . "' AND
                                TotalCashBank = '" . $TotalRupiahPengajuan . "' AND
                                IdProject = '" . $IdProject . "' AND
                                StatusCashBank = 'a'
                            ");
    $gagal_q13 = mysqli_query($koneksi, "DELETE FROM 
                            tr_cashbank_dt
                        WHERE
                            IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                            IdMsCashBank = '" . $IdMsCashBank . "' AND
                            TotalDt = '" . $TotalRupiahPengajuan . "' AND
                            KetDt = 'Pembayaran biaya dari pettycash' AND
                            NoRefDt = '" . $IdVoucherHd . "'                                 
                    ");
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali',
    );
}
