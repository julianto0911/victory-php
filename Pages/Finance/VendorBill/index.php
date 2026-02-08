<?php
if (!in_array('88_y', $ValidasiPost)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
        <p>Finance Dashboard.</p>
    </div>
<?php
} else {
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Finance | Bills</title>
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
                            <small class="text-muted">Vendor Bills</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item"><a href="?page=d200" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Vendor Bills</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-2">
                        <button type="button" class="btn btn-block btn-warning btn-sm" id="Btn_AddVoucher" data-toggle="modal" data-target="#Form_AddVoucher">Create Voucher</button>
                    </div>

                    <?php
                    include 'Function/DatePendek.php';

                    //Voucher
                    require_once 'Voucher/FormAddVoucher.php';

                    //Today Deadline
                    require_once 'TodayDeadline/Form_AddPay.php';
                    require_once 'TodayDeadline/Form_DelPay.php';



                    //VendorBillList
                    require_once 'VendorBillList/Form_EditVbList.php';


                    ?>
                </div>

                <br>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <div id="view"><?php include "view_VbList.php"; ?></div>

            </div>

            <script src="Pages/Finance/VendorBill/AjaxVendorBill.js"></script>

        </section>
    </body>

    </html>
<?php
}
?>

<!-- add new remit
    <script>
        function AddNewRemit(no) {
            $('#Form_AddNewRemit').modal({backdrop: 'static', keyboard: false});
        }
    </script>
-->