<div class="row">
    <div class="col-sm">
        <div class="row">

            <!-- MANUAL JOURNAL -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h5>Manual Journal</h5>

                        <?php
                        $TglSkrg = date('Y-m-d');
                        //inv skrg
                        $q2_Inv_Now = mysqli_query($koneksi, "SELECT
                                                                    IdGlHd
                                                                FROM
                                                                    tr_gl_hd
                                                                WHERE
                                                                    StatusGlHd = 'a' AND
                                                                    AutoJurnal = 'n'
                                                            ");
                        $JumlahInvNow = mysqli_num_rows($q2_Inv_Now);

                        //Inv Overdue
                        $q2_Inv_Over = mysqli_query($koneksi, "SELECT
                                                                    IdGlHd
                                                                FROM
                                                                    tr_gl_hd
                                                                WHERE
                                                                    StatusGlHd = 'b' AND
                                                                    AutoJurnal = 'n'
                                                            ");
                        $JumlahInvOver = mysqli_num_rows($q2_Inv_Over);


                        $TotalNow = $JumlahInvNow;
                        $TotalOverdue = $JumlahInvOver;

                        ?>
                        <div class="row">
                            <div class="col-sm">
                                Draft :
                            </div>
                            <div class="col-sm">
                                <?php echo $TotalNow; ?>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Saved :
                            </div>
                            <div class="col-sm">
                                <?php echo $TotalOverdue; ?>
                            </div>
                        </div>

                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-book-medical"></i>
                    </div>
                    <a href="?page=k100&<?php echo ('detail_1=1'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>


            <!-- ASSETS -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <!--
                    <div class="overlay dark">
                        <i class="fas fa-3x fa-sync-alt"></i>
                    </div>
                    -->
                    
                    
                    <div class="inner">
                        <h5>Assets</h5>

                        <?php
                        $TglSkrg = date('Y-m-d');
                        //inv skrg
                        $q2_Inv_Now = mysqli_query($koneksi, "SELECT
                                                                    IdTrPenyusutanHd 
                                                                FROM
                                                                    tr_asset_penyusutan_hd
                                                                WHERE
                                                                    StatusTrHd = 'a' 
                                                            ");
                        $JumlahInvNow = mysqli_num_rows($q2_Inv_Now);

                        ?>

                        <div class="row">
                            <div class="col-sm">
                                Journal Pending :
                            </div>
                            <div class="col-sm">
                                <?php echo $JumlahInvNow; ?>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                &nbsp;
                            </div>
                            <div class="col-sm">
                                &nbsp;
                            </div>
                        </div>

                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-hotel"></i>
                    </div>
                    <a href="?page=k200&<?php echo ('detail_1=1'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>


            <!-- setting -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h5>Settings</h5>

                        <div class="row">
                            <div class="col-sm">
                                &nbsp;
                            </div>
                            <div class="col-sm">
                                &nbsp;
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                &nbsp;
                            </div>
                            <div class="col-sm">
                                &nbsp;
                            </div>
                        </div>

                    </div>
                    <div class="icon">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <a href="?page=k300&<?php echo ('detail_1=6'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

        </div>
        
        
        <!-- ROW 2 -->
        <div class="row">
            <div class="col-lg-3 col-6">

            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <!--
                    <div class="overlay dark">
                        <i class="fas fa-3x fa-sync-alt"></i>
                    </div>
                    -->

                    <div class="inner">
                        <h5>Assets Disposal</h5>
                        <?php
                        //inv skrg
                        $q_Dis = mysqli_query($koneksi, "SELECT
                                                                    IdDisposalHd  
                                                                FROM
                                                                    tr_asset_disposal_hd
                                                                WHERE
                                                                    StatusDisposalHd in ('b')
                                                            ");
                        $JumlahPendDisposal = mysqli_num_rows($q_Dis);
                        ?>

                        <div class="row ">
                            <div class="col-sm">
                                &nbsp;
                            </div>
                            <div class="col-sm">
                                &nbsp;
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                Need Action
                            </div>
                            <div class="col-sm">
                                : <?php echo $JumlahPendDisposal; ?>
                            </div>
                        </div>


                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-building-circle-xmark"></i>
                    </div>
                    <a href="?page=k210&<?php echo ('detail_1=1'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">

            </div>
            <div class="col-lg-3 col-6">

            </div>
        </div>
    </div>
</div>