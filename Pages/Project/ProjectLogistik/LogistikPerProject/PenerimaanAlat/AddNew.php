<?php

if (!in_array('129_y', $ValidasiInput)) {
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
    $IdGrAlatHd = $_GET['detail_6'];

    include('Function/DatePendek.php');

    /*
    echo 'IdProject = ' . $IdProject . '<br>';
    echo 'TabWindow = ' . $TabWindow . '<br>';
    echo 'IdTaskHd = ' . $IdTaskHd . '<br>';
    echo 'IdGrAlatHd = ' . $IdGrAlatHd . '<br>';
    */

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

    //cek data sebelumbnya sauda ada atau belumn
    $q4 = mysqli_query($koneksi, "SELECT
                                    tr_gr_alat_hd.DocSj,
                                    tr_gr_alat_hd.NoSj,
                                    tr_gr_alat_hd.TglSj,
                                    tr_gr_alat_hd.StatusGrAlatHd,
                                    tr_gr_alat_hd.IdSupplier,
                                    tr_gr_alat_hd.IdPoHd
                                FROM
                                    tr_gr_alat_hd
                                WHERE
                                    tr_gr_alat_hd.IdGrAlatHd = '$IdGrAlatHd' AND
                                    tr_gr_alat_hd.IdProject = '$IdProject'
                                ");
    $data_q4 = mysqli_fetch_assoc($q4);
    $DocSj = $data_q4['DocSj'];
    $NoSj = $data_q4['NoSj'];
    $TglSj = $data_q4['TglSj'];
    $StatusGrAlatHd = $data_q4['StatusGrAlatHd'];
    $IdSupplier = $data_q4['IdSupplier'];
    $IdPoHd = $data_q4['IdPoHd'];
    $TypeTransaksi = substr($IdPoHd, 4, 3);
    if ($TypeTransaksi == 'SMA') {
        $TypeTransaksiKata = 'Service & Maintenance';
    } else if ($TypeTransaksi == 'SSA') {
        $TypeTransaksiKata = 'Sewa Alat';
    } else if ($TypeTransaksi == 'SBA') {
        $TypeTransaksiKata = 'Beli Asset';
    }

    //echo 'StatusGrAlatHd = ' . $StatusGrAlatHd . '<br>';

    if ($StatusGrAlatHd == 'a') {
        $StatusGrAlatHdKata = '<i class="fa-solid fa-lock-open text-success"></i> OPEN';
    } else if ($StatusGrAlatHd == 'b') {
        $StatusGrAlatHdKata = '<i class="fa-solid fa-lock-open text-success"></i> SAVED';
    } else if ($StatusGrAlatHd == 'c') {
        $StatusGrAlatHdKata = '<i class="fa-solid fa-lock-open text-success"></i> SUBMITTED<br><br>';
    } else if ($StatusGrAlatHd == 'd') {
        $StatusGrAlatHdKata = '<i class="fa-solid fa-lock-open text-success"></i> WAITING FOR MATCHING<br><br>';
    } else if ($StatusGrAlatHd == 'e') {
        $StatusGrAlatHdKata = '<i class="fa-solid fa-lock text-danger"></i> COMPLETED<br><br>';
    } else if ($StatusGrAlatHd == 'v') {
        $StatusGrAlatHdKata = '<i class="fa-solid fa-ban text-danger"></i> Revoke<br><br>';
    }

    /*
    echo 'StatusGrAlatHd = ' . $StatusGrAlatHd . '<br>';
    echo 'IdSupplier = ' . $IdSupplier . '<br>';
    */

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
                            <small class=""> PENERIMAAN ALAT & MAINTENANCE </small><br>
                        </h4>

                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c226">Logistics</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c225&<?php echo ('detail_1=' . $IdProject . '&detail_2=6'); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active">Penerimaan Alat</li>
                            <li class="breadcrumb-item active"><?php echo $IdGrAlatHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div id="pesan-sukses" class="callout callout-success"></div>

                <form method="POST" action="Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanAlat/Save_AddNew.php" autocomplete="off" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-sm-9">
                            <div class="row">
                                <?php
                                if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
                                    if (in_array('129_y', $ValidasiInput)) {
                                        echo '<div class="col-sm-1">';
                                        echo '<input type="submit" name="Save_AddNew" value="Save" class="btn btn-primary btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan Save data ini ?`);" />';
                                        echo ' </div>';
                                    }
                                }

                                if ($StatusGrAlatHd == 'b') {
                                    if (in_array('129_y', $ValidasiInput)) {
                                        echo '<div class="col-sm-1">';
                                        echo '<input type="submit" name="Save_Reset" value="Reset" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan reset data ini ?`);" />';
                                        echo ' </div>';
                                    }
                                }

                                if ($StatusGrAlatHd == 'b') {
                                    if (in_array('129_y', $ValidasiInput)) {
                                        echo '<div class="col-sm-1">';
                                        echo '<input type="submit" name="Save_Submit" value="Submit" class="btn btn-success btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan submit data ini ?`);" />';
                                        echo ' </div>';
                                    }
                                }

                                if ($StatusGrAlatHd == 'c') {
                                    if (in_array('129_y', $ValidasiInput)) {
                                        echo '<div class="col-sm-1">';
                                        echo '<input type="submit" name="Save_Unsubmit" value="Unsubmit" class="btn btn-outline-success btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan Unsubmit data ini ?`);" />';
                                        echo ' </div>';
                                    }
                                }

                                if ($StatusGrAlatHd == 'c') {
                                    if (in_array('129_y', $ValidasiPost)) {
                                        echo '<div class="col-sm-1">';
                                        echo '<input type="submit" name="Save_Post" value="Posting" class="btn bg-fuchsia btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan Posting data ini ?`);" />';
                                        echo ' </div>';
                                    }
                                }



                                ?>
                            </div>
                        </div>

                        <div class="col-sm-1 text-right">
                            <?php
                            if ($StatusGrAlatHd == 'd' or $StatusGrAlatHd == 'e') {
                                if (in_array('129_y', $ValidasiApprove)) {
                                    echo '<div class="col-sm">';
                                    echo '<input type="submit" name="Save_Revoke" value="Revoke" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Transaksi ini akan membalikan jurnal. Apakah anda yakin akan melanjutkan ?`);" />';
                                    echo ' </div>';
                                }
                            }
                            ?>
                        </div>

                        <div class="col-sm-2 text-right">
                            <?php echo $StatusGrAlatHdKata; ?>
                        </div>
                    </div>

                    <input type="text" id="IdGrAlatHd" name="IdGrAlatHd" value="<?php echo $IdGrAlatHd; ?>" readonly hidden>

                    <div id="view"><?php include "AddNew_View.php";  ?>
                    </div>
                </form>
            </div>

            <script src="Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanAlat/Ajax_Alat.js"></script>

        </section>

    </tbody>


<?php
}
?>