<?php
    if(!in_array('25_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>RAP Conversion</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>   
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>BUDGETING
                        <small class="text-muted">RAP Conversion</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Budgeting</a></li>
                        <li class="breadcrumb-item active">Rap Conversion</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                
                <div class="col-sm-2">
                    <?php
                         if(in_array('25_y',$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddKonversi" data-toggle="modal" data-target="#Form_AddKonversi">Add New Data</button>
                            <?php
                         }
                         else {
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs disabled">Add New Data</button>
                            <?php
                         }
                    ?>
                </div>

                <?php 
                    require_once 'Form_AddKonversi.php'; 
                    require_once 'Form_PostKonversi.php'; 
                    require_once 'Form_ApproveKonversi.php';
                    require_once 'Form_DelKonversi.php';
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_RapKonversi.php"; ?></div>

        </div>

        <script src="Pages/Project/ProjectRap/RapKonversi/AjaxKonversi.js"></script>

    </section>
</body>

</html>