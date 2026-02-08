<?php

if (!in_array('109_y', $ValidasiInput) and !in_array('109_y', $ValidasiAccess) and !in_array('98_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else {
    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    //echo 'var4 = '.$var4.'<br>';

    //memotong REQUEST_URI belakang
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    //echo 'var2 = '.$var2.'<br>';

    //menggabungkan url
    $var5 = $var4 . $var2;
    //echo 'var5 = '.$var5.'<br>';	

    //untuk mendecode url yang di enrypsi
    $IdProject = $_GET['detail_1'];
    $TglDoc = $_GET['detail_2'];
    $IdPrelimTgl = $_GET['detail_3'];
    $TabWindow = $_GET['detail_6'];
    $TabDpo = $var6['detail_7'];

    $NoTransaksi = 'DPO';


    /*
    echo 'IdProjects = ' . $IdProject . '<br>';
    echo 'TglDoc = ' . $TglDoc . '<br>';
    echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';


    echo 'TabWindow = ' . $TabWindow . '<br>';
    echo 'TabDpo = ' . $TabDpo . '<br>';

    echo 'NoTransaksi = ' . $NoTransaksi . '<br>';
    */






    //cek project
    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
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
            <title>2000 | <?php echo datetoindo($TglDoc); ?></title>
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
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=J000">Material</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=J001&<?php echo ('detail_1=' . $IdProject . '&detail_2=5&detail_3=1'); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active"><?php echo datetoindo($TglDoc); ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <?php
                        require_once 'FormDeleteFoto.php';
                        require_once 'Form_EditFoto.php';
                        require_once 'Form_SubmitKalender.php';


                        //response
                        require_once 'Form_ResponPm.php';
                        require_once 'Form_ResponOd.php';

                        //validate
                        require_once 'Form_Kembalikan.php';

                        //void
                        require_once 'Form_VoidDpo.php';
                        ?>
                    </div>
                    <br>
                    <div id="view"><?php include "View_AddHarian.php"; ?></div>

                </div>

                <input type="number" id="IdProject_view" value="<?php echo $IdProject; ?>" readonly hidden>
                <input type="text" id="TglDoc_view" value="<?php echo $TglDoc; ?>" readonly hidden>

                <script src="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/AjaxNewData.js"></script>
            </section>
        </tbody>

        </html>
<?php
    }
}
?>