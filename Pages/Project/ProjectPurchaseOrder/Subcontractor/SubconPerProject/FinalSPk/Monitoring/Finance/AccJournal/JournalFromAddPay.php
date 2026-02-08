<?php
//JURNAL SETTING
$Coa_Cogs = '50001002';
$Coa_Ppn_Masukan = '10009100';
$Coa_Hutang_Usaha = '20001000';
$Coa_Hutang_Pph = '20004001';
$Coa_DptoVendor = '50001002'; //diganti dari dp
$Coa_Kasbon = '10014001';

//MENGAMBIL DATA YANG DIPERLUKAN
$q10 = mysqli_query($koneksi, "SELECT
                                            tr_finance_invtagihan.InvNo AS InvNo_GL,
                                            tr_finance_invtagihan.InvDate AS InvDate_GL,
                                            tr_finance_invtagihan.TotalInv AS TotalInv_GL,
                                            tr_subkon_payment.TagihanPpn AS NilaiPpn_GL,
                                            tr_subkon_payment.TagihanPph AS NilaiPph_GL,
                                            tr_subkon_payment.DppTagihan,
                                            tr_subkon_payment.DppRetensi,
                                            tr_subkon_payment.DppAdvPayment,
                                            tr_subkon_payment.TotalTagihan AS TotalTagihan_Pay
                                        FROM
                                            tr_finance_invtagihan,
                                            tr_subkon_payment
                                        WHERE
                                            tr_finance_invtagihan.StatusFinInvTag = 'b' AND
                                            tr_finance_invtagihan.TotalInv = '" . $TotalTagihan_FormApprovePay . "' AND
                                            tr_finance_invtagihan.IdTaskHd = '" . $IdTaskGeneral_FormApprovePay . "' AND
                                            tr_finance_invtagihan.IdTaskHd = tr_subkon_payment.IdTaskHd AND
                                            tr_finance_invtagihan.TotalInv = tr_subkon_payment.TotalTagihan
                                    ");
$data_q10 = mysqli_fetch_assoc($q10);
$InvNo_GL = $data_q10['InvNo_GL'];
$InvDate_GL = $data_q10['InvDate_GL'];

$TotalInv_GL = $data_q10['TotalInv_GL'];
$NilaiPpn_GL = $data_q10['NilaiPpn_GL'];
$NilaiPph_GL = $data_q10['NilaiPph_GL'];

$TotalTagihan_Pay= $data_q10['TotalTagihan_Pay'];

$NilaiCogs = $TotalInv_GL - $NilaiPpn_GL - $NilaiPph_GL;

//trporess
$DppTagihan = $data_q10['DppTagihan'];
$DppRetensi = $data_q10['DppRetensi'];
$DppAdvPayment  = $data_q10['DppAdvPayment'];

//MEMBUAT NOMOR GL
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


//INSERT tr_gl_hd
$q12 = mysqli_query($koneksi, "INSERT INTO
                                    tr_gl_hd
                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                    VALUES
                                    ('$IdGlHd', '$InvDate_GL', '$IdDraftHd', 'y', '$InvNo_GL', 'c', '$UserId', now(), '$UserId', now(), '$IdTaskGeneral_FormApprovePay')
                            ");

//INSERT tr_gl_dt
//DEBET
//DP TO VENDO5R
if ($TipePembayaranGeneral_FormApprovePay == 1) {
    $q13_D2 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_dt
                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '$Coa_DptoVendor', '$IdProjectDefault', 'D', '$NilaiCogs', '$IdDraftHd', '$InvNo_GL', '$IdTaskGeneral_FormApprovePay')
                                ");
    $q13_D2_2 = true;
}

//PROGRESS
else if ($TipePembayaranGeneral_FormApprovePay == 2) {
    $q13_D2 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_dt
                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '$Coa_DptoVendor', '$IdProjectDefault', 'C', '" . (0 - $DppAdvPayment) . "', '$IdDraftHd', '$InvNo_GL', '$IdTaskGeneral_FormApprovePay')
                                ");
    $q13_D2_2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Cogs', '$IdProjectDefault', 'D', '" . ($DppTagihan + $DppRetensi) . "', '$IdDraftHd', '$InvNo_GL', '$IdTaskGeneral_FormApprovePay')
                                    ");
}

