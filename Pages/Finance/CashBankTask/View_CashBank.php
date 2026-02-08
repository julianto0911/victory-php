<div class="row">
    
    
    
    

    <div class="col-sm">
        <!-- TRANSAKSI TASK -->
        <div class="col-sm">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">TASK</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?php include 'ProsesOutstanding/Task/index.php'; ?>
                </div>

            </div>
        </div>
    </div>


    <div class="col-sm-2">
        <!-- BANK -->
        <div class="row">
            <div class="col-sm">
                <?php
                    $q2 = mysqli_query($koneksi, "SELECT
                                                            IdMsBank,
                                                            NmMsBank,
                                                            NoRekening,
                                                            KetMsBank
                                                        FROM
                                                            ms_bank
                                                        WHERE
                                                            StatusMsBank = 'y'
                                                        ORDER BY
                                                            NmMsBank
                                                    ");
                    while ($data_q2 = mysqli_fetch_array($q2)) {
                        $IdMsBank = $data_q2['IdMsBank'];
                        $NmMsBank = $data_q2['NmMsBank'];
                        $NoRekening = $data_q2['NoRekening'];
                        $KetMsBank = $data_q2['KetMsBank'];
                        ?>
                            <a href="media?page=d121&<?php echo ('detail_1='.$IdMsBank.'&detail_2=bank'); ?>">
                                <div class="col-12">
                                    <div class="info-box">

                                        <span class="info-box-icon bg-info elevation-1"><i class="fa-solid fa-building-columns"></i></span>

                                        <div class="info-box-content">
                                            <span class="info-box-text"><?php echo $NmMsBank; ?></span>
                                            <span class="info-box-text"><?php echo $NoRekening; ?></span>
                                            <span class="info-box-text text-muted"><?php echo $KetMsBank; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php
                    }

                ?>
            </div>
        </div>

        <!-- CASH -->
        <div class="row">
            <div class="col-sm">
                <?php
                    $q3 = mysqli_query($koneksi, "SELECT
                                                        IdMsKas,
                                                        NmMsKas,
                                                        KetMsKas
                                                    FROM
                                                        ms_kas
                                                    WHERE
                                                        StatusMsKas = 'y'
                                                ");
                    while ($data_q3 = mysqli_fetch_array($q3)) {
                        $IdMsKas = $data_q3['IdMsKas'];
                        $NmMsKas = $data_q3['NmMsKas'];
                        $KetMsKas = $data_q3['KetMsKas'];
                        ?>
                            <a href="media?page=d121&<?php echo ('detail_1='.$IdMsKas.'&detail_2=kas'); ?>">
                                <div class="col-12">
                                    <div class="info-box">

                                        <span class="info-box-icon bg-orange elevation-1 "><i class="fa-solid fa-money-bill-wave"></i></span>

                                        <div class="info-box-content">
                                            <span class="info-box-text"><?php echo $NmMsKas; ?></span>
                                            <span class="info-box-text text-muted"><?php echo $KetMsKas; ?></span>
                                            <span class="info-box-text text-muted"><?php echo '&nbsp;'; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php
                    }
                ?>
            </div>
        </div>
    </div>

</div>




