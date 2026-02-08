<?php
if (!in_array('10_y', $ValidasiAccess)) {
    echo '
        <div class="error-content text-center">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
            <p>If you are team member of any project, Please contact your team leader immediately.</p>
        </div>
    ';
} else {
    include('Function/DatePendek.php');


    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    $var5 = $var4 . $var2;

    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $IdPoReturHd = $_GET['detail_3'];

    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.PakaiKomparasiHarga,
                                        tr_project_setting.PakaiRap
                                    FROM
                                        tr_project,
                                        tr_project_setting
                                    WHERE
                                        tr_project.IdProject = '" . $IdProject . "' AND
                                        tr_project.IdProject = tr_project_setting.IdProject 
                                ");

    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];

    $PakaiKomparasiHarga = $data_q1['PakaiKomparasiHarga'];
    $PakaiRap = $data_q1['PakaiRap'];


    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You have no project to view.</h3>
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>
        ';
    } else {
        //mengambil data tr_po_retur_hd
        $q2 = mysqli_query($koneksi, "SELECT
                                            tr_po_retur_hd.TglPoReturHd,
                                            tr_po_hd.IdPoHd,
                                            ms_supplier.NmSupplier,
                                            tr_po_hd.IdSupplier,
                                            tr_po_retur_hd.TglPoReturHd,
                                            tr_po_retur_hd.KetPoReturHd,
                                            tr_po_retur_hd.StatusPoReturHd
                                        FROM
                                            tr_po_retur_hd,
                                            tr_po_hd,
                                            ms_supplier
                                        WHERE
                                            tr_po_retur_hd.IdPoReturHd  = '" . $IdPoReturHd . "' AND
                                            tr_po_retur_hd.IdPoHd = tr_po_hd.IdPoHd AND
                                            ms_supplier.IdSupplier = tr_po_hd.IdSupplier
                                    ");

        $data_q2 = mysqli_fetch_assoc($q2);
        $IdPoHd = $data_q2['IdPoHd'];
        $NmSupplier = $data_q2['NmSupplier'];
        $IdSupplier = $data_q2['IdSupplier'];
        $TglPoReturHd = $data_q2['TglPoReturHd'];
        $KetPoReturHd = $data_q2['KetPoReturHd'];

        $StatusPoReturHd  = $data_q2['StatusPoReturHd'];
        if ($StatusPoReturHd == 'a') {
            $StatusPoReturHdKata = '<i class="fa-solid fa-lock-open text-success"></i> &nbsp; Open';
        } else  if ($StatusPoReturHd == 'b') {
            $StatusPoReturHdKata = '<i class="fa-solid fa-lock text-warning"></i> &nbsp; Submitted';
        } else  if ($StatusPoReturHd == 'c') {
            $StatusPoReturHdKata = '<i class="fa-solid fa-lock text-warning"></i> &nbsp;  Waiting For Matching';
        } else  if ($StatusPoReturHd == 'd') {
            $StatusPoReturHdKata = '<i class="fa-solid fa-lock text-danger"></i> &nbsp; Completed </span>';
        }


?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>RETURN | <?php echo $IdPoReturHd; ?></title>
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
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                <?php echo $IdPoReturHd; ?>
                            </h4>
                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                <li class="breadcrumb-item"><a href="media?page=J000" style='text-decoration: none; color:aqua'>PO Monitoring</a></li>
                                <li class="breadcrumb-item"><a href="media?page=J001&<?php echo ('detail_1=' . $IdProject . '&detail_2=4'); ?>" style='text-decoration: none; color:aqua'><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active"><?php echo $IdPoReturHd; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">

                    <form method="post" action="Pages\Project\ProjectPurchaseOrder\Material\MaterialPerProject\PoReturn\ViewSetup\Save_HeaderRetur.php" autocomplete="off">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <?php
                                    if ($StatusPoReturHd == 'a') {
                                        if (in_array('106_y', $ValidasiInput)) {
                                            echo '
                                                    <input type="submit" name="BttnSave" value="Save" class="btn btn-primary btn-xs col-2" onclick="return confirm(`Apakah anda yakin akan save data ini ?`);" />
                                                    <input type="submit" name="BttnSubmit" value="Submit" class="btn btn-info btn-xs col-2" onclick="return confirm(`Apakah anda yakin akan submit data ini ?`);" />
                                                ';
                                        }
                                    } else if ($StatusPoReturHd == 'b') {
                                        if (in_array('106_y', $ValidasiInput)) {
                                            echo '<input type="submit" name="BttnUnsubmit" value="Unsubmit" class="btn btn-outline-info btn-xs col-2" onclick="return confirm(`Apakah anda yakin akan unsubmit data ini ?`);" />';
                                        }
                                        if (in_array('106_y', $ValidasiPost)) {
                                            echo '<input type="submit" name="BttnPosting" value="Posting" class="btn btn-success btn-xs col-2" onclick="return confirm(`Apakah anda yakin akan posting data ini ?`);" />';
                                        }
                                    } else if ($StatusPoReturHd == 'c') {
                                        $Linkaa = ('detail_1=' . $IdProject . '&detail_2=' . $IdPoHd . '&detail_3=Purchasing&detail_4=0');
                                        echo '<a href="media?page=J201&' . $Linkaa . '" class="btn btn-info btn-xs">Monitoring</a>';
                                    }

                                    ?>
                                </div>
                            </div>

                            <div class="col-sm text-right">
                                <div class="form-group">
                                    <?php echo $StatusPoReturHdKata; ?>
                                </div>
                            </div>
                        </div>



                        <!-- KONTEN -->
                        <div class="row">

                            <!-- HEADER -->
                            <div class="col-sm-3">
                                <?php include "View_ReturHeader.php"; ?>
                            </div>

                            <!-- DETAIL -->
                            <div class="col-sm">
                                <?php include "View_ReturBarang.php";  ?>
                            </div>

                        </div>

                        <input type="text" id="IdSupplier_FormAdd" name="IdSupplier_FormAdd" value="<?php echo $IdSupplier; ?>" readonly hidden>
                        <input type="number" id="IdProject_FormAdd" name="IdProject_FormAdd" value="<?php echo $IdProject; ?>" readonly hidden>
                        <input type="text" id="IdPoReturHd_FormAdd" name="IdPoReturHd_FormAdd" value="<?php echo $IdPoReturHd; ?>" readonly hidden>
                        <input type="text" id="IdPoHd_FormAdd" name="IdPoHd_FormAdd" value="<?php echo $IdPoHd; ?>" readonly hidden>
                        <input type="text" id="StatusPoReturHd_FormAdd" name="StatusPoReturHd_FormAdd" value="<?php echo $StatusPoReturHd; ?>" readonly hidden>

                    </form>

                </div>

            </section>

        </body>
<?php
    }
}
?>