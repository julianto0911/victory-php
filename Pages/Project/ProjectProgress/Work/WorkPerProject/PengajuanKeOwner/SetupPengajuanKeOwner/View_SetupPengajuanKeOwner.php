<?php
//mengambil status pengajuan
    $q102 = mysqli_query($koneksi,"SELECT
                                        StatusPengajuanHd,
                                        TglAwal,
                                        TglAkhir
                                    FROM
                                        tr_project_pengajuanowner_hd
                                    WHERE
                                        IdTrPengajuanOwnerHd = '".$IdTrPengajuanHd."' AND
                                        IdProject = '".$IdProjectDefault."'
                                    ");
    $data_q102 = mysqli_fetch_array($q102);
    $StatusPengajuanHd = $data_q102['StatusPengajuanHd'];
    $TglAwalPengajuanHd = $data_q102['TglAwal'];
    $TglAkhirPengajuanHd = $data_q102['TglAkhir'];

?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
<form method="post" action="Pages/Project/ProjectProgress/Work/WorkPerProject/PengajuanKeOwner/SetupPengajuanKeOwner/Save_SetupPengajuanKeOwner.php"  autocomplete="off">

    <!-- BUTTON -->
    <div class="row">
        <div class="col-sm-4">
            <div class="row">
                <div class="col-sm">
                    <a onclick="location.href='media?page=c311&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$TabWindow); ?>'" class="btn btn-secondary btn-xs col-12"><i class="fa-solid fa-backward"></i> Back</a>
                </div>
                <div class="col-sm">
                    <?php 
                        if($StatusPengajuanHd == 'a'){
                            ?>
                                <input type="submit" name="BtnPostingPengajuanOwner" value="Posting Pengajuan" class='btn bg-fuchsia btn-xs col-12' onclick="return confirm('Apakah Anda yakin akan Posting pengajuan progress ini ?');"/>
                            <?php
                        }
                        
                    ?>
                </div>
                <div class="col-sm">
                    <?php 
                        if($StatusPengajuanHd == 'b'){
                            ?>
                                <input type="submit" name="BtnApprovePengajuanOwner" value="Approve Pengajuan" class='btn bg-gradient-success btn-xs col-12' onclick="return confirm('Apakah Anda yakin akan Approve pengajuan progress data ini ?');"/>
                            <?php
                        }
                        
                    ?>
                </div>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="row">
                <div class="col-sm-2">
                    <?php
                        if($StatusPengajuanHd == 'c'){
                            ?>
                                <input type="submit" name="BtnSubmitRealisasi" value="Input Realisasi" class='btn bg-gradient-primary btn-xs col-12' onclick="return confirm('Apakah Anda yakin akan membuat data realisasi progress ini ?');"/>
                            <?php
                        }
                    ?>
                </div>
            </div>
        </div>


    </div>

    <br>

    <div class="row">
        <!-- SUMMARY PEKERJAAN -->
        <div class="col-sm-4">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">SUMARRY PEKERJAAN</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <?php
                            $ActiveTab = 1;
                            $q1 = mysqli_query($koneksi,"SELECT
                                                            IdSetupHd,
                                                            NmSetupHd
                                                        FROM
                                                            tr_project_bq_setup_hd
                                                        WHERE
                                                            IdProjectBqHd = '".$IdProjectBqHd."' 
                                                    ");

                            while($data_q1 = mysqli_fetch_array($q1)){
                                $IdSetupHd = $data_q1['IdSetupHd'];
                                $NmSetupHd = $data_q1['NmSetupHd'];

                                if($TabWindow == $IdSetupHd){
                                    ?>
                                        <a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home-<?php echo $ActiveTab; ?>" role="tab" aria-controls="v-pills-home" aria-selected="true"><b><?php echo $ActiveTab.'. &nbsp; '.strtoupper($NmSetupHd); ?></b></a>
                                    <?php
                                }
                                else {
                                    ?>
                                        <a class="nav-link" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home-<?php echo $ActiveTab; ?>" role="tab" aria-controls="v-pills-home" aria-selected="true"><b><?php echo $ActiveTab.'. &nbsp; '.strtoupper($NmSetupHd); ?></b></a>
                                    <?php
                                }

                                $ActiveTab++;
                            }
                        ?>   
                    </div>
                </div>
            </div>
        </div>

        <!-- Sumarry Bobot claim -->
        <div class="col-sm">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">PROGRESS CLAIM periode <?php echo DateToIndo($TglAwalPengajuanHd).' - '.DateToIndo($TglAkhirPengajuanHd); ?></h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <table id="example2" class="table table-bordered table-hover table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Summary</th>
                                <th class="text-center">Bobot</th>
                                <th>
                                    <div class="row">
                                        <div class="col-sm text-center bg-secondary">
                                            START
                                        </div>
                                    </div>
                                    <div class="row text-right">
                                        <div class="col-sm">
                                            Bobot
                                        </div>
                                        <div class="col-sm">
                                            %
                                        </div>                           
                                    </div>
                                </th>
                                <th>
                                    <div class="row">
                                        <div class="col-sm text-center bg-success">
                                            CURRENT
                                        </div>
                                    </div>
                                    <div class="row text-right">
                                        <div class="col-sm">
                                            Bobot
                                        </div>
                                        <div class="col-sm">
                                            %
                                        </div>                           
                                    </div>
                                </th>
                                <th>
                                    <div class="row">
                                        <div class="col-sm text-center bg-warning">
                                            END
                                        </div>
                                    </div>
                                    <div class="row text-right">
                                        <div class="col-sm">
                                            Bobot
                                        </div>
                                        <div class="col-sm">
                                            %
                                        </div>                           
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                //AMBIL BOBOT DARI BQ
                                $NoClaim = 1;

                                //grandtotal
                                $Gt_Bobot = 0;
                                $Gt_Start = 0;
                                $Gt_Current = 0;
                                $Gt_End = 0;

                                $q11 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_project_bq_setup_dt.BobotSetupDt) AS TotalBobot_Bq,
                                                                    tr_project_bq_setup_hd.NmSetupHd AS NmSetupHd_Bq,
                                                                    tr_project_bq_setup_hd.IdSetupHd AS IdSetupHd_Bq
                                                                FROM
                                                                    tr_project_bq_setup_dt,
                                                                    tr_project_bq_setup_hd
                                                                WHERE
                                                                    tr_project_bq_setup_dt.IdSetupHd = tr_project_bq_setup_hd.IdSetupHd AND
                                                                    tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                                                GROUP BY
                                                                    tr_project_bq_setup_hd.IdSetupHd
                                                            ");

                                while($data_q11 = mysqli_fetch_array($q11)){
                                    $TotalBobot_Bq = $data_q11['TotalBobot_Bq'];
                                    $NmSetupHd_Bq = $data_q11['NmSetupHd_Bq'];
                                    $IdSetupHd_Bq = $data_q11['IdSetupHd_Bq'];


                                     
                                   //MENGGAMBIL BOBOT START
                                    $q12_1 = mysqli_query($koneksi,"SELECT
                                                                        tr_project_progress_pengajuan_hd.IdTrPengajuanHd AS IdTrPengajuanIntern_Start
                                                                    FROM
                                                                        tr_project_progress_pengajuan_hd
                                                                    WHERE
                                                                        tr_project_progress_pengajuan_hd.IdTrPengajuanOwnerHd < '".$IdTrPengajuanHd."' 
                                                                    ORDER BY 
                                                                        tr_project_progress_pengajuan_hd.TglAwalPengajuanHd desc
                                                                    LIMIT 1
                                                                ");
                                    $data_q12_1 = mysqli_fetch_array($q12_1);
                                    $IdTrPengajuanIntern_Start = $data_q12_1['IdTrPengajuanIntern_Start'];

                                    $q12 = mysqli_query($koneksi,"SELECT
                                                                        SUM(tr_project_progress_pengajuan_dt.BobotTerakhir) AS Bobot_Start
                                                                    FROM
                                                                        tr_project_progress_pengajuan_dt,
                                                                        tr_project_progress_pengajuan_hd,
                                                                        tr_project_bq_setup_dt
                                                                    WHERE
                                                                        tr_project_progress_pengajuan_dt.IdTrPengajuanHd = tr_project_progress_pengajuan_hd.IdTrPengajuanHd AND
                                                                        tr_project_progress_pengajuan_dt.IdTrPengajuanHd = '".$IdTrPengajuanIntern_Start."' AND
                                                                        tr_project_progress_pengajuan_hd.IdProject = '".$IdProjectDefault."' AND
                                                                        tr_project_progress_pengajuan_dt.IdSetupDt = tr_project_bq_setup_dt.IdSetupDt AND
                                                                        tr_project_bq_setup_dt.IdSetupHd = '".$IdSetupHd_Bq."'
                                                                    GROUP BY
                                                                        tr_project_bq_setup_dt.IdSetupHd
                                                                ");
                                    $data_q12 = mysqli_fetch_array($q12);
                                    $Bobot_Start_cek = $data_q12['Bobot_Start'];

                                    if($Bobot_Start_cek == ''){
                                        $Bobot_Start = 0;
                                    }
                                    else{
                                        $Bobot_Start = $Bobot_Start_cek;
                                    }

                                    $Persen_Start = ($Bobot_Start/$TotalBobot_Bq)*100;

                
                                    //MENGGAMBIL BOBOT END
                                    $q10_1 = mysqli_query($koneksi,"SELECT
                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanHd AS IdTrPengajuanIntern_End
                                                        FROM
                                                            tr_project_progress_pengajuan_hd
                                                        WHERE
                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanOwnerHd = '".$IdTrPengajuanHd."' 
                                                        ORDER BY 
                                                            tr_project_progress_pengajuan_hd.TglAkhirPengajuanHd DESC
                                                        LIMIT 1
                                                    ");
                        
                                    $data_q10_1 = mysqli_fetch_array($q10_1);
                                    $IdTrPengajuanIntern_End = $data_q10_1['IdTrPengajuanIntern_End'];


                                    $q10 = mysqli_query($koneksi,"SELECT
                                                                        SUM(tr_project_progress_pengajuan_dt.BobotTerakhir) AS Bobot_End
                                                                    FROM
                                                                        tr_project_progress_pengajuan_dt,
                                                                        tr_project_progress_pengajuan_hd,
                                                                        tr_project_bq_setup_dt
                                                                    WHERE
                                                                        tr_project_progress_pengajuan_dt.IdTrPengajuanHd = tr_project_progress_pengajuan_hd.IdTrPengajuanHd AND
                                                                        tr_project_progress_pengajuan_dt.IdTrPengajuanHd = '".$IdTrPengajuanIntern_End."' AND
                                                                        tr_project_progress_pengajuan_hd.IdProject = '".$IdProjectDefault."' AND
                                                                        tr_project_progress_pengajuan_dt.IdSetupDt = tr_project_bq_setup_dt.IdSetupDt AND
                                                                        tr_project_bq_setup_dt.IdSetupHd = '".$IdSetupHd_Bq."'
                                                                ");
                                    $data_q10 = mysqli_fetch_array($q10);
                                    $Bobot_End = $data_q10['Bobot_End'];
                                    $Persen_End = ($Bobot_End/$TotalBobot_Bq)*100;


                                    //MENGAMBIL BOBOT CURRENT
                                    $Bobot_Current_cek = $Bobot_End - $Bobot_Start;
                                    
                                    if($Bobot_Current_cek <0){
                                        $Bobot_Current = 0;
                                    }
                                    else {
                                        $Bobot_Current = $Bobot_Current_cek;
                                    }

                                    $Persen_Current = ($Bobot_Current/$TotalBobot_Bq)*100;


                                    //grandtotal
                                    $Gt_Bobot = $Gt_Bobot + $TotalBobot_Bq;
                                    
                                    $Gt_Start = $Gt_Start + $Bobot_Start;
                                    $GtPersen_Start = ($Gt_Start/$Gt_Bobot)*100;

                                    $Gt_End = $Gt_End + $Bobot_End;
                                    $GtPersen_End = ($Gt_End/$Gt_Bobot)*100;

                                

                                    ?>
                                        <tr>
                                            <td><?php echo $IdSetupHd_Bq; ?></td>
                                            <td><?php echo $NmSetupHd_Bq; ?></td>
                                            <td class="text-center"><?php echo $TotalBobot_Bq; ?></td>
                                            <td>
                                                <div class="row text-right">
                                                    <div class="col-sm">
                                                        <?php echo $Bobot_Start; ?>
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo $Persen_Start; ?>
                                                    </div>                           
                                                </div>
                                            </td>
                                            <td>
                                                <div class="row text-right">
                                                    <div class="col-sm">
                                                        <?php echo $Bobot_Current; ?>
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo $Persen_Current; ?>
                                                    </div>                           
                                                </div>
                                            </td>
                                            <td>
                                                <div class="row text-right">
                                                    <div class="col-sm">
                                                        <?php echo $Bobot_End; ?>
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo $Persen_End; ?>
                                                    </div>                           
                                                </div>
                                            </td>
                                        </tr>

                                   


                                    <?php
                                    $NoClaim++;
                                }

                                $Gt_Current= $Gt_End - $Gt_Start;
                                $GtPersen_Current = $GtPersen_End - $GtPersen_Start;
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Cumulative Progress Plan</th>
                                <th class="text-center"><?php echo ($Gt_Bobot); ?></th>
                                <th>
                                    <div class="row text-right">
                                        <div class="col-sm">
                                            <?php echo ($Gt_Start); ?>
                                        </div>
                                        <div class="col-sm">
                                            <?php echo ($GtPersen_Start); ?>
                                        </div>                           
                                    </div>
                                </th>
                                <th>
                                    <div class="row text-right">
                                        <div class="col-sm">
                                            <?php echo ($Gt_Current); ?>
                                        </div>
                                        <div class="col-sm">
                                            <?php echo ($GtPersen_Current); ?>
                                        </div>                           
                                    </div>
                                </th>
                                <th>
                                    <div class="row text-right">
                                        <div class="col-sm">
                                            <?php echo ($Gt_End); ?>
                                        </div>
                                        <div class="col-sm">
                                            <?php echo ($GtPersen_End); ?>
                                        </div>                           
                                    </div>
                                </th>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- default -->
                    <input type="text" name="IdProjectBqHd" value="<?php echo $IdProjectBqHd; ?>" hidden>
                    <input type="number" name="IdProjectDefault" value="<?php echo $IdProjectDefault; ?>" hidden>
                    <input type="text" name="IdTrPengajuanHd" value="<?php echo $IdTrPengajuanHd; ?>" hidden>

                    <input type="number" name="Gt_BobotBq" value="<?php echo $Gt_Bobot; ?>" hidden>

                    <input type="number" name="Gt_Start" value="<?php echo $Gt_Start; ?>" hidden>
                    <input type="number" name="GtPersen_Start" value="<?php echo $GtPersen_Start; ?>" hidden>

                    <input type="number" name="Gt_Current" value="<?php echo $Gt_Current; ?>" hidden>
                    <input type="number" name="GtPersen_Current" value="<?php echo $GtPersen_Current; ?>" hidden>

                    <input type="number" name="Gt_End" value="<?php echo $Gt_End; ?>" hidden>
                    <input type="number" name="GtPersen_End" value="<?php echo $GtPersen_End; ?>" hidden>
                  
                </div>
            </div>
        </div>
    </div>


    <!-- DETAIL PEKERJAAN -->
    <div class="row">
        <div class="col-sm">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">DETAIL PEKERJAAN</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="v-pills-tabContent">
                        <?php
                            $ActiveTabBawah = 1;
                                $q2 = mysqli_query($koneksi,"SELECT
                                                                IdSetupHd AS IdSetupHd_Bawah,
                                                                NmSetupHd AS NmSetupHd_Bawah
                                                            FROM
                                                                tr_project_bq_setup_hd
                                                            WHERE
                                                                IdProjectBqHd = '".$IdProjectBqHd."' 
                                                        ");

                                while($data_q2 = mysqli_fetch_array($q2)){
                                    $IdSetupHd_Bawah = $data_q2['IdSetupHd_Bawah'];
                                    $NmSetupHd_Bawah = $data_q2['NmSetupHd_Bawah'];

                                    if($TabWindow == $IdSetupHd_Bawah){
                                        ?>
                                            <div class="tab-pane fade show active" id="v-pills-home-<?php echo $ActiveTabBawah; ?>" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                        <?php
                                    }
                                    else{
                                        ?>
                                            <div class="tab-pane fade" id="v-pills-home-<?php echo $ActiveTabBawah; ?>" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                        <?php
                                    }

                                    ?>
                                        
                                            <?php
                                                include 'DetailPekerjaanPengajuanKeOwner.php';
                                            ?>
                                        </div>
    
                                        <input type="number" id="IdSetupHd_View-<?php echo $ActiveTabBawah; ?>" value="<?php echo $IdSetupHd_Bawah; ?>" readonly hidden> 
                                        <input type="text" id="NmSetupHd_View-<?php echo $ActiveTabBawah; ?>" value="<?php echo $NmSetupHd_Bawah; ?>" readonly hidden>
                                      
                                    <?php

                                    $ActiveTabBawah++;
                                }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>    

</form>
    


</body>
</html>