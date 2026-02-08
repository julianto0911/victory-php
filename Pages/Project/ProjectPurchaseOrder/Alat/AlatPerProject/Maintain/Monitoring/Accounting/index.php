<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Accounting</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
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
        if (in_array('71_y', $ValidasiAccess)) {
            // Ambil semua jurnal (PO/SPK + PEMBAYARAN)
            $qAllHd = mysqli_query($koneksi, "
                                                SELECT
                                                    h.IdGlHd,
                                                    h.TglGlHd,
                                                    h.LastUpdateBy,
                                                    h.LastUpdateDate,
                                                    h.KetGlHd,
                                                    h.StatusGlHd,
                                                    h.NoRef,
                                                    h.PostBy,
                                                    h.PostDate,
                                                    CASE 
                                                        WHEN p.IdSpkSewaHd IS NULL THEN 'PO' 
                                                        ELSE 'PAY' 
                                                    END AS JenisJurnal
                                                FROM tr_gl_hd h
                                                LEFT JOIN tr_sewaalat_payment p 
                                                    ON h.KetGlHd = p.NoReffBayar AND p.IdSpkSewaHd = '$IdSpkAlatbeliHd'
                                                WHERE h.NoRef = '$IdSpkAlatbeliHd' OR p.IdSpkSewaHd IS NOT NULL
                                                ORDER BY h.IdGlHd ASC
                                            ");

            $HeaderData = [];
            $IdGlHdList = [];
            while ($h = mysqli_fetch_assoc($qAllHd)) {
                $HeaderData[$h['IdGlHd']] = $h;
                $IdGlHdList[] = $h['IdGlHd'];
            }

            if (empty($IdGlHdList)) {
                echo 'No data recorded';
            } else {
                // Ambil semua detail dalam satu query
                $ids = implode("','", $IdGlHdList);
                $qDt = mysqli_query($koneksi, "
                                        SELECT
                                            d.IdGlDt,
                                            d.IdGlHd,
                                            d.KdCoaDetail,
                                            d.NilaiDt,
                                            d.Posisi,
                                            d.IdProject,
                                            p.NmProject,
                                            c.NmCoaDetail,
                                            d.KetGlDt,
                                            d.NoRefDt
                                        FROM tr_gl_dt d
                                        LEFT JOIN tr_project p ON d.IdProject = p.IdProject
                                        LEFT JOIN mscoa4_detail c ON d.KdCoaDetail = c.KdCoaDetail
                                        WHERE d.IdGlHd IN ('$ids')
                                        ORDER BY d.IdGlHd, d.IdGlDt
                                    ");

                // Kelompokkan detail
                $DetailData = [];
                while ($d = mysqli_fetch_assoc($qDt)) {
                    $DetailData[$d['IdGlHd']][] = $d;
                }

                // Loop tampilkan header + detail
                foreach ($HeaderData as $h) {
                    $IdGlHd = $h['IdGlHd'];
                    $StatusGlHdKata = $h['StatusGlHd'] == 'a'
                        ? '<span class="badge badge-success text-xs">OPEN</span>'
                        : '<span class="badge badge-danger text-xs">POSTED</span>';

                    // Tentukan warna quote berdasarkan jenis jurnal
                    $quoteClass = ($h['JenisJurnal'] == 'PAY') ? 'quote-warning' : 'quote-info';

                    echo "
                        <blockquote class='bg-dark $quoteClass mt-0 mb-0'>
                            <div class='row'>
                                <div class='col-sm-3'>Journal No</div><div class='col-sm-1'>:</div>
                                <div class='col-sm'>{$h['IdGlHd']}</div>
                                <div class='col-sm text-right'>{$StatusGlHdKata}</div>
                            </div>
                            <div class='row'><div class='col-sm-3'>Journal Date</div><div class='col-sm-1'>:</div>
                                <div class='col-sm'>" . datetoindo($h['TglGlHd']) . "</div></div>
                            <div class='row'><div class='col-sm-3'>Created</div><div class='col-sm-1'>:</div>
                                <div class='col-sm'>{$h['LastUpdateBy']} @ {$h['LastUpdateDate']}</div></div>
                            <div class='row'><div class='col-sm-3'>Posted</div><div class='col-sm-1'>:</div>
                                <div class='col-sm'>{$h['PostBy']} @ {$h['PostDate']}</div></div>
                            <div class='row form-group'><div class='col-sm-3'>Description</div><div class='col-sm-1'>:</div>
                                <div class='col-sm'>{$h['NoRef']}</div></div>

                            <div class='row'>
                            <table class='table table-sm table-hover' style='width: 100%;'>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Account No</th>
                                        <th>Account Name</th>
                                        <th>Project</th>
                                        <th class='text-right'>Debt</th>
                                        <th class='text-right'>Credit</th>
                                        <th>Desc</th>
                                    </tr>
                                </thead>
                                <tbody>
                ";

                    $Gt_Dr = $Gt_Cr = 0;
                    if (!empty($DetailData[$IdGlHd])) {
                        foreach ($DetailData[$IdGlHd] as $d) {
                            $NilaiDr = $d['Posisi'] == 'D' ? $d['NilaiDt'] : 0;
                            $NilaiCr = $d['Posisi'] == 'C' ? $d['NilaiDt'] : 0;
                            $Gt_Dr += $NilaiDr;
                            $Gt_Cr += $NilaiCr;

                            echo "
                                <tr>
                                    <td>{$d['IdGlDt']}</td>
                                    <td>{$d['KdCoaDetail']}</td>
                                    <td>{$d['NmCoaDetail']}</td>
                                    <td>{$d['IdProject']} - {$d['NmProject']}</td>
                                    <td class='text-right'>" . fmtQty2($NilaiDr) . "</td>
                                    <td class='text-right'>" . fmtQty2($NilaiCr) . "</td>
                                    <td>{$d['KetGlDt']} {$d['NoRefDt']}</td>
                                </tr>";
                        }
                    }

                    echo "
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan='4'></th>
                                        <th class='text-right'>" . number_format($Gt_Dr, 2, ',', '.') . "</th>
                                        <th class='text-right'>" . number_format($Gt_Cr, 2, ',', '.') . "</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                            </div>
                        </blockquote>";
                }
            }
        ?>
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

        <?php
        } else {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        }
        ?>
    </div>
</div>