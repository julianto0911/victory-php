<?php
//====== SETTING SPS
$KetHd_FormSps = 'Pembayaran Subkontraktor';
$IdMsCashBank_FormSps = 7; //dari table ms_cashbank

//====== INSERT tr_cashbank_dt
$q4 = mysqli_query($koneksi, "INSERT INTO 
                                    tr_cashbank_dt
                                    (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                    VALUES
                                    ('" . $IdTrCashBankHd . "','" . $IdMsCashBank_FormSps . "','" . $TotalInvTagihanSatuan . "','" . $KetHd_FormSps . "','" . $NoId_FormAddPay . "')
                                ");

if ($q4) {
    $BerhasilGelondong = 0;

    //====== MENGAMBIL DATA DETAIL SUBKON
    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_finance_invtagihan.StatusFinInvTag,
                                        tr_finance_invtagihan.IdProject,
                                        tr_finance_invtagihan.IdTransaksi,
                                        tr_task_hd.NoTransaksi AS NoTransaksiFromTask,
                                        tr_subkon_payment.IdSubkonPayment AS IdPaymentGeneral,
                                        tr_finance_invtagihan.IdTaskHd AS IdTaskGeneral,
                                        tr_subkon_payment.TipePembayaran AS TipePembayaranGeneral,
                                        tr_finance_invtagihan.IdFinInvTag,
                                        tr_subkon_payment.IdSpkSubkonHd AS IdSpkSubkonHdGeneral,
                                        tr_subkon_payment.TagihanPph AS TagihanPphGeneral,
                                        tr_finance_invtagihan.InvNo AS InvNoGeneral
                                    FROM
                                        tr_finance_invtagihan,
                                        tr_task_hd,
                                        tr_subkon_payment
                                    WHERE
                                        tr_finance_invtagihan.IdVoucherHd  = '" . $NoId_FormAddPay . "' AND
                                        tr_finance_invtagihan.IdTaskHd = tr_task_hd.IdTaskHd AND
                                        tr_finance_invtagihan.IdTaskHd = tr_subkon_payment.IdTaskHd and
                                        tr_finance_invtagihan.StatusFinInvTag = 'c'
                                    ");
    $JumlahDataDetail = mysqli_num_rows($q2);


    while ($data_q2 = mysqli_fetch_assoc($q2)) {
        $IdFinInvTag = $data_q2['IdFinInvTag'];
        $IdPaymentGeneral = $data_q2['IdPaymentGeneral'];
        $IdTaskGeneral = $data_q2['IdTaskGeneral'];
        $IdSpkSubkonHdGeneral = $data_q2['IdSpkSubkonHdGeneral'];
        $TipePembayaranGeneral = $data_q2['TipePembayaranGeneral'];
        $TagihanPphGeneral = $data_q2['TagihanPphGeneral'];
        $InvNoGeneral = $data_q2['InvNoGeneral'];

        //====== mengbubah status tr_subkon_payment c --> d
        $q5 = mysqli_query($koneksi, "UPDATE
                                            tr_subkon_payment
                                        SET
                                            StatusSubPay = 'd',
                                            ApproveBy = '" . $UserId . "',
                                            ApproveDate = now(),
                                            NoReffBayar = '" . $NoRefCashBank_FormSps . "'
                                        WHERE
                                            StatusSubPay = 'c' AND
                                            IdSubkonPayment = '" . $IdPaymentGeneral . "' 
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
        if ($TipePembayaranGeneral != 3) {
            //selain kasbon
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
            $q7 = true;
            if ($q7) {
                $Lanjut11 = true;
            } else {
                $Lanjut11 = false;
            }
        } else {
            //jika kasbon
            $Lanjut11 = true;
        }



        //==== Closing tr_spk_subkon_hd  c --> z
        if ($TipePembayaranGeneral == 4) {
            $q9 = mysqli_query($koneksi, "UPDATE 
                                                tr_spk_subkon_hd
                                            SET
                                                StatusSubkonHd = 'z',
                                                CloseInputBy = '" . $UserId . "',
                                                CloseInputDate = now()
                                            WHERE
                                                StatusSubkonHd = 'c' AND
                                                IdSpkSubkonHd  = '" . $IdSpkSubkonHdGeneral . "'
                                            ");
        } else {
            //tidak close spk
            $q9 = true;
        }

        //===== Mengirim tax pph 
        if ($TagihanPphGeneral != 0 or $TagihanPphGeneral != 'null' or $TagihanPphGeneral != '' or $TagihanPphGeneral != null) {
            //mengambil jenis pph dulu
            $q11 = mysqli_query($koneksi, "SELECT
                                                IdPph
                                            FROM
                                                tr_spk_subkon_dt
                                            WHERE
                                                IdSpkSubkonHd = '" . $IdSpkSubkonHdGeneral . "' AND
                                                IdPph not in(0,101)
                                        ");

            $data_q11 = mysqli_fetch_array($q11);
            $IdPph = $data_q11['IdPph'];

            $q10 = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                                (NoFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate)
                                                VALUES
                                                (0, '" . $IdPph . "', 'i', '" . $InvNoGeneral . "', '" . $TagihanPphGeneral . "', '" . $IdTaskGeneral . "', '" . $IdSpkSubkonHdGeneral . "', 'c', '" . $UserId . "', now())
                                            ");
        } else {
            //tidak ada pph
            $q10 = true;
        }


        if ($q5 and $q6 and $Lanjut11 and $q10 and $q9) {
            $BerhasilGelondong++;
        } else {
            //gagal $q5, $q6, $Lanjut11,  $q9,  $q10
            $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_subkon_payment
                                                SET
                                                    StatusSubPay = 'c',
                                                    ApproveBy = null,
                                                    ApproveDate = null,
                                                    NoReffBayar = null
                                                WHERE
                                                    StatusSubPay = 'd' AND
                                                    IdSubkonPayment = '" . $IdPaymentGeneral . "' 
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
            if ($TipePembayaranGeneral != 3) {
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
            }
            if ($TipePembayaranGeneral == 4) {
                $q9 = mysqli_query($koneksi, "UPDATE 
                                                    tr_spk_subkon_hd
                                                SET
                                                    StatusSubkonHd = 'c',
                                                    CloseInputBy = null,
                                                    CloseInputDate = null
                                                WHERE
                                                    StatusSubkonHd = 'z' AND
                                                    IdSpkSubkonHd  = '" . $IdSpkSubkonHdGeneral . "'
                                                ");
            }

            if ($TagihanPphGeneral != 0 or $TagihanPphGeneral != 'null' or $TagihanPphGeneral != '' or $TagihanPphGeneral != null) {
                //mengambil jenis pph dulu
                $q11 = mysqli_query($koneksi, "SELECT
                                                    IdPph
                                                FROM
                                                    tr_spk_subkon_dt
                                                WHERE
                                                    IdSpkSubkonHd = '" . $IdSpkSubkonHdGeneral . "' AND
                                                    IdPph not in(0,101)
                                            ");

                $data_q11 = mysqli_fetch_array($q11);
                $IdPph = $data_q11['IdPph'];

                $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            NoFaktur = 0,
                                                            IdTax = '" . $IdPph . "',
                                                            KeluarMasuk = 'i',
                                                            NoDoc = '" . $InvNoGeneral . "',
                                                            Amount = '" . $TagihanPphGeneral . "',
                                                            IdTaskHd = '" . $IdTaskGeneral . "',
                                                            NoReferensi = '" . $IdSpkSubkonHdGeneral . "',
                                                            StatusTaxHd = 'c',
                                                            InputBy = '" . $UserId . "'
                                                    ");
            }
        }
    }

    if ($BerhasilGelondong == $JumlahDataDetail) {
        //menuju jurnal
        include '../../AccJournal/Finance_Payment_SPS.php';
    } else {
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (BG)!',
        );
    }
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q4)!',
    );
}
