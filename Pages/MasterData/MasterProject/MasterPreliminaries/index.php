<?php
if (!in_array('15_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = 'logout';</script>");
    exit();
} 

//get records from api
require_once __DIR__ . '/../../../../API/ProjectApi.php';
$response = ProjectApi::apiGetPreliminaries();
$coas = $response['data']["coa"];
$accounts = $response['data']["account"];
$preliminaries = $response['data']["preliminaries"];

?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master Preliminaries</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>MASTER DATA
                        <small class="text-muted">Preliminaries Expenses</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Preliminaries</a></li>
                        <li class="breadcrumb-item active">Expenses</li>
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
                    if (in_array('15_y', $ValidasiInput)) {
                    ?>
                        <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddPrelim" data-toggle="modal" data-target="#Form_AddPrelim">Add New Data</button>
                    <?php
                    } else {
                    ?>
                        <button type="button" class="btn btn-block btn-outline-info btn-xs disabled">Add New Data</button>
                    <?php
                    }
                    ?>

                </div>

                <?php
                require_once 'Form_AddPrelim.php';
                require_once 'Form_EditPrelim.php';
                require_once 'Form_EditAcc.php';
                require_once 'Form_DelPrelim.php';
                //require_once 'Form_Lock.php';
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_Prelim.php"; ?></div>

        </div>

        <script src="Pages/MasterData/MasterProject/MasterPreliminaries/Ajax_Prelim.js"></script>

    </section>
</body>

</html> 