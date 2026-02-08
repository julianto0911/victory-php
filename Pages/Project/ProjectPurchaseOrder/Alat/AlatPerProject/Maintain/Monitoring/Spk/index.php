<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Item Detail</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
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
                                <th class='col-1'>No</th>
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
                                                                tr_spk_maintainalat_dt.IdAssetProject,
                                                                tr_spk_maintainalat_dt.Qty,
                                                                tr_spk_maintainalat_dt.UraianMainAlatDt,
                                                                tr_spk_maintainalat_dt.DppSatuan,
                                                                tr_spk_maintainalat_dt.TotalDpp,
                                                                tr_spk_maintainalat_dt.IdPpn,
                                                                tr_spk_maintainalat_dt.IdPph,
                                                                tr_spk_maintainalat_dt.IdBea,
                                                                tr_spk_maintainalat_dt.NilaiPpn,
                                                                tr_spk_maintainalat_dt.NilaiPph,
                                                                tr_spk_maintainalat_dt.NilaiBea,
                                                                tr_spk_maintainalat_dt.IdMainAlatDt,
                                                                ms_item_satuan.NmMsItemSat,
                                                                ms_maintain_alat.NmMsMainAlat,
                                                                tr_spk_maintainalat_dt.KdMsCoaProjectDt
                                                            FROM
                                                                tr_spk_maintainalat_dt,
                                                                ms_item_satuan,
                                                                ms_maintain_alat
                                                            WHERE
                                                                tr_spk_maintainalat_dt.IdSpkMainAlatHd = '" . $IdSpkAlatbeliHd . "' AND
                                                                ms_item_satuan.IdMsItemSat = tr_spk_maintainalat_dt.IdMsItemSat AND
                                                                tr_spk_maintainalat_dt.IdMsMainAlat = ms_maintain_alat.IdMsMainAlat

                                                        ");

                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdAssetProject = $data_q1['IdAssetProject'];
                                $UraianMainAlatDt  = $data_q1['UraianMainAlatDt'];
                                $Qty  = $data_q1['Qty'];
                                $DppSatuan = $data_q1['DppSatuan'];
                                $TotalDpp = $data_q1['TotalDpp'];
                                $NilaiPpn = $data_q1['NilaiPpn'];
                                $NilaiPph = $data_q1['NilaiPph'];
                                $NilaiBea = $data_q1['NilaiBea'];
                                $NmMsItemSat = $data_q1['NmMsItemSat'];

                                $IdMainAlatDt = $data_q1['IdMainAlatDt'];
                                $NmMsMainAlat = $data_q1['NmMsMainAlat'];

                                if ($IdAssetProject == '0') {
                                    $NmAsset = 'Asset milik pihak ketiga';
                                } else {
                                    $q4 = mysqli_query($koneksi, "SELECT
                                                                        NmAsset
                                                                    FROM
                                                                        tr_asset_project_hd
                                                                    WHERE
                                                                        IdAssetProject = '" . $IdAssetProject . "'
                                                                    ");
                                    $data_q4 = mysqli_fetch_assoc($q4);
                                    $NmAsset = $data_q4['NmAsset'];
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


                                /*
                                if ($PersenPpn == 0) {
                                    $KetPpn = 'NO PPN';
                                }
                                */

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

                                /*
                                if ($PersenPph == 0) {
                                    $KetPph = 'NO PPH';
                                }
                                */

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

                                /*
                                if ($PersenBea == 0) {
                                    $KetBea = 'NO BEA';
                                }
                                */

                                $TotalDppLainItem = $TotalDpp * $KoefDpp;

                                //net amount
                                $NetAmount = $TotalDpp + $NilaiPpn + $NilaiPph + $NilaiBea;

                                //total
                                $Gt_Dpp = $Gt_Dpp + $TotalDpp;
                                $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                                $Gt_Pph = $Gt_Pph + $NilaiPph;
                                $Gt_Bea = $Gt_Bea + $NilaiBea;


                                $KdMsCoaProjectDt  = $data_q1['KdMsCoaProjectDt'];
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
                                        ID # <?php echo $IdMainAlatDt; ?><br>
                                        <?php echo $NmMsMainAlat; ?><br>
                                        <?php echo $IdAssetProject . ' - ' . ucwords($NmAsset); ?><br>
                                        <quote class="text-muted"><?php echo ucwords($UraianMainAlatDt); ?></quote>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($Qty, 2, ',', '.'); ?><br>
                                        <?php echo $NmMsItemSat; ?>
                                    </td>
                                    <td class="text-right">
                                        <div class="row">
                                            <div class="col-sm">
                                                Unit Price (DPP)
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                Subtotal
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($TotalDpp, 2, ',', '.'); ?>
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

                                <tr class="no-bordered">
                                    <td></td>
                                    <td colspan="6">
                                        <?php
                                        echo $BudgetMuncul;
                                        ?>
                                    </td>
                                </tr>

                            <?php
                                $no++;
                            }

                            $NilaiAkhirPpn = ($Gt_Ppn);
                            $NilaiAkhirPph = ($Gt_Pph);
                            $NilaiAkhirBea = ($Gt_Bea);
                            $NilaiAkhirTotal = $Gt_Dpp + $NilaiAkhirPpn + $NilaiAkhirPph + $NilaiAkhirBea;

                            $Gt_DppLainItem =  ($Gt_Dpp * $KoefDpp);
                            if (preg_match('/\d/', $KetPpn)) {
                                $PersenPpnNew = filter_var($KetPpn, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) / 100;
                            } else {
                                $PersenPpnNew = 0;
                            }

                            $NilaiPpnNew = $Gt_DppLainItem * $PersenPpnNew;
                            $SelisihPpnNew = $NilaiAkhirPpn - $NilaiPpnNew;
                            if ($PersenPpnNew == 0) {
                                $PembulatanDppLain = 0;
                                //
                            } else {
                                $PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
                            }
                            $Gt_DppLainItemFinal = round($Gt_DppLainItem + $PembulatanDppLain);

                            if (!$Gt_DppLainItemFinal) {
                                $Gt_DppLainItemFinal = 0;
                            } else {
                                $Gt_DppLainItemFinal = $Gt_DppLainItemFinal;
                            }

                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th class="text-right" colspan="4">
                                    Total DPP Full <br>
                                    Total DPP Atas PPN <br>
                                    Total PPN <br>
                                    Total PPH <br>
                                    Total BEA <br>
                                    Grand Total
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Dpp, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($Gt_DppLainItemFinal, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirPpn, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirPph, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirBea, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirTotal, 2, ',', '.'); ?> <br>
                                </th>
                            </tr>
                        </tfoot>

                    </table>


                    <!-- OTHER COST -->
                    <caption>
                        <quote class="text-warning"><i>Other Costs</i></quote>
                    </caption>
                    <table class="table table-sm table-hover" style="width: 100%;">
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
                                    <quote class="text-lg"><?php echo number_format($TotalSpkMain, 2, ',', '.'); ?></quote>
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

<style>
    .table .no-bordered td {
        border: none !important;
    }
</style>