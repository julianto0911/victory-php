<div class="col-12">
    <div class="card card-info card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                <li class="pt-2 px-3">
                    <h3 class="card-title"><?php echo $NmMsCoaProjectHd; ?></h3>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-two-home-tab" data-toggle="pill" href="#custom-tabs-two-home-3000" role="tab" aria-controls="custom-tabs-two-home" aria-selected="true">Work Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-two-profile-tab" data-toggle="pill" href="#custom-tabs-two-profile-3000" role="tab" aria-controls="custom-tabs-two-profile" aria-selected="false">Budgeting</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="custom-tabs-two-tabContent">
                <!-- mengambil detail spk -->
                <div class="tab-pane fade show active" id="custom-tabs-two-home-3000" role="tabpanel" aria-labelledby="custom-tabs-two-home-tab">
                    <p class="text-warning">* Hanya menampilkan SPK yang sudah di approve dan pembayaran yang sudha diapprove</p>

                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Spk No</th>
                                <th>Mandor</th>
                                <th>Pekerjaan</th>
                                <th class="text-right">Total Spk</th>
                                <th class="text-right">Total Opname</th>
                                <th class="text-right">Total Payment</th>
                                <th class="text-right">View</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $NoSubkon = 1;

                            $gt_TotalSpk_3000 = 0;
                            $gt_TotalOpname_3000 = 0;
                            $gt_TotalPayment_3000 = 0;

                            $q1_3000 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_subkon_hd.IdSpkSubkonHd,
                                                                tr_spk_subkon_hd.TglSpkSubkonHd,
                                                                tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                                                tr_spk_subkon_hd.IdSupplier,
                                                                tr_spk_subkon_hd.TotalDpp,
                                                                ms_supplier.NmSupplier
                                                            FROM
                                                                tr_spk_subkon_hd,
                                                                ms_supplier
                                                            WHERE
                                                                tr_spk_subkon_hd.IdProject = '" . $IdProject . "' AND
                                                                tr_spk_subkon_hd.StatusSubkonHd not in('a') AND
                                                                tr_spk_subkon_hd.IdSupplier  = ms_supplier.IdSupplier AND
                                                                tr_spk_subkon_hd.IdTrRapHd = '" . $IdTrRapHd . "'
                                                            ");

                            while ($data_q1_3000 = mysqli_fetch_assoc($q1_3000)) {
                                $IdSpkUpahHd_3000 = $data_q1_3000['IdSpkSubkonHd'];
                                $TglCreateSpkUpahHd_3000 = $data_q1_3000['TglSpkSubkonHd'];
                                $NmPekerjaan_3000 = $data_q1_3000['NmPekerjaanSubkonHd'];
                                $IdMandor_3000 = $data_q1_3000['IdSupplier'];
                                $TotalSpk_3000 = $data_q1_3000['TotalDpp'];
                                $NmMandor_3000 = $data_q1_3000['NmSupplier'];

                                //mengambil total opname
                                $q1_op_3000 = mysqli_query($koneksi, "SELECT
                                                                        SUM(TotalOpname) AS TotalOpname_3000
                                                                    FROM
                                                                        tr_opname_subkon_hd
                                                                    WHERE
                                                                        tr_opname_subkon_hd.IdSpkSubkonHd = '" . $IdSpkUpahHd_3000 . "' AND
                                                                        tr_opname_subkon_hd.StatusOpnameSubkonHd not in('a','b')
                                                                    ");
                                $data_q1_op_3000 = mysqli_fetch_assoc($q1_op_3000);
                                $TotalOpname_3000 = $data_q1_op_3000['TotalOpname_3000'];

                                //mengambil total opname
                                $q1_pay_3000 = mysqli_query($koneksi, "SELECT
                                                                            SUM(DppTagihan) AS TotalPayment_3000
                                                                        FROM
                                                                            tr_subkon_payment
                                                                        WHERE
                                                                            tr_subkon_payment.IdSpkSubkonHd = '" . $IdSpkUpahHd_3000 . "' AND
                                                                            tr_subkon_payment.StatusSubPay not in('a','b')
                                                                        ");
                                $data_q1_pay_3000 = mysqli_fetch_assoc($q1_pay_3000);
                                $TotalPayment_3000 = $data_q1_pay_3000['TotalPayment_3000'];


                                //total
                                $gt_TotalSpk_3000 = $gt_TotalSpk_3000 + $TotalSpk_3000;
                                $gt_TotalOpname_3000 = $gt_TotalOpname_3000 + $TotalOpname_3000;
                                $gt_TotalPayment_3000 = $gt_TotalPayment_3000 + $TotalPayment_3000;

                                //persen
                                $PersenOpname_3000 = ($TotalOpname_3000 / $TotalSpk_3000) * 100;
                                $PersenPayment_3000 = ($TotalPayment_3000 / $TotalSpk_3000) * 100;



                            ?>
                                <tr>
                                    <td class='align-middle'><?php echo $NoSubkon; ?></td>
                                    <td class='align-middle'><?php echo datetoindo($TglCreateSpkUpahHd_3000); ?></td>
                                    <td class='align-middle'><?php echo $IdSpkUpahHd_3000; ?></td>
                                    <td class='align-middle'><?php echo $NmMandor_3000; ?></td>
                                    <td class='align-middle'><?php echo $NmPekerjaan_3000; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalSpk_3000, 2, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalOpname_3000, 0, ',', '.'); ?><br>
                                        <quote class="text-warning"><i><?php echo number_format($PersenOpname_3000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalPayment_3000, 0, ',', '.'); ?><br>
                                        <quote class="text-warning"><i><?php echo number_format($PersenPayment_3000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                    </td>
                                    <td class="text-right align-middle">
                                        <a target="_blank" href="media?page=c281&<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdSpkUpahHd_3000.'&detail_3=Purchasing&detail_4=0'); ?>" class="btn btn-outline-info btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                    </td>
                                </tr>
                            <?php
                                $NoSubkon++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <?php
                            $PersenGt_Opname_3000 = ($gt_TotalOpname_3000 / $gt_TotalSpk_3000) * 100;
                            $PersenGt_Payment_3000 = ($gt_TotalPayment_3000 / $gt_TotalSpk_3000) * 100;
                            ?>
                            <tr>
                                <th colspan='5'>TOTAL</th>
                                <th class="text-right align-middle">
                                    <?php echo number_format($gt_TotalSpk_3000, 0, ',', '.'); ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($gt_TotalOpname_3000, 0, ',', '.'); ?><br>
                                    <quote class="text-warning"><i><?php echo number_format($PersenGt_Opname_3000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($gt_TotalPayment_3000, 0, ',', '.'); ?><br>
                                    <quote class="text-warning"><i><?php echo number_format($PersenGt_Payment_3000, 2, ',', '.'); ?> % from Total Spk</i></quote>
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>


                <!-- mengambil budget -->
                <div class="tab-pane fade" id="custom-tabs-two-profile-3000" role="tabpanel" aria-labelledby="custom-tabs-two-profile-tab">
                    <table class="table table-bordered table-hover table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th class="col-1">No</th>
                                <th class="col-2">Account Code</th>
                                <th class="col-3">Account Name</th>
                                <th class="text-right col-2">Budget</th>
                                <th class="text-right col-2">Used</th>
                                <th class="text-right col-2">Available</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $noBawah_3000 = 1;
                            $Gt_Budget_3000 = 0;
                            $Gt_Used_3000 = 0;
                            $Gt_Avail_3000 = 0;

                            $q4_3000 = mysqli_query($koneksi, "SELECT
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
                            while ($data_q4_3000 = mysqli_fetch_array($q4_3000)) {
                                $KdMsCoaProjectDt_3000 = $data_q4_3000['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt_3000 = $data_q4_3000['NmMsCoaProjectDt'];

                                $TotalBudget_3000 = $data_q4_3000['TotalBudget'];
                                $Gt_Budget_3000 = $Gt_Budget_3000 + $TotalBudget_3000;

                                $q5_3000 = mysqli_query($koneksi, "SELECT
                                                                    SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS TotalCredit_3000
                                                                FROM
                                                                    tr_spk_subkon_dt,
                                                                    tr_spk_subkon_hd
                                                                 WHERE
                                                                    tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '" . $KdMsCoaProjectDt_3000 . "' AND
                                                                    tr_spk_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd AND
                                                                    tr_spk_subkon_hd.IdProject = '" . $IdProject . "' AND
                                                                    tr_spk_subkon_hd.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_detail . "'  AND
                                                                    tr_spk_subkon_hd.IdTrRapHd = '" . $IdTrRapHd . "'
                                                            ");
                                $data_q5_3000 = mysqli_fetch_array($q5_3000);
                                $TotalCredit_3000 = $data_q5_3000['TotalCredit_3000'];
                                $AvaiBudget_3000 = $TotalBudget_3000 - $TotalCredit_3000;

                                $Gt_Used_3000 = $Gt_Used_3000 + $TotalCredit_3000;
                                $Gt_Avail_3000 = $Gt_Avail_3000 + $AvaiBudget_3000;

                                //persen
                                $PersenUsed_Cek_3000 = round((($TotalCredit_3000 / $TotalBudget_3000) * 100), 2);
                                if ($PersenUsed_Cek_3000 >= 0) {
                                    $PersenUsed_3000 = $PersenUsed_Cek_3000;
                                } else {
                                    $PersenUsed_3000 = 0;
                                }
                                $PersenUsed_Kata_3000 = '<i><quote class="text-warning">' . $PersenUsed_3000 . ' % from budget</quote></i>';

                                $PersenAvail_Cek_3000 = round((($AvaiBudget_3000 / $TotalBudget_3000) * 100), 2);
                                if ($PersenAvail_Cek_3000 >= 0) {
                                    $PersenAvail_3000 = $PersenAvail_Cek_3000;
                                } else {
                                    $PersenAvail_3000 = 0;
                                }
                                $PersenAvail_Kata_3000 = '<i><quote class="text-warning">' . $PersenAvail_3000 . ' % from budget</quote></i>';


                            ?>
                                <tr>
                                    <td class="align-middle"><?php echo $noBawah_3000; ?></td>
                                    <td class="align-middle"><?php echo $KdMsCoaProjectDt_3000; ?></td>
                                    <td class="align-middle"><?php echo $NmMsCoaProjectDt_3000; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalBudget_3000, 0, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalCredit_3000, 0, ',', '.'); ?><br>
                                        <?php echo $PersenUsed_Kata_3000; ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($AvaiBudget_3000, 0, ',', '.'); ?><br>
                                        <?php echo $PersenAvail_Kata_3000; ?>
                                    </td>
                                </tr>
                            <?php
                                $noBawah_3000++;
                            }
                            ?>
                        </tbody>

                        <tfoot>
                            <?php
                                $Persen_Gt_Avail_cek_3000 = round((($Gt_Avail_3000/$Gt_Budget_3000)*100),2);
                                    if($Persen_Gt_Avail_cek_3000 >= 0 ){
                                        $Persen_Gt_Avail_3000 = $Persen_Gt_Avail_cek_3000;
                                        
                                    }
                                    else {
                                        $Persen_Gt_Avail_3000 = 0;
                                    }
                                    $Persen_Gt_Avail_Kata_3000 = '<i><quote class="text-warning">'.$Persen_Gt_Avail_3000.' % from budget</quote></i>';

                                $Persen_Gt_Used_cek_3000 = round((($Gt_Used_3000/$Gt_Budget_3000)*100),2);
                                    if($Persen_Gt_Used_cek_3000 >= 0 ){
                                        $Persen_Gt_Used_3000 = $Persen_Gt_Used_cek_3000;
                                        
                                    }
                                    else {
                                        $Persen_Gt_Used_3000 = 0;
                                    }
                                    $Persen_Gt_Used_Kata_3000 = '<i><quote class="text-warning">'.$Persen_Gt_Used_3000.' % from budget</quote></i>';

                            ?>
                            <tr>
                                <th colspan="3" class="align-middle text-center">TOTAL</th>
                                <th class="text-right align-middle"><?php echo number_format($Gt_Budget_3000, 2, ',', '.'); ?></th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Used_3000,0,',','.'); ?><br>
                                    <?php echo $Persen_Gt_Used_Kata_3000; ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Avail_3000,0,',','.'); ?><br>
                                    <?php echo $Persen_Gt_Avail_Kata_3000; ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>


                </div>
            </div>
        </div>
    </div>
</div>