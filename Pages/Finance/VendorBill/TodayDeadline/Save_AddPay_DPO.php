<?php
//mengambil data dari
$q222 = mysqli_query($koneksi,"SELECT
                                    tr_dpo_1.IdProject AS IdProjectGeneral
                                from
                                    tr_dpo_1
                                WHERE
                                    tr_dpo_1.IdDpoReimHd = '$IdTransaksiSatuan'
                            ");
$data_q222 = mysqli_fetch_assoc($q222);
$IdProjectGeneral = $data_q222['IdProjectGeneral'];


//tr_finance_invtagihan c --> d 
$q7 = mysqli_query($koneksi, "UPDATE
                                    tr_finance_invtagihan
                                SET
                                    StatusFinInvTag = 'd',
                                    PaidBy = '$UserId',
                                    PaidDate = now()
                                WHERE
                                    StatusFinInvTag = 'c' AND
                                    IdVoucherHd  = '$NoId_FormAddPay'
                            ");

//tr_dpo_reim_hd c --> e
$q8 = mysqli_query($koneksi, "UPDATE
                                tr_dpo_reim_hd
                            SET
                                StatusDpoReimHd = 'e'
                            WHERE
                                StatusDpoReimHd = 'c' AND
                                IdDpoReimHd  = '$IdTransaksiSatuan' 
                            ");

//tr_dpo_1 g --> h
$q9 = mysqli_query($koneksi, "UPDATE
                                    tr_dpo_1
                                SET
                                    StatusDpo1 = 'h'
                                WHERE
                                    StatusDpo1 = 'g' AND
                                    IdDpoReimHd   = '$IdTransaksiSatuan' 
                                ");



if ($q7 and $q8 and $q9) {
    include '../../AccJournal/Finance_Payment_DPO.php';
} else {
    $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                            tr_finance_invtagihan
                                        SET
                                            StatusFinInvTag = 'c',
                                            PaidBy = null,
                                            PaidDate = null
                                        WHERE
                                            StatusFinInvTag = 'd' AND
                                            IdVoucherHd  = '$NoId_FormAddPay'
                                    ");
    $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                            tr_dpo_reim_hd
                                        SET
                                            StatusDpoReimHd = 'c'
                                        WHERE
                                            StatusDpoReimHd = 'e' AND
                                            IdDpoReimHd  = '$IdTransaksiSatuan' 
                                        ");

    $gagal_q9 = mysqli_query($koneksi, "UPDATE
                                            tr_dpo_1
                                            SET
                                            StatusDpo1 = 'g'
                                            WHERE
                                            StatusDpo1 = 'h' AND
                                            IdDpoReimHd   = '$IdTransaksiSatuan' 
                                        ");
}
