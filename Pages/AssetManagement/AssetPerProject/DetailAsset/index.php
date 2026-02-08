<?php
if (!in_array('41_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = 'logout';</script>");
    exit();
} else { 
    //echo 'var4 = ' . $var4 . '<br>';
    //echo 'var2 = ' . $var2 . '<br>';

    $IdProject = $_GET['detail_1'];
    $IdAssetProject = $_GET['detail_2'];
    $TabWindow = $_GET['detail_3'];

    //mengambil projectid
    $q1 = mysqli_query($koneksi, "SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject
                                    FROM 
                                        tr_project
                                    WHERE 
                                        tr_project.IdProject = '" . $IdProject . "'
                                ");


    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];




?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Asset | <?php echo $IdAssetProject; ?></title>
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

                    </div>
                    <div class="col-sm-6 text-right">
                        <h4>
                            <small>Asset Management</small><br>
                        </h4>
                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Asset Management</a></li>
                            <li class="breadcrumb-item"><a href="media?page=h000" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="media?page=h001&<?php echo ('detail_1=' . $IdProject); ?>" style='text-decoration: none; color:aqua'><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active"><?php echo $IdAssetProject; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <?php
                require_once "Spec/Form_AddSpec.php";
                require_once "Spec/Form_EditSpec.php";

                require_once "Overview/Form_EditOver.php";

                require_once "Overview/Form_AddPic.php";
                require_once "Overview/Form_DelPic.php";

                require_once "Accounting/Form_AddAcc.php";
                require_once "Accounting/Form_EditAcc.php";
                require_once "Form_LockAsset.php";

                require_once "Location/Form_AddLoc.php";

                //reminder
                require_once "Reminder/Form_AddReminder.php";
                require_once "Reminder/Form_DelReminder.php";
                require_once "Reminder/Form_EditReminder.php";

                //disposal
                require_once "Disposal/Form_AddDisposal.php";
                require_once "Disposal/Form_DelDisposal.php";
                require_once "Disposal/Form_PostDisposal.php";
                ?>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <input type='number' id='IdProjectDefault' value="<?php echo $IdProject; ?>" hidden>
                <input type='text' id='IdAssetProject_view' value="<?php echo $IdAssetProject; ?>" hidden>

                <div id="view"><?php include "ViewDetailAsset.php"; ?></div>

            </div>

            <script src="Pages/AssetManagement/AssetPerProject/DetailAsset/AjaxDetailAsset.js"></script>
        </section>
    </body>

    </html>

<?php
}
?>