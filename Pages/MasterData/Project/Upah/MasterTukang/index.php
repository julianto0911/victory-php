<?php
    if(!in_array('18_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master Tukang</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>MASTER DATA
                        <small class="text-muted">Tukang & Mandor</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Upah</a></li>
                        <li class="breadcrumb-item active">Tukang & Mandor</li>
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
                        if(in_array('18_y',$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddTukang" data-toggle="modal" data-target="#Form_AddTukang">Add New Data</button>
                            <?php
                        }
                        else{
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info disabled btn-xs">Add New Data</button>
                            <?php
                        }
                    ?>
                </div>

                <?php 
                    require_once 'Form_AddTukang.php'; 
                    require_once 'Form_EditTukang.php';
                    require_once 'Form_DelTukang.php';                   
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_Tukang.php"; ?></div>

        </div>

        <script src="Pages/MasterData/Project/Upah/MasterTukang/AjaxTukang.js"></script>

    </section>
</body>

</html>