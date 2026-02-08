<?php
    if(!in_array('1_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }

    //include api wrapper
    require_once __DIR__ . '/../../../../API/UserApi.php';

    //get user levels and locations from api for form dropdowns only
    $data = UserApi::apiGetUserLevels(); 
    $user_levels = $data['data']['levels'];
    $user_locations = $data['data']['locations'];
    
    //get division list from api for form dropdowns only
    $division_data = UserApi::apiGetDivisionList(1, 1000); // Get all divisions (large page size)
    $user_divisions = [];
    if ($division_data && isset($division_data['data']) && is_array($division_data['data'])) {
        $user_divisions = $division_data['data'];
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master User</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>Master User</h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item active">Master User Login</li>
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
                        if(in_array('1_y',$ValidasiApprove)){
                            ?>
                                <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddUser" data-toggle="modal" data-target="#Form_AddUser">Add New Data</button>
                            <?php
                        }
                        else{
                            ?>
                                <button class="btn btn-block btn-outline-info btn-xs disabled">Add New Data</button>
                            <?php
                        }
                    ?>
                    
                </div>

                <?php 
                    require_once 'Form_AddUser.php'; 
                    require_once 'Form_EditUser.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_UserLogin.php"; ?></div>

        </div>

        <script src="Pages/MasterData/MasterUser/UserLogin/Ajax_UserLogin.js"></script>

    </section>
</body>

</html>