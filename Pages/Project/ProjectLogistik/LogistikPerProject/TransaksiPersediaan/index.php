<?php
if (!in_array('158_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <table class="table table-sm table-hover" style="width: 100%;" id="TablePersediaan">
        <thead>
            <tr>
                <th>Draft ID</th>
                <th>Doc No</th>
                <th>Date</th>
                <th>Transaction Type</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Status</th>
                <th class="text-right"></th>
            </tr>
        </thead>

        <tbody>
            <?php
            $q500 = mysqli_query($koneksi, "SELECT
                                            tr_persediaan_hd.IdHd,
                                            tr_persediaan_hd.PersDateHd,
                                            tr_persediaan_hd.IdPersHd,
                                            ms_logistik_setting.NmLogSet,
                                            tr_persediaan_hd.KetPersHd,
                                            tr_persediaan_hd.TotalAmount,
                                            tr_persediaan_hd.StatusPersHd
                                        FROM
                                            tr_persediaan_hd
                                            JOIN ms_logistik_setting ON tr_persediaan_hd.IdLogSet = ms_logistik_setting.IdLogSet
                                        WHERE
                                            tr_persediaan_hd.IdProject = '$IdProject'
                                    ");
            while ($data_q500 = mysqli_fetch_assoc($q500)) {
                $IdHd = $data_q500['IdHd'];
                $PersDateHd = $data_q500['PersDateHd'];
                $IdPersHd = $data_q500['IdPersHd'];
                $NmLogSet = $data_q500['NmLogSet'];
                $KetPersHd = $data_q500['KetPersHd'];
                $TotalAmount = $data_q500['TotalAmount'];

                $StatusPersHd  = $data_q500['StatusPersHd'];
                if ($StatusPersHd == 'a') {
                    $StatusPersHdKata = 'Open';
                } else if ($StatusPersHd == 'b') {
                    $StatusPersHdKata = 'Submitted';
                } else if ($StatusPersHd == 'c') {
                    $StatusPersHdKata = 'Posted';
                } else if ($StatusPersHd == 'd') {
                    $StatusPersHdKata = 'Voided';
                }

                echo "
                    <tr>
                        <td>$IdHd</td>
                        <td>$IdPersHd</td>
                        <td>" . datetoindo($PersDateHd) . "</td>
                        <td>$NmLogSet</td>
                        <td>$KetPersHd</td>
                        <td>" . number_format($TotalAmount) . "</td>
                        <td>$StatusPersHdKata</td>
                        <td class='text-right'>
                            <a href='media?page=c236&" . ('detail_1=' . $IdProject . '&detail_2=5&detail_3=' . $IdHd) . "' class='btn btn-info btn-solid btn-xs' target='_new'>Detail</a>
                        </td>
                    </tr>
                ";
            }
            ?>
        </tbody>
    </table>

    <!-- table properties -->
    <script>
        $(function() {
            $('#TablePersediaan').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script>
<?php
}
?>