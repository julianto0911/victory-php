<?php
    if(!in_array('35_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = '../../../../../../../../logout';</script>");
        exit();
    }
    else {
        $IdProjectDefault = $_GET['detail_1'];
        $IdTrRealisasiHd = $_GET['detail_2'];
        $IdProjectBqHd = $_GET['detail_3'];
        $NmProject = $_GET['detail_4'];
        $TabWindow = $_GET['detail_5'];
        $IdTrRealisasiHd =  $var6['detail_6'];

        //mengambil projectid
        $q1 = mysqli_query($koneksi,"SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_realisasi_hd.StatusRealisasiHd
                                    FROM 
                                        tr_project,
                                        tr_project_realisasi_hd
                                    WHERE 
                                        tr_project.IdProject = '".$IdProjectDefault."' AND
                                        tr_project.StatusProject = 'a' AND
                                        tr_project.IdProject = tr_project_realisasi_hd.IdProject AND
                                        tr_project_realisasi_hd.IdTrRealisasiHd  = '".$IdTrRealisasiHd."' AND
                                        tr_project_realisasi_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                            ");
        
        
        $data_q1 = mysqli_fetch_array($q1);
        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];
        $StatusRealisasiHd = $data_q1['StatusRealisasiHd'];

        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title><?php echo $IdTrRealisasiHd; ?></title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
                <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
                
            </head>

            <body>
                <!-- HEADER -->
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6 ">
                                <?php echo $NmProject; ?><br>
                                <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                            </div>
                            <div class="col-sm-6 text-right">
                                <h4>
                                    <small>REPORT Realisasi Progress</small><br>
                                </h4>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c310">Progress</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c311&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$TabWindow); ?>"><?php echo $NmProject; ?></a></li>
                                    <li class="breadcrumb-item active"><?php echo $IdTrRealisasiHd; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- KONTEN -->
                <section class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm">
                                <a onclick="location.href='media?page=c311&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$TabWindow); ?>'" class="btn btn-secondary btn-xs col-1"><i class="fa-solid fa-backward"></i> Back</a>
                            </div>
                        </div>
                        <br>

                        <!-- PENGAJUAN (DETAIL PEKERJAAN) -->
                        <div class="row">
                            <div class="col-sm">
                                <div class="card card-danger collapsed-card">
                                    <div class="card-header">
                                        <h5 class="card-title">PENGAJUAN DETAIL PEKERJAAN</h5>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                                <i class="fas fa-expand"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <?php
                                                $NoHd = 1;
                                                $q2 = mysqli_query($koneksi,"SELECT
                                                                                tr_project_bq_setup_hd.IdSetupHd,
                                                                                tr_project_bq_setup_hd.NmSetupHd
                                                                            FROM
                                                                                tr_project_bq_setup_hd
                                                                            WHERE
                                                                                tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                                                        ");
                                                while($data_q2=mysqli_fetch_array($q2)){
                                                    $IdSetupHd = $data_q2['IdSetupHd'];
                                                    $NmSetupHd = $data_q2['NmSetupHd'];

                                                    ?>
                                                        <div class="col-sm-6">
                                                            <a href='Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/ReportRealisasi/ReportDetailPengajuan?<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdTrPengajuanHd.'&detail_3='.$IdProjectBqHd.'&detail_4='.$IdSetupHd.'&detail_5='.$NmSetupHd.'&detail_6='.$IdTrRealisasiHd); ?>' class="btn bg-gradient-dark col-12 text-left" target="_blank"><?php echo $NoHd.'. '.ucwords($NmSetupHd); ?></a>
                                                        </div>
                                                        <br><br><br>

                                                    <?php
                                                    $NoHd++;
                                                }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PENGAJUAN (SUMMARY PEKERJAAN) -->
                        <div class="row">
                            <div class="col-sm">
                                <div class="card card-danger collapsed-card">
                                    <div class="card-header">
                                        <h5 class="card-title">PENGAJUAN SUMMARY PEKERJAAN</h5>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                                <i class="fas fa-expand"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <a href='Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/ReportRealisasi/ReportSummaryPengajuan?<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdTrPengajuanHd.'&detail_3='.$IdProjectBqHd.'&detail_4='.$IdSetupHd.'&detail_5='.$NmSetupHd.'&detail_6='.$IdTrRealisasiHd); ?>' class="btn bg-gradient-dark col-12 text-left" target="_blank">Download Summary Pekerjaan</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <?php
                           if($StatusRealisasiHd == 'c' or $StatusRealisasiHd == 'd'){
                                ?>
                        
                                    <!-- REALISASI (DETAIL PEKERJAAN) -->
                                    <div class="row">
                                        <div class="col-sm">
                                            <div class="card card-success collapsed-card">
                                                <div class="card-header">
                                                    <h5 class="card-title">REALISASI DETAIL PEKERJAAN</h5>
                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                                            <i class="fas fa-expand"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <?php
                                                            $NoHd = 1;
                                                            $q2 = mysqli_query($koneksi,"SELECT
                                                                                            tr_project_bq_setup_hd.IdSetupHd,
                                                                                            tr_project_bq_setup_hd.NmSetupHd
                                                                                        FROM
                                                                                            tr_project_bq_setup_hd
                                                                                        WHERE
                                                                                            tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                                                                    ");
                                                            while($data_q2=mysqli_fetch_array($q2)){
                                                                $IdSetupHd = $data_q2['IdSetupHd'];
                                                                $NmSetupHd = $data_q2['NmSetupHd'];

                                                                ?>
                                                                    <div class="col-sm-6">
                                                                        <a href='Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/ReportRealisasi/ReportDetail?<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdTrPengajuanHd.'&detail_3='.$IdProjectBqHd.'&detail_4='.$IdSetupHd.'&detail_5='.$NmSetupHd.'&detail_6='.$IdTrRealisasiHd); ?>' class="btn bg-gradient-dark col-12 text-left" target="_blank"><?php echo $NoHd.'. '.ucwords($NmSetupHd); ?></a>
                                                                    </div>
                                                                    <br><br><br>

                                                                <?php
                                                                $NoHd++;
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <!-- REALISASI (SUMMARY PEKERJAAN) -->
                                    <div class="row">
                                        <div class="col-sm">
                                            <div class="card card-success collapsed-card">
                                                <div class="card-header">
                                                    <h5  class="card-title">REALISASI SUMMARY PEKERJAAN</h5>
                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                                            <i class="fas fa-expand"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <a href='Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/ReportRealisasi/ReportSummary?<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdTrPengajuanHd.'&detail_3='.$IdProjectBqHd.'&detail_4='.$IdSetupHd.'&detail_5='.$NmSetupHd.'&detail_6='.$IdTrRealisasiHd); ?>' class="btn  bg-gradient-dark col-12 text-left" target="_blank">Download Summary Pekerjaan</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                <?php
                           }
                        ?>

                    </div>
                </section>
            </body>
            </html>


        <?php
    }
?>