<?php

if (!in_array('29_y', $ValidasiInput)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Menu</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $IdTaskHd = $_GET['detail_5'];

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

    //MENGAMBIL DIVISI PENGIRIM TASK
    $q3 = mysqli_query($koneksi, "SELECT
                                        IdDivision AS IdDiv_Pengirim
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '" . $UserId . "'
                                    ");
    $data_q3 = mysqli_fetch_array($q3);
    $IdDiv_Pengirim = $data_q3['IdDiv_Pengirim'];

?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Logistics <?php echo $NmProject; ?></title>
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
                        <i class="fa-solid fa-house-flag"></i> <?php echo $NmProject; ?><br>
                        <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                    </div>
                    <div class="col-sm-6 text-right">
                        <h4>
                            <small class="badge badge-success"> --- PENERIMAAN BARANG --- </small><br>
                        </h4>

                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c226">Logistics</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c225&<?php echo ('detail_1=' . $IdProject . '&detail_2=1'); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active">New Good Receiving</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div id="pesan-sukses" class="callout callout-success"></div>

                <form method="POST" action="Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanMaterial/Save_AddNew.php" autocomplete="off" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <input type="submit" name="Save_AddNew" value="Submit Data" class='btn btn-success btn-xs col-2' onclick="return confirm('Apakah anda yakin akan submit data ini ?');" />
                            </div>
                        </div>
                    </div>

                    <div id="view"><?php include "AddNew_View.php"; ?></div>
                </form>
            </div>


            <script src="Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanMaterial/Ajax_Penerimaan.js"></script>


        </section>

    </tbody>


<?php
}
?>