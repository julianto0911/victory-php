<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Accounting</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand fa-xs"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus fa-xs"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times fa-xs"></i></button>
        </div>
    </div>

    <div class="card-body">
        <?php
        // JURNAL APPROVAL
        $q600 = mysqli_query($koneksi, "
                                        SELECT IdGlHd, TglGlHd, LastUpdateBy, LastUpdateDate, KetGlHd, StatusGlHd, NoRef, PostBy, PostDate
                                        FROM tr_gl_hd
                                        WHERE NoRef = '$IdSalesHd'
                                    ");
        $ada_q600 = mysqli_num_rows($q600);

        if ($ada_q600 == 0) {
            echo 'No data recorded';
        } else {
            // Ambil semua IdGlHd sekalian buat query detail langsung
            $IdGlHdList = [];
            while ($data_q600 = mysqli_fetch_assoc($q600)) {
                $headers[$data_q600['IdGlHd']] = $data_q600;
                $IdGlHdList[] = $data_q600['IdGlHd'];
            }

            if (count($IdGlHdList) > 0) {
                $IdGlHdIn = "'" . implode("','", $IdGlHdList) . "'";
                $q601 = mysqli_query($koneksi, "
                    SELECT
                        tr_gl_dt.IdGlDt,
                        tr_gl_dt.IdGlHd,
                        tr_gl_dt.KdCoaDetail,
                        tr_gl_dt.NilaiDt,
                        tr_gl_dt.Posisi,
                        tr_gl_dt.IdProject,
                        tr_project.NmProject,
                        mscoa4_detail.NmCoaDetail,
                        tr_gl_dt.KetGlDt,
                        tr_gl_dt.NoRefDt
                    FROM tr_gl_dt
                    JOIN tr_project ON tr_gl_dt.IdProject = tr_project.IdProject
                    JOIN mscoa4_detail ON tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                    WHERE tr_gl_dt.IdGlHd IN ($IdGlHdIn)
                    ORDER BY tr_gl_dt.IdGlHd, tr_gl_dt.IdGlDt
                ");

                // Simpan detail per IdGlHd agar tidak query berulang
                $details = [];
                while ($d = mysqli_fetch_assoc($q601)) {
                    $details[$d['IdGlHd']][] = $d;
                }
            }

            // tampilkan hasil
            foreach ($headers as $IdGlHd => $data_q600) {
                $TglGlHd  = $data_q600['TglGlHd'];
                $InputBy = $data_q600['LastUpdateBy'];
                $InputDate = $data_q600['LastUpdateDate'];
                $KetGlHd = $data_q600['KetGlHd'];
                $StatusGlHd  = $data_q600['StatusGlHd'];
                $NoRef  = $data_q600['NoRef'];
                $PostBy = $data_q600['PostBy'];
                $PostDate = $data_q600['PostDate'];

                if ($StatusGlHd == 'a') {
                    $StatusGlHdKata = '<span class="badge badge-success text-xs">OPEN</span>';
                } else if ($StatusGlHd == 'c') {
                    $StatusGlHdKata = '<span class="badge badge-danger text-xs">POSTED</span>';
                } else if ($StatusGlHd == 'v') {
                    $StatusGlHdKata = '<i class="fa-solid fa-ban text-danger"></i> VOIDED';
                }
        ?>
                <blockquote class='bg-dark quote-info mt-0 mb-2'>
                    <div class='row'>
                        <div class='col-sm-3'>Journal No</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= $IdGlHd; ?></div>
                        <div class='col-sm text-right'><?= $StatusGlHdKata; ?></div>
                    </div>
                    <div class='row'>
                        <div class='col-sm-3'>Journal Date</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= datetoindo($TglGlHd); ?></div>
                    </div>
                    <div class='row'>
                        <div class='col-sm-3'>Created</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= $InputBy . ' @ ' . $InputDate; ?></div>
                    </div>
                    <div class='row'>
                        <div class='col-sm-3'>Posted</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= $PostBy . ' @ ' . $PostDate; ?></div>
                    </div>
                    <div class='row form-group'>
                        <div class='col-sm-3'>Description</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= $NoRef; ?></div>
                    </div>

                    <div class='row'>
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Account No</th>
                                    <th>Account Name</th>
                                    <th>Project</th>
                                    <th class="text-right">Debt</th>
                                    <th class="text-right">Credit</th>
                                    <th>Desc</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $Gt_Dr = $Gt_Cr = 0;
                                if (!empty($details[$IdGlHd])) {
                                    foreach ($details[$IdGlHd] as $row) {
                                        $NilaiDr = $row['Posisi'] == 'D' ? $row['NilaiDt'] : 0;
                                        $NilaiCr = $row['Posisi'] == 'D' ? 0 : $row['NilaiDt'];
                                        $Gt_Dr += $NilaiDr;
                                        $Gt_Cr += $NilaiCr;
                                ?>
                                        <tr>
                                            <td><?= $row['IdGlDt']; ?></td>
                                            <td><?= $row['KdCoaDetail']; ?></td>
                                            <td><?= $row['NmCoaDetail']; ?></td>
                                            <td><?= $row['IdProject'] . ' - ' . $row['NmProject']; ?></td>
                                            <td class='text-right'><?= $NilaiDr > 0 ? number_format($NilaiDr, 2, ',', '.') : '-'; ?></td>
                                            <td class='text-right'><?= $NilaiCr > 0 ? number_format($NilaiCr, 2, ',', '.') : '-'; ?></td>
                                            <td><?= $row['KetGlDt'] . ' ' . $row['NoRefDt']; ?></td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4"></th>
                                    <th class="text-right"><?= number_format($Gt_Dr, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?= number_format($Gt_Cr, 2, ',', '.'); ?></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </blockquote>
            <?php
            } // end foreach
        } // end else


        // JURNAL SELLY BAYAR
        if ($StatusSalesHd == 'g') {
            $q610 = mysqli_query($koneksi, "
                                            SELECT IdGlHd, TglGlHd, LastUpdateBy, LastUpdateDate, KetGlHd, StatusGlHd, NoRef, PostBy, PostDate
                                            FROM tr_gl_hd
                                            WHERE KetGlHd = '$NoReffBayar'
                                        ");
            $headers2 = [];
            $IdGlHdList2 = [];

            while ($row = mysqli_fetch_assoc($q610)) {
                $headers2[$row['IdGlHd']] = $row;
                $IdGlHdList2[] = $row['IdGlHd'];
            }

            if (count($IdGlHdList2) > 0) {
                $IdGlHdIn2 = "'" . implode("','", $IdGlHdList2) . "'";
                $q611 = mysqli_query($koneksi, "
                SELECT
                    tr_gl_dt.IdGlDt,
                    tr_gl_dt.IdGlHd,
                    tr_gl_dt.KdCoaDetail,
                    tr_gl_dt.NilaiDt,
                    tr_gl_dt.Posisi,
                    tr_gl_dt.IdProject,
                    tr_project.NmProject,
                    mscoa4_detail.NmCoaDetail,
                    tr_gl_dt.KetGlDt,
                    tr_gl_dt.NoRefDt
                FROM tr_gl_dt
                JOIN tr_project ON tr_gl_dt.IdProject = tr_project.IdProject
                JOIN mscoa4_detail ON tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                WHERE tr_gl_dt.IdGlHd IN ($IdGlHdIn2)
                ORDER BY tr_gl_dt.IdGlHd, tr_gl_dt.IdGlDt
            ");

                $details2 = [];
                while ($r = mysqli_fetch_assoc($q611)) {
                    $details2[$r['IdGlHd']][] = $r;
                }
            }

            foreach ($headers2 as $IdGlHd => $data_q610) {
                $TglGlHd  = $data_q610['TglGlHd'];
                $InputBy = $data_q610['LastUpdateBy'];
                $InputDate = $data_q610['LastUpdateDate'];
                $KetGlHd = $data_q610['KetGlHd'];
                $StatusGlHd  = $data_q610['StatusGlHd'];
                $NoRef  = $data_q610['NoRef'];
                $PostBy = $data_q610['PostBy'];
                $PostDate = $data_q610['PostDate'];

                if ($StatusGlHd == 'a') {
                    $StatusGlHdKata = '<span class="badge badge-success text-xs">OPEN</span>';
                } else if ($StatusGlHd == 'c') {
                    $StatusGlHdKata = '<span class="badge badge-danger text-xs">POSTED</span>';
                } else if ($StatusGlHd == 'v') {
                    $StatusGlHdKata = '<i class="fa-solid fa-ban text-danger"></i> VOIDED';
                }
            ?>
                <blockquote class='bg-dark quote-warning mt-0 mb-0'>
                    <div class='row'>
                        <div class='col-sm-3'>Journal No</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= $IdGlHd; ?></div>
                        <div class='col-sm text-right'><?= $StatusGlHdKata; ?></div>
                    </div>
                    <div class='row'>
                        <div class='col-sm-3'>Journal Date</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= datetoindo($TglGlHd); ?></div>
                    </div>
                    <div class='row'>
                        <div class='col-sm-3'>Created</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= $InputBy . ' @ ' . $InputDate; ?></div>
                    </div>
                    <div class='row'>
                        <div class='col-sm-3'>Posted</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= $PostBy . ' @ ' . $PostDate; ?></div>
                    </div>
                    <div class='row form-group'>
                        <div class='col-sm-3'>Voucher No</div>
                        <div class='col-sm-1'>:</div>
                        <div class='col-sm'><?= $NoRef; ?></div>
                    </div>

                    <div class='row'>
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Account No</th>
                                    <th>Account Name</th>
                                    <th>Project</th>
                                    <th class="text-right">Debt</th>
                                    <th class="text-right">Credit</th>
                                    <th>Desc</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $Gt_Dr = $Gt_Cr = 0;
                                if (!empty($details2[$IdGlHd])) {
                                    foreach ($details2[$IdGlHd] as $row) {
                                        $NilaiDr = $row['Posisi'] == 'D' ? $row['NilaiDt'] : 0;
                                        $NilaiCr = $row['Posisi'] == 'D' ? 0 : $row['NilaiDt'];
                                        $Gt_Dr += $NilaiDr;
                                        $Gt_Cr += $NilaiCr;
                                ?>
                                        <tr>
                                            <td><?= $row['IdGlDt']; ?></td>
                                            <td><?= $row['KdCoaDetail']; ?></td>
                                            <td><?= $row['NmCoaDetail']; ?></td>
                                            <td><?= $row['IdProject'] . ' - ' . $row['NmProject']; ?></td>
                                            <td class='text-right'><?= $NilaiDr > 0 ? number_format($NilaiDr, 2, ',', '.') : '-'; ?></td>
                                            <td class='text-right'><?= $NilaiCr > 0 ? number_format($NilaiCr, 2, ',', '.') : '-'; ?></td>
                                            <td><?= $row['KetGlDt'] . ' ' . $row['NoRefDt']; ?></td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4"></th>
                                    <th class="text-right"><?= number_format($Gt_Dr, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?= number_format($Gt_Cr, 2, ',', '.'); ?></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </blockquote>
        <?php
            } // end foreach selly bayar
        }
        ?>
    </div>
</div>

<style>
    blockquote.quote-info {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }

    blockquote.quote-warning {
        border-left: 3px solid #ffc107;
        padding-left: 1rem;
        margin: 1rem 0;
    }
</style>