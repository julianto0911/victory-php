<?php
//SETTING JURNAL
//Coa satuan
$PecahDana = explode(",", $IdSupplierSatuan);
$IdMasukDana = $PecahDana[0];
$IdMasukDanaDetail = $PecahDana[1];

if ($IdMasukDana == 'cash') {
    $J1 = mysqli_query($koneksi, "SELECT
                                        KdCoaDetail AS KdCoa_Debet
                                    FROM
                                        ms_kas
                                    WHERE
                                        IdMsKas = '" . $IdMasukDanaDetail . "'
                                ");
} else if ($IdMasukDana == 'bank') {
    $J1 = mysqli_query($koneksi, "SELECT
                                        KdCoaDetail AS KdCoa_Debet
                                    FROM
                                        ms_bank
                                    WHERE
                                        IsMsBank = '" . $IdMasukDanaDetail . "'
                                ");
}

$data_J1 = mysqli_fetch_assoc($J1);
$KdCoa_Debet = $data_J1['KdCoa_Debet'];


//insert jurnal sisi detail ==> sisi debet 
$Debet = mysqli_query($koneksi, "INSERT INTO
                                    tr_gl_dt
                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                    VALUES
                                    ('" . $IdGlHd . "', '" . $KdCoa_Debet . "', '" . $IdProjectGeneral . "', 'D', '" . $TotalInvTagihanSatuan . "', '" . $IdSpkSubkonHdGeneral . "', '" . $NoId_FormAddPay . "', '" . $IdTaskGeneral . "')
                                ");
                                

if ($Debet) {
    $LanjutJurnal = 'OKE';
} else {
    $Delete_Debet = mysqli_query($koneksi, "DELETE FROM
                                                tr_gl_dt
                                            SET
                                                IdGlHd = '" . $IdGlHd . "' AND
                                                KdCoaDetail = '" . $KdCoa_Debet . "' AND
                                                IdProject = '" . $IdProjectGeneral . "' AND
                                                Posisi = 'D' AND
                                                NilaiDt = '" . $TotalInvTagihanSatuan . "' AND
                                                NoRefDt = '" . $IdSpkSubkonHdGeneral . "' AND
                                                KetGlDt = '" . $NoId_FormAddPay . "' AND
                                                IdTaskHd = '" . $IdTaskGeneral . "' 
                                        ");
  
}
