<?php
    if(!in_array('40_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master Alat</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>   
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>MASTER DATA
                        <small class="text-muted">Master Alat</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Project</a></li>
                        <li class="breadcrumb-item active">Alat</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                
                <div class="col-sm-2">
                    <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddAlat" data-toggle="modal" data-target="#Form_AddAlat">Add New Data</button>
                </div>

                <?php 
                    require_once 'Form_AddAlat.php'; 
                    require_once 'Form_EditAlat.php'; 
                    require_once 'Form_DelAlat.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_Alat.php"; ?></div>

        </div>

        <script src="Pages/MasterData/Project/Alat\AjaxAlat.js"></script>

    </section>
</body>

</html>