<?php
if(!in_array('1_y',$ValidasiAccess)){
    session_destroy();
    echo("<script>window.location = 'logout';</script>");
    exit();
}
include 'Function/DatePendek.php'; 

$UserIdTable = $_GET['userID']; 

//get user access list from api
require_once __DIR__ . '/../../../../API/UserApi.php';
$data       = UserApi::apiGetUserAccessList($UserIdTable);
$user       = $data['data']['user'];
$menu_hd    = $data['data']['menu_hd'];
$menu       = $data['data']['menu'];
$akses      = $data['data']['akses'];


//extract data from user
$UserId_Header = $user['user_id'];
$UserName_Header = $user['user_name'];
$UserNameTable = $UserName_Header;
$NmUserLevel = $user['user_level'];
$NmSysUserLoc = $user['user_location'];
$StatusUser = $user['status_user'];

if($StatusUser == 'y'){
    $StatusUserTable = '<span class="badge badge-success text-sm">ACTIVE</span>';
}
else {
    $StatusUserTable = '<span class="badge badge-danger">PASSIVE</span>';
}

?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Access | <?php echo $UserNameTable; ?></title>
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
                        <h5>Master User <br> <quote class="text-muted small">User Akses Menu</quote></h5>                                
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Master Data</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=a000">User Account</a></li>
                            <li class="breadcrumb-item active"><?php echo $UserNameTable; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-2">
                        <a onclick="location.href='media?page=a000'" class="btn btn-secondary btn-xs col-12"><i class="fa-solid fa-backward"></i> Back to List</a>
                    </div>
                </div>

                <br>

                <div class="row">
                    <div class="col-sm">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm">
                                                User Id 
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $UserId_Header; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm">
                                                Privilege
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $NmUserLevel; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm">
                                                User Name 
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $UserName_Header; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm">
                                                Branch
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $NmSysUserLoc; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm text-right">
                                        <?php echo $StatusUserTable; ?>
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>

                    <input type="text" value="<?php echo $UserId_Header;?>" id='UserId_Header_View' hidden>

                </div>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <div id="view"><?php include "View_UserAccess.php"; ?></div>
            </div>

            <script src="Pages/MasterData/MasterUser/UserAccess/AjaxUserAccess.js"></script>

        </section>

    </body>
    </html>