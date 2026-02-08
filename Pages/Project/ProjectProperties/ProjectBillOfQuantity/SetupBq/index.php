<?php

    if(!in_array('34_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
        $IdProject = $_GET['detail_1'];
        $IdProjectBqHd = $_GET['detail_2'];
        //echo 'IdProject = '.$IdProject.'<br>';
        //echo 'IdProjectBqHd = '.$IdProjectBqHd.'<br>';

        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject
                                    FROM
                                        tr_project
                                    WHERE
                                        tr_project.IdProject = '".$IdProject."'
                                ");
        
            $data_q1 = mysqli_fetch_array($q1);
            $NmProject = $data_q1['NmProject'];
            $AlmtProject = $data_q1['AlmtProject'];
        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>BQ | <?php echo $NmProject; ?></title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                
            </head>

            <body>
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6 ">
                                <?php echo $NmProject; ?><br>
                                <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                            </div>
                            <div class="col-sm-6 text-right">
                                <h5>BILL OF QUANTITY
                                    <small class="text-muted">Setup</small>
                                </h5>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project Properties</a></li>
                                    <li class="breadcrumb-item"><a  href="media?page=c101" style='text-decoration: none; color:aqua'>Bill Of Quantity</a></li>
                                    <li class="breadcrumb-item active"><?php echo $IdProjectBqHd; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">

                        <div class="row">
                           
                            <?php 
                                require_once 'FormSetup_AddHd.php'; 
                                require_once 'FormSetup_DelHd.php'; 
                                require_once 'FormSetup_EditHd.php'; 
                                require_once 'FormSetup_HitungBobot.php'; 
                                
                                
                                require_once 'DetailSetupBq/Form_AddSetupDt.php'; 
                                require_once 'DetailSetupBq/Form_DelSetupDt.php'; 
                                require_once 'DetailSetupBq/Form_EditSetupDt.php'; 
                                require_once 'DetailSetupBq/Form_ImportDt.php'; 
                            ?>
                            
                        </div>

                        <br>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        

                        <input type="number" id="IdProject_View" value="<?php echo $IdProject; ?>" hidden> 
                        <input type="text" id="IdProjectBqHd_View" value="<?php echo $IdProjectBqHd; ?>" hidden > 
                        <input type="text" id="NmProject_View" value="<?php echo $NmProject; ?>" hidden> 
                        <input type="text" id="AlmtProject_Default" value="<?php echo $AlmtProject; ?>" hidden> 


                        <div id="view"><?php include "View_SetupBq.php"; ?></div>

                    </div>

                    <script src="Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/Ajax_SetupBq.js"></script>

                </section>
            </body>

            </html>
        <?php
    }
?>

