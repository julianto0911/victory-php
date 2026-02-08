<div class="col-12">
    <div class="card card-info card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                <li class="pt-2 px-3">
                    <h3 class="card-title"><?php echo $NmMsCoaProjectHd; ?></h3>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-two-home-tab" data-toggle="pill" href="#custom-tabs-two-home-1000" role="tab" aria-controls="custom-tabs-two-home" aria-selected="true">Work Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-two-profile-tab" data-toggle="pill" href="#custom-tabs-two-profile-1000" role="tab" aria-controls="custom-tabs-two-profile" aria-selected="false">Budgeting</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="custom-tabs-two-tabContent">
                <!-- mengambil detail spk -->
                <div class="tab-pane fade show active" id="custom-tabs-two-home-1000" role="tabpanel" aria-labelledby="custom-tabs-two-home-tab">

                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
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
                            $NoPrelim = 1;
                            $Gt_JumlahKeluar_1000 = 0;
                            $q1_1000 = mysqli_query($koneksi, "SELECT
                                                                    tr_prelim_request_dt.JumlahKeluar AS JumlahKeluar,
                                                                    tr_prelim_request_dt.IdMsPrelim AS KodeKeluar,
                                                                    ms_project_prelim.NmMsPrelim AS NamaKeluar,
                                                                    tr_prelim_request_dt.TglPrelimReq AS TglKeluar,
                                                                    tr_prelim_request_dt.IdPrelimReqHd AS DocNo,
                                                                    tr_prelim_request_dt.NmPenerima AS PayeeName
                                                                FROM
                                                                    tr_prelim_request_dt,
                                                                    ms_project_prelim
                                                                WHERE
                                                                    tr_prelim_request_dt.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_detail . "' AND
                                                                    tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                                    tr_prelim_request_dt.IdProject = '" . $IdProject . "'
                                                                ORDER BY
                                                                    tr_prelim_request_dt.TglPrelimReq
                                                            ");

                            while ($data_q1_1000 = mysqli_fetch_assoc($q1_1000)) {
                                $JumlahKeluar_1000 = $data_q1_1000['JumlahKeluar'];
                                $KodeKeluar_1000 = $data_q1_1000['KodeKeluar'];
                                $NamaKeluar_1000 = $data_q1_1000['NamaKeluar'];
                                $TglKeluar_1000 = $data_q1_1000['TglKeluar'];
                                $DocNo_1000 = $data_q1_1000['DocNo'];
                                $PayeeName_1000 = $data_q1_1000['PayeeName'];

                                $Gt_JumlahKeluar_1000 = $Gt_JumlahKeluar_1000 + $JumlahKeluar_1000;

                            ?>
                                <tr>
                                    <td><?php echo $NoPrelim; ?></td>
                                    <td><?php echo datetoindo($TglKeluar_1000); ?></td>
                                    <td><?php echo $KodeKeluar_1000; ?></td>
                                    <td><?php echo $NamaKeluar_1000; ?></td>
                                    <td><?php echo $PayeeName_1000; ?></td>
                                    <td>
                                        <a href="Pages/Project/ProjectPurchaseOrder/ProjectSide/Prelim/Report/ReportReim?<?php echo ('detail_1='.$DocNo_1000.'&detail_2='.$IdProject); ?>" rel="noopener" target="_blank"><quote class="text-white"><?php echo $DocNo_1000; ?> <i class="fa-solid fa-download text-primary"></i></a> 
                                    </td>
                                    <td class="text-right"><?php echo number_format($JumlahKeluar_1000,0,',','.'); ?></td>
                                </tr>
                            <?php
                                $NoPrelim++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr class="">
                                <th colspan="6">TOTAL</th>
                                <th class="text-right"><?php echo number_format($Gt_JumlahKeluar_1000,0,',','.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>


                <!-- mengambil budget -->
                <div class="tab-pane fade" id="custom-tabs-two-profile-1000" role="tabpanel" aria-labelledby="custom-tabs-two-profile-tab">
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
                            $noBawah_1000 = 1;
                            $Gt_Budget_1000 = 0;
                            $Gt_Used_1000 = 0;
                            $Gt_Avail_1000 = 0;

                            $q4_1000 = mysqli_query($koneksi, "SELECT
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
                            while ($data_q4_1000 = mysqli_fetch_array($q4_1000)) {
                                $KdMsCoaProjectDt_1000 = $data_q4_1000['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt_1000 = $data_q4_1000['NmMsCoaProjectDt'];

                                $TotalBudget_1000 = $data_q4_1000['TotalBudget'];
                                $Gt_Budget_1000 = $Gt_Budget_1000 + $TotalBudget_1000;

                                $q5_1000 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_prelim_request_dt.JumlahKeluar) AS TotalCredit_1000
                                                                FROM
                                                                    tr_prelim_request_dt,
                                                                    ms_project_prelim
                                                                WHERE
                                                                    tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                                    ms_project_prelim.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_1000."' AND
                                                                    tr_prelim_request_dt.IdProject = '".$IdProject."' AND
                                                                    tr_prelim_request_dt.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_detail."' 
                                                                ");
                                $data_q5_1000 = mysqli_fetch_array($q5_1000);
                                $TotalCredit_1000 = $data_q5_1000['TotalCredit_1000'];
                                $AvaiBudget_1000 = $TotalBudget_1000 - $TotalCredit_1000;

                                $Gt_Used_1000 = $Gt_Used_1000 + $TotalCredit_1000;
                                $Gt_Avail_1000 = $Gt_Avail_1000 + $AvaiBudget_1000;

                                //persen
                                $PersenUsed_Cek_1000 = round((($TotalCredit_1000 / $TotalBudget_1000) * 100), 2);
                                if ($PersenUsed_Cek_1000 >= 0) {
                                    $PersenUsed_1000 = $PersenUsed_Cek_1000;
                                } else {
                                    $PersenUsed_1000 = 0;
                                }
                                $PersenUsed_Kata_1000 = '<i><quote class="text-warning">' . $PersenUsed_1000 . ' % from budget</quote></i>';

                                $PersenAvail_Cek_1000 = round((($AvaiBudget_1000 / $TotalBudget_1000) * 100), 2);
                                if ($PersenAvail_Cek_1000 >= 0) {
                                    $PersenAvail_1000 = $PersenAvail_Cek_1000;
                                } else {
                                    $PersenAvail_1000 = 0;
                                }
                                $PersenAvail_Kata_1000 = '<i><quote class="text-warning">' . $PersenAvail_1000 . ' % from budget</quote></i>';


                            ?>
                                <tr>
                                    <td class="align-middle"><?php echo $noBawah_1000; ?></td>
                                    <td class="align-middle"><?php echo $KdMsCoaProjectDt_1000; ?></td>
                                    <td class="align-middle"><?php echo $NmMsCoaProjectDt_1000; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($TotalBudget_1000, 0, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalCredit_1000, 0, ',', '.'); ?><br>
                                        <?php echo $PersenUsed_Kata_1000; ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($AvaiBudget_1000, 0, ',', '.'); ?><br>
                                        <?php echo $PersenAvail_Kata_1000; ?>
                                    </td>
                                </tr>
                            <?php
                                $noBawah_1000++;
                            }
                            ?>
                        </tbody>

                        <tfoot>
                            <?php
                            $Persen_Gt_Avail_cek_1000 = round((($Gt_Avail_1000 / $Gt_Budget_1000) * 100), 2);
                            if ($Persen_Gt_Avail_cek_1000 >= 0) {
                                $Persen_Gt_Avail_1000 = $Persen_Gt_Avail_cek_1000;
                            } else {
                                $Persen_Gt_Avail_1000 = 0;
                            }
                            $Persen_Gt_Avail_Kata_1000 = '<i><quote class="text-warning">' . $Persen_Gt_Avail_1000 . ' % from budget</quote></i>';

                            $Persen_Gt_Used_cek_1000 = round((($Gt_Used_1000 / $Gt_Budget_1000) * 100), 2);
                            if ($Persen_Gt_Used_cek_1000 >= 0) {
                                $Persen_Gt_Used_1000 = $Persen_Gt_Used_cek_1000;
                            } else {
                                $Persen_Gt_Used_1000 = 0;
                            }
                            $Persen_Gt_Used_Kata_1000 = '<i><quote class="text-warning">' . $Persen_Gt_Used_1000 . ' % from budget</quote></i>';

                            ?>
                            <tr>
                                <th colspan="3" class="align-middle text-center">TOTAL</th>
                                <th class="text-right align-middle"><?php echo number_format($Gt_Budget_1000, 2, ',', '.'); ?></th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Used_1000, 0, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_Used_Kata_1000; ?>
                                </th>
                                <th class="text-right">
                                    <?php echo number_format($Gt_Avail_1000, 0, ',', '.'); ?><br>
                                    <?php echo $Persen_Gt_Avail_Kata_1000; ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>


                </div>
            </div>
        </div>
    </div>
</div>