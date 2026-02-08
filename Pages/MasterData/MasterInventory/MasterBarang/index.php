<?php
if(!in_array('7_y',$ValidasiAccess)){
    session_destroy();
    echo("<script>window.location = 'logout';</script>");
    exit();
}
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master Barang</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>MASTER DATA
                        <small class="text-muted">Master Barang</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Materials</a></li>
                        <li class="breadcrumb-item active">Master Barang</li>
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
                        if(in_array('7_y',$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddBarang" data-toggle="modal" data-target="#Form_AddBarang">Add New Data</button>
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
                    require_once 'Form_AddBarang.php'; 
                    require_once 'Form_EditBarang.php'; 
                    require_once 'Form_DelBarang.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_Barang.php"; ?></div>

        </div>

        <script src="Pages/MasterData/MasterInventory/MasterBarang/AjaxBarang.js"></script>

    </section>
</body>

</html>