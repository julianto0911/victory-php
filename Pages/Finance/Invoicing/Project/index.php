<?php
    if(!in_array('36_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoicing Project</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>   
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>FINANCE
                        <small class="text-muted">Project Invoicing</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Invoicing</a></li>
                        <li class="breadcrumb-item active">Project</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                
                <div class="col-sm-2">
                    <button type="button" class="btn bg-gradient-primary btn-xs col-12 disabled" id="Btn_AddUser" data-toggle="modal" data-target="#Form_AddUser">Add New Invoice</button>
                </div>

                <?php 
                    require_once 'NewRequest/Form_Proses.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_InvProject.php"; ?></div>

        </div>

        <script src="Pages/Finance/Invoicing/Project/Ajax_InvProject.js"></script>

    </section>
</body>

</html>