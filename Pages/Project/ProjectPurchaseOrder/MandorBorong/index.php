<?php
//

if (!in_array('74_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Mandor Borong</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12 text-right">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Transaction</a></li>
                            <li class="breadcrumb-item active">Mandor Borong</li>
                        </ol>
                    </div>
                    <div class="col-sm-12 text-left">
                        <h5>MANDOR BORONG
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
                    //mengambil project yang masih berjalan
                    $q1 = mysqli_query($koneksi, "SELECT
                                                                    IdProject,
                                                                    NmProject
                                                                FROM
                                                                    tr_project
                                                                WHERE
                                                                    StatusProject = 'a'
                                                                ");
                    $ada_q1 = mysqli_num_rows($q1);

                    if ($ada_q1 == 0) {
                        //cek proect yang aktive
                    ?>
                        <div class="lockscreen-wrapper">
                            <div class="lockscreen-logo">
                                No project found
                            </div>
                        </div>
                        <?php
                    } else {
                        //cek project team
                        if ($IdProjectAccess == '') {
                        ?>
                            <div class="error-content text-center">
                                <br><br>
                                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
                                <p>If you are team member of any project, Please contact your team leader immediately.</p>
                            </div>
                            <?php
                        } else {
                            $no = 1;
                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdProject = $data_q1['IdProject'];
                                $NmProject = $data_q1['NmProject'];

                                if (in_array($IdProject, $IdProjectAccess)) {

                                    //cek draft running 
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                                            IdSpkUpahHd
                                                                                        FROM
                                                                                            tr_spk_upah_hd
                                                                                        WHERE
                                                                                            StatusSpkUpahHd not in ('c','d') AND
                                                                                            IdProject = '" . $IdProject . "' AND
                                                                                            KdMsCoaProjectHd = 4
                                                                                    ");
                                    $JumlahData_Draft = mysqli_num_rows($q2);

                                    //Final SPK
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                                            IdSpkUpahHd
                                                                                        FROM
                                                                                            tr_spk_upah_hd
                                                                                        WHERE
                                                                                            StatusSpkUpahHd = 'c' AND
                                                                                            IdProject = '" . $IdProject . "' AND
                                                                                            KdMsCoaProjectHd = 4
                                                                                    ");
                                    $JumlahData_Final = mysqli_num_rows($q3);

                                    //cek yang  == status d -->selesai
                                    $q4 = mysqli_query($koneksi, "SELECT
                                                                                            IdSpkUpahHd
                                                                                        FROM
                                                                                            tr_spk_upah_hd
                                                                                        WHERE
                                                                                            StatusSpkUpahHd = 'd' AND
                                                                                            IdProject = '" . $IdProject . "' AND
                                                                                            KdMsCoaProjectHd = 4
                                                                                    ");
                                    $JumlahData_Opname = mysqli_num_rows($q4);

                            ?>
                                    <div class="col-12 col-sm-6 col-md-3">
                                        <a href="media?page=c259&<?php echo ('detail_1=' . $IdProject); ?>">
                                            <div class="info-box">

                                                <span class="info-box-icon bg-info elevation-1"><b><?php echo $IdProject; ?></b></span>

                                                <div class="info-box-content">
                                                    <span class="info-box-text"><?php echo $NmProject; ?></span>
                                                    <div class="row text-warning">
                                                        <div class="col-8">Draft SPK</div>
                                                        <div class="col-4 text-right"><?php echo number_format($JumlahData_Draft, 0, ',', '.'); ?></div>
                                                    </div>
                                                    <div class="row text-success">
                                                        <div class="col-8">Final SPK</div>
                                                        <div class="col-4 text-right"><?php echo number_format($JumlahData_Final, 0, ',', '.'); ?></div>
                                                    </div>
                                                    <div class="row text-danger">
                                                        <div class="col-8">Opname SPK</div>
                                                        <div class="col-4 text-right"><?php echo number_format($JumlahData_Opname, 0, ',', '.'); ?></div>
                                                    </div>

                                                </div>
                                            </div>
                                        </a>
                                    </div>
                    <?php
                                }
                                $no++;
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
?>