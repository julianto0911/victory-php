<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-sm">Accounting</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <?php
        if (!in_array('127_y', $ValidasiAccess)) {
            echo '<div class="col-sm">';
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
            echo '</div>';
        } else {

        ?>
            <div class="row">
                <div class="col-sm">
                    <quote class="text-warning"><i>Journal yang benar adalah yang last update lebih besar atau sama dengan 2024-11-07 12:00:00</i></quote>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-sm">
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT
                                                        tr_gl_hd.IdGlHd,
                                                        tr_gl_hd.TglGlHd,
                                                        tr_gl_hd.AutoJurnal,
                                                        tr_gl_hd.KetGlHd,
                                                        tr_gl_hd.StatusGlHd,
                                                        tr_gl_hd.LastUpdateDate
                                                    from
                                                        tr_gl_hd
                                                    WHERE
                                                        tr_gl_hd.NoRef = '$IdSpkUpahHd'
                                                ");

                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $IdGlHd = $data_q1['IdGlHd'];
                        $TglGlHd = $data_q1['TglGlHd'];
                        $AutoJurnal = $data_q1['AutoJurnal'];
                        $KetGlHd = $data_q1['KetGlHd'];
                        $StatusGlHd = $data_q1['StatusGlHd'];
                        $LastUpdateDate = $data_q1['LastUpdateDate'];

                        if ($AutoJurnal == 'y') {
                            $AutoJurnalKata = 'Auto Journal';
                        } else {
                            $AutoJurnalKata = 'Manual Journal';
                        }

                        if ($StatusGlHd == 'a') {
                            $StatusGlHdKata = 'OPEN';
                        } else {
                            $StatusGlHdKata = 'POSTED';
                        }



                    ?>
                        <div class="row text-bold bg-secondary">
                            <div class="col-sm">
                                <li><?php echo $IdGlHd; ?>
                            </div>
                            <div class="col-sm">
                                <?php echo datetoindo($TglGlHd); ?>
                            </div>
                            <div class="col-sm">
                                <?php echo $KetGlHd; ?>
                            </div>
                            <div class="col-sm-1">
                                <?php echo $AutoJurnalKata; ?>
                            </div>
                            <div class="col-sm-1 text-right">
                                <?php echo $StatusGlHdKata; ?></li>
                            </div>
                            <div class="col-sm text-right">
                                <?php echo 'Last Update : ' . $LastUpdateDate; ?></li>
                            </div>
                        </div>
                        <?php

                        //menga,bil detail jurnal
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_dt.KdCoaDetail,
                                                            tr_gl_dt.IdProject,
                                                            tr_gl_dt.Posisi,
                                                            tr_gl_dt.NilaiDt,
                                                            mscoa4_detail.NmCoaDetail,
                                                            tr_project.NmProject
                                                        FROM
                                                            tr_gl_dt,
                                                            mscoa4_detail,
                                                            tr_project
                                                        WHERE
                                                            tr_gl_dt.IdGlHd = '$IdGlHd' AND
                                                            mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail AND
                                                            tr_project.IdProject = tr_gl_dt.IdProject
                                                        ORDER BY
                                                            tr_gl_dt.Posisi ASC,
                                                            tr_gl_dt.KdCoaDetail
                                                    ");
                        ?>

                        <table class="table table-sm table-hover" style="width: 100;">
                            <tbody>
                                <?php
                                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                    $KdCoaDetail = $data_q2['KdCoaDetail'];
                                    $NmCoaDetail = $data_q2['NmCoaDetail'];

                                    $IdProject = $data_q2['IdProject'];
                                    $NmProject = $data_q2['NmProject'];

                                    $Posisi = $data_q2['Posisi'];
                                    if ($Posisi == 'D') {
                                        $PosisiKata = '<span class="badge badge-success text-xs">Dr</span>';
                                    } else {
                                        $PosisiKata = '<span class="badge badge-danger text-xs">Cr</span>';
                                    }

                                    $NilaiDt = $data_q2['NilaiDt'];
                                    if (strpos($NilaiDt, ".") !== false) {
                                        $decimals = strlen($NilaiDt) - (strpos($NilaiDt, ".") + 1);
                                    } else {
                                        $decimals = 0;
                                    }
                                    $NilaiDt_tampil = number_format($NilaiDt, $decimals, ',', '.');


                                ?>

                                    <tr>
                                        <td class="col-sm-1"></td>
                                        <td class="col-sm-2"><?php echo '#' . $IdProject . ' - ' . $NmProject; ?></td>
                                        <td class="col-sm-1"><?php echo $KdCoaDetail; ?></td>
                                        <td class="col-sm-3"><?php echo $NmCoaDetail; ?></td>
                                        <td class="col-sm-1"><?php echo $PosisiKata; ?></td>
                                        <td class="text-right">
                                            <?php
                                            if ($Posisi == 'D') {
                                                echo $NilaiDt_tampil;
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            <?php
                                            if ($Posisi == 'C') {
                                                echo $NilaiDt_tampil;
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td class="col-sm-1"></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    <?php
                    }
                    ?>
                </div>
            </div>
        <?php
        }
        ?>

    </div>
</div>