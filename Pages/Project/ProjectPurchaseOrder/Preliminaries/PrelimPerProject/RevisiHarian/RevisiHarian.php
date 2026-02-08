<?php

if (!in_array('73_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = 'logout';</script>");
    exit();
} else {
    

    $IdProject = $_GET['detail_1'];
    $IdPrelim1_Rev = $_GET['detail_3'];
    $IdTaskHdInduk = $_GET['detail_4']; //induk


    //echo 'IdProject = ' . $IdProject . '<br>';
    //echo 'IdPrelim1_Rev = ' . $IdPrelim1_Rev . '<br>';
    //echo 'IdTaskHdInduk = ' . $IdTaskHdInduk . '<br>';

    //cek project
    if (!in_array($IdProject, $IdProjectAccess)) {
?>
        <div class="error-content">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You have no project to view.</h3>

            <p>
                If you are team member of any project, Please contact your team leader immediately.
            </p>
        </div>
    <?php
    } else {
        $q1 = mysqli_query($koneksi, "SELECT 
                                                        tr_project.NmProject,
                                                        tr_project.AlmtProject,
                                                        tr_project_setting.TelegramNotif
                                                    FROM 
                                                        tr_project,
                                                        tr_project_setting
                                                    WHERE 
                                                        tr_project.IdProject = tr_project_setting.IdProject AND
                                                        tr_project.IdProject = '" . $IdProject . "'
                                            ");


        $data_q1 = mysqli_fetch_array($q1);

        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];
        $TelegramNotif = $data_q1['TelegramNotif'];

    ?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>Revision | Daily</title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>



        </head>

        <tbody>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6 ">
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                <small><?php echo strtoupper(datetoindo($TglDoc)); ?></small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c232">Preliminaries</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c233&<?php echo ('detail_1=' . $IdProject); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active">Revision</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">

                        <?php
                        require_once 'Form_GantiFoto.php';
                        require_once 'Form_AddNewDetail.php';
                        require_once 'Form_DelNewDetail.php';


                        ?>

                    </div>

                    <input type="text" id="NmProjectRev_View" value="<?php echo $NmProject; ?>" hidden readonly>
                    <div id="view"><?php include "View_Revision.php"; ?>
                    </div>

                    <script src="Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/RevisiHarian/AjaxRevisi.js"></script>
                </div>
            </section>
        </tbody>

        </html>







<?php
    }
}
