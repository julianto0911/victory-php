<?php
    if(!in_array('6_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {

        $IdTrRapHd = $_GET['detail_1'];
        $TabWindow = $_GET['TabWindow'];
        //echo 'IdTrRapHd_index = '.$IdTrRapHd.'<br>';
        //echo 'TabWindow_index = '.$TabWindow.'<br>';

        
        
        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>RAP | <?php echo $IdTrRapHd; ?></title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
                <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
                
            </head>

            <body>
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm">
                                <h5><?php echo $IdTrRapHd; ?>
                                    <small class="text-muted">Rencana Anggaran Pelaksanaan</small>
                                </h5>
                            </div>
                            <div class="col-sm">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Budgeting</a></li>
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Rap Index</a></li>
                                    <li class="breadcrumb-item active"><?php echo $IdTrRapHd; ?> </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">

                        <div class="row">                        
                            <?php 
                                require_once 'Form_AddRapDetail.php'; 
                                require_once 'Form_DeleteRapDet.php';       
                                require_once 'Form_InfoRapDetail.php';     
                                require_once 'Form_RapSelesaiInput.php';                              
                            ?>
                        </div>


                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <div class="row">
                            <div class="col-md-12">
                                <div id="view"><?php include "View_RapDetail.php"; ?></div>
                            </div>   
                        </div>
                        

                    </div>

                    <script src="Pages/Project/ProjectRap/RapList/RapDetail/Ajax_RapDetail.js"></script>

                </section>
            </body>

            </html>

        <?php
    }
?>