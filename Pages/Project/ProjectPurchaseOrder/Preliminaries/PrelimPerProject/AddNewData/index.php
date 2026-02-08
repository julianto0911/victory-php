<?php

if (!in_array('96_y', $ValidasiInput) and !in_array('96_y', $ValidasiAccess) and !in_array('98_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else {
    

    $IdProject = $_GET['detail_1'];
    $TglDoc = $_GET['detail_2'];
    $IdPrelimTgl = $_GET['detail_3'];
    $IdTaskHdInduk = $_GET['detail_4']; //induk
    $IdTaskHdDetailKalender = $_GET['detail_5']; //Detail Yang dikerjakan
    $NoTransaksi = 'PPO';

    //echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';
    /*
    echo 'IdProjects = ' . $IdProject . '<br>';
    echo 'TglDoc = ' . $TglDoc . '<br>';
    echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';

    echo 'IdTaskHdInduk = ' . $IdTaskHdInduk . '<br>';
    echo 'IdTaskHdDetailKalender = ' . $IdTaskHdDetailKalender . '<br>';
    */



    if ($IdTaskHdInduk != 0) {
        //cek task apa sudah close

        $q300 = mysqli_query($koneksi, "SELECT
                                        IdTaskHd AS IdTaskHdCek,
                                        KetTaskHd AS KetTaskAwal,
                                        NoTransaksi AS NoTransaksiAwal
                                    from
                                        tr_task_hd
                                    where
                                        IdTaskHd = '" . $IdTaskHdInduk . "' AND
                                        StatusTaskHd != 'c'            
                                    ");
        $ada_q300 = mysqli_num_rows($q300);


        if ($ada_q300 == 0) {
            //task sudah ditutp
            echo "<script>window.alert ('Task ini sudah tidak aktif'); document.location.href='media?page=f001';</script>";
        }
    }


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
            <title>1000 | <?php echo datetoindo($TglDoc); ?></title>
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
                                <li class="breadcrumb-item active"><?php echo datetoindo($TglDoc); ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-sm-2">
                            <?php
                            if ($IdTaskHdInduk != 0) {
                            ?>
                                <a onclick="location.href='media?page=f001&<?php echo ('detail_1=' . $IdTaskHdInduk . '&detail_2=Preliminaries&detail_3=' . $NoTransaksi); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                                <br><br>
                            <?php

                            } else {
                            ?>
                                <!--<button type="button" onclick="self.close()" class="btn btn-outline-danger btn-solid btn-xs col-sm">Close Window </button>-->
                                <!--<a onclick="location.href='media?page=c232'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>-->
                                <button type="button" onclick="self.close()" class="btn btn-outline-danger btn-solid btn-xs col-sm">Close Window </button>
                            <?php
                            }
                            ?>
                        </div>

                        <?php
                        require_once 'FormDeleteFoto.php';
                        require_once 'Form_EditFoto.php';

                        //response
                        require_once 'Form_ResponPm.php';
                        require_once 'Form_ResponOd.php';

                        //validate
                        require_once 'Form_Kembalikan.php';
                        require_once 'Form_Validate.php';
                        require_once 'Form_PostValidateResponse.php';

                        require_once 'Form_KembaliKeProject.php'; //kembali ke project

                        //viud
                        require_once 'FormVoidDaily.php';

                        ?>

                    </div>

                    <br>

                    <div id="view"><?php include "View_AddHarian.php"; ?></div>

                </div>

                <input type="number" id="IdProject_view" value="<?php echo $IdProject; ?>" readonly hidden>
                <input type="text" id="TglDoc_view" value="<?php echo $TglDoc; ?>" readonly hidden>

                <input type="number" id="IdTaskHdDetailKalender_view" value="<?php echo $IdTaskHdDetailKalender; ?>" readonly hidden>
                <input type="number" id="IdTaskHdInduk_view" value="<?php echo $IdTaskHdInduk; ?>" readonly hidden>


                <script src="Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/AjaxNewData.js"></script>

            </section>


        </tbody>

        </html>


<?php
    }
}
?>