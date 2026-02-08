<?php
if (!in_array('22_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Alat</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12 text-right">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Alat</a></li>
                        </ol>
                    </div>
                    <div class="col-sm-12 text-left">
                        <h5>ALAT
                            <small class="text-muted">Dashboard</small>
                        </h5>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- HEADER --->
                    <?php
                    include('Function/DatePendek.php');

                    //mengambil project yang masih berjalan
                    $q0 = mysqli_query($koneksi, "SELECT
                                                            IdProject,
                                                            NmProject,
                                                            AsParent,
                                                            ParentIdProject
                                                        FROM
                                                            tr_project
                                                        WHERE
                                                            StatusProject = 'a'
                                                        ");

                    $ada_q0 = mysqli_num_rows($q0);

                    if ($ada_q0 == 0) {
                        echo '<div class="lockscreen-wrapper">';
                        echo '<div class="lockscreen-logo">';
                        echo 'No project found';
                        echo '</div>';
                        echo '</div>';
                    } else {
                        if ($IdProjectAccess == '') {
                            echo '<div class="error-content text-center">';
                            echo '<br><br>';
                            echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
                            echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
                        } else {
                            $no = 1;
                            while ($data_q1 = mysqli_fetch_array($q0)) {
                                $IdProject = $data_q1['IdProject'];
                                $NmProject = $data_q1['NmProject'];

                                $AsParent = $data_q1['AsParent'];
                                $ParentIdProject = $data_q1['ParentIdProject'];


                                if (in_array($IdProject, $IdProjectAccess)) {
                                    //cek new order == status b
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                            IdAlatReqDt
                                                                        FROM
                                                                            tr_alat_req_dt
                                                                        WHERE
                                                                            StatusAlatReqDt in ('a','b') AND
                                                                            IdProject = '" . $IdProject . "'
                                                                        ");
                                    $JumlahData_Status_a = mysqli_num_rows($q2);

                                    //cek yang sedang diorder == status c
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                            IdAlatReqDt
                                                                        FROM
                                                                            tr_alat_req_dt
                                                                        WHERE
                                                                            StatusAlatReqDt = 'c' AND
                                                                            IdProject = '" . $IdProject . "'
                                                                        ");
                                    $JumlahData_Status_c = mysqli_num_rows($q3);

                                  

                    ?>
                                    <div class="col-12 col-sm-6 col-md-3">
                                        <a href="media?page=c302&<?php echo ('detail_1=' . $IdProject . '&detail_2=1'); ?>">
                                            <div class="info-box">

                                                <?php
                                                if ($AsParent == 'y') {
                                                ?>
                                                    <span class="info-box-icon bg-info elevation-1"><?php echo $IdProject; ?></span>
                                                <?php
                                                } else {
                                                ?>
                                                    <span class="info-box-icon bg-danger elevation-1"><small><?php echo $IdProject; ?>/<quote class="text-info"><?php echo $ParentIdProject; ?></quote></small></span>

                                                <?php
                                                }
                                                ?>

                                                <div class="info-box-content">
                                                    <span class="info-box-text"><?php echo $IdProject . ' # ' . $NmProject; ?></span>
                                                    <div class="row text-warning">
                                                        <div class="col-8">New Order</div>
                                                        <div class="col-4 text-right"><?php echo number_format($JumlahData_Status_a, 0, ',', '.'); ?></div>
                                                    </div>
                                                    <div class="row text-success">
                                                        <div class="col-8">Processing</div>
                                                        <div class="col-4 text-right"><?php echo number_format($JumlahData_Status_c, 0, ',', '.'); ?></div>
                                                    </div>
                                                    <div class="row text-secondary">
                                                        <div class="col-8">Received</div>
                                                        <div class="col-4 text-right"><?php echo number_format(0, 0, ',', '.'); ?></div>
                                                    </div>

                                                </div>
                                            </div>
                                        </a>
                                    </div>
                    <?php
                                }
                            }
                        }
                    }

                    ?>
                </div>
            </div>
        </section>
    </body>

    </html>
<?php
}
