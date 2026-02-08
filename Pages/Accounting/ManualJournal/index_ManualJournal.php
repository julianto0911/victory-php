<table class="table table-sm table-hover" style="width: 100%;" id="TableGlId">
    <thead>
        <tr>
            <th>Journal ID</th>
            <th>Description</th>
            <th>Date</th>
            <th>Reference No</th>
            <th class="text-right">Total</th>
            <th>Status</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $q1 = mysqli_query($koneksi, "SELECT
                                            tr_gl_hd.IdGlHd,
                                            tr_gl_hd.TglGlHd,
                                            tr_gl_hd.NoRef,
                                            tr_gl_hd.KetGlHd,
                                            tr_gl_hd.StatusGlHd,
                                            tr_gl_hd.LastUpdateBy,
                                            tr_gl_hd.PostBy
                                        FROM
                                            tr_gl_hd
                                        WHERE
                                            tr_gl_hd.AutoJurnal = 'n'
                                    ");

        while ($data_q1 = mysqli_fetch_assoc($q1)) {
            $IdGlHd = $data_q1['IdGlHd'];
            $TglGlHd = $data_q1['TglGlHd'];
            $NoRef = $data_q1['NoRef'];
            $KetGlHd = $data_q1['KetGlHd'];
            $StatusGlHd = $data_q1['StatusGlHd'];

            $LastUpdateBy = $data_q1['LastUpdateBy'];
            $PostBy = $data_q1['PostBy'];

            if ($StatusGlHd == 'a') {
                $StatusGlHdKata = '<i class="fa-solid fa-lock-open text-info"></i> Open By ' . $LastUpdateBy;
            } else if ($StatusGlHd == 'b') {
                $StatusGlHdKata = '<i class="fa-solid fa-lock-open text-warning"></i>  Saved By ' . $LastUpdateBy;
            } else if ($StatusGlHd == 'c') {
                $StatusGlHdKata = '<i class="fa-solid fa-lock text-danger"></i>   Posted By ' . $PostBy;
            }

            //mengambil total journal
            $q2 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_gl_dt.NilaiDt) AS Total 
                                        FROM
                                            tr_gl_dt
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            Posisi = 'D'
                                                ");
            $data_q2 = mysqli_fetch_assoc($q2);
            $Total = $data_q2['Total'];


        ?>
            <tr>
                <td scope="row"><?php echo $IdGlHd; ?></td>
                <td><?php echo ucfirst($KetGlHd); ?></td>
                <td><?php echo DateToIndo($TglGlHd); ?></td>
                <td><?php echo $NoRef; ?></td>
                <td class="text-right"><?php echo number_format($Total, 2, ',', '.'); ?></td>
                <td><?php echo $StatusGlHdKata; ?></td>
                <td>
                    <div class="row">
                        <a href="media?page=k102&<?php echo ('detail_1=' . $TabWindow . '&detail_2=' . $IdGlHd); ?>" class="btn btn-info btn-solid col-sm btn-xs">View</a>
                        <?php
                        if ($StatusGlHd != 'a') {
                        ?>
                            <a href="Pages/Accounting/ManualJournal/Report/JournalReport?<?php echo ('detail_1=' . $IdGlHd . '&detail_2=' . $TglGlHd); ?>" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_blank">Report</a>
                        <?php
                        }
                        ?>
                    </div>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>

<script>
    $(function() {
        $('#TableGlId').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [5, "desc"],
            "language": {
                "decimal": ",",
                "thousands": "."
            }
        });
    });
</script>