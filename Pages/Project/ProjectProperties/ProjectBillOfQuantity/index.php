<?php
    if(!in_array('34_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>Bill Of Quantity</title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            </head>

            <body>   
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-12 text-right">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project Properties</a></li>
                                    <li class="breadcrumb-item active">Bill Of Quantity</li>
                                </ol>
                            </div>
                            <div class="col-sm-12 text-left">
                                <h5>PROJECT
                                    <small class="text-muted">Bill Of Quantity</small>
                                </h5>
                            </div>                             
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">

                        <div class="row">
                            
                            <div class="col-sm-2">
                                <?php
                                    if(in_array('34_y',$ValidasiInput)){
                                        ?>
                                            <button type="button" class="btn btn-block bg-gradient-primary btn-xs col-sm" id="Btn_AddBq" data-toggle="modal" data-target="#Form_AddBq">Add New BQ</button>
                                        <?php
                                    }
                                    else {
                                        ?>
                                            <button type="button" class="btn btn-block bg-gradient-primary btn-xs col-sm disabled">Add New BQ</button>
                                        <?php
                                    }
                                ?>
                                
                            </div>

                            <?php 
                                require_once 'Form_AddBq.php'; 
                                require_once 'Form_EditBq.php'; 
                                require_once 'Form_DelBq.php'; 
                            ?>

                        </div>

                        <br>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <div id="view"><?php include "View_Bq.php"; ?></div>

                    </div>

                    <script src="Pages/Project/ProjectProperties/ProjectBillOfQuantity/AjaxBq.js"></script>

                </section>
            </body>

        </html>
    <?php
}
