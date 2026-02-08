<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Item Details</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <?php
                if (in_array('69_y', $ValidasiAccess)) {
                ?>
                    <caption>
                        <quote class="text-warning"><i>Item List</i></quote>
                    </caption>
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th class='col-5'>Desciption</th>
                                <th class="text-right">Qty</th>
                                <th class="text-center">Amount</th>
                                <th class="text-right">Net Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $Gt_Dpp = 0;
                            $Gt_Ppn = 0;
                            $Gt_Pph = 0;
                            $Gt_Bea = 0;

                            $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_alatbeli_dt.IdAssetProject,
                                                                tr_spk_alatbeli_dt.NmAsset,
                                                                tr_spk_alatbeli_dt.Klasifikasi,
                                                                tr_spk_alatbeli_dt.Qty,
                                                                tr_spk_alatbeli_dt.UraianAlatDt,
                                                                tr_spk_alatbeli_dt.DppSatuan,
                                                                tr_spk_alatbeli_dt.TotalDpp,
                                                                tr_spk_alatbeli_dt.IdPpn,
                                                                tr_spk_alatbeli_dt.IdPph,
                                                                tr_spk_alatbeli_dt.IdBea,
                                                                tr_spk_alatbeli_dt.NilaiPpn,
                                                                tr_spk_alatbeli_dt.NilaiPph,
                                                                tr_spk_alatbeli_dt.NilaiBea,
                                                                tr_spk_alatbeli_dt.IdAlatBeliDt,
                                                                ms_item_satuan.NmMsItemSat,
                                                                tr_spk_alatbeli_dt.KdMsCoaProjectDt
                                                            FROM
                                                                tr_spk_alatbeli_dt,
                                                                ms_item_satuan
                                                            WHERE
                                                                IdSpkAlatbeliHd = '" . $IdSpkAlatbeliHd . "' AND
                                                                ms_item_satuan.IdMsItemSat = tr_spk_alatbeli_dt.IdMsItemSat

                                                        ");

                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdAssetProject = $data_q1['IdAssetProject'];
                                $NmAsset = $data_q1['NmAsset'];
                                $Klasifikasi = $data_q1['Klasifikasi'];
                                $UraianAlatDt  = $data_q1['UraianAlatDt'];
                                $Qty  = $data_q1['Qty'];
                                $DppSatuan = $data_q1['DppSatuan'];
                                $TotalDpp = $data_q1['TotalDpp'];
                                $NilaiPpn = $data_q1['NilaiPpn'];
                                $NilaiPph = $data_q1['NilaiPph'];
                                $NilaiBea = $data_q1['NilaiBea'];
                                $NmMsItemSat = $data_q1['NmMsItemSat'];

                                $IdAlatBeliDt = $data_q1['IdAlatBeliDt'];

                                if ($Klasifikasi == 'assy') {
                                    $KlasifikasiKata = '<quote class = ""><i><i class="fa-solid fa-circle-info"></i> under construction asset</i></quote>';
                                } else if ($Klasifikasi == 'only') {
                                    $KlasifikasiKata = '<quote class = ""><i><i class="fa-solid fa-circle-info"></i> Single Asset</i></quote>';
                                }

                                //ppn
                                $IdPpn = $data_q1['IdPpn'];
                                $qPpn = mysqli_query($koneksi, "SELECT
                                                                    KetTax AS KetPpn,
                                                                    NilaiTax AS PersenPpn,
                                                                    KoefDpp
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                                ");

                                $data_qPpn = mysqli_fetch_array($qPpn);
                                $KetPpn = $data_qPpn['KetPpn'];
                                $PersenPpn = $data_qPpn['PersenPpn'];
                                $KoefDpp = $data_qPpn['KoefDpp'];

                                if ($PersenPpn == 0) {
                                    $KetPpn = 'NO PPN';
                                }

                                //pph
                                $IdPph = $data_q1['IdPph'];
                                $qPph = mysqli_query($koneksi, "SELECT
                                                                    KetTax AS KetPph,
                                                                    NilaiTax AS PersenPph
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.IdTax = '" . $IdPph . "'
                                                                ");
                                $data_qPph = mysqli_fetch_array($qPph);
                                $KetPph = $data_qPph['KetPph'];
                                $PersenPph = $data_qPph['PersenPph'];

                                if ($PersenPph == 0) {
                                    $KetPph = 'NO PPH';
                                }

                                //Bea
                                $IdBea = $data_q1['IdBea'];
                                $qBea = mysqli_query($koneksi, "SELECT
                                                                    KetTax AS KetBea,
                                                                    NilaiTax AS PersenBea
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.IdTax = '" . $IdBea . "'
                                                                ");
                                $data_qBea = mysqli_fetch_array($qBea);
                                $KetBea = $data_qBea['KetBea'];
                                $PersenBea = $data_qBea['PersenBea'];

                                if ($PersenBea == 0) {
                                    $KetBea = 'NO BEA';
                                }

                                $TotalDppLainItem = $TotalDpp * $KoefDpp;


                                //net amount
                                $NetAmount = $TotalDpp + $NilaiPpn + $NilaiPph + $NilaiBea;

                                //total
                                $Gt_Dpp = $Gt_Dpp + $TotalDpp;
                                $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                                $Gt_Pph = $Gt_Pph + $NilaiPph;
                                $Gt_Bea = $Gt_Bea + $NilaiBea;

                                //budget show
                                $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
                                if ($KdMsCoaProjectDt == '1') {
                                    $BudgetMuncul = '';
                                } else {
                                    $q0001 = mysqli_query($koneksi, "SELECT
                                                                        ms_coa_project_dt.NmMsCoaProjectDt
                                                                    FROM
                                                                        ms_coa_project_dt
                                                                    WHERE
                                                                        ms_coa_project_dt.KdMsCoaProjectDt = '$KdMsCoaProjectDt'
                                                                    ");
                                    $data_q0001 = mysqli_fetch_assoc($q0001);
                                    $NmMsCoaProjectDt = $data_q0001['NmMsCoaProjectDt'];

                                    $BudgetMuncul = '<quote class="text-warning"><i>' . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . '</i></quote>';
                                }


                            ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td>
                                        ID # <?php echo $IdAlatBeliDt; ?><br>
                                        <?php echo $IdAssetProject . ' - ' . ucwords($NmAsset); ?><br>
                                        <?php echo $KlasifikasiKata; ?><br><br>
                                        <quote class="text-muted"><?php echo ucwords($UraianAlatDt); ?></quote><br><br>
                                        <?php echo $BudgetMuncul; ?>

                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($Qty, 2, ',', '.'); ?><br>
                                        <?php echo $NmMsItemSat; ?>
                                    </td>
                                    <td class="text-right">
                                        <div class="row">
                                            <div class="col-sm">
                                                Unit Price (DPP FULL)
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                Subtotal (DPP)
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($TotalDpp, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                Subtotal (DPP Atas PPN)
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($TotalDppLainItem, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row text-success">
                                            <div class="col-sm">
                                                <?php echo $KetPpn; ?>
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($NilaiPpn, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row text-warning">
                                            <div class="col-sm">
                                                <?php echo $KetPph; ?>
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($NilaiPph, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row text-danger">
                                            <div class="col-sm">
                                                <?php echo $KetBea; ?>
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($NilaiBea, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right"><?php echo number_format($NetAmount, 2, ',', '.'); ?></td>
                                </tr>

                            <?php
                                $no++;
                            }

                            $NilaiAkhirPpn = round($Gt_Ppn);
                            $NilaiAkhirPph = round($Gt_Pph);
                            $NilaiAkhirBea = round($Gt_Bea);
                            $NilaiAkhirTotal = $Gt_Dpp + $NilaiAkhirPpn + $NilaiAkhirPph + $NilaiAkhirBea;



                            $Gt_DppLainItem =  ($Gt_Dpp * $KoefDpp);
                            $PersenPpnNew = (filter_var($KetPpn, FILTER_SANITIZE_NUMBER_INT)) / 100;
                            $NilaiPpnNew = $Gt_DppLainItem * $PersenPpnNew;
                            $SelisihPpnNew = $NilaiAkhirPpn - $NilaiPpnNew;
                            $PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
                            $Gt_DppLainItemFinal = round($Gt_DppLainItem + $PembulatanDppLain);

                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th class="text-right" colspan="4">
                                    Total DPP Full <br>
                                    Total DPP Atas PPN <br>
                                    <?php echo $KetPpn; ?> <br>
                                    PPH <br>
                                    BEA <br>
                                    Total
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Dpp, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($Gt_DppLainItemFinal, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirPpn, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirPph, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirBea, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirTotal, 2, ',', '.'); ?>
                                </th>
                            </tr>
                        </tfoot>

                    </table>



                    <!-- OTHRER COST -->
                    <caption>
                        <quote class="text-warning"><i>Other Costs</i></quote>
                    </caption>
                    <table class="table table-sm table-hover">
                        <tbody>
                            <?php
                            $NoCost = 1;
                            $Gt_Cost = 0;
                            $Gt_Ppn = 0;
                            $Gt_Pph = 0;
                            $Gt_NetAmount = 0;
                            $Gt_Amount = 0;

                            $q3 = mysqli_query($koneksi, "SELECT
                                                                                ms_general_cost.NmGeneralCost,
                                                                                tr_alat_cost_dt.JumlahKotor,
                                                                                tr_alat_cost_dt.JumlahTax AS JumlahTaxCost,
                                                                                tr_alat_cost_dt.IdAlatCostDt,
                                                                                tr_alat_cost_dt.KetCostDt,
                                                                                tr_alat_cost_dt.StatusCostDt,
                                                                                tr_alat_cost_dt.NilaiPph AS NilaiPphCost,
                                                                                tr_alat_cost_dt.IdTax AS IdPpn,
                                                                                tr_alat_cost_dt.IdPph,
                                                                                tr_alat_cost_dt.JumlahBersih
                                                                            FROM
                                                                                tr_alat_cost_dt,
                                                                                ms_general_cost
                                                                            WHERE
                                                                                tr_alat_cost_dt.IdSpkAlatbeliHd = '" . $IdSpkAlatbeliHd . "' AND
                                                                                tr_alat_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost 
                                                                            ");

                            $ada_q3 = mysqli_num_rows($q3);

                            if ($ada_q3 == 0) {
                                echo 'No Detail Cost';
                            } else {
                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                    $NmGeneralCost = $data_q3['NmGeneralCost'];
                                    $JumlahKotor = $data_q3['JumlahKotor'];
                                    $JumlahTaxCost = $data_q3['JumlahTaxCost'];

                                    $IdPoCostDt = $data_q3['IdAlatCostDt'];
                                    $KetCostDt = $data_q3['KetCostDt'];

                                    $StatusCostDt = $data_q3['StatusCostDt'];
                                    $JumlahBersihCost  = $data_q3['JumlahBersih'];
                                    $NilaiPphCost = $data_q3['NilaiPphCost'];

                                    //menghitung nilai PPN
                                    $IdPpn = $data_q3['IdPpn'];
                                    $qPpn = mysqli_query($koneksi, "SELECT
                                                                        KetTax AS KetPpn,
                                                                        KoefDpp AS KoefDppCost
                                                                    FROM
                                                                        ms_tax
                                                                    WHERE
                                                                        ms_tax.IdTax = '" . $IdPpn . "'
                                                                    ");

                                    $data_qPpn = mysqli_fetch_array($qPpn);
                                    $KetPpn = $data_qPpn['KetPpn'];
                                    $KoefDppCost = $data_qPpn['KoefDppCost'];

                                    //menghitung nilai PPH
                                    $IdPph = $data_q3['IdPph'];
                                    $qPph = mysqli_query($koneksi, "SELECT
                                                                                                KetTax AS KetPph
                                                                                            FROM
                                                                                                ms_tax
                                                                                            WHERE
                                                                                                ms_tax.IdTax = '" . $IdPph . "'
                                                                                            ");

                                    $data_qPph = mysqli_fetch_array($qPph);
                                    $KetPph = $data_qPph['KetPph'];


                                    $DppLainCost = $JumlahKotor * $KoefDppCost;


                                    $Gt_Amount = $Gt_Amount + $JumlahKotor;
                                    $Gt_Ppn = $Gt_Ppn + $JumlahTaxCost;
                                    $Gt_Pph = $Gt_Pph + $NilaiPphCost;
                                    $Gt_Cost = $Gt_Cost + $JumlahBersihCost;

                            ?>
                                    <tr>
                                        <td class='col-1'><?php echo $NoCost; ?></td>
                                        <td>
                                            <?php echo $NmGeneralCost; ?><br>
                                            <quote class="text-muted"><?php echo $KetCostDt; ?></quote>
                                        </td>
                                        <td class="text-right"><?php echo number_format($JumlahKotor, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($DppLainCost, 2, ',', '.'); ?></td>
                                        <td class="text-right">
                                            <?php echo $KetPpn; ?><br>
                                            <?php echo $KetPph; ?>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($JumlahTaxCost, 2, ',', '.'); ?><br>
                                            <?php echo number_format($NilaiPphCost, 2, ',', '.'); ?>
                                        </td>


                                        <td class="text-right"><?php echo number_format($JumlahBersihCost, 2, ',', '.'); ?></td>

                                    </tr>
                            <?php
                                    $NoCost++;
                                }
                            }
                            ?>

                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-right">
                                    Total Cost<br><br>
                                    <quote class="text-lg">GRAND TOTAL</quote>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Cost, 2, ',', '.'); ?><br><br>
                                    <quote class="text-lg"><?php echo number_format($TotalSpkAlat, 2, ',', '.'); ?></quote>
                                </th>
                            </tr>
                        </tfoot>

                    </table>

                <?php
                } else {
                    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                }
                ?>
            </div>
        </div>

    </div>
</div>