<?php
    $q1 = mysqli_query($koneksi,"SELECT
                                    tr_project_realisasi_hd.PersenCurrent,
                                    tr_project.NmProject,
                                    tr_project_doc.KetTrProjectDoc AS NoKontrak,
                                    tr_finance_invoicing.DppInv,
                                    tr_finance_invoicing.IdTaxPph,
                                    tr_finance_invoicing.IdTaxPpn,
                                    tr_finance_invoicing.NilaiPpn,
                                    tr_finance_invoicing.NilaiPph,
                                    tr_finance_invoicing.TotalInv,
                                    ms_bank.NmMsBank,
                                    ms_bank.NoRekening,
                                    ms_bank.NmRekening,
                                    ms_bank.CabangRekening,
                                    ms_bank.Swift,
                                    ms_bank.KetMsBank,
                                    tr_finance_invoicing.PerluTtdBasah,
                                    tr_finance_invoicing.PersenRetensi
                                FROM
                                    tr_project_realisasi_hd,
                                    tr_project,
                                    tr_project_doc,
                                    tr_finance_invoicing,
                                    ms_bank
                                WHERE
                                    tr_project_realisasi_hd.IdTrRealisasiHd = '".$NoReferensi_FormAddInv."' AND
                                    tr_project_realisasi_hd.IdProject  = '".$IdProject_FormAddInv."' AND
                                    tr_project_realisasi_hd.StatusRealisasiHd = 'e' AND
                                    tr_project_realisasi_hd.IdProject = tr_project.IdProject AND
                                    tr_project_realisasi_hd.IdProject = tr_project_doc.IdProject AND
                                    tr_project_doc.IdMsDoc = 2 AND
                                    tr_finance_invoicing.IdInv = '".$IdInv_FormAddInv."' AND
                                    tr_finance_invoicing.NoReferensi = tr_project_realisasi_hd.IdTrRealisasiHd AND
                                    tr_finance_invoicing.IdProject = tr_project_realisasi_hd.IdProject AND
                                    ms_bank.IdMsBank = tr_finance_invoicing.Payment_IdMsBank
                            ");

    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $NoKontrak = $data_q1['NoKontrak'];
    $DppInv = $data_q1['DppInv'];
    $NilaiPpn = $data_q1['NilaiPpn'];
    $NilaiPph = $data_q1['NilaiPph'];
    $TotalInv = $data_q1['TotalInv'];

    //bank info
    $NmMsBank = $data_q1['NmMsBank'];
    $NoRekening = $data_q1['NoRekening'];
    $NmRekening = $data_q1['NmRekening'];
    $CabangRekening = $data_q1['CabangRekening'];
    $Swift = $data_q1['Swift'];
    $KetMsBank= $data_q1['KetMsBank']; 

    //Retensi
    $PersenRetensi = $data_q1['PersenRetensi'];
    if($PersenRetensi >0){
        $RetensiKata = 'Total Amount sudah dipotong retensi sebesar '.$PersenRetensi.' %';
    }
    else{
        $RetensiKata = '';
    }

    $PerluTtdBasah = $data_q1['PerluTtdBasah']; 
    if($PerluTtdBasah == 'y'){
        $PerluTtdBasah_kata = 'Invoice ini akan menggunakan tanda tangan basah dari approval';
    }
    else{
        $PerluTtdBasah_kata = 'Invoice ini akan menggunakan tanda tangan template dari approval';
    }

    //PPH
    $IdTaxPph = $data_q1['IdTaxPph'];
    $q2 = mysqli_query($koneksi,"SELECT
                                    NmTax AS NmPph,
                                    NilaiTax AS PersenPph
                                FROM
                                    ms_tax
                                WHERE
                                    IdTax = '".$IdTaxPph."'
                                ");
    $data_q2 = mysqli_fetch_array($q2);
    $NmPph = $data_q2['NmPph'];
    $PersenPph = $data_q2['PersenPph'];


    //PPN
    $IdTaxPpn = $data_q1['IdTaxPpn'];
    $q3 = mysqli_query($koneksi,"SELECT
                                    NmTax AS NmPpn,
                                    NilaiTax AS PersenPpn
                                FROM
                                    ms_tax
                                WHERE
                                    IdTax = '".$IdTaxPpn."'
                                ");
    $data_q3 = mysqli_fetch_array($q3);
    $NmPpn = $data_q3['NmPpn'];
    $PersenPpn = $data_q3['PersenPpn'];
    

    

    $PersenCurrent = $data_q1['PersenCurrent'];
    if($PersenCurrent == 0){
        $DetailDesc = 'Uang muka untuk Proyek '.$NmProject.'.<br> Nomor Kontrak '.$NoKontrak.'<br>';
    }
    else {
        $DetailDesc = 'Pekerjaan Proyek '.$NmProject.'.<br> Progres '.$PersenCurrent.' % <br>Nomor Kontrak '.$NoKontrak.'<br>';
    }


    ?>
        <table class="table table-sm table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Description</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1.</td>
                    <td><?php echo $DetailDesc; ?><br><?php echo $RetensiKata; ?></td>
                    <td class="text-right"><?php echo number_format($DppInv,0,',','.'); ?></td>
                </tr>
                <tr>
                    <td class="text-right" colspan="2">Total DPP</td>
                    <td class="text-right"><?php echo number_format($DppInv,0,',','.'); ?></td>
                </tr>
                <tr>
                    <td class="text-right" colspan="2"><?php echo $NmPpn.' '.$PersenPpn; ?> %</td>
                    <td class="text-right"><?php echo number_format($NilaiPpn,0,',','.'); ?></td>
                </tr>
                <tr>
                    <td class="text-right" colspan="2"><?php echo $NmPph.' '.$PersenPph; ?> %</td>
                    <td class="text-right"><?php echo number_format($NilaiPph,0,',','.'); ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-right">TOTAL AMOUNT</th>
                    <th class="text-right">Rp. <?php echo number_format($TotalInv,0,',','.'); ?></th>
                </tr>
            </tfoot>
        </table>
    <?php
?>

<div class="row">
    <div class="col-sm">
        <dl>
            <dt>Bank Information</dt>
            <dd>
                <?php echo $NmMsBank.' | Cabang '.$CabangRekening; ?><br>
                <?php echo $NmRekening.' | Acc# '.$NoRekening; ?><br>
                <?php echo 'Keterangan Bank : '.$KetMsBank; ?><br>


            </dd>
        </dl>

        <dl>
            <dt>Other</dt>
            <dd>
                <?php echo $PerluTtdBasah_kata; ?><br>
            </dd>
        </dl>
    </div>
</div>

<br>

<div class="form-check">
    <input type="checkbox" class="form-check-input" id="CheckReject_FormAddInv" value="true" required>
        <label class="form-check-label" for="CheckReject_FormAddInv">
            <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Check disini untuk menolak, Invoice yang ditolak akan kembali ke bagian request invoice.</quote>
        </label>
</div>

<div class="form-check">
    <input type="checkbox" class="form-check-input" id="CheckPosting_FormAddInv" value="true" required>
        <label class="form-check-label" for="CheckPosting_FormAddInv">
            <i class="fa-solid fa-triangle-exclamation text-fuchsia"></i> <quote class="text-fuchsia"> Check disini untuk melanjutkan. Silahkan teliti kembali sebelum di posting/Approve</quote>
        </label>
</div>
