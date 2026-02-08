<?php
//RAP
if ($PakaiRap == 'y') {
?>
    <div class="row bg-dark">
        <div class="col-sm">
            <div class="card-footer">
                <div class="row">
                    <?php
                    //mengambil jatah maerials
                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget_02,
                                                                        tr_project_rap_hd.IdTrRapHd
                                                                    FROM
                                                                        tr_project_rap_dt,
                                                                        ms_coa_project_dt,
                                                                        ms_coa_project_hd,
                                                                        tr_project_rap_hd
                                                                    WHERE
                                                                        tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt and
                                                                        ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd and
                                                                        ms_coa_project_hd.KdMsCoaProjectHd = 2 AND
                                                                        tr_project_rap_dt.IdTrRapHd = tr_project_rap_hd.IdTrRapHd AND
                                                                        tr_project_rap_hd.IdProject = '" . $IdProject . "'
                                                                ");
                    $data_q2 = mysqli_fetch_array($q2);
                    $TotalBudget_02 = $data_q2['TotalBudget_02'];
                    $IdTrRapHd = $data_q2['IdTrRapHd'];

                    //mengambil budget terpakai daru tr_dpo_3 
                    $q2_2 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_dpo_3.SubtotalDpp) AS TotalTerpakai_Dpo
                                                    FROM
                                                        tr_dpo_3,
                                                        ms_inventory_barang
                                                    WHERE
                                                        tr_dpo_3.IdProject = '$IdProject' AND
                                                        tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang AND
                                                        tr_dpo_3.StatusDpo3 = 'a' AND
                                                        tr_dpo_3.KdMsCoaProjectHd = 2
                                                    ");
                    $data_q2_2 = mysqli_fetch_assoc($q2_2);
                    $TotalTerpakai_Dpo = $data_q2_2['TotalTerpakai_Dpo'];


                    //mengambil budget yang sudah terpakai dari tr_po_dt
                    $q2_1 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_po_dt.Subtotal) AS TotalTerpakai_02,
                                                                        tr_po_hd.Ppn
                                                                    FROM
                                                                        tr_po_dt,
                                                                        tr_po_hd,
                                                                        ms_coa_project_dt,
                                                                        ms_coa_project_hd,
                                                                        ms_inventory_barang
                                                                    WHERE
                                                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                        tr_po_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                                        tr_po_hd.IdProject = '" . $IdProject . "' AND
                                                                        ms_inventory_barang.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                        ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd AND
                                                                        ms_coa_project_hd.KdMsCoaProjectHd = 2 
                                                                ");
                    $data_q2_1 = mysqli_fetch_array($q2_1);
                    $TotalTerpakai_02_kotor = $data_q2_1['TotalTerpakai_02'];

                    $Ppn = $data_q2_1['Ppn'];

                    if ($Ppn == 'n') {
                        //mengambil ppn
                        $q6 = mysqli_query($koneksi, "SELECT 
                                                                        NilaiTax 
                                                                    FROM 
                                                                        ms_tax
                                                                    WHERE
                                                                        NmTax = 'PPN'
                                                                    ");
                        $data_q6 = mysqli_fetch_array($q6);
                        $NilaiTax_kotor = $data_q6['NilaiTax'];

                        $DppRasio = 1 + ($NilaiTax_kotor / 100);
                        $TotalTerpakai_02_po = ceil($TotalTerpakai_02_kotor / $DppRasio);
                    } else {
                        $TotalTerpakai_02_po =  $TotalTerpakai_02_kotor;
                    }

                    //cek budget dari tr_po_cost_dt
                    //mengambil total budget terpakai pada other cost
                    $q3_1 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_po_cost_dt.JumlahKotor) AS BudgetTerpakaiCost
                                                                    FROM
                                                                        tr_po_cost_dt,
                                                                        tr_po_hd,
                                                                        ms_coa_project_dt
                                                                    where
                                                                        tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                                        tr_po_hd.IdProject = '" . $IdProject . "' AND
                                                                        ms_coa_project_dt.KdMsCoaProjectDt = tr_po_cost_dt.KdMsCoaProjectDt AND
                                                                        ms_coa_project_dt.KdMsCoaProjectHd = 2

                                                                ");
                    $data_q3_1 = mysqli_fetch_array($q3_1);
                    $BudgetTerpakaiCost_dba = $data_q3_1['BudgetTerpakaiCost'];

                    if ($BudgetTerpakaiCost_dba == '') {
                        $BudgetTerpakaiCost = 0;
                    } else {
                        $BudgetTerpakaiCost = $BudgetTerpakaiCost_dba;
                    }

                    $TotalTerpakai_02 = $TotalTerpakai_02_po + $BudgetTerpakaiCost + $TotalTerpakai_Dpo;


                    $LimitBudget_02_hitung = $TotalBudget_02 - $TotalTerpakai_02;

                    if ($LimitBudget_02_hitung >= 0) {
                        $LimitBudget_02 = '<quote class = "text-success">' . number_format($LimitBudget_02_hitung, 0, ',', '.') . '</quote>';
                    } else {
                        $LimitBudget_02 = '<quote class = "text-danger">' . number_format($LimitBudget_02_hitung, 0, ',', '.') . '</quote>';
                    }

                    $Persen_02_hitung = ($TotalTerpakai_02 / $TotalBudget_02) * 100;

                    if ($Persen_02_hitung < 100) {
                        $Persen_02 = '<span class="description-percentage text-success h3 text-bold">' . number_format($Persen_02_hitung, 2, ',', '.') . ' %</span>';
                    } else if ($Persen_02_hitung > 100) {
                        $Persen_02 = '<span class="description-percentage text-danger h3">' . number_format($Persen_02_hitung, 2, ',', '.') . ' %</span>';
                    } else {
                        $Persen_02 = '<span class="description-percentage text-warning h3">' . number_format($Persen_02_hitung, 2, ',', '.') . ' %</span>';
                    }


                    ?>


                    <div class="col-sm col-6">
                        <div class="description-block border-right">
                            <div class="row h6">
                                <div class="col-sm-12 text-center">
                                    MATERIALS RAP Budget
                                </div>
                                <div class="col-sm-12 text-center">
                                    <?php echo $IdTrRapHd; ?>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-sm col-6">
                        <div class="description-block border-right">

                            <div class="row text-warning h6">
                                <div class="col-sm-12 text-center">
                                    Locked Budget
                                </div>
                                <div class="col-sm-12 text-center">
                                    Rp. <?php echo number_format($TotalBudget_02, 0, ',', '.'); ?>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="col-sm col-6">
                        <div class="description-block border-right">
                            <div class="row text-danger h6">
                                <div class="col-sm-12 text-center">
                                    Used Budget
                                </div>
                                <div class="col-sm-12 text-center">
                                    Rp. <?php echo number_format($TotalTerpakai_02, 0, ',', '.'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm col-6">
                        <div class="description-block border-right">
                            <div class="row text-success h6">
                                <div class="col-sm-12 text-center">
                                    Open Limit
                                </div>
                                <div class="col-sm-12 text-center">
                                    Rp. <?php echo $LimitBudget_02; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm col-6">
                        <div class="description-block">
                            <div class="row text-success">
                                <div class="col-sm-12 text-center align-middle">
                                    <?php echo $Persen_02; //prosentase 
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
} else {
?>
    <div class="row bg-dark text-center">
        <div class="col-sm">
            <div class="card-footer ">
                <h5><?php echo strtoupper('No Assigned Project Budget'); ?></h5>
            </div>
        </div>
    </div>
<?php
}
?>