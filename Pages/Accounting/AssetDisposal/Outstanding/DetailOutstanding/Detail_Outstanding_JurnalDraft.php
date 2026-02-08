<?php
$q600 = mysqli_query($koneksi, "SELECT
                                    tr_gl_draft_hd.IdGlDraftHd,
                                    tr_gl_draft_hd.TglGlDraftHd,
                                    tr_gl_draft_hd.KetGlDraftHd,
                                    tr_gl_draft_hd.StatusGlDraftHd,
                                    tr_gl_draft_hd.NoRef
                                FROM
                                    tr_gl_draft_hd
                                WHERE
                                    tr_gl_draft_hd.NoRef = '$NoRefDraft' AND
                                    tr_gl_draft_hd.TipeTransaksi = 'ASD'
                            ");
$ada_q600 = mysqli_num_rows($q600);

if ($ada_q600 == 0) {
    echo 'No data recorded';
} else {
    while ($data_q600 = mysqli_fetch_assoc($q600)) {
        $IdGlDraftHd = $data_q600['IdGlDraftHd'];
        $TglGlDraftHd  = $data_q600['TglGlDraftHd'];
        $KetGlDraftHd = $data_q600['KetGlDraftHd'];
        $StatusGlDraftHd  = $data_q600['StatusGlDraftHd'];
        $NoRef  = $data_q600['NoRef'];

        if ($StatusGlDraftHd == 'a') {
            $StatusGlDraftHdKata = '<span class="badge badge-secondary text-xs">DRAFT</span>';
        }

?>
        <blockquote class='bg-dark quote-info'>
            <div class='row'>
                <div class='col-sm-3'>Journal No</div>
                <div class='col-sm-1'>:</div>
                <div class='col-sm'><?php echo $IdGlDraftHd; ?></div>
                <div class='col-sm text-right'><?php echo $StatusGlDraftHdKata; ?></div>
            </div>
            <div class='row'>
                <div class='col-sm-3'>Journal Date</div>
                <div class='col-sm-1'>:</div>
                <div class='col-sm'><?php echo datetoindo($TglGlDraftHd); ?></div>
            </div>

            <div class='row form-group'>
                <div class='col-sm-3'>Description</div>
                <div class='col-sm-1'>:</div>
                <div class='col-sm'><?php echo $KetGlDraftHd; ?></div>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $Gt_Dr = 0;
                        $Gt_Cr = 0;
                        $q601 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_draft_dt.IdGlDraftDt,
                                                            tr_gl_draft_dt.KdCoaDetailDraftDt,
                                                            tr_gl_draft_dt.NilaiDraftDt,
                                                            tr_gl_draft_dt.PosisiDraftDt,
                                                            tr_gl_draft_dt.IdProjectDraftDt,
                                                            tr_project.NmProject,
                                                            mscoa4_detail.NmCoaDetail
                                                        FROM
                                                            tr_gl_draft_dt
                                                            JOIN tr_project ON tr_gl_draft_dt.IdProjectDraftDt = tr_project.IdProject
                                                            JOIn mscoa4_detail ON tr_gl_draft_dt.KdCoaDetailDraftDt = mscoa4_detail.KdCoaDetail
                                                        WHERE
                                                            tr_gl_draft_dt.IdGlDraftHd = '$IdGlDraftHd'
                                                        ");
                        while ($data_q601 = mysqli_fetch_assoc($q601)) {
                            $IdGlDraftDt = $data_q601['IdGlDraftDt'];
                            $KdCoaDetailDraftDt = $data_q601['KdCoaDetailDraftDt'];
                            $NmCoaDetail  = $data_q601['NmCoaDetail'];
                            $NilaiDraftDt = $data_q601['NilaiDraftDt'];
                            $PosisiDraftDt = $data_q601['PosisiDraftDt'];
                            $IdProjectDraftDt = $data_q601['IdProjectDraftDt'];
                            $NmProject  = $data_q601['NmProject'];


                            if ($PosisiDraftDt == 'D') {
                                $NilaiDr = $NilaiDraftDt;
                                $NilaiCr = 0;
                            } else {
                                $NilaiDr = 0;
                                $NilaiCr = $NilaiDraftDt;
                            }

                            $Gt_Dr = $Gt_Dr + $NilaiDr;
                            $Gt_Cr = $Gt_Cr + $NilaiCr;

                            echo "
                                    <tr>
                                        <td>$IdGlDraftDt</td>
                                        <td>$KdCoaDetailDraftDt</td>
                                        <td>$NmCoaDetail</td>
                                        <td>$IdProjectDraftDt - $NmProject</td>
                                        <td class='text-right'>" . number_format($NilaiDr, 2, ',', '.') . "</td>
                                        <td class='text-right'>" . number_format($NilaiCr, 2, ',', '.') . "</td>
                                    </tr>
                                ";
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr class="text-warning">
                            <th colspan="4"></th>
                            <th class="text-right"><?php echo  number_format($Gt_Dr, 2, ',', '.'); ?></th>
                            <th class="text-right"><?php echo number_format($Gt_Cr, 2, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </blockquote>
<?php
    }
}
?>

<style>
    blockquote.quote-info {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }

    blockquote.quote-danger {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }
</style>