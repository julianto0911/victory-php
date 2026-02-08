<?php
if(!in_array('19_y',$ValidasiAccess)){
    session_destroy();
    echo("<script>window.location = 'logout';</script>");
    exit();
}

//get legal documents from api 
require_once __DIR__ . '/../../../../API/ProjectApi.php';
$result = ProjectApi::apiGetLegalDocuments();
if($result['code'] == 200){
    $docs = $result['data']['list'];
    $types = $result['data']['type'];
}

?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master T&C</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>MASTER DATA
                        <small class="text-muted">Legal Terms and Conditions</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Project</a></li>
                        <li class="breadcrumb-item active">Legal terms & conditions</li>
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
                        if(in_array('19_y',$ValidasiInput)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddTc" data-toggle="modal" data-target="#Form_AddTc">Add New Data</button>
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
                    require_once 'Form_AddTc.php'; 
                    require_once 'Form_EditTc.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_Tc.php"; ?></div>

        </div>

        <script src="Pages/MasterData/MasterProject/LegalTermCondition/AjaxTc.js"></script>

    </section>
</body>

</html>