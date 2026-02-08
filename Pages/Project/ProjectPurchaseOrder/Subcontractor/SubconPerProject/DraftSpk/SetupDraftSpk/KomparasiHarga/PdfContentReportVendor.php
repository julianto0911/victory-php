<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comparison | <?php echo $NamaFile; ?></title>

    <!--
            <style>
                @media print {
                    .table th { 
                        background-color: #08204d !important;
                        -webkit-print-color-adjust: exact;
                    } 
                }
            </style>
            -->

    <style>
        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
            font-size: x-small;

        }
    </style>

</head>

<body>
    <div class="wrapper">
        <section class="invoice">


            <?php
            $q0 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_subkon_hd.IdSpkSubkonHd,
                                                        tr_spk_subkon_hd.IdProject,
                                                        tr_project.NmProject,
                                                        tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                                        tr_spk_subkon_hd.IdTrRapHd,
                                                        tr_spk_subkon_hd.IdProject,
                                                        tr_subkon_komp_hd.LatUpdateBy AS CompareBy
                                                    FROM
                                                        tr_spk_subkon_hd,
                                                        tr_subkon_komp_hd,
                                                        tr_project
                                                    WHERE
                                                        tr_spk_subkon_hd.IdSpkSubkonHd = tr_subkon_komp_hd.IdSpkSubkonHd AND
                                                        tr_subkon_komp_hd.IdSubkonKompHd  = '" . $IdSubkonKompHd . "' AND
                                                        tr_spk_subkon_hd.IdProject = tr_project.IdProject 
                                                    ");
            $data_q0 = mysqli_fetch_assoc($q0);
            $IdSpkSubkonHd = $data_q0['IdSpkSubkonHd'];
            $NmProject = $data_q0['NmProject'];
            $NmPekerjaanSubkonHd = $data_q0['NmPekerjaanSubkonHd'];
            $IdTrRapHd = $data_q0['IdTrRapHd'];

            $IdProject  = $data_q0['IdProject'];
            $CompareBy = $data_q0['CompareBy'];

            $q100 = mysqli_query($koneksi,"SELECT
                                            UserName AS NamaYangCompare
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '".$CompareBy."' 
                                    ");
            $data_q100 = mysqli_fetch_array($q100);                                
            $NamaYangCompare = $data_q100['NamaYangCompare'];


            ?>



            <div class="row">
                <div class="col-sm" style="text-align: right;">
                    - DRAFT - <br>
                    Vendor Comparison <br>
                    Project : <?php echo $NmProject; ?><br>
                    SPK Draft No : <?php echo $IdSpkSubkonHd; ?><br>
                </div>
            </div>

            <div class="row">
                <div class="col-sm" style="text-align: left;">
                    Vendor Name : <?php echo $NmSupplier; ?> <br>
                    Work Order Description : <?php echo $NmPekerjaanSubkonHd; ?><br>
                    Comparison ID : <?php echo $IdSubkonKompHd; ?><br>
                    Compare By : <?php echo $NamaYangCompare; ?><br>
                </div>
            </div>

            <br>

            <?php

            //fatch data
            $Gt_all = 0;
            $q1 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_subkon_dt.TypePekerjaan 
                                                    FROM
                                                        tr_spk_subkon_dt
                                                    WHERE
                                                        tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                        StatusSubkonDt = 'm' 
                                                ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $TypePekerjaan = $data_q1['TypePekerjaan'];



            ?>
                <div class="row">
                    <div class="col-sm">
                        <b><?php echo strtoupper($TypePekerjaan); ?></b>
                    </div>
                </div>

                <table class="table table-sm" style="width: 100%;">

                    <tr>
                        <th style="width: 5%; text-align: center;">No</th>
                        <th style="text-align: center;">Description</th>
                        <th style="text-align: center; width: 10%;">Unit</th>
                        <th style="width: 15%; text-align:right;">Vol &nbsp;</th>
                        <th style="width: 15%; text-align:right;">Unit Price &nbsp;</th>
                        <th style="width: 15%; text-align:right;">Amount &nbsp;</th>
                    </tr>

                    <?php
                    $TotalPerType = 0;
                    $q2 = mysqli_query($koneksi, " SELECT
                                                                            tr_subkon_komp_dt.VolSubkonKompDt,
                                                                            tr_subkon_komp_dt.HargaSubkonKompDt,
                                                                            ms_item_satuan.NmMsItemSat,
                                                                            tr_spk_subkon_dt.Urutan,
                                                                            tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                            tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                            tr_spk_subkon_dt.UraianSubkonDt,
                                                                            tr_subkon_komp_hd.IdSupplier,
                                                                            tr_subkon_komp_hd.DocToPay,
                                                                            tr_subkon_komp_hd.PersenGUPph,
                                                                            tr_subkon_komp_hd.KetSubkonKompHd,
                                                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt
                                                                        FROM
                                                                            tr_subkon_komp_hd,
                                                                            tr_subkon_komp_dt,
                                                                            tr_spk_subkon_dt,
                                                                            ms_item_satuan
                                                                        WHERE
                                                                            tr_subkon_komp_hd.IdSubkonKompHd = tr_subkon_komp_dt.IdSubkonKompHd AND
                                                                            tr_subkon_komp_hd.IdSubkonKompHd = '" . $IdSubkonKompHd . "' AND
                                                                            tr_subkon_komp_hd.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                                            tr_subkon_komp_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd AND
                                                                            tr_spk_subkon_dt.IdSpkSubkonDt  = tr_subkon_komp_dt.IdSpkSubkonDt AND
                                                                            tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat AND
                                                                            tr_spk_subkon_dt.TypePekerjaan = '" . $TypePekerjaan . "'







                                                                ");

                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                        $Urutan = $data_q2['Urutan'];
                        $VolEst = $data_q2['VolSubkonKompDt'];
                        $NmMsItemSat = $data_q2['NmMsItemSat'];
                        $HargaSubkonKompDt = $data_q2['HargaSubkonKompDt'];

                        $KdPekerjaanSubkonDt = $data_q2['KdPekerjaanSubkonDt'];
                        $NmPekerjaanSubkonDt = $data_q2['NmPekerjaanSubkonDt'];
                        $UraianSubkonDt = $data_q2['UraianSubkonDt'];

                        $Subtotal = $VolEst * $HargaSubkonKompDt;
                        $TotalPerType = $TotalPerType + $Subtotal;

                        $IdSupplier = $data_q2['IdSupplier'];
                        $DocToPay  = $data_q2['DocToPay'];
                        $PersenGUPph  = $data_q2['PersenGUPph'];

                        $KetSubkonKompHd = $data_q2['KetSubkonKompHd'];
                        $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDtSubkonDt'];


                        //echo 'Urutan = '.$Urutan.'<br>';
                        //echo 'VolEst = '.$VolEst.'<br>';
                        //echo 'NmMsItemSat = '.$NmMsItemSat.'<br>';
                    ?>

                        <tr>
                            <td style="text-align: center;"><?php echo $Urutan; ?></td>
                            <td>
                                <?php echo $KdPekerjaanSubkonDt; ?><br>
                                <?php echo $NmPekerjaanSubkonDt; ?><br>
                                <small><?php echo $UraianSubkonDt; ?></small>
                            </td>
                            <td style="text-align: center;"><?php echo $NmMsItemSat; ?></td>
                            <td style="text-align: right;"><?php echo number_format($VolEst, 0, ',', '.'); ?> &nbsp;</td>
                            <td style="text-align: right;"><?php echo number_format($HargaSubkonKompDt, 0, ',', '.'); ?> &nbsp;</td>
                            <td style="text-align: right;"><?php echo number_format($Subtotal, 0, ',', '.'); ?> &nbsp;</td>
                        </tr>

                    <?php
                    }
                    ?>

                    <tr>
                        <th colspan="5" style="text-align: center;">Total <?php echo ucwords($TypePekerjaan); ?></th>
                        <td style="text-align: right;"><?php echo number_format($TotalPerType, 0, ',', '.'); ?> &nbsp;</td>
                    </tr>

                </table>

                <br>

            <?php
                $Gt_all = $Gt_all + $TotalPerType;
            }

            ?>

            <div class="row">
                <div class="col-sm">
                    <quote style="font-size: smaller;"><?php echo 'Note : ' . $KetSubkonKompHd; ?></quote>
                </div>
            </div>

            <div class="row">
                <div class="col-sm" style="text-align: right;">
                    <b>Grand Total : Rp. <?php echo number_format($Gt_all, 0, ',', '.'); ?> </b> <br>
                    <quote style="font-size: smaller;"><i>Semua harga diatas dalam DPP. Syetem akan gross up sebesar <?php echo $PersenGUPph; ?> %.</i></quote>
                </div>
            </div>




            <br>


            <!-- PAYMENT TERM -->
            <div class="row">
                <div class="col-sm">
                    <b>PAYMENT TERM</b>
                </div>
            </div>



            <div class="row">
                <div class="col-sm">
                    <hr />
                    <table style="width:100%; border:none;">

                        <?php
                        $q3 = mysqli_query($koneksi, "SELECT
                                                            tr_subkon_pay_term.TypePay,
                                                            tr_subkon_pay_term.NmTerm,
                                                            tr_subkon_pay_term.PersenPay
                                                        FROM
                                                            tr_subkon_pay_term
                                                        WHERE
                                                            tr_subkon_pay_term.IdSubkonKompHd = '" . $IdSubkonKompHd . "' AND
                                                            tr_subkon_pay_term.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                            tr_subkon_pay_term.IdSupplier =  '" . $IdSupplier . "'
                                                        ");
                                                        
                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $TypePay = $data_q3['TypePay'];
                            $NmTerm = $data_q3['NmTerm'];
                            $PersenPay = $data_q3['PersenPay'];

                            if ($TypePay == 'a') {
                                $TypePayKata = 'Down Payment';
                            } else if ($TypePay == 'b') {
                                $TypePayKata = 'Progress Payment';
                            } else if ($TypePay == 'c') {
                                $TypePayKata = 'Retensi';
                            }

                        ?>
                            <tr style="border:none;"> 
                                <td style="border:none; font-size:larger">
                                    <li> <?php echo $TypePayKata; ?>
                                </td>
                                <td style="border:none; font-size:larger"><?php echo $NmTerm; ?></td>
                                <td style="border:none; font-size:larger; text-align: right;"><?php echo $PersenPay; ?> % </li>
                            </tr>
                            
                        <?php
                        }


                        ?>
                        <tr style="border:none">
                            <td style="border:none; font-size:larger;">
                                <li style="margin-bottom: 0px;">
                                    Document to Payment : <?php echo $DocToPay; ?> hari.
                                </li>
                            </td>
                        </tr>

                    </table>
                </div>
            </div>

            <br><br>

            <!-- BUDGETING -->
            <div class="row">
                <div class="col-sm">
                    <b>BUDGETING</b>
                </div>
            </div>

            <div class="row">
                <div class="col-sm">
                    <hr />

                    <quote style="font-size: smaller;"><?php echo 'RAP Budget No : ' . $IdTrRapHd; ?></quote>

                    <br>  <br>

                    <!-- table budgeting -->

                    <?php
                        if($IdTrRapHd != 'NoRap'){

                            //mengabil detail rap
                            $q5 = mysqli_query($koneksi, "SELECT
                                                                ms_coa_project_dt.NmMsCoaProjectDt
                                                            FROM
                                                                ms_coa_project_dt
                                                            where
                                                                ms_coa_project_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' 
                                                            ");

                            $data_q5 = mysqli_fetch_array($q5);
                            $NmMsCoaProjectDt = $data_q5['NmMsCoaProjectDt'];


                            ?>


                            <table class="table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th style="text-align: left;"> &nbsp; <?php echo $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt; ?></th>
                                        <th style="text-align: right;">Vol  &nbsp;  </th>
                                        <th style="text-align: right;">Total  &nbsp; </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $gt_budget = 0;
                                    $q6 = mysqli_query($koneksi, "SELECT
                                                                        tr_project_rap_dt.IdTrRapDt,
                                                                        tr_project_rap_dt.VolRapDetail,
                                                                        tr_project_rap_dt.NmRapDetail,
                                                                        tr_project_rap_dt.SubtotalRapDetail
                                                                    FROM
                                                                        tr_project_rap_dt
                                                                    WHERE
                                                                        IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                        KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "'                                                            
                                                                    ");

                                    while ($data_q6 = mysqli_fetch_array($q6)) {
                                        $IdTrRapDt  = $data_q6['IdTrRapDt'];
                                        $VolRapDetail  = $data_q6['VolRapDetail'];
                                        $NmRapDetail  = $data_q6['NmRapDetail'];
                                        $SubtotalRapDetail = $data_q6['SubtotalRapDetail'];

                                        $gt_budget = $gt_budget + $SubtotalRapDetail;

                                    ?>
                                        <tr>
                                            <td> &nbsp; <?php echo $NmRapDetail; ?></td>
                                            <td style="text-align: right;"><?php echo number_format($VolRapDetail, 0, ',', '.'); ?>  &nbsp;  </td>
                                            <td style="text-align: right;"><?php echo number_format($SubtotalRapDetail, 0, ',', '.'); ?>  &nbsp; </td>

                                        </tr>
                                    <?php
                                    }

                                    //mengambil userd buded
                                    $q7 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS TotalUsedBudget
                                                                    FROM
                                                                        tr_spk_subkon_hd,
                                                                        tr_spk_subkon_dt
                                                                    WHERE
                                                                        tr_spk_subkon_hd.IdSpkSubkonHd  = tr_spk_subkon_dt.IdSpkSubkonHd and
                                                                        tr_spk_subkon_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                        tr_spk_subkon_hd.IdProject = '" . $IdProject . "' AND
                                                                        tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '" . $KdMsCoaProjectDt . "'
                                                                    ");

                                    $data_q7 = mysqli_fetch_array($q7);
                                    $TotalUsedBudget = $data_q7['TotalUsedBudget'];

                                    $AvaiBudget = $gt_budget - $TotalUsedBudget;

                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2"  style="text-align: right;">Total Budget &nbsp; </th>
                                        <th  style="text-align: right;"><?php echo number_format($gt_budget, 0, ',', '.'); ?> &nbsp; </th>
                                    </tr>
                                    <tr>
                                        <th colspan="2"  style="text-align: right;">Used &nbsp; </th>
                                        <th  style="text-align: right;"><?php echo number_format($TotalUsedBudget, 0, ',', '.'); ?> &nbsp; </th>
                                    </tr>
                                    <tr>
                                        <th colspan="2"  style="text-align: right;">Available &nbsp; </th>
                                        <th  style="text-align: right;"><?php echo number_format($AvaiBudget, 0, ',', '.'); ?> &nbsp; </th>
                                    </tr>
                                </tfoot>
                            </table>
                        
                            <?php
                        }
                    ?>

                        




                </div>
            </div>























        </section>
    </div>
</body>

</html>