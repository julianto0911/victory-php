<?php
if (!in_array('1_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
    exit();
}
$userID = $_GET['userID']; 

//get project user list from api
require_once __DIR__ . '/../../../../API/UserApi.php';
$data       = UserApi::apiGetProjectUserList($userID);
$teams      = $data['data']['team'];
$projects   = $data['data']['project'];
$user       = $data['data']['user'];

$UserIdTable    = $user['user_id'];
$UserNameTable  = $user['user_name'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Team</title>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>Master User <br> 
                        <quote class="text-muted small">Project Member</quote>
                    </h5>                                
                </div>
                
                <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Master Data</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=a000">User Account</a></li>
                            <li class="breadcrumb-item active"><?php echo $UserIdTable; ?></li>
                        </ol>
                    </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div id="view"><?php include "view_UserTeam.php"; ?></div>
        </div>

        <script src="Pages/MasterData/MasterUser/UserTeam/Ajax_UserTeam.js"></script>
    </section>


</body>

</html>