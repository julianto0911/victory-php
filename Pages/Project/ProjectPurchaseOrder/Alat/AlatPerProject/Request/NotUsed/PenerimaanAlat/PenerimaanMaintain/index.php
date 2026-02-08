<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Maintain | <?php echo $IdAlatReqDt; ?></title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <style>
        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6 ">
                    <?php echo $NmProjectPenerimaan; ?><br>
                    <quote class="text-muted"><?php echo $AlmtProjectPenerimaan; ?></quote>
                </div>
                <div class="col-sm-6 text-right">
                    <h4>
                        <small>PENERIMAAN ALAT</small><br>
                    </h4>
                </div>
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                        <li class="breadcrumb-item"><a href="media?page=c301" style='text-decoration: none; color:aqua'>Alat Dashboard</a></li>
                        <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c302&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=1'); ?>"><?php echo $NmProjectPenerimaan; ?></a></li>
                        <li class="breadcrumb-item active"><?php echo $IdAlatReqDt; ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div id="view"><?php include "View_TerimaMaintain.php"; ?></div>


        </div>
    </section>
</body>

</html>