    <?php
    $q600 = mysqli_query($koneksi, "SELECT
                                            tr_gl_hd.IdGlHd,
                                            tr_gl_hd.TglGlHd,
                                            tr_gl_hd.LastUpdateBy,
                                            tr_gl_hd.LastUpdateDate,
                                            tr_gl_hd.KetGlHd,
                                            tr_gl_hd.StatusGlHd
                                        FROM
                                            tr_gl_hd
                                        WHERE
                                            tr_gl_hd.NoRef = '$IdPersHd'
                                    ");
    while ($data_q600 = mysqli_fetch_assoc($q600)) {
        $IdGlHd = $data_q600['IdGlHd'];
        $TglGlHd  = $data_q600['TglGlHd'];

        $InputBy = $data_q600['LastUpdateBy'];
        $InputDate = $data_q600['LastUpdateDate'];

        $KetGlHd = $data_q600['KetGlHd'];

        $StatusGlHd  = $data_q600['StatusGlHd'];

        if ($StatusGlHd == 'a') {
            $StatusGlHdKata = '<span class="badge badge-success text-xs">OPEN</span>';
        } else if ($StatusGlHd == 'c') {
            $StatusGlHdKata = '<span class="badge badge-danger text-xs">POSTED</span>';
        }

    ?>
        <blockquote class='bg-dark quote-info'>
            <div class='row'>
                <div class='col-sm-3'>Journal No</div>
                <div class='col-sm-1'>:</div>
                <div class='col-sm'><?php echo $IdGlHd; ?></div>
                <div class='col-sm text-right'><?php echo $StatusGlHdKata; ?></div>
            </div>
            <div class='row'>
                <div class='col-sm-3'>Journal Date</div>
                <div class='col-sm-1'>:</div>
                <div class='col-sm'><?php echo datetoindo($TglGlHd); ?></div>
            </div>
            <div class='row'>
                <div class='col-sm-3'>Created</div>
                <div class='col-sm-1'>:</div>
                <div class='col-sm'><?php echo $InputBy . ' @ ' . $InputDate; ?></div>
            </div>
            <div class='row form-group'>
                <div class='col-sm-3'>Description</div>
                <div class='col-sm-1'>:</div>
                <div class='col-sm'><?php echo $KetGlHd; ?></div>
            </div>

            <div class='row'>
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Account No</th>
                            <th>Account Name</th>
                            <th>Project</th>
                            <th>Desc</th>
                            <th class="text-right">Debt</th>
                            <th class="text-right">Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $Gt_Dr = 0;
                        $Gt_Cr = 0;
                        $q601 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_dt.IdGlDt,
                                                            tr_gl_dt.KdCoaDetail,
                                                            tr_gl_dt.NilaiDt,
                                                            tr_gl_dt.Posisi,
                                                            tr_gl_dt.IdProject,
                                                            tr_project.NmProject,
                                                            mscoa4_detail.NmCoaDetail,
                                                            tr_gl_dt.KetGlDt
                                                        FROM
                                                            tr_gl_dt
                                                            JOIN tr_project ON tr_gl_dt.IdProject = tr_project.IdProject
                                                            JOIn mscoa4_detail ON tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                                                        WHERE
                                                            tr_gl_dt.IdGlHd = '$IdGlHd'
                                                        ");
                        while ($data_q601 = mysqli_fetch_assoc($q601)) {
                            $IdGlDt = $data_q601['IdGlDt'];
                            $KdCoaDetail = $data_q601['KdCoaDetail'];
                            $NmCoaDetail  = $data_q601['NmCoaDetail'];
                            $NilaiDt = $data_q601['NilaiDt'];
                            $Posisi = $data_q601['Posisi'];
                            $IdProject = $data_q601['IdProject'];
                            $NmProject  = $data_q601['NmProject'];

                            $KetGlDt = $data_q601['KetGlDt'];


                            if ($Posisi == 'D') {
                                $NilaiDr = $NilaiDt;
                                $NilaiCr = 0;
                            } else {
                                $NilaiDr = 0;
                                $NilaiCr = $NilaiDt;
                            }

                            $Gt_Dr = $Gt_Dr + $NilaiDr;
                            $Gt_Cr = $Gt_Cr + $NilaiCr;

                            echo "
                                    <tr>
                                        <td>$IdGlDt</td>
                                        <td>$KdCoaDetail</td>
                                        <td>$NmCoaDetail</td>
                                        <td>$NmProject</td>
                                        <td>$KetGlDt</td>
                                        <td class='text-right'>" . number_format($NilaiDr, 2, ',', '.') . "</td>
                                        <td class='text-right'>" . number_format($NilaiCr, 2, ',', '.') . "</td>
                                        <td></td>
                                    </tr>
                                ";
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5"></th>
                            <th class="text-right"><?php echo  number_format($Gt_Dr, 2, ',', '.'); ?></th>
                            <th class="text-right"><?php echo number_format($Gt_Cr, 2, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </blockquote>
    <?php
    }
    ?>