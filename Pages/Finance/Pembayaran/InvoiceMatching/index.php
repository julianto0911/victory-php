<?php
    
    if(!in_array('12',$IdMenu)){
        session_destroy();
        echo("<script>window.location = 'home?page=auth&0002';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice Matching</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Finance |
                        <small>Invoice Matching</small>
                    </h1>
                </div>
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                        <li class="breadcrumb-item active">Invoice Matching</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">

                <?php 
                    //require_once 'Form_AddUser.php'; 
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_InvMatching.php"; ?></div>

        </div>

        <script src="Pages/Finance/Pembayaran/InvoiceMatching/Ajax_InvMatching.js"></script>

    </section>
</body>

</html>