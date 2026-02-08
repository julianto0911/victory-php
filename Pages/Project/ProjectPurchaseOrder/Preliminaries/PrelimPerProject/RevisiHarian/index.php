<div class="card card-danger card-outline collapsed-card">
    <div class="card-header">
        <?php
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_prelim.TglDoc AS TglDoc_Rev,
                                        tr_prelim_1.IdPrelim1 AS IdPrelim1_Rev,
                                        tr_prelim_1.NmPenerima AS NmPenerima_Rev,
                                        tr_prelim_1.AlasanDikembalikan AS AlasanDikembalikan_Rev
                                    FROM
                                        tr_prelim,
                                        tr_prelim_1
                                    WHERE
                                        tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl AND
                                        tr_prelim_1.StatusPrelim1 = 'x' AND
                                        tr_prelim.IdProject = '" . $IdProject . "'
                                    ");
       
        $AdaQ1 = mysqli_num_rows($q1);

        ?>

        <h3 class="card-title">REVISION LIST 修订清单</h3>

        <div class="card-tools">
            <?php
            if ($AdaQ1 > 0) {
                echo '<span class = "badge badge-danger text-sm">' . $AdaQ1 . '</span>';
            }
            ?>
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-plus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <?php
        if (!in_array('100_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-slash"></i> You dont have access to view this data !';
        } else {
            if ($AdaQ1 <= 0) {
                echo '<i class="fa-solid fa-circle-info"></i> No Data Recorded';
            } else {
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $TglDoc_Rev = $data_q1['TglDoc_Rev'];
                    $IdPrelim1_Rev = $data_q1['IdPrelim1_Rev'];
                    $NmPenerima_Rev = $data_q1['NmPenerima_Rev'];
                    $AlasanDikembalikan_Rev = $data_q1['AlasanDikembalikan_Rev'];

        ?>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <b><?php echo datetoindo($TglDoc_Rev); ?></b><br>
                                <span class="text-muted">
                                    <?php echo $IdPrelim1_Rev; ?> | <?php echo $NmPenerima_Rev; ?> | <?php echo ucfirst($AlasanDikembalikan_Rev); ?>

                                </span>
                            </div>
                        </div>
                        <div class="col-sm-2 text-right">
                            <div class="form-group">
                                <?php
                                if (in_array('100_y', $ValidasiInput)) {
                                ?>
                                    <a href="media?page=c235&<?php echo ('detail_1=' . $IdProject . '&detail_3=' . $IdPrelim1_Rev . '&detail_4=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs">Process</a>
                                <?php
                                } else {
                                ?>
                                    <a class="btn btn-outline-danger btn-xs disabled">Process</a>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
        <?php
                }
            }
        }
        ?>

    </div>

</div>