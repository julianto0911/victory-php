<?php

if (!in_array('30_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Menu</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    $var5 = $var4 . $var2;

    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $IdTaskHd = $var6['detail_5'];
    $IdProjectStockOut = $var6['detail_6'];

    //echo 'IdProject = ' . $IdProject . '<br>';
    //echo 'TabWindow = ' . $TabWindow . '<br>';
    //echo 'IdTaskHd = ' . $IdTaskHd . '<br>';
    //echo 'IdProjectStockOut = ' . $IdProjectStockOut . '<br>';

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

    //CEK DATA SUDAH ADA ATAU BELUM
    $q4 = mysqli_query($koneksi, "SELECT
                                        IdEmployee AS IdEmployeeCek,
                                        FotoPengambil AS FotoPengambilCek,
                                        StatusStockOut AS StatusStockOutCek,
                                        KetHeader AS KetHeaderCek
                                    FROM
                                        tr_stockout_hd
                                    WHERE
                                        IdProjectStockOut  = '" . $IdProjectStockOut . "' AND
                                        IdProject = '" . $IdProject . "'
                                ");
    $data_q4 = mysqli_fetch_assoc($q4);
    $IdEmployeeCek = $data_q4['IdEmployeeCek'];
    $FotoPengambilCek = $data_q4['FotoPengambilCek'];
    $StatusStockOutCek  = $data_q4['StatusStockOutCek'];
    $KetHeaderCek  = $data_q4['KetHeaderCek'];

    if ($StatusStockOutCek == 'a') {
        $StatusStockOutCekKata = '<i class="fa-solid fa-lock-open text-success"></i> <span class="badge badge-success text-sm"> OPEN </span>';
    } else if ($StatusStockOutCek == 'b') {
        $StatusStockOutCekKata = '<i class="fa-solid fa-lock text-warning"></i> <span class="badge badge-warning text-sm"> SUBMITTED </span>';
    } else if ($StatusStockOutCek == 'c') {
        $StatusStockOutCekKata = '<i class="fa-solid fa-lock text-danger"></i> <span class="badge badge-danger text-sm"> COMPLETED </span><br><br>';
    }

    //mengaambil foto employee
    $q5 = mysqli_query($koneksi, "SELECT
                                        FileLokasi AS FileLokasiEmployeeCek,
                                        NmFile AS FotoEmployeeCek
                                    FROM
                                        tr_transaksi_upload
                                    WHERE
                                        DocNumber = '" . $IdEmployeeCek . "' AND
                                        TypeTransaksi = 'EMP' AND
                                        IdMsDoc = 29
                                ");
    $data_q5 = mysqli_fetch_assoc($q5);
    $FileLokasiEmployeeCek = $data_q5['FileLokasiEmployeeCek'];
    $FotoEmployeeCek = $data_q5['FotoEmployeeCek'];

    //echo 'IdEmployeeCek = ' . $IdEmployeeCek . '<br>';
    //echo 'FotoPengambilCek = ' . $FotoPengambilCek . '<br>';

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
                            <small class="badge badge-danger">PENGELUARAN BARANG</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c226">Logistics</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c225&<?php echo ('detail_1=' . $IdProject . '&detail_2=2'); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active"><?php echo $IdProjectStockOut; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <form method="POST" action="Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/Save_Submit.php" autocomplete="off" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-sm">
                            <div id="alert"></div>
                        </div>
                        <div class="col-sm text-right">
                            <?php echo $StatusStockOutCekKata; ?>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?php
                                if ($StatusStockOutCek == 'a') {
                                    if (in_array('30_y', $ValidasiInput)) {
                                ?>
                                        <div class="row">
                                            <input type="submit" name="Save_DelStockOutHeader" value="Delete" class='btn btn-outline-danger btn-xs col-sm' onclick="return confirm('Seluruh data pada nomor penerimaan ini akan dihapus, Apakah anda yakin akan melanjutkan ?');" />
                                            <input type="submit" name="Save_AddStockOutHeader" value="Save" class='btn btn-primary btn-xs col-sm' onclick="return confirm('Save Data ?');" />
                                            <input type="submit" name="Save_SubmitStockOutHeader" value="Submit" class='btn btn-danger btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan submit data ini ?');" />
                                        </div>
                                    <?php
                                    }
                                } else if ($StatusStockOutCek == 'b') {
                                    if (in_array('30_y', $ValidasiInput)) {
                                    ?>
                                        <input type="submit" name="Save_Unsubmit" value="Reopen" class='btn btn-outline-danger btn-xs col-4' onclick="return confirm('Apakah anda yakin akan membuka kembali data ini ?');" />
                                    <?php
                                    }

                                    if (in_array('30_y', $ValidasiPost)) {
                                    ?>
                                        <input type="submit" name="Save_Posting" value="Posting" class='btn btn-danger btn-xs col-4' onclick="return confirm('Apakah anda yakin akan posting data ini ?');" />
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <input type="number" value="<?php echo $IdProject; ?>" id="IdProject" hidden readonly name="IdProject">
                    <input type="text" value="<?php echo $IdProjectStockOut; ?>" id="IdProjectStockOut" hidden readonly name="IdProjectStockOut">

                    <div id="view"><?php include "AddNewOut_View.php"; ?></div>
                </form>
            </div>

            <script src="Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/Ajax_Pengeluaran.js"></script>

        </section>
    </tbody>

<?php
}
?>