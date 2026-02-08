<?php
    if(!in_array('2_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }

    require_once __DIR__ . '/../../../../API/ProjectApi.php';
    $data = ProjectApi::apiGetCOA();
    $coaMaster = $data['data']['master'];
    $coaDetail = $data['data']['detail'];

?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master COA Project</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>Master Project Chart Of Account</h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item active">Project Chart Of Account</li>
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
                        if(in_array('2_y',$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info col-12 btn-xs" id="Btn_AddCoaProject" data-toggle="modal" data-target="#Form_AddCoaProject">Add New Data</button>
                            <?php
                        }
                        else {
                            ?>
                                <button class="btn btn-block btn-outline-info col-12 btn-xs disabled">Add New Data</button>
                            <?php
                        }
                    ?>
                   
                </div>

                <?php 
                    require_once 'Form_AddCoaProject.php'; 
                    require_once 'Form_EditCoaProject.php'; 
                    require_once 'Form_DelCoaProject.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_CoaProject.php"; ?></div>

        </div>

        <script src="Pages/MasterData/MasterProject/ChartOfAccount/Ajax_CoaProject.js"></script>

    </section>
</body>

</html>