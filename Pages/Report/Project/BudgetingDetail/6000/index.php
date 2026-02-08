<div class="col-12">
    <div class="card card-info card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                <li class="pt-2 px-3">
                    <h3 class="card-title"><?php echo $NmMsCoaProjectHd; ?></h3>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-two-home-tab" data-toggle="pill" href="#custom-tabs-two-home-6000" role="tab" aria-controls="custom-tabs-two-home" aria-selected="true">Work Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-two-profile-tab" data-toggle="pill" href="#custom-tabs-two-profile-6000" role="tab" aria-controls="custom-tabs-two-profile" aria-selected="false">Budgeting</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="custom-tabs-two-tabContent">
                <!-- mengambil detail spk -->
                <div class="tab-pane fade show active" id="custom-tabs-two-home-6000" role="tabpanel" aria-labelledby="custom-tabs-two-home-tab">
                    <p class="text-warning">Under Development</p>
                    
                </div>


                <!-- mengambil budget -->
                <div class="tab-pane fade" id="custom-tabs-two-profile-6000" role="tabpanel" aria-labelledby="custom-tabs-two-profile-tab">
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
                            $noBawah_6000 = 1;
                            $Gt_Budget_6000 = 0;
                            $Gt_Used_6000 = 0;
                            $Gt_Avail_6000 = 0;

                            $q4_6000 = mysqli_query($koneksi, "SELECT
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
                            while ($data_q4_6000 = mysqli_fetch_array($q4_6000)) {
                                $KdMsCoaProjectDt_6000 = $data_q4_6000['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt_6000 = $data_q4_6000['NmMsCoaProjectDt'];

                                $TotalBudget_6000 = $data_q4_6000['TotalBudget'];
                                $Gt_Budget_6000 = $Gt_Budget_6000 + $TotalBudget_6000;

                                $q5_6000 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_prelim_request_dt.JumlahKeluar) AS TotalCredit_6000
                                                                FROM
                                                                    tr_prelim_request_dt,
                                                                    ms_project_prelim
                                                                WHERE
                                                                    tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                                    ms_project_prelim.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_6000."' AND
                                                                    tr_prelim_request_dt.IdProject = '".$IdProject."' AND
                                                                    tr_prelim_request_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' 
                                                                ");
                                $data_q5_6000 = mysqli_fetch_array($q5_6000);
                                $TotalCredit_6000 = $data_q5_6000['TotalCredit_6000'];
                                $AvaiBudget_6000 = $TotalBudget_6000 - $TotalCredit_6000;

                                $Gt_Used_6000 = $Gt_Used_6000 + $TotalCredit_6000;
                                $Gt_Avail_6000 = $Gt_Avail_6000 + $AvaiBudget_6000;

                                //persen
                                $PersenUsed_Cek_6000 = round((($TotalCredit_6000 / $TotalBudget_6000) * 100), 2);
                                if ($PersenUsed_Cek_6000 >= 0) {
                                    $PersenUsed_6000 = $PersenUsed_Cek_6000;
                                } else {
                                    $PersenUsed_6000 = 0;
                                }
                                $PersenUsed_Kata_6000 = '<i><quote class="text-warning">' . $PersenUsed_6000 . ' % from budget</quote></i>';

                                $PersenAvail_Cek_6000 = round((($AvaiBudget_6000 / $TotalBudget_6000) * 100), 2);
                                if ($PersenAvail_Cek_6000 >= 0) {
                                    $PersenAvail_6000 = $PersenAvail_Cek_6000;
                                } else {
                                    $PersenAvail_6000 = 0;
                                }
                                $PersenAvail_Kata_6000 = '<i><quote class="text-warning">' . $PersenAvail_6000 . ' % from budget</quote></i>';


                            ?>
                                <tr>
                                    <td class="align-middle"><?php echo $noBawah_6000; ?></td>
                                    <td class="align-middle"><?php echo $KdMsCoaProjectDt_6000; ?></td>
                                    <td class="align-middle"><?php echo $NmMsCoaProjectDt_6000; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalBudget_6000, 0, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalCredit_6000, 0, ',', '.'); ?><br>
                                        <?php echo $PersenUsed_Kata_6000; ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($AvaiBudget_6000, 0, ',', '.'); ?><br>
                                        <?php echo $PersenAvail_Kata_6000; ?>
                                    </td>
                                </tr>
                            <?php
                                $noBawah_6000++;
                            }
                            ?>
                        </tbody>

                        <tfoot>
                            <?php
                            $Persen_Gt_Avail_cek_6000 = round((($Gt_Avail_6000 / $Gt_Budget_6000) * 100), 2);
                            if ($Persen_Gt_Avail_cek_6000 >= 0) {
                                $Persen_Gt_Avail_6000 = $Persen_Gt_Avail_cek_6000;
                            } else {
                                $Persen_Gt_Avail_6000 = 0;
                            }
                            $Persen_Gt_Avail_Kata_6000 = '<i><quote class="text-warning">' . $Persen_Gt_Avail_6000 . ' % from budget</quote></i>';

                            $Persen_Gt_Used_cek_6000 = round((($Gt_Used_6000 / $Gt_Budget_6000) * 100), 2);
                            if ($Persen_Gt_Used_cek_6000 >= 0) {
                                $Persen_Gt_Used_6000 = $Persen_Gt_Used_cek_6000;
                            } else {
                                $Persen_Gt_Used_6000 = 0;
                            }
                            $Persen_Gt_Used_Kata_6000 = '<i><quote class="text-warning">' . $Persen_Gt_Used_6000 . ' % from budget</quote></i>';

                            ?>
                            <tr>
                                <th colspan="3" class="align-middle text-center">TOTAL</th>
                                <th class="text-right align-middle"><?php echo number_format($Gt_Budget_6000, 2, ',', '.'); ?></th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Used_6000, 0, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_Used_Kata_6000; ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Avail_6000, 0, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_Avail_Kata_6000; ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>


                </div>
            </div>
        </div>
    </div>
</div>