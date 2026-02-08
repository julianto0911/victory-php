<?php
    if(!in_array('35_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
        
        
        include 'Function/DatePendek.php';

        $IdProjectDefault = $_GET['detail_1'];
        $IdTrPengajuanHd = $_GET['detail_2'];
        $TabWindow = $_GET['detail_3'];
        $IdProjectBqHd = $_GET['detail_4'];
        //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
        //echo 'IdTrPengajuanHd = '.$IdTrPengajuanHd.'<br>';
        //echo 'TabWindow = '.$TabWindow.'<br>';
        //echo 'IdProjectBqHd = '.$IdProjectBqHd.'<br>';

        //mengambil projectid
        $q1 = mysqli_query($koneksi,"SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject
                                    FROM 
                                        tr_project
                                    WHERE 
                                         tr_project.IdProject = '".$IdProjectDefault."' AND
                                         StatusProject = 'a'
                            ");
        
        
        $data_q1 = mysqli_fetch_array($q1);
        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];

        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title><?php echo $IdTrPengajuanHd; ?></title>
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
                                    <small>PENGAJUAN Work Progress</small><br>
                                </h4>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c310">Progress</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c311&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$TabWindow); ?>"><?php echo $NmProject; ?></a></li>
                                    <li class="breadcrumb-item active"><?php echo $IdTrPengajuanHd; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- KONTEN -->
                <section class="content">
                    <div class="container-fluid">
                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <?php 
                            //require_once 'Form_RubahBobotPengajuan.php';
                        ?>

                        <!-- tempat input hidden -->
                        <input type="number" id="IdProject_View" value="<?php echo $IdProjectDefault; ?>" hidden> <!-- default -->
                        <input type="text" id="IdTrPengajuanHd_View" value="<?php echo $IdTrPengajuanHd; ?>" hidden> <!-- default -->
                        <input type="text" id="IdProjectBqHd_View" value="<?php echo $IdProjectBqHd; ?>" hidden> <!-- default -->
                        
                        <div id="view"><?php include "View_SetupPengajuanKeOwner.php"; ?></div>

                    </div>

                    <script src="Pages/Project/ProjectProgress/Work/WorkPerProject/PengajuanKeOwner/SetupPengajuanKeOwner/Ajax_SetupPengajuanKeOwner.js"></script>

                </section>




            </body>
            </html>






        <?php
    }
?>