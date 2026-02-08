<?php
    if(!in_array('39_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Payment Progress</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>   
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>REPORT
                        <small class="text-muted">Payment Progress</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item active">Payment Progress</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- SEARCH AREA -->
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <form action="<?php $_SERVER['PHP_SELF']; ?>" id="form_filter" method="post">
                            <div class="input-group">
                                <select class="form-control form-control-lg"  id="IdProject" name="IdProject" required>  
                                    <option value="" selected disabled>Silahkan Pilih Project</option>
                                        <?php
                                            $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project ORDER BY NmProject");
                                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                                            $IdProject = $data_q1['IdProject'];
                                                            $NmProject = $data_q1['NmProject'];
                                                            echo "<option value=" . $IdProject . ">" .$NmProject. "</option>";
                                                }
                                        ?>
                                </select>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-lg btn-default" name="BttnSearch">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <br>

            <!--RESULT AREA -->
                <div id="view">
                    <?php
                        include 'ProgressPaymentDetail.php';
                    ?>
                </div>
            </div>
    </section>
</body>

</html>