<?php
if (!in_array('168_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Deposit</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">

                    <div class="col-sm-6 ">
                        <h4>FINANCE
                            <small class="text-muted">Deposit Control</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item"><a href='?page=d200' style='text-decoration: none;'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Deposit Control</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <?php
                include('Function/DatePendek.php');

                include 'Form_AddNewDepo.php';
                include 'Form_SubmitDepo.php';
                include 'Form_UnsubmitDepo.php';
                include 'Form_EditDepo.php';
                include 'Form_DelDepo.php';
                include 'Form_PostDepo.php';
                ?>

                <div class="row form-group">
                    <div class="col">
                        <?php
                        if (in_array('168_y', $ValidasiInput)) {
                            echo '<a data-toggle="modal" data-target="#Form_AddNewDepo" id="BttnAddNewDepo" class="btn btn-primary btn-xs col-2">Add New</a>';
                        }
                        ?>
                    </div>
                </div>


                <div id="view"><?php include "view_deposits.php"; ?></div>
            </div>

            <script src="Pages/Finance/Deposits/Ajax_Deposits.js"></script>
        </section>

    </body>

    </html>

<?php
}
?>