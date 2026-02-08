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
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Desciption</th>
                                <th class="text-right">Qty</th>
                                <th class="text-center">Amount</th>
                                <th class="text-right">Net Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;

                            $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_finalsewaalat_dt.NmAlatSewaDt,
                                                                tr_spk_finalsewaalat_dt.QtySewaDt,
                                                                tr_spk_finalsewaalat_dt.UraianSewaDt,
                                                                tr_spk_finalsewaalat_dt.DppSatuan,
                                                                tr_spk_finalsewaalat_dt.IdPpn,
                                                                tr_spk_finalsewaalat_dt.IdPph,
                                                                tr_spk_finalsewaalat_dt.IdSpkSewaDt,
                                                                tr_spk_finalsewaalat_dt.NilaiPpn,
                                                                tr_spk_finalsewaalat_dt.NilaiPph,
                                                                tr_spk_finalsewaalat_dt.NetAmountDt,
                                                                tr_spk_finalsewaalat_hd.TotalDpp,
                                                                tr_spk_finalsewaalat_hd.TotalPpn,
                                                                tr_spk_finalsewaalat_hd.TotalPph,
                                                                tr_spk_finalsewaalat_hd.GrandTotal,
                                                                tr_spk_finalsewaalat_hd.TotalDppLain,
                                                                tr_spk_finalsewaalat_dt.TotalDpp AS TotalDppDt,
                                                                tr_spk_finalsewaalat_dt.KdMsCoaProjectDt
                                                            FROM
                                                                tr_spk_finalsewaalat_dt,
                                                                tr_spk_finalsewaalat_hd
                                                            WHERE
                                                                tr_spk_finalsewaalat_dt.IdSpkSewaHd = '$IdSpkSewaHd' AND
                                                                tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd
                                                        ");

                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $NmAlatSewaDt = $data_q1['NmAlatSewaDt'];
                                $UraianSewaDt  = $data_q1['UraianSewaDt'];
                                $QtySewaDt  = $data_q1['QtySewaDt'];
                                $DppSatuan = $data_q1['DppSatuan'];
                                $IdSpkSewaDt = $data_q1['IdSpkSewaDt'];
                                $TotalDppLain  = $data_q1['TotalDppLain'];
                                $TotalDppDt = $data_q1['TotalDppDt'];

                                //ppn
                                $IdPpn = $data_q1['IdPpn'];
                                $qPpn = mysqli_query($koneksi, "SELECT
                                                                    KetTax AS KetPpn,
                                                                    NilaiTax AS PersenPpn
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                                ");

                                $data_qPpn = mysqli_fetch_array($qPpn);
                                $KetPpn = $data_qPpn['KetPpn'];
                                $PersenPpn = $data_qPpn['PersenPpn'];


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

                                //per row
                                $NetAmount = $data_q1['NetAmountDt'];
                                $NilaiPpn = $data_q1['NilaiPpn'];
                                $NilaiPph = $data_q1['NilaiPph'];

                                //total
                                $Gt_Dpp = $data_q1['TotalDpp'];
                                $NilaiAkhirPpn = $data_q1['TotalPpn'];
                                $NilaiAkhirPph = $data_q1['TotalPph'];
                                $NilaiAkhirTotal = $data_q1['GrandTotal'];


                                //budget show
                                $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
                                if ($KdMsCoaProjectDt == '0') {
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

                                    $BudgetMuncul = '<quote class="text-warning"><i>' . $KdMsCoaProjectDt . ' - ' . ucwords(strtolower($NmMsCoaProjectDt)) . '</i></quote>';
                                }

                            ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td>
                                        ID # <?php echo $IdSpkSewaDt; ?><br>
                                        <?php echo ucwords($NmAlatSewaDt); ?><br>
                                        <quote class="text-muted"><?php echo ucwords($UraianSewaDt); ?></quote><br>
                                        <?php echo $BudgetMuncul; ?>
                                    </td>
                                    <td class="text-right"><?php echo number_format($QtySewaDt, 2, ',', '.'); ?></td>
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
                                                Subtotal (DPP)
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($TotalDppDt, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row text-warning">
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
                                    </td>
                                    <td class="text-right"><?php echo number_format($NetAmount, 2, ',', '.'); ?></td>
                                </tr>

                            <?php
                                $no++;
                            }

                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th class="text-right" colspan="4">
                                    DPP Full <br>
                                    Dpp Atas PPN <br>
                                    PPN <br>
                                    PPH <br>
                                    Grand Total
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Dpp, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($TotalDppLain, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirPpn, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirPph, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirTotal, 2, ',', '.'); ?> <br>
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