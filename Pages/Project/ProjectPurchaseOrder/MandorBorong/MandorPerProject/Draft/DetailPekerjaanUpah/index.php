<?php
    if(!in_array('74_y',$ValidasiAccess)){
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>   
        <?php
    }
    else {
        //
        include('Function/DatePendek.php');

        $IdProjectDefault = $_GET['detail_1'];
        $IdSpkUpahHd = $_GET['detail_2'];
        $TabWindow = $_GET['detail_3'];
        $AsalTransaksi = $_GET['detail_4'];
        $IdTaskHd = $_GET['detail_5'];

        

        
        if($IdTaskHd != 0){
            //cek task apa sudah close
            $q2 = mysqli_query($koneksi,"SELECT
                                            IdTaskHd AS IdTaskHdCek
                                        from
                                            tr_task_hd
                                        where
                                            IdTaskHd = '".$IdTaskHd."' AND
                                            StatusTaskHd != 'c'            
                                        ");
            $ada_q2 = mysqli_num_rows($q2);

            if($ada_q2 == 0){
                //task sudah ditutp
                echo"<script>window.alert ('Task ini sudah tidak aktif'); window.history.go(-1)</script>"; 
            }
        }
        
        
       

        //mengambil projectid
        $q1 = mysqli_query($koneksi,"SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.TelegramNotif
                                    FROM 
                                        tr_project,
                                        tr_project_setting
                                    WHERE 
                                         tr_project.IdProject = '".$IdProjectDefault."' AND
                                         tr_project.StatusProject = 'a' AND
                                         tr_project.IdProject = tr_project_setting.IdProject
                            ");
        
        
        $data_q1 = mysqli_fetch_array($q1);
        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];
        $TelegramNotif = $data_q1['TelegramNotif'];

        //mengambil data untuk task
        $qDiv = mysqli_query($koneksi,"SELECT
                                            IdDivision AS IdDivAsal
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '".$UserId."'
                                        ");

        $dataDiv = mysqli_fetch_assoc($qDiv);
        $IdDivAsal = $dataDiv['IdDivAsal'];

        //echo 'AsalTransaksi = '.$AsalTransaksi;



        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>SPU | <?php echo $IdSpkUpahHd; ?></title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
                <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
                <link rel="stylesheet" href="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Steps.css">
                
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
                                    <small>Create New SPK Detail</small><br>
                                </h4>
                            </div>

                            <?php
                                if($AsalTransaksi == 'Qs'){
                                    ?>
                                        <div class="col-sm-12">
                                            <ol class="breadcrumb float-sm-right">
                                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c258">Mandor Borong</a></li>
                                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c259&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2=1'); ?>"><?php echo $NmProject; ?></a></li>
                                                <li class="breadcrumb-item active"><?php echo $IdSpkUpahHd; ?></li>
                                            </ol>
                                        </div>
                                    <?php
                                }
                                else if($AsalTransaksi == 'Tax'){
                                    ?>
                                        <div class="col-sm-12">
                                            <ol class="breadcrumb float-sm-right">
                                                <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>TAX</a></li>
                                                <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Dashboard</a></li>
                                                <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Task</a></li>
                                                <li class="breadcrumb-item active">Task ID <?php echo $IdTaskHd; ?></li>
                                            </ol>
                                        </div>
                                    <?php
                                }
                            ?>

                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">
                        <div id="pesan-sukses" class="callout callout-success"></div>
                        <br>
                            <?php 
                                require_once 'Form_AddGroup.php'; 
                                require_once 'Form_DelGroup.php'; 
                                require_once 'Form_EditGroup.php';

                                require_once 'Form_AddPekerjaan.php'; 
                                require_once 'Form_DelPekerjaan.php';
                                require_once 'Form_EditPekerjaan.php'; 

                                //dokumentasi
                                require_once 'Dokumentasi/Form_AddDoc.php'; 
                                require_once 'Dokumentasi/Form_DelDoc.php'; 
                                require_once 'Dokumentasi/Form_LockDoc.php'; 

                                //tax review
                                require_once 'TaxReview/Form_ConfTax.php'; 

                                //pm approval
                                require_once 'PmPosting/Form_PmApproval.php'; 
                                
                                //Od approval
                                require_once 'OdApprove/Form_OdApproval.php'; 
                            ?>

                        <div id="view"><?php include "View_DetailPekerjaanUpah_0.php"; ?></div>

                    </div>

                    <script src="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Ajax_DetailUpah.js"></script>

                </section>
            </body>
            </html>

        <?php
        
    }
?>