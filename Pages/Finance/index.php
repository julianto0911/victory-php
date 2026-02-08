<?php
    if(!in_array('88_y',$ValidasiAccess)){
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
                <p>Finance Dashboard.</p>
            </div>  
        <?php
    }
    else {
        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>Finance Dashboard</title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            </head>

            <body>   
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm">
                                <h5>FINANCE
                                    <small class="text-muted">Dashboard</small>
                                </h5>
                            </div>
                            <div class="col-sm">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                                    <li class="breadcrumb-item active">Dashboard</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">

                        <div class="row">
                            <?php //require_once 'Form_AddUser.php'; ?>
                        </div>

                        <br>

                        <!-- <div id="pesan-sukses" class="callout callout-success"></div> -->

                        <div id="view"><?php include "view_FinanceDashboard.php"; ?></div>

                    </div>

                    <!-- <script src="Pages/MasterData/Project/Upah/MasterTukang/AjaxTukang.js"></script> -->

                </section>
            </body>

            </html>
        <?php
    }
?>