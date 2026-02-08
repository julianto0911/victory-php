<?php
    if(!in_array('36_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
        //
        
        //include 'Function/DatePendek.php';

        $IdProjectDefault = $_GET['detail_1'];
        //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';

        //mengambil projectid
        $q1 = mysqli_query($koneksi,"SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject
                                    FROM 
                                        tr_project
                                    WHERE 
                                         tr_project.IdProject = '".$IdProjectDefault."' AND
                                         StatusProject = 'a'
                            ");
        
        
        $data_q1 = mysqli_fetch_array($q1);
        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];

        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>INV <?php echo $NmProject; ?></title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            </head>

            <body>   
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6 ">
                                <?php echo $NmProject; ?><br>
                                <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                            </div>
                            <div class="col-sm-6 text-right">
                                <h5>FINANCE
                                    <small class="text-muted">Invoicing</small>
                                </h5>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=d110">Invoicing</a></li>
                                    <li class="breadcrumb-item active"><?php echo $NmProject; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-sm-1">
                                <a onclick="location.href='media?page=d110'" class="btn bg-gradient-secondary btn-xs col-12"><i class="fa-solid fa-backward"></i> Back to List</a>
                            </div>
                            
                            <div class="col-sm-1">
                                <button type="button" class="btn bg-gradient-primary btn-xs btn-block disabled" id="Btn_AddInv" data-toggle="modal" data-target="#Form_AddInv">Add New Invoice</button>
                            </div>
                            
                            <?php 
                                require_once 'Form_PostInv.php'; 
                                require_once 'Form_ApproveInv.php';
                            ?>

                        </div>

                        <br>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <div id="view"><?php include "View_InvPerProject.php"; ?></div>

                    </div>

                    <script src="Pages/Finance/Invoicing/Project/InvPerProject/Ajax_InvPerProject.js"></script>

                </section>
            </body>

            </html>
        <?php
    }
?>