<?php

if (!in_array('158_y', $ValidasiAccess)) {
    echo '
        <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
        </div>
    ';
} else {
    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $IdTaskHd = 0;
    $IdHd = $_GET['detail_3'];


    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '
            <div class="error-content text-center">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Projects</h3>
            <p>If you are team member of any project, Please contact your team leader immediately.</p>
        ';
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


?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Persediaan # <?php echo $IdHd; ?></title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        </head>

        <body>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6 ">
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                LOGISTICS
                                <small>Persediaan</small>
                            </h4>
                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media.php?page=c226">Logistics</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media?page=c225&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item">Persediaan</li>
                                <li class="breadcrumb-item active"><?php echo $IdHd; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>


            <section class="content">
                <div class="container-fluid">
                    <form method="POST" action="Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/DetailPersediaan/Save_All.php" autocomplete="off" id="formTransaksi">
                        <input id="IdHd_Form" value="<?php echo $IdHd; ?>" hidden readonly name="IdHd_Form">
                        <input id="IdProject_Form" value="<?php echo $IdProject; ?>" hidden readonly name="IdProject_Form">

                        <div id="view"><?php include "view_DetPersediaan.php"; ?></div>
                    </form>
                </div>
                <script src="Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/DetailPersediaan/Ajax_DetPers.js"></script>
            </section>

        </body>

        </html>
<?php
    }
}
