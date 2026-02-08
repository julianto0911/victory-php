<?php
    if(!in_array('3',$IdMenu)){
        session_destroy();
        echo("<script>window.location = 'home?page=auth&0002';</script>");
        exit();
    }
    else {

        $IdProject = $_GET['detail_1'];
        //echo 'detail_1 = '.$detail_1.'<br>';

        //mengambil detail project
        $q1 = mysqli_query($koneksi,"SELECT 
                                        IdProject,
                                        NmProject,
                                        AlmtProject
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '".$IdProject."'
    
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
            $NmProject = $data_q1['NmProject'];
            $AlmtProject = $data_q1['AlmtProject']; 

        ?>

            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title><?php echo $NmProject; ?></title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
                <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
                
            </head>

            <body>
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1>
                                    Project Detail<br>
                                    <small class="text-warning"><?php echo $NmProject; ?></small>
                                </h1>
                                <small class="text-warning"><?php echo $AlmtProject; ?></small>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a href="media?page=c000" style='text-decoration: none; color:white'>Project List</a></li>
                                    <li class="breadcrumb-item active">Project Detail</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                

                <section class="content">
                    <div class="container-fluid">
                        <div class="row">
                    
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-block btn-outline-info" id="Btn_AddUser" data-toggle="modal" data-target="#Form_AddUser">Add New Data</button>
                            </div>

                            <?php //require_once 'Form_AddUser.php'; ?>

                        </div>

                        <br>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <div id="view"><?php include "View_ProjectDetail.php"; ?></div>

                        </div>

                    </div>

                    <script src="Pages/Project/ProjectList/ProjectDetail/Ajax_ProjectDetail.js"></script>
                </section>
            </body>

            </html>

        <?php
    }
?>