<?php

if (!in_array('108_y', $ValidasiAccess)) {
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
    $IdReturPemakaianHd = $_GET['detail_6'];

    //echo 'IdProject = ' . $IdProject . '<br>';
    //echo 'TabWindow = ' . $TabWindow . '<br>';
    //echo 'IdTaskHd = ' . $IdTaskHd . '<br>';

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

    //cek apa sdah ada id barang
    $q2 = mysqli_query($koneksi, "SELECT
                                        IdBarang AS IdBarangCek,
                                        StatusRetur AS StatusReturCek
                                    FROM
                                        tr_retur_pemakaian_hd
                                    WHERE
                                        IdReturPemakaianHd  = '" . $IdReturPemakaianHd . "' and
                                        IdProject = '$IdProject'
                                ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $IdBarangCek = $data_q2['IdBarangCek'];
    $StatusReturCek = $data_q2['StatusReturCek'];

    if ($StatusReturCek == 'a') {
        $StatusReturCekKata = ' <span class="badge badge-success text-sm"><i class="fa-solid fa-lock-open"></i> OPEN</span>';
    } else if ($StatusReturCek == 'b') {
        $StatusReturCekKata = ' <span class="badge badge-warning text-sm"><i class="fa-solid fa-lock"></i> SUBMITED</span>';
    } else if ($StatusReturCek == 'c') {
        $StatusReturCekKata = ' <span class="badge badge-danger text-sm"><i class="fa-solid fa-lock"></i> POSTED</span>';
    }
}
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
                    <div class="row">

                        <div class="col-sm text-right">
                            <h4>
                                <small class=""> RETUR PEMAKAIAN </small><br>
                            </h4>
                        </div>

                    </div>

                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c226">Logistics</a></li>
                        <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c225&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow); ?>"><?php echo $NmProject; ?></a></li>
                        <li class="breadcrumb-item active"><?php echo $IdReturPemakaianHd; ?></li>
                    </ol>
                </div>


            </div>
            <div class="col-sm-12 text-right">
                <?php echo $StatusReturCekKata; ?>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm">
                    <form method="POST" action="Pages/Project/ProjectLogistik/LogistikPerProject/ReturPemakaian/SaveSubmit.php" autocomplete="off" onsubmit="return validateForm()" name="myForm">
                        <div class="row">
                            <div class="col-sm">
                                <?php

                                if ($IdBarangCek != '') {
                                    echo '<select class="form-control" id="IdBarang" required name="IdBarang" style="width: 100%; pointer-events: none;">';
                                } else {
                                    echo '<select class="form-control select2 form-control-sm" id="IdBarang" required style="width: 100%;" name="IdBarang">';
                                }

                                ?>
                                <option value="" hidden selected disabled>Silahkan pilih barang</option>
                                <?php
                                $q10 = mysqli_query($koneksi, "SELECT 
                                                                ms_inventory_barang.IdBarang, 
                                                                ms_inventory_barang.NmBarang,
                                                                ms_inventory_merek.NmMsMerek
                                                            FROM 
                                                                ms_inventory_barang,
                                                                ms_inventory_merek
                                                            WHERE 
                                                                StatusBarang = 'y' AND
                                                                ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek

                                                        ");

                                while ($data_q10 = mysqli_fetch_assoc($q10)) {
                                    $IdBarang = $data_q10['IdBarang'];
                                    $NmBarang = $data_q10['NmBarang'];
                                    $NmMsMerek = $data_q10['NmMsMerek'];

                                    if ($IdBarangCek == $IdBarang) {
                                        echo "<option value=" . $IdBarang . " selected>" . $IdBarang . " - (" . $NmMsMerek . ") " . $NmBarang . "</option>";
                                    } else {
                                        echo "<option value=" . $IdBarang . ">" . $IdBarang . " - (" . $NmMsMerek . ") " . $NmBarang . "</option>";
                                    }
                                }
                                ?>
                                </select>
                            </div>
                        </div>

                        <input type="number" id="IdProject" value="<?php echo $IdProject; ?>" hidden readonly name="IdProject">
                        <input type="text" id="IdReturPemakaianHd" value="<?php echo $IdReturPemakaianHd; ?>" readonly name="IdReturPemakaianHd" hidden>
                        <input type="text" id="StatusReturCek" value="<?php echo $StatusReturCek; ?>" readonly name="StatusReturCek" hidden>



                        <span id="DetailBarang"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailBarang" style="display:none" />

                    </form>
                </div>
            </div>
        </div>
    </section>



    <?php
    if ($IdBarangCek != '') {
    ?>
        <script type="text/javascript">
            $(document).ready(function() {

                var IdBarang = $('#IdBarang').val();
                var IdProject = $('#IdProject').val();
                var IdReturPemakaianHd = $('#IdReturPemakaianHd').val();
                var StatusReturCek = $('#StatusReturCek').val();

                $("#loaderIcon-DetailBarang").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectLogistik/LogistikPerProject/ReturPemakaian/DetailBarangFix.php',
                    data: 'IdBarang=' + IdBarang + '&IdProject=' + IdProject + '&IdReturPemakaianHd=' + IdReturPemakaianHd + '&StatusReturCek=' + StatusReturCek,
                    success: function(data) {

                        $("#DetailBarang").html(data);
                        $("#loaderIcon-DetailBarang").hide();
                    }
                });

            });
        </script>
    <?php
    } else {
    ?>
        <!-- detail barang belum ada -->
        <script type="text/javascript">
            $(document).ready(function() {
                $('#IdBarang').change(function() {

                    var IdBarang = $('#IdBarang').val();
                    var IdProject = $('#IdProject').val();

                    $("#loaderIcon-DetailBarang").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectLogistik/LogistikPerProject/ReturPemakaian/DetailBarang.php',
                        data: 'IdBarang=' + IdBarang + '&IdProject=' + IdProject,
                        success: function(data) {

                            $("#DetailBarang").html(data);
                            $("#loaderIcon-DetailBarang").hide();
                        }
                    });
                });
            });
        </script>

    <?php
    }
    ?>





</tbody>

</html>