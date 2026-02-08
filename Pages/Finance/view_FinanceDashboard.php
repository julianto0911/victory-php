<div class="row">
    <div class="col">

        <!-- row 1 -->
        <div class="row">

            <!-- CASH AND BANK -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h5>Cash & Bank</h5>

                        <?php
                        //Inflow
                        $q2_Inv_Now = mysqli_query($koneksi, "SELECT
                                                                    IdNcbHd
                                                                FROM
                                                                    tr_ncb_hd
                                                                WHERE
                                                                    StatusNcbHd != 'e' AND
                                                                    KeluarMasuk = 'M'
                                                            ");
                        $JumlahPendingInflow = mysqli_num_rows($q2_Inv_Now);

                        //Outflow
                        $q2_Inv_Over = mysqli_query($koneksi, "SELECT
                                                                    IdNcbHd
                                                                FROM
                                                                    tr_ncb_hd
                                                                WHERE
                                                                    StatusNcbHd != 'e' AND
                                                                    KeluarMasuk = 'K'
                                                            ");
                        $JumlahPendingOutflow = mysqli_num_rows($q2_Inv_Over);

                        ?>
                        <div class="row">
                            <div class="col-sm">
                                Outstanding Inflow
                            </div>
                            <div class="col-sm">
                                : <?php echo $JumlahPendingInflow; ?>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Outstanding Outflow
                            </div>
                            <div class="col-sm">
                                : <?php echo $JumlahPendingOutflow; ?>
                            </div>
                        </div>

                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-money-bills"></i>
                    </div>
                    <a href="?page=d230" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <!-- MANUAL VENDOR BILLS -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h5>Manual Bills</h5>
                        <div class="row">
                            <div class="col-sm">
                                Due Today :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Over Due :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>

                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <a href="?page=d240&<?php echo ('detail_1=1'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>


            <!-- SALES INVOICE -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h5>Sales Invoice</h5>
                        <div class="row">
                            <div class="col-sm">
                                Due Today :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Over Due :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <a href="?page=d250" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <!-- BANK RECONCILE -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <!-- Loading (remove the following to stop the loading)
                    <div class="overlay dark">
                        <i class="fas fa-3x fa-sync-alt"></i>
                    </div>
                     -->


                    <div class="inner">
                        <h5>Bank Reconcile</h5>
                        <div class="row">
                            <div class="col-sm">
                                Due Today :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Over Due :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <a href="?page=d253" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <!-- row 2 -->
        <div class="row">
            <div class="col-lg-3 col-6"></div>
            <div class="col-lg-3 col-6"></div>
            <div class="col-lg-3 col-6"></div>

            <!--DP REKON -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h5>DP Reconcile</h5>
                        <div class="row">
                            <div class="col-sm">
                                Due Today :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Over Due :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-retweet"></i>
                    </div>
                    <a href="?page=d255" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <!-- row 3 -->
        <div class="row">
            <div class="col-lg-3 col-6"></div>
            <div class="col-lg-3 col-6"></div>
            <div class="col-lg-3 col-6"></div>

            <!--VENDOR DEPOSITS -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h5>Deposit Control</h5>
                        <div class="row">
                            <div class="col-sm">
                                Due Today :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Over Due :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>
                    <a href="?page=d256" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>