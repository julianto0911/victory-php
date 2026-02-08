<?php
    if(!in_array("4_y",$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'home?page=auth&0002';</script>");
        exit();
    }

?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master Type of Doc</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>Master Type Of Documentations</h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Setting</a></li>
                        <li class="breadcrumb-item active">Type of Documentations</li>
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
                        if(in_array("4_y",$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddMsDoc" data-toggle="modal" data-target="#Form_AddMsDoc">Add New Data</button>
                            <?php
                        }
                        else{
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs disabled">Add New Data</button>
                            <?php
                        }
                    ?>
                    
                </div>
                
                <?php 
                    require_once 'Form_AddMsDoc.php'; 
                    require_once 'Form_EditMsDoc.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_MsDoc.php"; ?></div>

        </div>

        <script src="Pages/MasterData/MasterProject/TypeOfDocumentations/Ajax_MsDoc.js"></script>

    </section>
</body>

</html>