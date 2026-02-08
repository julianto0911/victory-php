<?php
    if(!in_array('35_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
        
        
        include 'Function/DatePendek.php';

        $IdProjectDefault = $_GET['detail_1'];
        $TabWindow = $_GET['detail_2'];
        //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
        //echo 'TabWindow = '.$TabWindow.'<br>';

        //mengambil projectid
        $q1 = mysqli_query($koneksi,"SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject
                                    FROM 
                                        tr_project,
                                        tr_project_bq_hd
                                    WHERE 
                                        tr_project.IdProject = '".$IdProjectDefault."' AND
                                        tr_project.StatusProject = 'a'  AND
                                        tr_project.IdProject = tr_project_bq_hd.IdProject AND
                                        tr_project_bq_hd.StatusProjectBqHd = 'c'
                            ");
        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 <=0){
            //belumm ada bq
            echo"<script>window.alert ('Project ini belum memiliki BQ active yang sudah di approve !'); window.history.go(-1)</script>";
        }
        else {
            $data_q1 = mysqli_fetch_array($q1);
            $NmProject = $data_q1['NmProject'];
            $AlmtProject = $data_q1['AlmtProject'];

        

    
        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>Working Progress</title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
                <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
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
                                <h4>
                                    <small>Working Progress</small><br>
                                </h4>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c310">Progress</a></li>
                                    <li class="breadcrumb-item active"><?php echo $NmProject; ?></li>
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
                                    if(in_array('35_y',$ValidasiInput)){
                                        ?>
                                            <button type="button" class="btn btn-block bg-gradient-primary btn-xs" id="Btn_AddPengajuanOwner" data-toggle="modal" data-target="#Form_AddPengajuanOwner" onclick="AddPengajuanOwner()">Buat Pengajuan</button>
                                        <?php
                                    }
                                    else {
                                        ?>
                                            <button type="button" class="btn btn-block bg-gradient-primary btn-xs disabled">Buat Pengajuan</button>
                                        <?php
                                    }
                                ?>
                                
                            </div>
                            
                            <?php 
                                require_once 'PengajuanKeOwner/Form_AddPengajuanOwner.php';
                                require_once 'Form_AddWorkPerProject.php';
                            ?>
                        </div>

                        <br>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <input type = 'number' id='IdProjectDefault' value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                        <input type = 'text' id='NmProject_view' value="<?php echo $NmProject; ?>" readonly hidden>
                        
                        
                        <div id="view"><?php include "View_WorkPerProject.php"; ?></div>
                        
                    </div>

                    <script src="Pages/Project/ProjectProgress/Work/WorkPerProject/Ajax_WorkPerProject.js"></script>


                    <!-- ADD PENGAJUAN KE OWNER -->
                    <script>
                        function AddPengajuanOwner() {
                            $("#PesanError_AddPengajuanOwner, #Loading_AddPengajuanOwner, #BtnReset_AddPengajuanOwner, #DetailProgresIntern-div").hide();
                            $("#ModalTitle_AddPengajuanOwner").html("Membuat Penganjuan Progress ke Owner");
                            
                            var IdProjectDefault = $("#IdProjectDefault").val(); //default
                            $("#IdProject_FormAddPengajuanOwner").val(IdProjectDefault).attr("readonly","readonly");

                            var NmProject_view = $("#NmProject_view").val();
                            $("#NmProject_FormAddPengajuanOwner").val(NmProject_view).attr("readonly","readonly");

                            $('#KetPengajuanHd_FormAddPengajuanOwner').summernote('reset');
                        }
                    </script>

                </section>
            </body>

            </html>

        <?php
        }
    }
?>




    