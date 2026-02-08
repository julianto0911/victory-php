<?php
    if(!in_array('6_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Project | RAP List</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>PROJECT
                        <small class="text-muted">Rencana Anggaran Pelaksanaan</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Budgeting</a></li>
                        <li class="breadcrumb-item active">Rap Index</li>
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
                        if(in_array('6_y',$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddRapList" data-toggle="modal" data-target="#Form_AddRapList">Add New RAP</button>
                            <?php
                        }
                        else{
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs disabled">Add New RAP</button>
                            <?php
                        }
                    ?>
                </div>

                <?php 
                    require_once 'Form_AddRapList.php'; 
                    require_once 'Form_PostingRapList.php';
                    require_once 'Form_ApprRapList.php';
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_RapList.php"; ?></div>

        </div>

        <script src="Pages/Project/ProjectRap/RapList/Ajax_RapList.js"></script>

    </section>
</body>

</html>