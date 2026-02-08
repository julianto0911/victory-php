<?php
//====== SETTING PPO
$KetHd_FormSps = 'Pembayaran Prelim';
$IdMsCashBank_FormSps = 3; //dari table ms_cashbank

//====== INSERT tr_cashbank_dt
$q4 = mysqli_query($koneksi, "INSERT INTO 
                                    tr_cashbank_dt
                                    (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                    VALUES
                                    ('" . $IdTrCashBankHd . "','" . $IdMsCashBank_FormSps . "','" . $TotalInvTagihanSatuan . "','" . $KetHd_FormSps . "','" . $NoId_FormAddPay . "')
                                ");

if ($q4) {
    $BerhasilGelondong = 0;


    //====== MENGAMBIL DATA DETAIL prelim
    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_finance_invtagihan.StatusFinInvTag,
                                        tr_finance_invtagihan.IdProject AS IdProjectGeneral,
                                        tr_finance_invtagihan.IdTransaksi AS IdTransaksiGeneral,
                                        tr_task_hd.NoTransaksi AS NoTransaksiFromTask,
                                        tr_prelim_payment.IdPrelimPayment AS IdPaymentGeneral,
                                        tr_finance_invtagihan.IdTaskHd AS IdTaskGeneral,
                                        tr_prelim_payment.TipePembayaran AS TipePembayaranGeneral,
                                        tr_finance_invtagihan.IdFinInvTag,
                                        tr_prelim_payment.IdPrelimHd AS IdSpkSubkonHdGeneral,
                                        tr_prelim_payment.TagihanPph AS TagihanPphGeneral,
                                        tr_finance_invtagihan.InvNo AS InvNoGeneral
                                    FROM
                                        tr_finance_invtagihan,
                                        tr_task_hd,
                                        tr_prelim_payment
                                    WHERE
                                        tr_finance_invtagihan.IdVoucherHd  = '" . $NoId_FormAddPay . "' AND
                                        tr_finance_invtagihan.IdTaskHd = tr_task_hd.IdTaskHd AND
                                        tr_finance_invtagihan.IdTaskHd = tr_prelim_payment.IdTaskHd and
                                        tr_finance_invtagihan.StatusFinInvTag = 'c'
                                    ");
    $JumlahDataDetail = mysqli_num_rows($q2);

    while ($data_q2 = mysqli_fetch_assoc($q2)) {
        $IdFinInvTag = $data_q2['IdFinInvTag'];
        $IdPaymentGeneral = $data_q2['IdPaymentGeneral'];
        $IdTaskGeneral = $data_q2['IdTaskGeneral'];
        $IdSpkSubkonHdGeneral = $data_q2['IdSpkSubkonHdGeneral']; //ppo
        $TipePembayaranGeneral = $data_q2['TipePembayaranGeneral'];
        $TagihanPphGeneral = $data_q2['TagihanPphGeneral'];
        $InvNoGeneral = $data_q2['InvNoGeneral'];
        $IdProjectGeneral  = $data_q2['IdProjectGeneral'];
        $IdTransaksiGeneral = $data_q2['IdTransaksiGeneral'];


        //====== mengbubah status tr_prelim_payment c --> d
        $q5 = mysqli_query($koneksi, "UPDATE
                                            tr_prelim_payment
                                        SET
                                            StatusPrelimPay = 'd',
                                            ApproveBy = '" . $UserId . "',
                                            ApproveDate = now(),
                                            NoReffBayar = '" . $NoRefCashBank_FormSps . "'
                                        WHERE
                                            StatusPrelimPay = 'c' AND
                                            IdPrelimPayment = '" . $IdPaymentGeneral . "'
                                        ");

        //===== merubah status tr_task_hd  b --> c
        $q6 = mysqli_query($koneksi, "UPDATE
                                            tr_task_hd
                                        SET
                                            StatusTaskHd = 'c',
                                            DoneBy = '" . $UserId . "',
                                            DoneDate = now()
                                        WHERE
                                            StatusTaskHd = 'b' AND
                                            IdTaskHd = '" . $IdTaskGeneral . "'
                                        ");

        //===== tr_finance_invtagihan c --> d
        $q7 = mysqli_query($koneksi, "UPDATE
                                            tr_finance_invtagihan
                                        SET
                                            StatusFinInvTag = 'd',
                                            PaidBy = '" . $UserId . "',
                                            PaidDate = now()
                                        WHERE
                                            StatusFinInvTag = 'c' AND
                                            IdFinInvTag  = '" . $IdFinInvTag . "'
                                    ");

        //===== tr_prelim_request_hd b -->e
        $q8 = mysqli_query($koneksi, "UPDATE
                                        tr_prelim_request_hd
                                    SET
                                        StatusPrelimReqHd = 'e',
                                        PostingReimBy = '" . $UserId . "',
                                        PostingReimDate = now()
                                    WHERE
                                        IdPrelimReqHd = '" . $IdTransaksiGeneral . "' AND
                                        StatusPrelimReqHd = 'b' AND
                                        IdProject = '" . $IdProjectGeneral . "'
                                    ");

        //close tr_prelim
        //menga,mbil type pembayararan
        if ($TipePembayaranGeneral == 2) {
            //reimburse
            $q10 = mysqli_query($koneksi, "SELECT
                                                StatusTrPrelim AS Status_tr_prelim
                                            FROM
                                                tr_prelim
                                            WHERE
                                                IdPrelimReqHd = '" . $IdSpkSubkonHdGeneral . "'
                                            ");
            $data_q10 = mysqli_fetch_assoc($q10);
            $Status_tr_prelim = $data_q10['Status_tr_prelim'];

            if ($Status_tr_prelim == 'g') {
                $q9 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim
                                                SET
                                                    StatusTrPrelim = 'h'
                                                WHERE
                                                    StatusTrPrelim = 'g' AND
                                                    IdPrelimReqHd = '" . $IdSpkSubkonHdGeneral . "'
                                            ");
            } else {
                $q9 = true;
            }
        } else {
            $q9 = true;
        }



        if ($q5 and $q6 and $q7 and $q8 and $q9) {
            $BerhasilGelondong++;
        } else {
            //gagal q5 q6 q7 q8
            $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                            tr_prelim_payment
                                        SET
                                            StatusPrelimPay = 'c',
                                            ApproveBy = null,
                                            ApproveDate = null,
                                            NoReffBayar =  null
                                        WHERE
                                            StatusPrelimPay = 'd' AND
                                            IdPrelimPayment = '" . $IdPaymentGeneral . "' 
                                        ");

            $gagal_q6 = mysqli_query($koneksi, "UPDATE
                                            tr_task_hd
                                        SET
                                            StatusTaskHd = 'b',
                                            DoneBy = null,
                                            DoneDate = null
                                        WHERE
                                            StatusTaskHd = 'c' AND
                                            IdTaskHd = '" . $IdTaskGeneral . "'
                                        ");

            $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                            tr_finance_invtagihan
                                        SET
                                            StatusFinInvTag = 'c',
                                            PaidBy = null,
                                            PaidDate = null
                                        WHERE
                                            StatusFinInvTag = 'd' AND
                                            IdFinInvTag  = '" . $IdFinInvTag . "'
                                    ");

            $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                            tr_prelim_request_hd
                                        SET
                                            StatusPrelimReqHd = 'b',
                                            PostingReimBy = null,
                                            PostingReimDate = null
                                        WHERE
                                            IdPrelimReqHd = '" . $IdTransaksiGeneral . "' AND
                                            StatusPrelimReqHd = 'e' AND
                                            IdProject = '" . $IdProjectGeneral . "' AND
                                            InvNo = '" . $InvNoGeneral . "'
                                        ");

            if ($TipePembayaranGeneral == 2) {
                //reimburse
                if ($Status_tr_prelim == 'h') {
                    //closing
                    $gagal_q9 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim
                                                SET
                                                    StatusTrPrelim = 'g'
                                                WHERE
                                                    StatusTrPrelim = 'h' AND
                                                    IdPrelimReqHd = '" . $IdSpkSubkonHdGeneral . "'
                                            ");
                }
            }
        }
    }

    //echo 'IdSpkSubkonHdGeneral = ' . $IdSpkSubkonHdGeneral . '<br>';
    //echo 'Status_tr_prelim = ' . $Status_tr_prelim . '<br>';
    //echo 'NoId_FormAddPay = ' . $NoId_FormAddPay . '<br>';
    //echo 'TipePembayaranGeneral = ' . $TipePembayaranGeneral . '<br>';
    //echo 'BerhasilGelondong = ' . $BerhasilGelondong . '<br>';
    //echo 'JumlahDataDetail = ' . $JumlahDataDetail . '<br>';

    if ($BerhasilGelondong == $JumlahDataDetail) {
        //jurnal
        include '../../AccJournal/Finance_Payment_PPO.php';
    } else {
    }


    //echo 'JumlahDataDetail = ' . $JumlahDataDetail . '<br>';
} else {
    //gagal q4
    $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                            tr_cashbank_dt
                                        WHERE
                                            IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                            IdMsCashBank = '" . $IdMsCashBank_FormSps . "' AND
                                            TotalDt = '" . $TotalInvTagihanSatuan . "' AND
                                            KetDt = '" . $KetHd_FormSps . "' AND
                                            NoRefDt = '" . $NoId_FormAddPay . "' 
                                        ");

    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM  
                                                    tr_cashbank_hd
                                                WHERE
                                                    IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                    TglCashBank = '" . date('Y-m-d') . "' AND
                                                    TypeCashBank = '" . $CashBank_FormSps . "' AND
                                                    IdMasukDana = '" . $IdMasukDana_FormSps . "' AND
                                                    KeluarMasuk = 'o' AND
                                                    IdReferensi = '" . $IdVoucherHd . "' AND
                                                    TotalCashBank = '" . ($TotalInv_FormAddPay + $BiayaBank_FormSps) . "' AND
                                                    NoReferensi = '" . $NoRefCashBank_FormSps . "' AND
                                                    StatusCashBank = 'a' AND
                                                    KetHd = '" . $KetHd_FormSps . "' AND
                                                    IdProject = '0' AND
                                                    IdLawanTransaksi = '" . $IdPayee_FormAddPay . "' AND
                                                    TypeTransaksi = '0' AND
                                                    LastUpdateBy = '" . $UserId . "'
                                            ");
    if ($BiayaBank_FormSps > 0) {
        $gagal_q4BB = mysqli_query($koneksi, "DELETE FROM
                                                            tr_cashbank_dt
                                                        WHERE
                                                            IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                                            IdMsCashBank = '" . $IdMsCashBank_Biayabank_FormSps . "' AND
                                                            TotalDt = '" . $BiayaBank_FormSps . "' AND
                                                            KetDt = '" . $KetHd_FormSps . "' AND
                                                            NoRefDt = '" . $NoId_FormAddPay . "' 
                                                    ");
    }

    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (q4)!',
    );
}
