<?php
if (!in_array('169_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    $var5 = $var4 . $var2;

    //default
    $PakaiRap = $_GET['detail_3'];
    $TabWindow = $_GET['detail_2'];

    //content
    $IdDraftHd = $_GET['detail_1'];

    include "Function/DatePendek.php";

    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_material_sales_hd.IdProject AS IdProjectDefault,
                                        tr_project.NmProject AS NmProjectDefault,
                                        tr_project.AlmtProject
                                    FROM
                                        tr_material_sales_hd
                                        JOIN tr_project ON tr_material_sales_hd.IdProject = tr_project.IdProject
                                    WHERE
                                        tr_material_sales_hd.IdDraftHd = '$IdDraftHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $IdProjectDefault = $data_q1['IdProjectDefault'];
    $NmProjectDefault = $data_q1['NmProjectDefault'];
    $AlmtProject = $data_q1['AlmtProject'];

    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {
?>

        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Material Sales | <?php echo $IdDraftHd; ?></title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
            <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

            <style>
                input[type=number]::-webkit-inner-spin-button,
                input[type=number]::-webkit-outer-spin-button {
                    -webkit-appearance: none;
                    margin: 0;
                }

                input[type=number] {
                    -moz-appearance: textfield;
                }
            </style>

        </head>

        <body>
            <!-- HEADER -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6 ">
                            <i class="fa-solid fa-house-flag"></i> <?php echo $NmProjectDefault; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                <small>MATERIAL SALES</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                <li class="breadcrumb-item"><a href="media?page=J000" style='text-decoration: none;'>Material Sales</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media?page=J001&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=6'); ?>"><?php echo $NmProjectDefault; ?></a></li>
                                <li class="breadcrumb-item active"><?php echo $IdDraftHd; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>


            <!-- // -->
            <!-- CONTENT -->
            <section class="content">
                <div class="container-fluid">
                    <?php
                    require_once "Form_SaveDratt.php";
                    require_once "Form_SubmitDratt.php";
                    require_once "Form_UnsubmitDratt.php";
                    require_once "Form_PostDratt.php";
                    require_once "Form_UnpostDratt.php";
                    require_once "Form_FinInput.php";
                    require_once "Form_TaxInput.php";
                    require_once "Form_Approve.php";
                    require_once "Form_DelDratt.php";
                    require_once "Form_DelItems.php";


                    //tax
                    require_once "Tax/Form_EditTax.php";
                    require_once "Tax/Form_PostTax.php";

                    ?>


                    <input type="text" id="PakaiRap_view" value="<?php echo $PakaiRap; ?>" readonly name="PakaiRap_view" readonly hidden>
                    <input type="number" id="TabWindow_view" value="<?php echo $TabWindow; ?>" readonly name="TabWindow_view" readonly hidden>
                    <input type="text" id="IdDraftHd_view" value="<?php echo $IdDraftHd; ?>" readonly name="IdDraftHd_view" readonly hidden>
                    <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly name="IdProjectDefault_view" readonly hidden>
                    <input type="text" id="NmProjectDefault_view" value="<?php echo $NmProjectDefault; ?>" readonly name="NmProjectDefault_view" readonly hidden>

                    <div id="view"><?php include "View_Setup.php"; ?></div>

                </div>

                <script src="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Ajax_Setup.js"></script>
            </section>



            <?php
            ?>
        </body>

        </html>
<?php
    }
}
