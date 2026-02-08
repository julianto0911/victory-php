<?php
//RAP
if ($PakaiRap == 'y') {
?>
    <div class="row bg-dark">
        <div class="col-sm">
            <div class="card-footer">
                <div class="row">
                    <?php
                    //========> JATAH ALAT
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
                                                    ms_coa_project_hd.KdMsCoaProjectHd = 5 AND
                                                    tr_project_rap_dt.IdTrRapHd = tr_project_rap_hd.IdTrRapHd AND
                                                    tr_project_rap_hd.IdProject = '" . $IdProjectDefault . "'
                                            ");
                    $data_q2 = mysqli_fetch_array($q2);
                    $TotalBudget = $data_q2['TotalBudget_02'];
                    $IdTrRapHd = $data_q2['IdTrRapHd'];

                    //========> TERPAKAI DARI BELI ALAT tr_spk_alatbeli_hd
                    $q30 = mysqli_query($koneksi, "SELECT
                                                        SUM(TotalDpp) AS DppBeli,
                                                        SUM(TotalCost) AS CostBeli 
                                                    FROM
                                                        tr_spk_alatbeli_hd
                                                    WHERE
                                                        IdTrRapHd = '$IdTrRapHd' AND
                                                        KdMsCoaProjectHd = '5' AND
                                                        IdProject = '$IdProjectDefault'
                                                ");
                    $data_q30 = mysqli_fetch_assoc($q30);
                    $DppBeli = $data_q30['DppBeli'];
                    $CostBeli = $data_q30['CostBeli'];
                    $TotalTerpakaiBeli = $DppBeli + $CostBeli;

                    //========> TERPAKAI DARI SEWA ALAT tr_spk_finalsewaalat_hd
                    $q31 = mysqli_query($koneksi, "SELECT
                                                        SUM(TotalDpp) AS DppSewa 
                                                    FROM
                                                        tr_spk_finalsewaalat_hd
                                                    WHERE
                                                        IdTrRapHd = '$IdTrRapHd' AND
                                                        IdProject = '$IdProjectDefault'
                                                ");
                    $data_q31 = mysqli_fetch_assoc($q31);
                    $DppSewa = $data_q31['DppSewa'];
                    $TotalTerpakaiSewa = $DppSewa;


                    //========> TERPAKAI DARI MAINTAIN ALAT tr_spk_alatbeli_hd
                    $q32 = mysqli_query($koneksi, "SELECT
                                                        SUM(TotalDpp) AS DppMaintain,
                                                        SUM(TotalMiscCost) AS CostMaintain
                                                    FROM
                                                        tr_spk_maintainalat_hd
                                                    WHERE
                                                        IdTrRapHd = '$IdTrRapHd' AND
                                                        KdMsCoaProjectHd = '5' AND
                                                        IdProject = '$IdProjectDefault'
                                                ");
                    $data_q32 = mysqli_fetch_assoc($q32);
                    $DppMaintain = $data_q32['DppMaintain'];
                    $CostMaintain = $data_q32['CostMaintain'];
                    $TotalTerpakaiMaintain = $DppMaintain + $CostMaintain;

                    $TotalBudgetTerpakai =  $TotalTerpakaiBeli + $TotalTerpakaiSewa + $TotalTerpakaiMaintain;

                    $LimitBudget_02_hitung = $TotalBudget - $TotalBudgetTerpakai;

                    if ($LimitBudget_02_hitung >= 0) {
                        $LimitBudget_02 = '<quote class = "text-success">' . number_format($LimitBudget_02_hitung, 0, ',', '.') . '</quote>';
                    } else {
                        $LimitBudget_02 = '<quote class = "text-danger">' . number_format($LimitBudget_02_hitung, 0, ',', '.') . '</quote>';
                    }

                    $Persen_02_hitung = ($TotalBudgetTerpakai / $TotalBudget) * 100;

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
                                    ALAT RAP Budget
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
                                    Rp. <?php echo number_format($TotalBudget, 0, ',', '.'); ?>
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
                                    Rp. <?php echo number_format($TotalBudgetTerpakai, 0, ',', '.'); ?>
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