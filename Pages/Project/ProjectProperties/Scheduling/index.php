<?php
    if(!in_array('37_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Scheduling</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>   
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>PROJECT PROPERTIES
                        <small class="text-muted">Scheduling</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Properties</a></li>
                        <li class="breadcrumb-item active">Scheduling</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                
                <div class="col-sm-2">
                    <button type="button" class="btn bg-gradient-primary btn-xs col-12" id="Btn_AddSch" data-toggle="modal" data-target="#Form_AddSch">Add New Data</button>
                </div>

                <?php 
                    require_once 'Form_AddSch.php'; 
                    require_once 'Form_DelSchHd.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_Sch.php"; ?></div>

        </div>

        <script src="Pages/Project/ProjectProperties/Scheduling/Ajax_Sch.js"></script>

    </section>
</body>

</html>