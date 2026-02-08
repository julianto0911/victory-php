<?php
    if (!in_array('87_y', $ValidasiAccess)) {
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>
        <?php
    } 
    else {
       
            ?>
                <!doctype html>
                <html>

                <head>
                    <meta charset="utf-8">
                    <title>SubCon Monitoring</title>
                    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                </head>

                <body>
                    
                    <section class="content-header">
                        <div class="container-fluid">
                            <div class="row mb-2">
                                <div class="col-sm-12 text-right">
                                    <ol class="breadcrumb float-sm-right">
                                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                        <li class="breadcrumb-item active">Subkontraktor</li>
                                    </ol>
                                </div>
                                <div class="col-sm-12 text-left">
                                    <h5>SUBKONTRAKTOR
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
                                        $q0 = mysqli_query($koneksi,"SELECT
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
                                            if ($IdProjectAccess == '') {
                                                ?>
                                                    <div class="error-content text-center col-12">
                                                        <br><br>
                                                        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
                                                        <p>If you are team member of any project, Please contact your team leader immediately.</p>
                                                    </div>   
                                                <?php
                                            } 
                                            else {
                                                $no = 1;
                                                while ($data_q1 = mysqli_fetch_array($q0)) {
                                                    $IdProject = $data_q1['IdProject'];
                                                    $NmProject = $data_q1['NmProject'];

                                                    $AsParent = $data_q1['AsParent'];
                                                    $ParentIdProject = $data_q1['ParentIdProject'];
                    
                                                    if (in_array($IdProject, $IdProjectAccess)) {
                                                        //mengambil spk dragt
                                                            $q4 = mysqli_query($koneksi,"SELECT
                                                                                            IdSpkSubkonHd 
                                                                                        FROM
                                                                                            tr_spk_subkon_hd
                                                                                        WHERE
                                                                                            StatusSubkonHd not in('c','b','z') AND
                                                                                            IdProject = '".$IdProject."' AND
                                                                                            KdMsCoaProjectHd = 3
                                                                                        ");
                                                            $JumlahDataDraft = mysqli_num_rows($q4);

                                                         //mengambil final spk
                                                            $q2 = mysqli_query($koneksi,"SELECT
                                                                                            IdSpkSubkonHd 
                                                                                        FROM
                                                                                            tr_spk_subkon_hd
                                                                                        WHERE
                                                                                            StatusSubkonHd in('c','b') AND
                                                                                            IdProject = '".$IdProject."' AND
                                                                                            KdMsCoaProjectHd = 3
                                                                                        ");
                                                                                        
                    
                                                            $JumlahDataSpkAktive = mysqli_num_rows($q2);
                    
                                                        //mengambil spk opname
                                                            $q3 = mysqli_query($koneksi,"SELECT
                                                                                            IdSpkSubkonHd 
                                                                                        FROM
                                                                                            tr_spk_subkon_hd
                                                                                        WHERE
                                                                                            StatusSubkonHd in('z') AND
                                                                                            IdProject = '".$IdProject."' AND
                                                                                            KdMsCoaProjectHd = 3
                                                                                        ");
                    
                                                            $JumlahDataSpkClosed = mysqli_num_rows($q3);
                    
                                                        ?>
                    
                                                            <div class="col-12 col-sm-6 col-md-3">
                                                                <a href="media?page=s101&<?php echo "detail_1=". $IdProject . "&detail_2=1";?>">
                                                                    <div class="info-box">
                    
                                                                        <?php
                                                                            if($AsParent == 'y'){
                                                                                ?>
                                                                                    <span class="info-box-icon bg-info elevation-1"><?php echo $IdProject; ?></span>
                                                                                <?php
                                                                            }
                                                                            else {
                                                                                ?>
                                                                                    <span class="info-box-icon bg-danger elevation-1"><small><?php echo $IdProject; ?>/<quote class="text-info"><?php echo $ParentIdProject; ?></quote></small></span>
                                                                                    
                                                                                <?php
                                                                            }
                                                                        ?>
                    
                                                                        <div class="info-box-content">
                                                                            <span class="info-box-text text-bold"><?php echo $NmProject; ?></span>
                                                                            <div class="row text-warning">
                                                                                <div class="col-8">Draft SPK</div>
                                                                                <div class="col-4 text-right"><?php echo number_format($JumlahDataDraft,0,',','.'); ?></div>
                                                                            </div>
                                                                            <div class="row text-success">
                                                                                <div class="col-8">Final SPK</div>
                                                                                <div class="col-4 text-right"><?php echo number_format($JumlahDataSpkAktive,0,',','.'); ?></div>
                                                                            </div>
                                                                            <div class="row text-danger">
                                                                                <div class="col-8">Closed SPK</div>
                                                                                <div class="col-4 text-right"><?php echo number_format($JumlahDataSpkClosed,0,',','.'); ?></div>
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