//RETENSI OR LAST PAYMENT
else if ($TipePembayaranGeneral_FormApprovePay == 4) {
    $q13_D2 = true;

    $q13_D2_2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Cogs', '$IdProjectDefault', 'D', '" . ($DppTagihan + $DppRetensi) . "', '$IdDraftHd', '$InvNo_GL', '$IdTaskGeneral_FormApprovePay')
                                    ");

    //
}

//KASBON
else if ($TipePembayaranGeneral_FormApprovePay == 3) {
    $q13_D2 = true;

    $q13_D2_2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Kasbon', '$IdProjectDefault', 'D', '$TotalTagihan_Pay', '$IdDraftHd', '$InvNo_GL', '$IdTaskGeneral_FormApprovePay')
                                    ");

    
}


//PPN
if ($NilaiPpn_GL > 0) {
    $q13_D1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Ppn_Masukan', '$IdProjectDefault', 'D', '$NilaiPpn_GL', '$IdDraftHd', '$InvNo_GL', '$IdTaskGeneral_FormApprovePay')
                                        ");
} else {
    $q13_D1 = true;
}

//PPH
if ($NilaiPph_GL < 0) {
    $q13_C2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Hutang_Pph', '$IdProjectDefault', 'C', '" . (0 - $NilaiPph_GL) . "', '$IdDraftHd', '$InvNo_GL', '$IdTaskGeneral_FormApprovePay')
                                        ");
} else {
    $q13_C2 = true;
}


//credit AP
$q13_C1 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$Coa_Hutang_Usaha', '$IdProjectDefault', 'C', '$TotalInv_GL', '$IdDraftHd', '$InvNo_GL', '$IdTaskGeneral_FormApprovePay')
                                        ");
/*                            
echo '$q12 = '.$q12.'<br>';
echo '$q13_C1 = '.$q13_C1.'<br>';
echo '$q13_D1 = '.$q13_D1.'<br>';
echo '$q13_D2_2 = '.$q13_D2_2.'<br>';
echo '$q13_D2 = '.$q13_D2.'<br>';
echo '$q13_C2 = '.$q13_C2.'<br>';
*/

//JURNAL SUCCESS
if ($q12 and $q13_C1 and $q13_D1 and $q13_D2_2 and $q13_D2 and $q13_C2) {
    ob_start();
    include "../View_MonitoringSubkon.php";
    $html = ob_get_contents();
    ob_end_clean();

    $response = array(
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Pengajuan Pembayaran  atas SPK Subkon No ' . $IdDraftHd . ' sebesar ' . $TotalTagihan_FormApprovePay . ' berhasil diapprove.',
        'html' => $html
    );
} else {
    //gagal jurnal
    $gagal_q12 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gl_hd
                                                WHERE
                                                    IdGlHd = '" . $IdGlHd . "' AND
                                                    IdTaskHd = '" . $IdTaskGeneral_FormApprovePay . "' AND
                                                    StatusGlHd = 'c' AND
                                                ");

    $gagal_q12 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gl_dt
                                                WHERE
                                                    IdGlHd = '" . $IdGlHd . "' AND
                                                    IdTaskHd = '" . $IdTaskGeneral_FormApprovePay . "' 
                                                ");

    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_subkon_payment
                                                SET
                                                    StatusSubPay = 'b'
                                                WHERE
                                                    IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                    IdSubkonPayment = '" . $IdPayGeneral_FormApprovePay . "'  AND
                                                    StatusSubPay = 'c'
                                                ");

    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    StatusFinInvTag = 'a',
                                                    ApproveBy = null,
                                                    ApproveDate = null
                                                FROM
                                                    tr_finance_invtagihan
                                                WHERE
                                                    StatusFinInvTag = 'b' AND
                                                    IdTransaksi = '" . $IdDraftHd . "' AND
                                                    TotalInv = '" . $TotalTagihan_FormApprovePay . "'
                                                ");

    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena silahkan ulangi kembali !(Q211)',
    );
}
