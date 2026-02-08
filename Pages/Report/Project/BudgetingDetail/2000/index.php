<div class="col-12">
    <div class="card card-info card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                <li class="pt-2 px-3">
                    <h3 class="card-title"><?php echo $NmMsCoaProjectHd; ?></h3>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-two-home-tab" data-toggle="pill" href="#custom-tabs-two-home-2000" role="tab" aria-controls="custom-tabs-two-home" aria-selected="true">Purchase Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-two-profile-tab" data-toggle="pill" href="#custom-tabs-two-profile-2000" role="tab" aria-controls="custom-tabs-two-profile" aria-selected="false">Budgeting</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="custom-tabs-two-tabContent">
                <!-- mengambil detail spk -->
                <div class="tab-pane fade" id="custom-tabs-two-home-2000" role="tabpanel" aria-labelledby="custom-tabs-two-home-tab">
                    <p class="text-warning">* Hanya menampilkan PO yang sudah di approve dan pembayaran yang sudha diapprove</p>

                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>PO No</th>
                                <th>Vendor</th>
                                <th class="text-right">DPP</th>
                                <th class="text-right">PPN</th>
                                <th class="text-right">PPN</th>
                                <th class="text-right">Other Costs</th>
                                <th class="text-right">Total SPK</th>
                                <th class="text-right">Payment</th>
                                <th class="text-right">View</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $NoMaterial = 1;

                            $gt_dpp_2000 = 0;
                            $gt_ppn_2000 = 0;
                            $gt_pph_2000 = 0;
                            $gt_cost_2000 = 0;
                            $gt_TotalSpk_2000 = 0;

                            $gt_TotalPayment_2000 = 0;
                            $Gt_TotalDpp_2000 = 0;

                            $q1_2000 = mysqli_query($koneksi, "SELECT
                                                                tr_po_hd.IdPoHd,
                                                                tr_po_hd.TglPoHd,
                                                                tr_po_hd.IdSupplier,
                                                                tr_po_hd.TotalDpp,
                                                                tr_po_hd.TotalCost,
                                                                ms_supplier.NmSupplier,
                                                                tr_po_hd.NilaiPpn,
                                                                tr_po_hd.NilaiPph,
                                                                tr_po_hd.GrandTotalPoHd
                                                            FROM
                                                                tr_po_hd,
                                                                ms_supplier
                                                            WHERE
                                                                tr_po_hd.IdProject = '" . $IdProject . "' AND
                                                                tr_po_hd.StatusPoHd not in('a','b','r','y') AND
                                                                tr_po_hd.IdSupplier  = ms_supplier.IdSupplier
                                                            ");

                            while ($data_q1_2000 = mysqli_fetch_assoc($q1_2000)) {
                                $IdSpkUpahHd_2000 = $data_q1_2000['IdPoHd'];
                                $TglCreateSpkUpahHd_2000 = $data_q1_2000['TglPoHd'];
                                $IdMandor_2000 = $data_q1_2000['IdSupplier'];
                                $NmMandor_2000 = $data_q1_2000['NmSupplier'];

                                $TotalDpp_2000 = $data_q1_2000['TotalDpp'];
                                $TotalCost_2000 = $data_q1_2000['TotalCost'];
                                $NilaiPpn_2000 = $data_q1_2000['NilaiPpn'];
                                $NilaiPph_2000 = $data_q1_2000['NilaiPph'];
                                $TotalSpk_2000  = $data_q1_2000['GrandTotalPoHd'];

                                //mengambil total opname
                                $q1_pay_2000 = mysqli_query($koneksi, "SELECT
                                                                            SUM(TotalTagihan) AS TotalPayment_2000
                                                                        FROM
                                                                            tr_material_payment
                                                                        WHERE
                                                                            tr_material_payment.IdPoHd = '" . $IdSpkUpahHd_2000 . "' AND
                                                                            tr_material_payment.StatusMaterialPay not in('a','b')
                                                                        ");
                                $data_q1_pay_2000 = mysqli_fetch_assoc($q1_pay_2000);
                                $TotalPayment_2000 = $data_q1_pay_2000['TotalPayment_2000'];


                                //total
                                $gt_dpp_2000 = $gt_dpp_2000 + $TotalDpp_2000;
                                $gt_ppn_2000 = $gt_ppn_2000 + $NilaiPpn_2000;
                                $gt_pph_2000 = $gt_pph_2000 + $NilaiPph_2000;
                                $gt_cost_2000 = $gt_cost_2000 + $TotalCost_2000;
                                $gt_TotalSpk_2000 = $gt_TotalSpk_2000 + $TotalSpk_2000;
                               
                                $gt_TotalPayment_2000 = $gt_TotalPayment_2000 + $TotalPayment_2000;

                                //persen
                                $PersenPayment_2000 = ($TotalPayment_2000 / $TotalSpk_2000) * 100;



                            ?>
                                <tr>
                                    <td class='align-middle'><?php echo $NoMaterial; ?></td>
                                    <td class='align-middle'><?php echo datetoindo($TglCreateSpkUpahHd_2000); ?></td>
                                    <td class='align-middle'><?php echo $IdSpkUpahHd_2000; ?></td>
                                    <td class='align-middle'><?php echo $NmMandor_2000; ?></td>
                                    <td class='align-middle text-right'><?php echo number_format($TotalDpp_2000, 2, ',', '.'); ?></td>
                                    <td class='align-middle text-right'><?php echo number_format($NilaiPpn_2000, 2, ',', '.'); ?></td>
                                    <td class='align-middle text-right'><?php echo number_format($NilaiPph_2000, 2, ',', '.'); ?></td>
                                    <td class='align-middle text-right'><?php echo number_format($TotalCost_2000, 2, ',', '.'); ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalSpk_2000, 2, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalPayment_2000, 2, ',', '.'); ?><br>
                                        <quote class="text-warning"><i><?php echo number_format($PersenPayment_2000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                    </td>
                                    <td class="text-right align-middle">
                                        <a target="_blank" href="media?page=c215&<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdSpkUpahHd_2000.'&detail_3=Purchasing&detail_4=0'); ?>" class="btn btn-outline-info btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                    </td>
                                </tr>
                            <?php
                                $NoMaterial++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <?php
                            $PersenGt_Payment_2000 = ($gt_TotalPayment_2000 / $gt_TotalSpk_2000) * 100;
                            ?>
                            <tr>
                                <th colspan='4'>TOTAL</th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($gt_dpp_2000, 2, ',', '.'); ?>
                                </th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($gt_ppn_2000, 2, ',', '.'); ?>
                                </th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($gt_pph_2000, 2, ',', '.'); ?>
                                </th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($gt_cost_2000, 2, ',', '.'); ?>
                                </th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($gt_TotalSpk_2000, 2, ',', '.'); ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($gt_TotalPayment_2000, 2, ',', '.'); ?><br>
                                    <quote class="text-warning"><i><?php echo number_format($PersenGt_Payment_2000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>


                <!-- mengambil budget -->
                <div class="tab-pane fade show active" id="custom-tabs-two-profile-2000" role="tabpanel" aria-labelledby="custom-tabs-two-profile-tab">
                    <table class="table table-bordered table-hover table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th class="col-1">No</th>
                                <th class="col-1">Account Code</th>
                                <th class="col-2">Account Name</th>
                                <th class="text-right col-2">Budget</th>
                                <th class="text-right col-2">Used(Material)</th>
                                <th class="text-right col-2">Used(Costs)</th>
                                <th class="text-right col-2">Available</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $noBawah_2000 = 1;
                            $Gt_Budget_2000 = 0;
                            $Gt_Used_2000 = 0;
                            $Gt_Avail_2000 = 0;
                            $Gt_BudgetCost_2000 = 0;

                            $q4_2000 = mysqli_query($koneksi, "SELECT
                                                                tr_project_rap_dt.KdMsCoaProjectDt,
                                                                ms_coa_project_dt.NmMsCoaProjectDt,
                                                                SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget_2000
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
                            while ($data_q4_2000 = mysqli_fetch_array($q4_2000)) {
                                $KdMsCoaProjectDt_2000 = $data_q4_2000['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt_2000 = $data_q4_2000['NmMsCoaProjectDt'];

                                $TotalBudget_2000 = $data_q4_2000['TotalBudget_2000'];
                                $Gt_Budget_2000 = $Gt_Budget_2000 + $TotalBudget_2000;

                                //material
                                    $q5_2000 = mysqli_query($koneksi,"SELECT
                                                                        SUM(tr_po_dt.Subtotal) AS TotalCredit_2000
                                                                    FROM
                                                                        tr_po_dt,
                                                                        ms_inventory_barang,
                                                                        tr_po_hd
                                                                    WHERE
                                                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                        ms_inventory_barang.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_2000."' AND
                                                                        tr_po_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                                                        tr_po_hd.IdProject = '".$IdProject."' AND
                                                                        tr_po_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' AND
                                                                        tr_po_hd.StatusPoHd not in ('r','y')
                                                                    ");

                                    $data_q5_2000 = mysqli_fetch_array($q5_2000);
                                    $TotalCredit_2000 = $data_q5_2000['TotalCredit_2000'];
                                    
                                    

                                //other cost
                                    $q6_2000 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_po_cost_dt.JumlahKotor) AS BudgetTerpakaiCostMaterial
                                                                FROM
                                                                    tr_po_cost_dt,
                                                                    tr_po_hd
                                                                where
                                                                    tr_po_cost_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_2000."' AND
                                                                    tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                                    tr_po_hd.IdProject = '".$IdProject."' AND
                                                                    tr_po_hd.StatusPoHd not in ('r','y')
                                                            ");
                                    $data_q6_2000 = mysqli_fetch_array($q6_2000);
                                    $BudgetTerpakaiCostMaterial_dba = $data_q6_2000['BudgetTerpakaiCostMaterial'];

                                    if($BudgetTerpakaiCostMaterial_dba == ''){
                                        $TotalBudgetCost_2000 = 0;
                                    }
                                    else {
                                        $TotalBudgetCost_2000 = $BudgetTerpakaiCostMaterial_dba;
                                    }


                                    $AvaiBudget_2000 = $TotalBudget_2000 - $TotalCredit_2000 - $TotalBudgetCost_2000;

                                    $Gt_Avail_2000 = $Gt_Avail_2000 + $AvaiBudget_2000;
                                    $Gt_Used_2000 = $Gt_Used_2000 + $TotalCredit_2000;
                                    $Gt_BudgetCost_2000 = $Gt_BudgetCost_2000 + $TotalBudgetCost_2000;

                                    


                                //persen

                                $PersenAvail_Cek_2000 = round((($AvaiBudget_2000 / $TotalBudget_2000) * 100), 2);
                                if ($PersenAvail_Cek_2000 >= 0) {
                                    $PersenAvail_2000 = $PersenAvail_Cek_2000;
                                } else {
                                    $PersenAvail_2000 = 0;
                                }
                                $PersenAvail_Kata_2000 = '<i><quote class="text-warning">' . $PersenAvail_2000 . ' % from budget</quote></i>';


                            ?>
                                <tr>
                                    <td class="align-middle"><?php echo $noBawah_2000; ?></td>
                                    <td class="align-middle"><?php echo $KdMsCoaProjectDt_2000; ?></td>
                                    <td class="align-middle"><?php echo $NmMsCoaProjectDt_2000; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalBudget_2000, 0, ',', '.'); ?></td>
                                    <td class="text-right align-middle">
                                        <?php echo number_format($TotalCredit_2000, 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-right align-middle">
                                        <?php echo number_format($TotalBudgetCost_2000, 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($AvaiBudget_2000, 0, ',', '.'); ?><br>
                                        <?php echo $PersenAvail_Kata_2000; ?>
                                    </td>
                                </tr>
                            <?php
                                $noBawah_2000++;
                            }
                            ?>
                        </tbody>

                        <tfoot>
                            <?php
                                $Persen_Gt_Avail_cek_2000 = round((($Gt_Avail_2000/$Gt_Budget_2000)*100),2);
                                    if($Persen_Gt_Avail_cek_2000 >= 0 ){
                                        $Persen_Gt_Avail_2000 = $Persen_Gt_Avail_cek_2000;
                                        
                                    }
                                    else {
                                        $Persen_Gt_Avail_2000 = 0;
                                    }
                                    $Persen_Gt_Avail_Kata_2000 = '<i><quote class="text-warning">'.$Persen_Gt_Avail_2000.' % from budget</quote></i>';

                                

                            ?>
                            <tr>
                                <th colspan="3" class="align-middle text-center">TOTAL</th>
                                <th class="text-right align-middle"><?php echo number_format($Gt_Budget_2000, 2, ',', '.'); ?></th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($Gt_Used_2000,0,',','.'); ?>
                                </th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($Gt_BudgetCost_2000,0,',','.'); ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Avail_2000,0,',','.'); ?><br>
                                    <?php echo $Persen_Gt_Avail_Kata_2000; ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>


                </div>
            </div>
        </div>
    </div>
</div>