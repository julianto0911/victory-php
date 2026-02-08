<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opname</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <style>
        blockquote.quote-info {
            border-left: 3px solid #17a2b8;
            padding: 1rem;
            margin: 1rem 0;
        }

        blockquote.quote-warning {
            border-left: 3px solid #ffc107;
            padding: 1rem;
            margin: 1rem 0;
        }

        .header-line-info {
            border-bottom: 2px solid #17a2b8;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <?php
    
    include('Function/DatePendek.php');

    $IdOpnameBawaan = $_GET['detail_1'];
    $q00 = mysqli_query($koneksi, "SELECT
                                        tr_opname_upah_hd.IdSpkUpahHd
                                    FROM
                                        tr_opname_upah_hd
                                    WHERE
                                        tr_opname_upah_hd.IdOpnameUpahHd = '$IdOpnameBawaan'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $IdSpkUpahHd = $data_q00['IdSpkUpahHd'];
    $IdProjectDefault = $var6['detail_2'];
    $TabWindow = $var6['detail_3'];
    $IdTaskHd = $var6['detail_4'];

    /*
    echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
    echo 'IdSpkUpahHd = ' . $IdSpkUpahHd . '<br>';
    echo 'TabWindow = ' . $TabWindow . '<br>';
    echo 'IdTaskHd = ' . $IdTaskHd . '<br>';
    echo 'IdOpnameBawaan = ' . $IdOpnameBawaan . '<br>';
    */


    if (!in_array('17_y', $ValidasiAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
        echo '</div>';
    } else {
        if (!in_array($IdProjectDefault, $IdProjectAccess)) {
            echo '<div class="error-content text-center">';
            echo '<br><br>';
            echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
            echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
        } else {
            $q1 = mysqli_query($koneksi, "SELECT 
                                                tr_project.NmProject,
                                                tr_project.AlmtProject,
                                                tr_spk_upah_hd.IdMandor,
                                                ms_mandor.NmMandor,
                                                tr_spk_upah_hd.KetSpkUpahHd,
                                                tr_spk_upah_hd.NmPekerjaan,
                                                tr_spk_upah_hd.TglMulai,
                                                tr_spk_upah_hd.TglSelesai,
                                                tr_spk_upah_hd.TglCreateSpkUpahHd
                                            FROM 
                                                tr_project
                                                JOIN tr_spk_upah_hd ON tr_project.IdProject = tr_spk_upah_hd.IdProject
                                                JOIN ms_mandor ON tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor
                                            WHERE 
                                                tr_project.IdProject = '" . $IdProjectDefault . "' AND
                                                tr_spk_upah_hd.IdSpkUpahHd = '$IdSpkUpahHd'
                                    ");


            $data_q1 = mysqli_fetch_array($q1);
            $NmProject = $data_q1['NmProject'];
            $AlmtProject = $data_q1['AlmtProject'];

            $IdMandor = $data_q1['IdMandor'];
            $NmMandor = $data_q1['NmMandor'];
            $KetSpkUpahHd  = $data_q1['KetSpkUpahHd'];
            $NmPekerjaan  = $data_q1['NmPekerjaan'];

            $TglMulai = $data_q1['TglMulai'];
            $TglSelesai = $data_q1['TglSelesai'];
            $TglCreateSpkUpahHd = $data_q1['TglCreateSpkUpahHd'];
    ?>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-6 ">
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-6 text-right">
                            <h4>
                                MANDORAN
                                <small>Opname</small><br>
                            </h4>

                        </div>
                        <div class="col-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media.php?page=c258">Mandor Borong</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media?page=c259&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=2'); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item">Opname </li>
                                <li class="breadcrumb-item active"><?php echo $IdOpnameBawaan; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <?php
                    include 'Form_NewOp.php';
                    ?>

                    <form method="POST" action="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/NewOpname/Save_IndexOpBaru.php" autocomplete="off">

                        <input type="text" id="IdSpkUpahHdDefault_view" value="<?php echo $IdSpkUpahHd; ?>" name="IdSpkUpahHdDefault_view" hidden>
                        <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" name="IdProjectDefault_view" hidden>
                        <input type="text" id="TabWindowDefault_view" value="<?php echo $TabWindow; ?>" name="TabWindowDefault_view" hidden>
                        <input type="text" id="NmProjectDefault_view" value="<?php echo $NmProject; ?>" hidden>

                        <div id="view"><?php include "view_NewOpname.php"; ?></div>
                    </form>
                </div>

                <script src="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/NewOpname/Ajax_NewOpname.js"></script>
            </section>
    <?php
        }
    }
    ?>
</body>

</html>