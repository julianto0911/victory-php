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
                                        tr_finance_invoicing.PersenRetensi,
                                        tr_finance_invoicing.DateInv,
                                        ms_customer.NmCustomer,
                                        ms_customer.AlmtCust,
                                        ms_customer.TelpCust,
                                        ms_customer.EmailCust,
                                        tr_finance_invoicing.KetInv,
                                        tr_finance_invoicing.ApproveBy,
                                        tr_finance_invoicing.PerluTtdBasah
                                    FROM
                                        tr_project_realisasi_hd,
                                        tr_project,
                                        tr_project_doc,
                                        tr_finance_invoicing,
                                        ms_bank,
                                        ms_customer
                                    WHERE
                                        tr_project_realisasi_hd.IdTrRealisasiHd = '".$NoReferensi."' AND
                                        tr_project_realisasi_hd.IdProject  = '".$IdProject."' AND
                                        tr_project_realisasi_hd.StatusRealisasiHd = 'e' AND
                                        tr_project_realisasi_hd.IdProject = tr_project.IdProject AND
                                        tr_project_realisasi_hd.IdProject = tr_project_doc.IdProject AND
                                        tr_project_doc.IdMsDoc = 2 AND
                                        tr_finance_invoicing.IdInv = '".$IdInv."' AND
                                        tr_finance_invoicing.NoReferensi = tr_project_realisasi_hd.IdTrRealisasiHd AND
                                        tr_finance_invoicing.IdProject = tr_project_realisasi_hd.IdProject AND
                                        ms_bank.IdMsBank = tr_finance_invoicing.Payment_IdMsBank AND
                                        tr_project.IdCustomer = ms_customer.IdCustomer
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
        $DateInv = $data_q1['DateInv'];
        $NmProject = $data_q1['NmProject'];
        $KetInv = $data_q1['KetInv'];

        $NmCustomer = $data_q1['NmCustomer'];
        $AlmtCust = $data_q1['AlmtCust'];
        $TelpCust = $data_q1['TelpCust'];
        $EmailCust = $data_q1['EmailCust'];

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

        //approval sign
        $ApproveBy = $data_q1['ApproveBy'];
        $q7 = mysqli_query($koneksi,"SELECT
                                        UserName AS NamaYangApprove,
                                        SignFile
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '".$ApproveBy."' AND
                                        StatusUser = 'y'
                                ");
        $data_q7 = mysqli_fetch_array($q7);
        $NamaYangApprove = $data_q7['NamaYangApprove'];
        $SignFile = $data_q7['SignFile'];

        $PerluTtdBasah = $data_q1['PerluTtdBasah'];

        ?>

            <!DOCTYPE html>
                <html lang="en">
                    <head>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <title><?php echo $IdInv; ?></title>

                        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
                        <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
                        <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
                        <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
                        <script src="../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

                        <style>
                            @media print {
                                .table th { 
                                    background-color: #08204d !important;
                                    -webkit-print-color-adjust: exact;
                                } 
                            }
                        </style>

                        <!-- kertas print -->
                        <style media="print">
                            @page {
                                size: auto;
                            }
                        </style>
                    </head>
                    <tbody>
                        <div class="wrapper">
                            <section class="invoice" style="padding: 0.5em;">
                                <div class="row">
                                    <div class="col-4">
                                        <img src="../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="80%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class= "text-bold">COMMERCIAL INVOICE</h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Invoice No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdInv; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Invoice Data :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($DateInv); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row invoice-info">
                                    <div class="col-sm invoice-col">
                                        From
                                        <address>
                                            <strong>PT VICTORY UTAMA KARYA</strong><br>
                                            JL. Prof. Dr. Latumenten No 33. Ruko Seasons City, Blok A No. 19-20<br>
                                            Kel Jembatan Besi, Kec Tambora. Jakarta Barat. DKI Jakarta ll32O<br>
                                            Phone: (021) 2961-4013<br>
                                            Email: office@victoryutamakarya.com
                                        </address>
                                    </div>
                                    <div class="col-sm invoice-col">
                                        To
                                        <address>
                                            <strong><?php echo strtoupper($NmCustomer); ?></strong><br>
                                            <?php echo $AlmtCust; ?><br>
                                            Phone: <?php echo $TelpCust; ?><br>
                                            Email: <?php echo $EmailCust; ?>
                                        </address>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table  class="table table-striped" style="width: 100%;">
                                            <thead>
                                                <tr style="background-color: #08204d;" class="text-white">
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
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div style="margin-top: 10px;">
                                            <div class="row">
                                                <div class="col-sm text-bold">
                                                    BANK DETAIL 
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    Account Name 
                                                </div>
                                                <div class="col-sm">
                                                    : <?php echo $NmRekening; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    Bank Name 
                                                </div>
                                                <div class="col-sm">
                                                    : <?php echo $NmMsBank; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    Bank Address
                                                </div>
                                                <div class="col-sm">
                                                    : <?php echo $CabangRekening; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    Account Number
                                                </div>
                                                <div class="col-sm">
                                                    : <?php echo $NoRekening; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    Swift Code
                                                </div>
                                                <div class="col-sm">
                                                    : <?php echo $Swift; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tr>
                                                    <td>Total DPP</td>
                                                    <td class="text-right"><?php echo number_format($DppInv,0,',','.'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><?php echo $NmPpn.' '.$PersenPpn; ?> %</td>
                                                    <td class="text-right"><?php echo number_format($NilaiPpn,0,',','.'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><?php echo $NmPph.' '.$PersenPph; ?> %</td>
                                                    <td class="text-right"><?php echo number_format($NilaiPph,0,',','.'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-bold">Total Amount</td>
                                                    <td class="text-right text-bold">Rp. <?php echo number_format($TotalInv,0,',','.'); ?></td>
                                                </tr>
                                            </table>
                                        </div>

                                        

                                        
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm text-right">
                                        <i>In Words : <?php echo Terbilang($TotalInv);?></i>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                                        NOTE : <br>
                                        <?php echo $KetInv; ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <?php 
                                        if($PerluTtdBasah == 'n'){
                                            ?>
                                                <div class="col-sm text-left">
                                                    <br>
                                                    <img src="../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="150px">
                                                    <br>
                                                    <b><?php echo ucwords($NamaYangApprove); ?></b><br><i>Director</i>
                                                </div>
                                            <?php
                                        }
                                        else{
                                            ?>
                                                <div class="col-sm text-left">
                                                    <br>
                                                    <br>
                                                    <br>
                                                    <br>
                                                    <br>
                                                    <b><?php echo ucwords($NamaYangApprove); ?></b><br><i>Director</i>
                                                </div>
                                            <?php

                                        }
                                    ?>
                                    
                                    <div class="col-sm text-right">
                                        <img src="../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdInv; ?>">
                                        <br>
                                        Print @ <br><?php echo date('l, d-m-Y  H:i:s'); ?> 
                                    </div>
                                </div>







                                
                            </section>
                        </div>





                    </tbody>
                </html>