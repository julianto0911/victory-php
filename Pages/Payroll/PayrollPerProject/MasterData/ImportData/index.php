<?php
use function Composer\Autoload\includeFile;

    if(!in_array('77_y',$ValidasiAccess)){
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>  
        <?php
    }
    else {
        include('Function/DatePendek.php');
        $IdProjectDefault = $_GET['detail_1'];
        $TabWindow = $_GET['detail_2'];

       

        $q1 = mysqli_query($koneksi,"SELECT 
                                                    tr_project.NmProject,
                                                    tr_project.AlmtProject,
                                                    tr_project_setting.TelegramNotif
                                                FROM 
                                                    tr_project,
                                                    tr_project_setting
                                                WHERE 
                                                    tr_project.IdProject = tr_project_setting.IdProject AND
                                                    tr_project.IdProject = '".$IdProjectDefault."'
                                        ");
                    
                    
                    $data_q1 = mysqli_fetch_array($q1);
                    
                    $NmProject = $data_q1['NmProject'];
                    $AlmtProject = $data_q1['AlmtProject'];
                    $TelegramNotif = $data_q1['TelegramNotif'];
        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>Payroll | <?php echo $NmProject; ?> | Master Data</title>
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
                                            PAYROLL
                                            <small>Employee Master Data Import Mode</small><br>
                                        </h4>

                                    </div>
                                    <div class="col-sm-12">
                                        <ol class="breadcrumb float-sm-right">
                                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=a100">Payroll</a></li>
                                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=a101&<?php echo ('detail_1='.$IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=a102&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2=1'); ?>">Master Data</a></li>
                                            <li class="breadcrumb-item active">Import Mode</li>
                                        </ol>
                                    </div>
                                </div>
                               
                            </div>
                </section>

                <section class="content">
                    <div class="container-fluid">

                        <div class="row">  
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-block btn-info btn-xs" id="Btn_AddDraft" data-toggle="modal" data-target="#Form_AddDraft" onclick="AddDraft();">Import Draft</button>
                            </div>
                            <div class="col-sm">

                            </div>
                            <div class="col-sm-2 text-right">
                                <a href="Pages/Payroll/PayrollPerProject/MasterData/ImportData/TemplateFiles/ImportMaster10.xlsx" class="btn btn-block btn-outline-success btn-xs"><i class="fa-solid fa-file-excel"></i> Download Template Here </a>
                            </div>

                            <?php 
                                require_once 'Form_AddDraft.php'; 
                                require_once 'Form_DelAll.php'; 
                                require_once 'Form_Selesai.php'; 

                                require_once 'PrimaryData/Form_EditEmp.php'; 
                                require_once 'PrimaryData/Form_DelEmp.php'; 

                                require_once 'TaxData/Form_EditTax.php'; 
                                require_once 'JobData/Form_EditJob.php'; 

                                require_once 'BankData/Form_EditBank.php'; 
                            ?>

                        </div>

                        <br>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <div id="view"><?php include "View_Draft.php"; ?></div>

                    </div>

                    <input type="number" value="<?php echo $IdProjectDefault; ?>" id="IdProject_viewDraft"  readonly hidden>
                    <input type="text" value="<?php echo $NmProject; ?>" id="NmProject_viewDraft"  readonly hidden>

                    <script src="Pages/Payroll/PayrollPerProject/MasterData/ImportData/AjaxImport.js"></script>

                </section>
            </body>

            </html>

        <?php
    }
?>

<!-- add new spk -->
    <script>
        function AddDraft() {
            $("#PesanError_AddDraft, #Loading_AddDraft, #BtnReset_AddDraft").hide();
            $("#ModalTitle_AddDraft").html("Import New Draft");
            $('#Form_AddDraft').modal({backdrop: 'static', keyboard: false}) 

            var IdProject_viewDraft = $("#IdProject_viewDraft").val();
            $("#IdProject_FormDraft").val(IdProject_viewDraft).attr("readonly","readonly");

            var NmProject_viewDraft = $("#NmProject_viewDraft").val();
            $("#NmProject_FormDraft").val(NmProject_viewDraft).attr("readonly","readonly");
        
        }
    </script>