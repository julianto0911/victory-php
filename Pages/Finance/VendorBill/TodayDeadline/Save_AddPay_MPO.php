<?php
$BerhasilGelondong = 0;

//====== MENGAMBIL DATA DETAIL tr_material_payment
$q2 = mysqli_query($koneksi, "SELECT
                                    tr_finance_invtagihan.StatusFinInvTag,
                                    tr_finance_invtagihan.IdProject AS IdProjectGeneral,
                                    tr_finance_invtagihan.IdTransaksi AS IdTransaksiGeneral,
                                    tr_task_hd.NoTransaksi AS NoTransaksiFromTask,
                                    tr_material_payment.IdMaterialPayment AS IdPaymentGeneral,
                                    tr_finance_invtagihan.IdTaskHd AS IdTaskGeneral,
                                    tr_material_payment.TypePayment AS TipePembayaranGeneral,
                                    tr_finance_invtagihan.IdFinInvTag,
                                    tr_material_payment.IdPoHd AS IdPoSpkGeneral,
                                    tr_material_payment.TotalTagihan AS TotalTagihanGeneral,
                                    tr_finance_invtagihan.InvNo AS InvNoGeneral
                                    FROM
                                    tr_finance_invtagihan,
                                    tr_task_hd,
                                    tr_material_payment
                                    WHERE
                                    tr_finance_invtagihan.IdVoucherHd  = '" . $NoId_FormAddPay . "' AND
                                    tr_finance_invtagihan.IdTaskHd = tr_task_hd.IdTaskHd AND
                                    tr_finance_invtagihan.IdTaskHd = tr_material_payment.IdTaskHd and
                                    tr_finance_invtagihan.StatusFinInvTag = 'c'
                            ");
$JumlahDataDetail = mysqli_num_rows($q2);

//echo 'JumlahDataDetail = ' . $JumlahDataDetail . '<br>';

while ($data_q2 = mysqli_fetch_assoc($q2)) {
    $IdFinInvTag = $data_q2['IdFinInvTag'];
    $IdPaymentGeneral = $data_q2['IdPaymentGeneral'];
    $IdTaskGeneral = $data_q2['IdTaskGeneral'];
    $IdPoSpkGeneral = $data_q2['IdPoSpkGeneral'];
    $TipePembayaranGeneral = $data_q2['TipePembayaranGeneral'];
    $TotalTagihanGeneral = $data_q2['TotalTagihanGeneral'];
    $InvNoGeneral = $data_q2['InvNoGeneral'];
    $IdProjectGeneral  = $data_q2['IdProjectGeneral'];
    $IdTransaksiGeneral = $data_q2['IdTransaksiGeneral'];

    //====== mengbubah status tr_prelim_payment c --> d
    $q5 = mysqli_query($koneksi, "UPDATE
                                        tr_material_payment
                                    SET
                                        StatusMaterialPay = 'd',
                                        ApproveBy = '" . $UserId . "',
                                        ApproveDate = now(),
                                        NoReffBayar = '" . $NoRefCashBank_FormSps . "'
                                    WHERE
                                        StatusMaterialPay = 'c' AND
                                        IdMaterialPayment = '" . $IdPaymentGeneral . "'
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

    /*
    $q5 = true;
    $q6 = true;
    $q7 = true;
    */

    if ($q5 and $q6 and $q7) {
        $BerhasilGelondong++;
    }
}

if ($JumlahDataDetail == $BerhasilGelondong) {
    include '../../AccJournal/Finance_Payment_MPO.php';
} else {
    //====== mengbubah status tr_prelim_payment d --> c
    $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                            tr_material_payment
                                        SET
                                            StatusMaterialPay = 'c',
                                            ApproveBy = '" . $UserId . "',
                                            ApproveDate = now(),
                                            NoReffBayar = null
                                        WHERE
                                            StatusMaterialPay = 'd' AND
                                            IdMaterialPayment = '" . $IdPaymentGeneral . "'
                                        ");

    //===== merubah status tr_task_hd  c --> b
    $gagal_q6 = mysqli_query($koneksi, "UPDATE
                                        tr_task_hd
                                    SET
                                        StatusTaskHd = 'b',
                                        DoneBy = '" . $UserId . "',
                                        DoneDate = now()
                                    WHERE
                                        StatusTaskHd = 'c' AND
                                        IdTaskHd = '" . $IdTaskGeneral . "'
                                    ");

    //===== tr_finance_invtagihan d --> c
    $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                        tr_finance_invtagihan
                                    SET
                                        StatusFinInvTag = 'c',
                                        PaidBy = '" . $UserId . "',
                                        PaidDate = now()
                                    WHERE
                                        StatusFinInvTag = 'd' AND
                                        IdFinInvTag  = '" . $IdFinInvTag . "'
                                ");
}
