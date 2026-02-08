<div class="col-12">
    <div class="card card-info card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                <li class="pt-2 px-3">
                    <h3 class="card-title"><?php echo $NmMsCoaProjectHd; ?></h3>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-two-home-tab" data-toggle="pill" href="#custom-tabs-two-home-5000" role="tab" aria-controls="custom-tabs-two-home" aria-selected="true">Purchase Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-two-profile-tab" data-toggle="pill" href="#custom-tabs-two-profile-5000" role="tab" aria-controls="custom-tabs-two-profile" aria-selected="false">Budgeting</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="custom-tabs-two-tabContent">
                <!-- mengambil detail spk -->
                <div class="tab-pane fade" id="custom-tabs-two-home-5000" role="tabpanel" aria-labelledby="custom-tabs-two-home-tab">

                    <h3>Sewa Alat</h3>
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr class="bg-success">
                                <th class="col-sm-1">No</th>
                                <th class="col-sm-2">Date</th>
                                <th class="col-sm-1">Code</th>
                                <th class="col-sm-2">Name</th>
                                <th class="col-sm-2">Payee</th>
                                <th class="col-sm-2">Doc No</th>
                                <th class="text-right col-sm-2">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $NoAlatSewa = 1;
                            $Gt_JumlahKeluar_S5000 = 0;
                            $q6_S5000 = mysqli_query($koneksi, "SELECT
                                                            ms_alat.NmMsAlat AS NamaKeluar,
                                                            tr_spk_finalsewaalat_hd.TglSpKSewaHd AS TglKeluar,
                                                            tr_spk_finalsewaalat_hd.IdSpkSewaHd AS DocNo,
                                                            ms_supplier.NmSupplier AS PayeeName,
                                                            tr_spk_finalsewaalat_hd.TotalDpp
                                                         FROM
                                                            tr_spk_finalsewaalat_hd,
                                                            ms_alat,
                                                            ms_supplier
                                                        WHERE
                                                            tr_spk_finalsewaalat_hd.IdMsAlat = ms_alat.IdMsAlat AND
                                                            tr_spk_finalsewaalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_spk_finalsewaalat_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                            tr_spk_finalsewaalat_hd.IdProject = '" . $IdProject . "'
                                                        ORDER BY
                                                            tr_spk_finalsewaalat_hd.TglSpKSewaHd
                                                    ");

                            while ($data_q6_S5000 = mysqli_fetch_array($q6_S5000)) {
                                $TglKeluar_S5000 = $data_q6_S5000['TglKeluar'];
                                $KodeKeluar_S5000 = $data_q6_S5000['KodeKeluar'];
                                $NamaKeluar_S5000 = $data_q6_S5000['NamaKeluar'];
                                $JumlahKeluar_S5000  = $data_q6_S5000['TotalDpp']; //po
                                $DocNo_S5000 = $data_q6_S5000['DocNo'];
                                $PayeeName_S5000 =  $data_q6_S5000['PayeeName'];

                                $Gt_JumlahKeluar_S5000 = $Gt_JumlahKeluar_S5000 + $JumlahKeluar_S5000;

                            ?>
                                <tr>
                                    <td><?php echo $NoAlatSewa; ?></td>
                                    <td><?php echo datetoindo($TglKeluar_S5000); ?></td>
                                    <td><?php echo $KodeKeluar_S5000; ?></td>
                                    <td><?php echo $NamaKeluar_S5000; ?></td>
                                    <td><?php echo $PayeeName_S5000; ?></td>
                                    <td>
                                        <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/PoSewaALat/Report/index?<?php echo ('detail_1=' . $DocNo_S5000 . '&detail_2=' . $IdProject . '&detail_3=Rental'); ?>" rel="noopener" target="_blank">
                                            <quote class="text-white"><?php echo $DocNo_S5000; ?></quote> <i class="fa-solid fa-download"></i>
                                        </a>
                                    </td>
                                    <td class="text-right"><?php echo number_format($JumlahKeluar_S5000, 0, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $NoAlatSewa++;
                            }

                            ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-secondary">
                                <th colspan="6">TOTAL</th>
                                <th class="text-right"><?php echo number_format($Gt_JumlahKeluar_S5000, 0, ',', '.'); ?></th>
                            </tr>
                        </tfoot>



                    </table>

                    <h3>Beli Alat</h3>
                    <table class="table table-bordered table-sm" style="width: 100%;">
                        <thead>
                            <tr class="bg-success">
                                <th class="col-sm-1">No</th>
                                <th class="col-sm-2">Date</th>
                                <th class="col-sm-2">Payee</th>
                                <th class="col-sm-2">Doc No</th>
                                <th class="text-right col-sm-2">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q8_B5000 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd  AS IdSpkAlatbeliHd,
                                                            ms_supplier.NmSupplier AS NmSupplierBeli,
                                                            tr_spk_alatbeli_hd.TgkSpkAlatbeliHd,
                                                            tr_spk_alatbeli_hd.TotalDpp
                                                        FROM                                                       
                                                            tr_spk_alatbeli_hd,
                                                            ms_supplier
                                                        WHERE
                                                            tr_spk_alatbeli_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                            tr_spk_alatbeli_hd.IdProject  = '" . $IdProject . "'
                                                        ORDER BY
                                                            tr_spk_alatbeli_hd.TgkSpkAlatbeliHd
                                                    ");
                            while ($data_q8_B5000 = mysqli_fetch_array($q8_B5000)) {
                                $NmAsset_B5000 = $data_q8_B5000['NmAsset'];
                                $IdPoCostDt_B5000 = $data_q8_B5000['DocNo'];
                                $TglKeluarBeli_B5000 = $data_q8_B5000['TgkSpkAlatbeliHd'];
                                $IdAssetProject_B5000  = $data_q8_B5000['IdAssetProject'];
                                $NmSupplierBeli_B5000 = $data_q8_B5000['NmSupplierBeli'];
                                $IdSpkAlatbeliHd_B5000 = $data_q8_B5000['IdSpkAlatbeliHd'];
                                $JumlahKeluarBeli_B5000 = $data_q8_B5000['TotalDpp'];

                                $Gt_JumlahKotorBeli_B5000 = $Gt_JumlahKotorBeli_B5000 + $JumlahKeluarBeli_B5000;

                            ?>
                                <tr>
                                    <td><?php echo $NoBeli; ?></td>
                                    <td><?php echo datetoindo($TglKeluarBeli_B5000); ?></td>
                                    <td><?php echo $NmSupplierBeli_B5000; ?></td>
                                    <td>
                                        <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/PoBeliALat/Report/index?<?php echo ('detail_1=' . $IdSpkAlatbeliHd_B5000 . '&detail_2=' . $IdProject . '&detail_3=Rental'); ?>" rel="noopener" target="_blank">
                                            <quote class="text-white"><?php echo $IdSpkAlatbeliHd_B5000; ?></quote> <i class="fa-solid fa-download"></i>
                                        </a>
                                    </td>
                                    <td class="text-right"><?php echo number_format($JumlahKeluarBeli_B5000, 0, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $NoBeli++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-secondary">
                                <th colspan="4">TOTAL BELI ASSET</th>
                                <th class="text-right"><?php echo number_format($Gt_JumlahKotorBeli_B5000, 0, ',', '.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                    
                    
                    
                    <h3>Service and Maintanance</h3>
                    
                     <table class="table table-bordered table-sm" style="width: 100%;">
                        <thead>
                            <tr class="bg-success">
                                <th class="col-sm-1">No</th>
                                <th class="col-sm-2">Date</th>
                                <th class="col-sm-2">Payee</th>
                                <th class="col-sm-2">Doc No</th>
                                <th class="text-right col-sm-2">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q8_M5000 = mysqli_query($koneksi, "SELECT
                                                                    tr_spk_maintainalat_hd.IdSpkMainAlatHd  AS IdSpkAlatbeliHd,
                                                                    ms_supplier.NmSupplier AS NmSupplierBeli,
                                                                    tr_spk_maintainalat_hd.TglSpkAlatMainHd,
                                                                    tr_spk_maintainalat_hd.TotalDpp
                                                                FROM                                                       
                                                                    tr_spk_maintainalat_hd,
                                                                    ms_supplier
                                                                WHERE
                                                                    tr_spk_maintainalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                    tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                    tr_spk_maintainalat_hd.IdProject  = '" . $IdProject . "'
                                                                ORDER BY
                                                                    tr_spk_maintainalat_hd.TglSpkAlatMainHd
                                                            ");
                            while ($data_q8_M5000 = mysqli_fetch_array($q8_M5000)) {
                                $NmAsset_M5000 = $data_q8_M5000['NmAsset'];
                                $IdPoCostDt_M5000 = $data_q8_M5000['DocNo'];
                                $TglKeluarBeli_M5000 = $data_q8_M5000['TglSpkAlatMainHd'];
                                $IdAssetProject_M5000  = $data_q8_M5000['IdAssetProject'];
                                $NmSupplierBeli_M5000 = $data_q8_M5000['NmSupplierBeli'];
                                $IdSpkAlatbeliHd_M5000 = $data_q8_M5000['IdSpkAlatbeliHd'];
                                $JumlahKeluarBeli_M5000 = $data_q8_M5000['TotalDpp'];

                                $Gt_JumlahKotorBeli_M5000 = $Gt_JumlahKotorBeli_M5000 + $JumlahKeluarBeli_M5000;

                            ?>
                                <tr>
                                    <td><?php echo $NoBeli; ?></td>
                                    <td><?php echo datetoindo($TglKeluarBeli_M5000); ?></td>
                                    <td><?php echo $NmSupplierBeli_M5000; ?></td>
                                    <td>
                                        <a href="Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Report/index?<?php echo ('detail_1=' . $IdSpkAlatbeliHd_M5000 . '&detail_2=' . $IdProject . '&detail_3=Rental'); ?>" rel="noopener" target="_blank">
                                            <quote class="text-white"><?php echo $IdSpkAlatbeliHd_M5000; ?></quote> <i class="fa-solid fa-download"></i>
                                        </a>
                                        
                                    </td>
                                    <td class="text-right"><?php echo number_format($JumlahKeluarBeli_M5000, 0, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $NoBeli++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-secondary">
                                <th colspan="4">TOTAL SERVICE AND MAINTAIN</th>
                                <th class="text-right"><?php echo number_format($Gt_JumlahKotorBeli_M5000, 0, ',', '.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>


                </div>


                <!-- mengambil budget -->
                <div class="tab-pane fade show active" id="custom-tabs-two-profile-5000" role="tabpanel" aria-labelledby="custom-tabs-two-profile-tab">
                    <table class="table table-bordered table-hover table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th style="width: 5%;" class="align-middle text-center">No</th>
                                <th class="col-2 align-middle text-center">Account Name</th>
                                <th class="text-right">Budget(RAP) <br>
                                </th>
                                <th class="text-right col-2">Used Budget <br>
                                </th>
                                <th class="text-right col-2">Available Budget <br>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $No_B5000 = 1;
                            $Gt_Budget_5000 = 0;
                            $Gt_Used_5000 = 0;
                            $Gt_Avail_B5000 = 0;
                            $q4_B5000 = mysqli_query($koneksi, "SELECT
                                                                        tr_project_rap_dt.KdMsCoaProjectDt,
                                                                        ms_coa_project_dt.NmMsCoaProjectDt,
                                                                        SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget
                                                                    FROM
                                                                        tr_project_rap_dt,
                                                                        ms_coa_project_dt
                                                                    WHERE
                                                                        tr_project_rap_dt.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                        tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                        ms_coa_project_dt.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_detail . "'
                                                                    GROUP BY
                                                                        tr_project_rap_dt.KdMsCoaProjectDt
                                                                    ORDER BY
                                                                        tr_project_rap_dt.KdMsCoaProjectDt
                                                                    ");
                            while ($data_q4_B5000 = mysqli_fetch_array($q4_B5000)) {
                                $KdMsCoaProjectDt_B5000 = $data_q4_B5000['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt_B5000 = $data_q4_B5000['NmMsCoaProjectDt'];

                                $TotalBudget_B5000 = $data_q4_B5000['TotalBudget'];
                                $Gt_Budget_5000 = $Gt_Budget_5000 + $TotalBudget_B5000;

                                //===== ALAT SEWA
                                $q5_B5000 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS TotalCredit_B5000
                                                                    FROM
                                                                        tr_spk_finalsewaalat_dt,
                                                                        tr_spk_finalsewaalat_hd
                                                                    WHERE
                                                                        tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_B5000 . "' AND
                                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd AND
                                                                        tr_spk_finalsewaalat_hd.IdProject = '" . $IdProject . "'  AND
                                                                        tr_spk_finalsewaalat_hd.IdTrRapHd = '" . $IdTrRapHd . "' 
                                                                    ");
                                $data_q5_B5000 = mysqli_fetch_array($q5_B5000);
                                $TotalCredit_B5000_dba = $data_q5_B5000['TotalCredit_B5000'];
                                
                                

                                if ($TotalCredit_B5000_dba == '') {
                                    $TotalCredit_B5000 = 0;
                                } else {
                                    $TotalCredit_B5000 = $TotalCredit_B5000_dba;
                                }

                                //echo 'sewa = '.$TotalCredit_B5000.'<br>';

                                //ALAT BELI
                                $q5_1_B5000 = mysqli_query($koneksi, "SELECT
                                                                            SUM(tr_spk_alatbeli_dt.TotalDpp) AS TotalBeli_B5000
                                                                        FROM
                                                                            tr_spk_alatbeli_dt,
                                                                            tr_spk_alatbeli_hd
                                                                        WHERE
                                                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd = tr_spk_alatbeli_dt.IdSpkAlatbeliHd AND
                                                                            tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                            tr_spk_alatbeli_hd.IdProject = '" . $IdProject . "' AND
                                                                            tr_spk_alatbeli_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_B5000 . "'
                                                                    ");
                                $data_q5_1_B5000 = mysqli_fetch_array($q5_1_B5000);
                                $TotalBeli_dba_B5000 = $data_q5_1_B5000['TotalBeli_B5000'];

                                if ($TotalBeli_dba_B5000 == '') {
                                    $BudgetTerpakaiBeli_B5000 = 0;
                                } else {
                                    $BudgetTerpakaiBeli_B5000 = $TotalBeli_dba_B5000;
                                }

                                //echo 'beli = '.$BudgetTerpakaiBeli_B5000.'<br>';

                                //ALAT COST
                                $q5_2_B5000 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_alat_cost_dt.JumlahKotor) AS BudgetTerpakaiCost_B5000
                                                                    FROM
                                                                        tr_alat_cost_dt,
                                                                        tr_spk_alatbeli_hd
                                                                    where
                                                                        tr_alat_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_B5000 . "' AND
                                                                        tr_alat_cost_dt.IdSpkAlatbeliHd  = tr_spk_alatbeli_hd.IdSpkAlatbeliHd  AND
                                                                        tr_spk_alatbeli_hd.IdProject = '" . $IdProject . "' AND
                                                                        tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd . "'
                                                                ");

                                $data_q5_2_B5000 = mysqli_fetch_array($q5_2_B5000);
                                $BudgetTerpakaiCost_dba_B5000 = $data_q5_2['BudgetTerpakaiCost_B5000'];

                                if ($BudgetTerpakaiCost_dba_B5000 == '') {
                                    $BudgetTerpakaiCost_B5000 = 0;
                                } else {
                                    $BudgetTerpakaiCost_B5000 = $BudgetTerpakaiCost_dba_B5000;
                                }
                                
                                
                                //ALAT MAINTAIN
                                $q5_1_M5000 = mysqli_query($koneksi, "SELECT
                                                                            SUM(tr_spk_maintainalat_dt.TotalDpp) AS TotalBeli_M5000
                                                                        FROM
                                                                            tr_spk_maintainalat_dt,
                                                                            tr_spk_maintainalat_hd
                                                                        WHERE
                                                                            tr_spk_maintainalat_hd.IdSpkMainAlatHd = tr_spk_maintainalat_dt.IdSpkMainAlatHd AND
                                                                            tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                            tr_spk_maintainalat_hd.IdProject = '" . $IdProject . "' AND
                                                                            tr_spk_maintainalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_B5000 . "'
                                                                    ");
                                                                    
                                $data_q5_1_M5000 = mysqli_fetch_array($q5_1_M5000);
                                $TotalBeli_dba_M5000 = $data_q5_1_M5000['TotalBeli_M5000'];

                                if ($TotalBeli_dba_M5000 == '') {
                                    $BudgetTerpakaiBeli_M5000 = 0;
                                } else {
                                    $BudgetTerpakaiBeli_M5000 = $TotalBeli_dba_M5000;
                                }



                                //echo '$BudgetTerpakaiBeli_M5000 = '.$BudgetTerpakaiBeli_M5000.'<br>';






                                $TotalUsedBudget_5000 = $TotalCredit_B5000 + $BudgetTerpakaiBeli_B5000 + $BudgetTerpakaiCost_B5000 + $BudgetTerpakaiBeli_M5000;
                                $AvaiBudget_B5000 = $TotalBudget_B5000 -  $TotalUsedBudget_5000;

                                $Gt_Used_5000 = $Gt_Used_5000 + $TotalUsedBudget_5000;
                                $Gt_Avail_B5000 = $Gt_Avail_B5000 + $AvaiBudget_B5000;

                            ?>

                                <tr>
                                    <td class="align-middle"><?php echo $No_B5000; ?></td>
                                    <td>
                                        <?php echo $KdMsCoaProjectDt_B5000; ?><br>
                                        <quote class="text-muted"><?php echo $NmMsCoaProjectDt_B5000; ?></quote>
                                    </td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalBudget_B5000, 0, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalUsedBudget_5000, 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($AvaiBudget_B5000, 0, ',', '.'); ?>
                                    </td>
                                </tr>

                            <?php
                                $No_B5000++;
                            }
                            ?>


                        </tbody>
                        <tfoot>
                            <tr class=''>
                                <th colspan="2" class="align-middle text-center">TOTAL</th>
                                <th class="text-right align-middle"><?php echo number_format($Gt_Budget_5000, 0, ',', '.'); ?></th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Used_5000, 0, ',', '.'); ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Avail_B5000, 0, ',', '.'); ?>
                                </th>

                            </tr>
                        </tfoot>
                    </table>


                </div>
            </div>
        </div>
    </div>
</div>