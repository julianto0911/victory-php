<?php
    if(!in_array('35_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Project Progress</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12 text-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Progress</a></li>
                        <li class="breadcrumb-item active">Work Progress</li>
                    </ol>
                </div>
                <div class="col-sm-12 text-left">
                    <h5>PROGRESS
                        <small class="text-muted">Pekerjaan</small>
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
                        $q0 = mysqli_query($koneksi,"SELECT
                                                        IdProject,
                                                        NmProject
                                                    FROM
                                                        tr_project
                                                    WHERE
                                                        StatusProject = 'a'
                                                    ");
                        $ada_q0 = mysqli_num_rows($q0);

                        if($ada_q0 == 0){
                            ?>
                                <div class="lockscreen-wrapper">
                                    <div class="lockscreen-logo">
                                        No project found
                                    </div>
                                </div>
                            <?php
                        }
                        else{
                            //mengambil project yang masih berjalan
                            $q1 = mysqli_query($koneksi,"SELECT
                                                            IdProject,
                                                            NmProject
                                                        FROM
                                                            tr_project
                                                        WHERE
                                                            StatusProject = 'a'
                                                        ");
                            while($data_q1 = mysqli_fetch_array($q1)){
                                $IdProject = $data_q1['IdProject'];
                                $NmProject = $data_q1['NmProject'];

                                //mengambil spk aktive
                                $q2 = mysqli_query($koneksi,"SELECT
                                                                IdSpkAlatHd 
                                                            FROM
                                                                tr_spk_alat_hd
                                                            WHERE
                                                                StatusSpkAlatHd != 'e' AND
                                                                IdProject = '".$IdProject."' AND
                                                                KdMsCoaProjectHd = 5 AND
                                                                TypeSpkAlat = 'sewa'
                                                            ");
                                                            //e = selesai

                                $JumlahDataSpkAktive = mysqli_num_rows($q2);

                                //mengambil spk opname
                                $q3 = mysqli_query($koneksi,"SELECT
                                                                IdSpkAlatHd 
                                                            FROM
                                                                tr_spk_alat_hd
                                                            WHERE
                                                                StatusSpkAlatHd != 'e' AND
                                                                IdProject = '".$IdProject."' AND
                                                                KdMsCoaProjectHd = 5 AND
                                                                TypeSpkAlat = 'beli'
                                                            ");
                                                            //e = selesai

                                $JumlahDataOpnameActive = mysqli_num_rows($q3);

                                    
                                    ?>
                                        <div class="col-12 col-sm-6 col-md-3">
                                            <div class="info-box">

                                                <span class="info-box-icon bg-info elevation-1"><a href="media?page=c311&<?php echo ('detail_1='.$IdProject.'&detail_2=0'); ?>">#<b><small><?php echo $IdProject; ?></small></b></a></span>
                                                
                                                <div class="info-box-content">
                                                    <span class="info-box-text"><?php echo $NmProject; ?></span>
                                                    <div class="row text-warning">
                                                        <div class="col-sm">Active PO Sewa</div>
                                                        <div class="col-sm-3"><?php echo number_format($JumlahDataSpkAktive,0,',','.'); ?></div>
                                                    </div>
                                                    <div class="row text-success">
                                                        <div class="col-sm">Active PO Beli</div>
                                                        <div class="col-sm-3"><?php echo number_format($JumlahDataOpnameActive,0,',','.'); ?></div>
                                                    </div>
                                                    <div class="row text-secondary">
                                                        <div class="col-sm">Active PAYMENT</div>
                                                        <div class="col-sm-3"><?php echo number_format(0,0,',','.'); ?></div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>

                                    <?php
                            }
                        }
                    ?>
            </div>
        </div>
    </section>
</body>

</html>

