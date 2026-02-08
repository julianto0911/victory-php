<!-- COP -->
<section class="content">
    <div class="container-fluid">
        <div class="card card-outline card-primary collapsed-card">
            <div class="card-header">
                <h3 class="card-title">Progress Payment Certificate</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="invoice p-3 mb-3">
                    <div class="row">
                        <div class="col-4">
                            <img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="50%">
                        </div>
                        <div class="col-8">
                            <div class="row">
                                <div class="col-12 text-right">
                                    <h3 class="text-bold">PROGRESS PAYMENT CERTIFICATE</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Payment Number :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $JumlahDataPembayaran + 1; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Work Description :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $NmPekerjaan; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Work Order No :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $IdSpkUpahHd; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Work Periode :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo datetoindo($TglMulai_Project) . ' to ' . datetoindo($TglSelesai_Project); ?>
                                </div>
                            </div>

                            <br>

                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Opname Progress No :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $JumlahDataOpname; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Opname Progress Doc :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $IdOpnameUpahHd; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Opname Periode :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo datetoindo($TglMulaiOpname) . ' to ' . datetoindo($TglSelesaiOpname); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Opname Approve date:
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo datetoindo($ApproveDate); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br><br>

                    <div class="row invoice-info">
                        <div class="col-sm-4 invoice-col">
                            Main Contractor :
                            <address>
                                <strong>PT VICTORY UTAMA KARYA</strong><br>
                                Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320<br>
                                Phone: (021) 296-18073<br>
                                Email: office@victoryutamakarya.com
                            </address>
                        </div>

                        <div class="col-sm-4 invoice-col">
                            Mandor :
                            <address>
                                <strong><?php echo $IdMandor; ?></strong><br>
                                <?php echo $NmMandor; ?><br>
                                Phone: <?php echo $NoHpMandor; ?><br>
                            </address>
                        </div>

                        <div class="col-sm-4 invoice-col">
                            Project :
                            <address>
                                <strong><?php echo $NmProject; ?></strong><br>
                                <?php echo $AlmtProject; ?><br>
                            </address>
                        </div>
                    </div>

                    <br>

                    <!-- spk -->
                    <div class="row">
                        <caption><span class="badge badge-warning text-sm">SPK DETAIL</span></caption>
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 15%;">Description</th>
                                    <th style="width: 15%;">Doc No</th>
                                    <th class="text-right" style="width: 13%;">DPP</th>
                                    <th class="text-right" style="width: 13%;">PPN</th>
                                    <th class="text-right" style="width: 13%;">PPH</th>
                                    <th class="text-right" style="width: 13%;">Kasbon</th>
                                    <th class="text-right" style="width: 13%;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoSpk = 1;

                                $q2 = mysqli_query($koneksi, "SELECT
                                                                DppSpk,
                                                                NilaiPph,
                                                                TotalSpk,
                                                                NilaiPpn
                                                            FROM
                                                                tr_spk_upah_hd
                                                            WHERE
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                IdProject = '" . $IdProjectDefault . "' AND
                                                                StatusSpkUpahHd = 'd'
                                                            ");
                                $data_q2 = mysqli_fetch_assoc($q2);
                                $DppSpk = $data_q2['DppSpk'];
                                $NilaiPph = $data_q2['NilaiPph'];
                                $TotalSpk = $data_q2['TotalSpk'];
                                $NilaiPpn = $data_q2['NilaiPpn'];

                                ?>
                                <tr>
                                    <td>1</td>
                                    <td>SPK Induk</td>
                                    <td><?php echo $IdSpkUpahHd; ?></td>
                                    <td class="text-right"><?php echo number_format($DppSpk, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($NilaiPpn, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($NilaiPph, 2, ',', '.'); ?></td>
                                    <td class="text-right">-</td>
                                    <td class="text-right"><?php echo number_format($TotalSpk, 2, ',', '.'); ?></td>
                                </tr>

                            </tbody>

                        </table>
                    </div>

                    <br>

                    <!-- kasbon -->
                    <div class="row">
                        <caption><span class="badge badge-warning text-sm">KASBON RECORD</span></caption>
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 15%;">Description</th>
                                    <th style="width: 15%;">Doc No</th>
                                    <th class="text-right" style="width: 13%;">DPP</th>
                                    <th class="text-right" style="width: 13%;">PPN</th>
                                    <th class="text-right" style="width: 13%;">PPH</th>
                                    <th class="text-right" style="width: 13%;">Kasbon</th>
                                    <th class="text-right" style="width: 13%;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;

                                $Gt_DppKasbon = 0;
                                $Gt_PphKasbon = 0;
                                $Gt_CnKasbon = 0;
                                $Gt_AllKasbon = 0;

                                $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_upah_payment.IdOpnameUpahHd AS IdOpnameUpahHd_Kasbon,
                                                                tr_upah_payment.TipePembayaran AS TipePembayaran_Kasbon,
                                                                tr_upah_payment.DppTagihan AS DppTagihan_Kasbon,
                                                                tr_upah_payment.TagihanPph AS TagihanPph_Kasbon,
                                                                tr_upah_payment.TotalPotonganCn AS TotalPotonganCn_Kasbon,
                                                                tr_upah_payment.TotalTagihan AS TotalTagihan_Kasbon
                                                            FROM
                                                                tr_upah_payment
                                                            WHERE
                                                                tr_upah_payment.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                tr_upah_payment.StatusUpahPay = 'd' AND
                                                                tr_upah_payment.TipePembayaran in ('3')
                                                            ");

                                while ($data_q1 = mysqli_fetch_assoc($q1)) {

                                    $IdOpnameUpahHd_Kasbon = $data_q1['IdOpnameUpahHd_Kasbon'];
                                    $TipePembayaran_Kasbon = $data_q1['TipePembayaran_Kasbon'];

                                    if ($TipePembayaran_Kasbon == 1) {
                                        $TipePembayaranKata_Kasbon = 'Uang Muka';
                                    } else if ($TipePembayaran_Kasbon == 2) {
                                        $TipePembayaranKata_Kasbon = 'Pembayaran Progress';
                                    } else if ($TipePembayaran_Kasbon == 3) {
                                        $TipePembayaranKata_Kasbon = 'Pembayaran Kasbon';
                                    } else if ($TipePembayaran_Kasbon == 4) {
                                        $TipePembayaranKata_Kasbon = 'Pembayaran Retensi';
                                    }

                                    $DppTagihan_Kasbon = $data_q1['DppTagihan_Kasbon'];
                                    $TagihanPph_Kasbon = $data_q1['TagihanPph_Kasbon'];
                                    $TotalPotonganCn_Kasbon = $data_q1['TotalPotonganCn_Kasbon'];
                                    $TotalTagihan_Kasbon =  $data_q1['TotalTagihan_Kasbon'];

                                    $Gt_DppKasbon = $Gt_DppKasbon + $DppTagihan_Kasbon;
                                    $Gt_PphKasbon = $Gt_PphKasbon + $TagihanPph_Kasbon;
                                    $Gt_CnKasbon = $Gt_CnKasbon + $TotalPotonganCn_Kasbon;
                                    $Gt_AllKasbon = $Gt_AllKasbon + $TotalTagihan_Kasbon;

                                ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td><?php echo $TipePembayaranKata_Kasbon; ?></td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td class="text-right">-</td>
                                        <td class="text-right">-</td>
                                        <td class="text-right"><?php echo number_format($TotalTagihan_Kasbon, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($TotalTagihan_Kasbon, 2, ',', '.'); ?></td>
                                    </tr>
                                <?php
                                    $no++;
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3">TOTAL PAYMENT</th>
                                    <th class="text-right">-</th>
                                    <th class="text-right">-</th>
                                    <th class="text-right">-</th>
                                    <th class="text-right"><?php echo number_format($Gt_AllKasbon, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?php echo number_format($Gt_AllKasbon, 2, ',', '.'); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <br>

                    <!-- progress recod -->
                    <div class="row">
                        <caption><span class="badge badge-warning text-sm">PROGRESS RECORD</span></caption>
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 15%;">Description</th>
                                    <th style="width: 15%;">Doc No</th>
                                    <th class="text-right" style="width: 13%;">DPP</th>
                                    <th class="text-right" style="width: 13%;">PPN</th>
                                    <th class="text-right" style="width: 13%;">PPH</th>
                                    <th class="text-right" style="width: 13%;">Kasbon</th>
                                    <th class="text-right" style="width: 13%;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;

                                $Gt_DppRetensi = 0;
                                $Gt_PphRetensi = 0;
                                $Gt_PpnRetensi = 0;
                                $Gt_CnRetensi = 0;
                                $Gt_AllRetensi = 0;

                                $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_upah_payment.IdOpnameUpahHd AS IdOpnameUpahHd_Retensi,
                                                                tr_upah_payment.TipePembayaran AS TipePembayaran_Retensi,
                                                                tr_upah_payment.DppTagihan AS DppTagihan_Retensi,
                                                                tr_upah_payment.TagihanPph AS TagihanPph_Retensi,
                                                                tr_upah_payment.TagihanPpn AS TagihanPpn_Retensi,
                                                                tr_upah_payment.TotalPotonganCn AS TotalPotonganCn_Retensi,
                                                                tr_upah_payment.TotalTagihan AS TotalTagihan_Retensi,
                                                                tr_upah_payment.DppRetensi AS DppRetensi_Retensi,
                                                                tr_upah_payment.DppAdvPayment
                                                            FROM
                                                                tr_upah_payment
                                                            WHERE
                                                                tr_upah_payment.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                tr_upah_payment.StatusUpahPay = 'd' AND
                                                                tr_upah_payment.IdOpnameUpahHd != '" . $IdOpnameUpahHd . "' AND
                                                                tr_upah_payment.TipePembayaran in ('2','1')
                                                            ");

                                while ($data_q1 = mysqli_fetch_assoc($q1)) {

                                    $IdOpnameUpahHd_Retensi = $data_q1['IdOpnameUpahHd_Retensi'];
                                    $TipePembayaran_Retensi = $data_q1['TipePembayaran_Retensi'];

                                    $DppAdvPayment = $data_q1['DppAdvPayment'];


                                    if ($TipePembayaran_Retensi == 1) {
                                        $TipePembayaranKata_Retensi = 'Uang Muka';
                                    } else if ($TipePembayaran_Retensi == 2) {
                                        $TipePembayaranKata_Retensi = 'Pembayaran Progress';
                                    } else if ($TipePembayaran_Retensi == 3) {
                                        $TipePembayaranKata_Retensi = 'Pembayaran Kasbon';
                                    } else if ($TipePembayaran_Retensi == 4) {
                                        $TipePembayaranKata_Retensi = 'Pembayaran Retensi';
                                    }

                                    $TagihanPpn_Retensi  = $data_q1['TagihanPpn_Retensi'];
                                    $DppRetensi_Retensi = $data_q1['DppRetensi_Retensi'];


                                    $DppTagihan_Retensi_kotor = $data_q1['DppTagihan_Retensi'];
                                    $DppTagihan_Retensi =  $DppTagihan_Retensi_kotor  - $DppRetensi_Retensi - $DppAdvPayment;


                                    $TagihanPph_Retensi = $data_q1['TagihanPph_Retensi'];
                                    $TotalPotonganCn_Retensi = 0 - $data_q1['TotalPotonganCn_Retensi'];
                                    $TotalTagihan_Retensi =  $data_q1['TotalTagihan_Retensi'];



                                    $Gt_DppRetensi = $Gt_DppRetensi + $DppTagihan_Retensi;
                                    $Gt_PpnRetensi = $Gt_PpnRetensi + $TagihanPpn_Retensi;
                                    $Gt_PphRetensi = $Gt_PphRetensi + $TagihanPph_Retensi;
                                    $Gt_CnRetensi = $Gt_CnRetensi + $TotalPotonganCn_Retensi;
                                    $Gt_AllRetensi = $Gt_AllRetensi + $TotalTagihan_Retensi;




                                ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td><?php echo $TipePembayaranKata_Retensi; ?></td>
                                        <td><?php echo $IdOpnameUpahHd_Retensi; ?></td>
                                        <td class="text-right"><?php echo number_format($DppTagihan_Retensi, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($TagihanPpn_Retensi, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($TagihanPph_Retensi, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($TotalPotonganCn_Retensi, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($TotalTagihan_Retensi, 2, ',', '.'); ?></td>
                                    </tr>
                                <?php
                                    $no++;
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3">TOTAL PAYMENT</th>
                                    <th class="text-right"><?php echo number_format($Gt_DppRetensi, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?php echo number_format($Gt_PpnRetensi, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?php echo number_format($Gt_PphRetensi, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?php echo number_format($Gt_CnRetensi, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?php echo number_format($Gt_AllRetensi, 2, ',', '.'); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <br>

                    <!-- retensi -->
                    <div class="row">
                        <caption><span class="badge badge-warning text-sm">RETENSION PAYOUT</span></caption>
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 15%;">Description</th>
                                    <th style="width: 15%;">Doc No</th>
                                    <th class="text-right" style="width: 13%;">DPP</th>
                                    <th class="text-right" style="width: 13%;">PPN</th>
                                    <th class="text-right" style="width: 13%;">PPH</th>
                                    <th class="text-right" style="width: 13%;">Kasbon</th>
                                    <th class="text-right" style="width: 13%;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                //perhitungan retensi
                                $DppRetensi = $DppSpk - $Gt_DppRetensi;
                                $PpnRetensi = $NilaiPpn - $Gt_PpnRetensi;
                                $PphRetensi = $NilaiPph - $Gt_PphRetensi;
                                $KasbonRetensi = 0 - ($Gt_AllKasbon + $Gt_CnRetensi);
                                $TotalPayOut_ganjil = $DppRetensi + $PphRetensi + $KasbonRetensi +  $PpnRetensi;

                                $TotalPayOut = ceil($TotalPayOut_ganjil);
                                $BiayaLain =  $TotalPayOut -  $TotalPayOut_ganjil;


                                $PembayranKuitansi = $DppRetensi + $KasbonRetensi;

                                ?>

                                <tr>
                                    <td>1</td>
                                    <td>RETENSION</td>
                                    <td><?php echo $IdOpnameUpahHd; ?></td>
                                    <td class="text-right"><?php echo number_format($DppRetensi, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($PpnRetensi, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($PphRetensi, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($KasbonRetensi, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($TotalPayOut_ganjil, 2, ',', '.'); ?></td>
                                </tr>

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="7">
                                        Misc <br>
                                        TOTAL RETENSI YANG DIBAYARKAN
                                    </th>
                                    <th class="text-right">
                                        <?php echo number_format($BiayaLain, 2, ',', '.'); ?><br>
                                        <?php echo number_format($TotalPayOut, 2, ',', '.'); ?>
                                    </th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>

                    <br><br>

                    <div class="row no-print">
                        <div class="col-sm">
                            <a href="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/PrintCopRetensi?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=2'); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print COP</a>
                        </div>
                    </div>

                </div>
            </div>
</section>

<br>

<!-- Kwitansi -->
<section class="content">
    <div class="container-fluid">
        <div class="card collapsed-card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Kwitansi / Receipt</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="invoice p-3 mb-3">
                    <div class="row">
                        <div class="col-3 text-center align-midle">
                            <!--<img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="50%">-->
                        </div>
                        <div class="col-5">
                            <!--
                                                <h3 class="text-bold">PT VICTORY UTAMA KARYA</h3>
                                                Jl. Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320 <br>
                                                Phone: (021) 296-18073 <br>
                                                office@victoryutamakarya.com
                                                -->
                        </div>
                        <div class="col-4">
                            <div class="col-12 text-right">
                                <h4 class="text-bold">
                                    <u>KWITANSI</u><br>
                                    <i>RECEIPT</i>
                                </h4>

                                <h5>RCP-<?php echo $IdOpnameUpahHd; ?></h5>
                            </div>
                        </div>
                    </div>

                    <br>
                    <br>

                    <div class="row">
                        <div class="col-sm-4">
                            Telah terima dari<br>
                            <i>Received from</i>
                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                        </div>
                        <div class="col-sm">
                            <br>
                            PT Victory Utama Karya<br>
                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-sm-4">
                            Sejumlah uang<br>
                            <i>Amount received</i>
                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                        </div>
                        <div class="col-sm">
                            <br>
                            # <?php echo ucwords(terbilang($TotalPayOut)); ?> Rupiah
                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-sm-4">
                            Untuk Pembayaran<br>
                            <i>In Payment Of</i>
                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                        </div>
                        <div class="col-sm">
                            Progres Proyek <?php echo $NmProject; ?> Untuk Pekerjaan <?php echo $NmPekerjaan; ?>. <br>
                            Nomor SPK <?php echo $IdSpkUpahHd; ?> & Nomor Opname <?php echo $IdOpnameUpahHd; ?>.

                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <div class="col-sm">

                        </div>
                        <div class="col-sm-3 text-right">
                            <br>
                            , &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                            <hr style="width:100%;text-align:left;margin-right:0;color:gray;background-color:gray; margin-top:0">
                        </div>
                    </div>

                    <br><br>

                    <div class="row">
                        <div class="col-sm-4 text-center align-bottom">
                            <div class="card">
                                <div class="card-body border border-info text-bold text-lg">
                                    <?php echo 'Rp. ' . number_format($TotalPayOut, 2, ',', '.'); ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm">

                        </div>
                        <div class="col-sm-3 text-center">
                            materai <br>
                            10.000

                        </div>
                    </div>

                    <div class="row">

                        <div class="col-sm">

                        </div>
                        <div class="col-sm-3 text-center">
                            <?php echo ucwords($NmMandor); ?>
                            <hr style="width:100%;text-align:left;margin-right:0;color:gray;background-color:gray; margin-top:0; margin-bottom:0">
                            NIK : <?php echo $NoIdPengenal; ?>
                        </div>
                    </div>

                    <br> <br><br>

                    <div class="row">
                        <div class="col-sm-12 text-center">
                            <img src="UploadFile/MasterData/Upah/MasterTukang/IdPengenal/<?php echo $FotoIdMandor; ?>" width="40%" />
                        </div>
                    </div>

                    <br><br><br><br>

                    <div class="row no-print">
                        <div class="col-sm">
                            <a href="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/PrintKwitansiRetensi?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=2&detail_5=' . $TotalPayOut . '&detail_6=' . $NmProject . '&detail_7=' . $NmPekerjaan . '&detail_8=' . $NmMandor . '&detail_9=' . $NoIdPengenal . '&detail_10=' . $FotoIdMandor); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print Kwitasi</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>