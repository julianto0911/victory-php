<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>

<?php
    if($PakaiRap == 'y'){
    //mengambil jatah subcon
        $q2 = mysqli_query($koneksi,"SELECT
                                                SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget_03,
                                                tr_project_rap_hd.IdTrRapHd
                                            FROM
                                                tr_project_rap_dt 
                                            INNER JOIN
                                                ms_coa_project_dt on tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                and tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt 
                                            INNER JOIN 
                                                ms_coa_project_hd on ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd
                                            INNER JOIN 
                                                tr_project_rap_hd on tr_project_rap_dt.IdTrRapHd = tr_project_rap_hd.IdTrRapHd
                                            WHERE
                                                ms_coa_project_hd.KdMsCoaProjectHd = 3 AND
                                                tr_project_rap_hd.IdProject = '".$IdProjectDefault."' AND
                                                tr_project_rap_hd.StatusTrRapHd = 'd'
                                            GROUP BY
                                                tr_project_rap_hd.IdTrRapHd
                                        ");

        $data_q2 = mysqli_fetch_array($q2);
        $TotalBudget_03 = $data_q2['TotalBudget_03'];
        $IdTrRapHd = $data_q2['IdTrRapHd'];

    //mengambil budget yang sudah terpakai
        $q2_1 = mysqli_query($koneksi,"SELECT
                                            SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS TotalTerpakai_03
                                        FROM
                                            tr_spk_subkon_dt,
                                            ms_coa_project_dt,
                                            tr_spk_subkon_hd
                                        WHERE
                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                            tr_spk_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd AND
                                            tr_spk_subkon_hd.IdProject = '".$IdProjectDefault."' AND
                                            ms_coa_project_dt.KdMsCoaProjectHd = 3
                                        ");
         $data_q2_1 = mysqli_fetch_array($q2_1);
        $TotalTerpakai_03 = $data_q2_1['TotalTerpakai_03'];

        $LimitBudget_03 = $TotalBudget_03 - $TotalTerpakai_03;

        $Persen_03_hitung = ($TotalTerpakai_03/$TotalBudget_03)*100;

        if($Persen_03_hitung < 100){
            $Persen_03 = '<span class="description-percentage text-success h3 text-bold"> '.number_format($Persen_03_hitung,2,',','.').' %</span>';
        }
        else if($Persen_03_hitung > 100){
            $Persen_03 = '<span class="description-percentage text-danger h3"> '.number_format($Persen_03_hitung,2,',','.').' %</span>';
        }
        else{
            $Persen_03 = '<span class="description-percentage text-warning h3"> '.number_format($Persen_03_hitung,2,',','.').' %</span>';
        }
    }


    ?>
    <!-- JATAH -->
        <?php
            if($PakaiRap == 'y'){
                ?>
                    <div class="row">
                        <div class="col-12">          
                            <div class="card-footer">
                                <div class="row">
                                    <div class="col-sm col-6">
                                        <div class="description-block border-right">
                                            <div class="row h6">
                                                <div class="col-sm-12 text-center">
                                                    UPAH RAP Budget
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
                                                    Rp. <?php echo number_format($TotalBudget_03,2,',','.'); ?>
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
                                                    Rp. <?php echo number_format($TotalTerpakai_03,2,',','.'); ?>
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
                                                    Rp. <?php echo number_format($LimitBudget_03,2,',','.'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm col-6">
                                        <div class="description-block">
                                            <div class="row text-success">
                                                <div class="col-sm-12 text-center align-middle">
                                                    <?php echo $Persen_03; //prosentase ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
            }
            else {
                ?>
                    <div class="row">
                        <div class="col-sm text-right">
                            <i class="fa-solid fa-lock-open text-success fa-beat"></i> This Project has no budget details
                        </div>
                    </div>
                <?php
            }
        ?>


<!-- ISI ACCORDION -->
    <div class="row">
        <div class='col-md-12'>
                <div class="card card-primary card-tabs">
                    <!-- tab atas -->
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                            <?php
                                if($TabWindow == 1){
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">DRAFT SPK</a>
                                        </li>
                                    <?php
                                }
                                else {
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">DRAFT SPK</a>
                                        </li>
                                    <?php
                                }

                                if($TabWindow == 2){
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">FINAL SPK</a>
                                        </li>
                                    <?php
                                }
                                else{
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">FINAL SPK</a>
                                        </li>
                                    <?php
                                }

                                if($TabWindow == 3){
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">CLOSED SPK</a>
                                        </li>
                                    <?php
                                }
                                else{
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">CLOSED SPK</a>
                                        </li>
                                    <?php
                                }

                            ?>
                        </ul>
                    </div>

                    <!-- isi bawah -->
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-one-tabContent">
                            <?php


                                //TAB SPK Draft
                                    if($TabWindow == 1){
                                        ?>
                                            <div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    } 
                                    else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    }  

                                        // DETAIL ISI spk draft
                                        include 'DraftSpk/index.php';
                                        ?>  
                                        </div>
                                    <?php

                                //TAB Perhitngan bersama
                                    if($TabWindow == 2){
                                        ?>
                                            <div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    } 
                                    else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    }  
                                        // DETAIL ISI Perhitngan bersama spk
                                        include 'FinalSPk/index.php';
                                        ?>     
                                        </div>

                                        <?php

                                //TAB Perhitngan bersama
                                    if($TabWindow == 3){
                                        ?>
                                            <div class="tab-pane fade show active" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    } 
                                    else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    }  
                                        // DETAIL ISI Perhitngan bersama spk
                                        include 'ClosedSpk/index.php';
                                        ?>     
                                        </div>
                                   


                        </div>
                    </div>
                </div>
        </div>
    </div>
                 
                                           

</body>
</html>