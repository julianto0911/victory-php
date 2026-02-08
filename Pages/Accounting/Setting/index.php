<?php

if (!in_array('156_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else { 

    $TabWindow = $_GET['detail_1'];

    //detail coa
    $coaDbaArray = [];
    $q0 = mysqli_query($koneksi, "SELECT
                                        mscoa4_detail.KdCoaDetail AS KdCoa_dba,
                                        mscoa4_detail.NmCoaDetail AS NmCoa_dba
                                    FROM
                                        mscoa4_detail
                                ");
    while ($data_q0 = mysqli_fetch_assoc($q0)) {
        $coaDbaArray[$data_q0['KdCoa_dba']] = $data_q0['NmCoa_dba'];
    }
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acc Settings</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <style>
            .tab-yellow {
                color: #ffc107 !important;
                /* Bootstrap warning color */
            }
        </style>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">

                    <div class="col-sm-6 ">
                        <h4>ACCOUNTING
                            <small class="text-muted">Settings</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Accounting</a></li>
                            <li class="breadcrumb-item"><a href='?page=k000' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Settings</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div id="view"><?php include "view_settings.php"; ?></div>
            </div>
            <script src="Pages/Accounting/Setting/Ajax_Setting.js"></script>
        </section>
    </body>

    </html>

<?php
}
?>