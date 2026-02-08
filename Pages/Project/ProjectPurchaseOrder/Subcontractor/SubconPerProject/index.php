<?php
    if (!in_array('87_y', $ValidasiAccess)) {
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
        
        //include 'Function/DatePendek.php';

        //memotong request url depan
        //$var4 = substr(($_SERVER['REQUEST_URI']),0,25);
        //echo 'var4 = '.$var4.'<br>';
        
        //memotong REQUEST_URI belakang
        //$var2 = substr(($_SERVER['REQUEST_URI']),35);
        //echo 'var2 = '.$var2.'<br>';
        
        //menggabungkan url
        //$var5 = $var4.$var2;
        //echo 'var5 = '.$var5.'<br>';	
        
        //untuk mendecode url yang di enrypsi
        //$var6=decode($var5);

        $IdProjectDefault = $_GET['detail_1'] ; //?? $var6['detail_1'];
        $TabWindow = $_GET['detail_2'] ; //?? $var6['detail_2'];
        //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
        //echo 'TabWindow = '.$TabWindow.'<br>';

        //mengambil projectid
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.PakaiKomparasiHarga,
                                        tr_project_setting.TelegramNotif,
                                        tr_project_setting.PakaiRap
                                    FROM
                                        tr_project,
                                        tr_project_setting
                                    WHERE
                                        tr_project.IdProject = '".$IdProjectDefault."' AND
                                        tr_project.IdProject = tr_project_setting.IdProject
                                ");
        
            $data_q1 = mysqli_fetch_array($q1);
            $NmProject = $data_q1['NmProject'];
            $AlmtProject = $data_q1['AlmtProject'];

            $PakaiKomparasiHarga = $data_q1['PakaiKomparasiHarga'];
            $PakaiRap  = $data_q1['PakaiRap'];

            //telegram
            $TelegramNotif = $data_q1['TelegramNotif'];

    
        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>SubCon Monitoring</title>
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
                                    <small>SubContractor Monitoring</small><br>
                                </h4>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=s001">Subkontraktor</a></li>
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
                                    if(in_array('87_y',$ValidasiInput)){
                                        ?>
                                            <button type="button" class="btn btn-block btn-outline-info btn-xs col-12" id="Btn_AddDraftSubcon" data-toggle="modal" data-target="#Form_AddDraftSubcon" onclick="AddDraftSubcon()">Add New Draft</button>
                                        <?php
                                    }
                                    else {
                                        ?>
                                            <button type="button" class="btn btn-block btn-outline-info btn-xs col-12 disabled">Add New Draft</button>
                                        <?php
                                    }
                                ?>
                                
                            </div>
                            
                            <?php 
                                require_once 'DraftSpk/Form_AddDraftSubcon.php';
                                require_once 'DraftSpk/Form_DelDraftSpk.php';
                                //require_once 'RealFinalSpk/Form_ApproveRealSpk.php';

                                //require_once 'RealFinalSpk/Form_ApproveCloseSpkSubkon.php';
                                //require_once 'RealFinalSpk/Form_ReqPayment.php';
                            ?>
                        </div>

                        <br>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <input type = 'number' id='IdProjectDefault' value="<?php echo $IdProjectDefault; ?>" hidden>
                        
                        <div id="view"><?php include "View_SubconPerProject.php"; ?></div>
                        

                    </div>

                    <script src="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/Ajax_SubconPerProject.js"></script>


                    <!-- ADD Draft button -->
                    <script>
                        function AddDraftSubcon() {
                            $("#PesanError_AddDraftSubcon, #Loading_AddDraftSubcon, #BtnReset_AddDraftSubcon").hide();
                            $("#ModalTitle_AddDraftSubcon").html("Add New DRAFT SPK Subcon");
                            $('#Form_AddDraftSubcon').modal({backdrop: 'static', keyboard: false})  

                            var IdProjectDefault = $("#IdProjectDefault").val(); //default
                            $("#IdProjectDefault_AddDraftSubcon").val(IdProjectDefault).attr("readonly","readonly");
                        }
                    </script>

                </section>
            </body>

            </html>

        <?php
    }
?>





    