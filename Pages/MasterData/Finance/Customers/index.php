<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Customers</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6 ">
                    <h4>MASTER DATA
                        <small class="text-muted">Customers</small><br>
                    </h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                        <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item active">Customers</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-2">
                    <button type="button" class="btn btn-block btn-info btn-xs" id="BtnAdd" data-toggle="modal" data-target="#Form_Add">Add New Customer</button>
                </div>

                <?php require_once 'FormAdd.php'; ?>
                <?php require_once 'FormEdit.php'; ?>
                <?php require_once 'FormDel.php'; ?>



            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "ViewCustomer.php"; ?></div>

        </div>

        <script src="Pages/MasterData/Finance/Customers/AjaxCustomers.js"></script>

    </section>


</body>

</html>