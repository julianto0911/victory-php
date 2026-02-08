<?php
if ($TipePembayaranGeneral == 2 or $TipePembayaranGeneral == 3) {
    //DP to vendor (2) and pembayaran sebagain(3)
    $Coa_debt = '10008000'; //from coa setting nantinya
}
if ($TipePembayaranGeneral == 1) {
    //term 
    $Coa_debt = '20001000'; //AP
}

//insert jurnal sisi detail ==> sisi debet 
$Debet = mysqli_query($koneksi, "INSERT INTO
tr_gl_dt
(IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
VALUES
('" . $IdGlHd . "', '" . $Coa_debt . "', '" . $IdProjectGeneral . "', 'D', '" . $TotalInvTagihanSatuan . "', '" . $NoId_FormAddPay . "', 'Vendor bill " . $NmSupplier_FormAddPay . "', '" . $IdTaskGeneral . "')
");

if ($Debet) {
    $LanjutJurnal = 'OKE';
} else {
    $Delete_Debet = mysqli_query($koneksi, "DELETE FROM
            tr_gl_dt
        SET
            IdGlHd = '" . $IdGlHd . "' AND
            KdCoaDetail = '" . $Coa_debt . "' AND
            IdProject = '" . $IdProjectGeneral . "' AND
            Posisi = 'D' AND
            NilaiDt = '" . $TotalInvTagihanSatuan . "' AND
            NoRefDt = '" . $NoId_FormAddPay . "' AND
            KetGlDt = 'Vendor bill " . $NmSupplier_FormAddPay . "' AND
            IdTaskHd = '" . $IdTaskGeneral . "' 
    ");
}
