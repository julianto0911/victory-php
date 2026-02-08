<?php
    if(!in_array('38_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>My Task</title>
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
                    <h5>FINANCE
                        <small class="text-muted">My Task</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                        <li class="breadcrumb-item"><a href="media?page=d200" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                        <li class="breadcrumb-item active">My Task</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                
                <div class="col-sm-1">
                    <button type="button" class="btn btn-block bg-gradient-primary btn-xs" id="Btn_AddCashBank" data-toggle="modal" data-target="#Form_AddCashBank">New Transaction</button>
                </div>

                <?php 
                    //ADD NEW TRANS MANUAL
                        require_once 'Pages/Finance/CashBankTask/Manual/Form_AddCashBank.php'; 


                    //INFLOW
                        //Inv
                            require_once 'Pages/Finance/CashBankTask/ProsesOutstanding/Inflow/Inv/Form_Utama_I_Inv.php'; 
                    
                    //OUTFLOW
                        //Mpo
                            require_once 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Mpo/Form_Utama.php';
                            require_once 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Ppo/Form_UtamaPpo.php';
                            require_once 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Spa/Form_UtamaSpa.php';
                            require_once 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Sou/Form_UtamaSou.php';
                            require_once 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Sps/Form_UtamaSps.php';
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_CashBank.php"; ?></div>

        </div>

        <script src="Pages/Finance/CashBankTask/AjaxCashBank.js"></script>

    </section>
</body>

</html>