<?php


if (!in_array('74_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else {
    $IdProjectDefault = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    //echo 'IdProject = '.$IdProjectDefault.'<br>';

    //cek project
    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
    ?>
        <div class="error-content text-center">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You are not a member of this project.</h3>
            <p>If you are team member of any project, Please contact your team leader immediately.</p>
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
                                                    tr_project.IdProject = '" . $IdProjectDefault . "'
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
            <title>Project | Mandor</title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
            <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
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
                                <small>MANDOR BORONG</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c258">Mandor Borong</a></li>
                                <li class="breadcrumb-item active"><?php echo $NmProject; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <div class="row">

                        <div class="col-sm-2">
                            <?php
                            if (in_array('74_y', $ValidasiInput)) {
                            ?>
                                <button type="button" class="btn btn-block btn-info btn-xs" id="Btn_AddSpk" data-toggle="modal" data-target="#Form_AddNewRequest" onclick="AddRequest();">Add New Draft</button>
                            <?php
                            } else {
                            ?>
                                <button type="button" class="btn btn-block btn-info btn-xs disabled">Add New Draft</button>
                            <?php
                            }
                            ?>
                        </div>

                        <?php
                        //dreaft
                        require_once 'Form_AddNewRequest.php';
                        require_once 'Draft/Form_DelSpk.php';
                        ?>

                    </div>

                    <br>

                    <div id="view"><?php include "View_MandorBorong.php"; ?></div>
                </div>

                <input type="number" id="IdProjectDefault" value="<?php echo $IdProjectDefault; ?>" hidden readonly>

                <script src="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Ajax_MandorBorong.js"></script>

            </section>

        </tbody>
<?php
    }
}
?>

<!-- add new spk -->
<script>
    function AddRequest() {
        $("#PesanError_AddNewRequest, #Loading_AddNewRequest, #BtnReset_AddNewRequest").hide();
        $("#ModalTitle_AddNewRequest").html("Add New SPK Draft");
        $('#Form_AddNewRequest').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefaultForm_1").val(IdProjectDefault).attr("readonly", "readonly");

    }
</script>