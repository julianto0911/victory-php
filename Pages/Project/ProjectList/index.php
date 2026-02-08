<?php
    if(!in_array('3_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Project List</title>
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
                    <h5>PROJECT
                        <small class="text-muted"> List</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item active">Project List</li>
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
                        if(in_array('3_y',$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddProject" data-toggle="modal" data-target="#Form_AddProject">Add New Project</button>
                            <?php
                        }
                        else{
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs disabled">Add New Project</button>
                            <?php
                        }
                    ?>

                </div>

                <?php require_once 'Form_AddProject.php'; ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_Project.php"; ?></div>

        </div>

        <script src="Pages/Project/ProjectList/Ajax_Project.js"></script>

    </section>
</body>

</html>