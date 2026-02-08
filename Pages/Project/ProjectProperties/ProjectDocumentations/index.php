<?php
    if(!in_array('5_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Project Doc</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>PROJECT
                        <small class="text-muted">Documentations</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Properties</a></li>
                        <li class="breadcrumb-item active">Documentations</li>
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
                        if(in_array('5_y',$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddTrDoc" data-toggle="modal" data-target="#Form_AddTrDoc">Add New Document</button>
                            <?php
                        }
                        else{
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs disabled">Add New Document</button>
                            <?php
                        }
                    ?>
                </div>

                <?php require_once 'Form_AddTrDoc.php'; ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_TrDoc.php"; ?></div>

        </div>

        <script src="Pages/Project/ProjectProperties/ProjectDocumentations/Ajax_TrDoc.js"></script>

    </section>
</body>

</html>