<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>ACWP 3000</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
</head>

<body>
    <?php
    $IdProjectIndex = $_GET['detail_1'];

    $q1 = mysqli_query($koneksi, "SELECT
                                        NmProject AS NmProjectIndex,
                                        AlmtProject AS AlmtProjectIndex
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '$IdProjectIndex'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $NmProjectIndex = $data_q1['NmProjectIndex'];
    $AlmtProjectIndex = $data_q1['AlmtProjectIndex'];

    ?>

    <!------- HEADER ------>
    <section class="content-header">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <h1><?php echo '#' . $IdProjectIndex . ' | ' . $NmProjectIndex; ?></h1>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h1>Actual Cost for Work Performed (ACWP)</h1>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <h6><i> <?php echo $AlmtProjectIndex; ?></i></h6>
                        </div>
                        <div class="col-sm text-right">
                            <h6> 3000 - SUBCONTRACTOR Series</h6>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!------ CONTENT ----->
    <section class="content">
        <div class="container-fluid">

            <!-- weekly progress -->
            <div class="card">
                <div class="card-header border-transparent">
                    <h3 class="card-title">Weekly Data</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- weekly chart -->
                        <div class="col-sm">
                            <?php include 'DetailAcwp3000Chart.php'; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- detail transaksi collapsed-card--->
            <div class="card">
                <div class="card-header border-transparent">
                    <h3 class="card-title">Detail Actual Transasctions</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-plus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <?php include 'DetailAcwp3000WeekTable.php'; ?>
                        </div>
                    </div>
                </div>
            </div>
    </section>




</body>

</html>