<div class="card">
    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableRekonId">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Periode</th>
                    <th>Bank</th>
                    <th>Account No</th>
                    <th>Bank Desc</th>
                    <th class="text-right">Opening Balance</th>
                    <th class="text-right">Movement</th>
                    <th class="text-right">Closing Balance</th>
                    <th class="">Status</th>
                    <th class="text-center"></th>
                </tr>
            </thead>

            <tbody>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_rekon_hd.IdTrRekonHd,
                                                    tr_rekon_hd.Periode,
                                                    tr_rekon_hd.StatusRekonHd,
                                                    tr_rekon_hd.NilaiSaldoAwal,
                                                    tr_rekon_hd.NilaiSaldoAkhir,
                                                    ms_bank.NmMsBank,
                                                    ms_bank.NoRekening,
                                                    ms_bank.KetMsBank
                                                FROM
                                                    tr_rekon_hd,
                                                    ms_bank
                                                WHERE
                                                    tr_rekon_hd.IdMsBank = ms_bank.IdMsBank
                                                ORDER BY
                                                    tr_rekon_hd.Periode DESC
                                            ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdTrRekonHd = $data_q1['IdTrRekonHd'];
                    $Periode = $data_q1['Periode'];

                    $NmBank = $data_q1['NmMsBank'];
                    $NoRekening = $data_q1['NoRekening'];
                    $KetMsBank = $data_q1['KetMsBank'];

                    $NilaiSaldoAwal = $data_q1['NilaiSaldoAwal'];
                    $NilaiSaldoAkhir = $data_q1['NilaiSaldoAkhir'];
                    $NilaiMove = $NilaiSaldoAwal - $NilaiSaldoAkhir;


                    $StatusRekonHd = $data_q1['StatusRekonHd'];
                    if ($StatusRekonHd == 'a') {
                        $StatusRekonHdKata = '<i class="fa-solid fa-lock-open text-info"></i> Open';
                    } else if ($StatusRekonHd == 'b') {
                        $StatusRekonHdKata = '<i class="fa-solid fa-lock-open text-warning"></i>  Processing';
                    } else if ($StatusRekonHd == 'c') {
                        $StatusRekonHdKata = '<i class="fa-solid fa-lock text-danger"></i>   Completed';
                    }


                ?>
                    <tr>
                        <td><?php echo $IdTrRekonHd; ?></td>
                        <td><?php echo $Periode; ?></td>
                        <td><?php echo $NmBank; ?></td>
                        <td><?php echo $NoRekening; ?></td>
                        <td><?php echo $KetMsBank; ?></td>
                        <td class="text-right"><?php echo number_format($NilaiSaldoAwal, 2, ',', '.'); ?></td>
                        <td class="text-right"><?php echo number_format($NilaiMove, 2, ',', '.'); ?></td>
                        <td class="text-right"><?php echo number_format($NilaiSaldoAkhir, 2, ',', '.'); ?></td>
                        <td><?php echo $StatusRekonHdKata; ?></td>
                        <td class="text-center">
                            <a href="media?page=d254&<?php echo ('detail_1=' . $IdTrRekonHd . '&detail_2=1'); ?>" class="btn btn-info btn-xs" target="View_d254">View</a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>

        </table>
    </div>
</div>

<!-- table properties -->
<script>
    $(function() {
        $('#TableRekonId').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "pageLength": 10,
            "order": [
                [8, "desc"],
                [1, "asc"]
            ],
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableRekonId_wrapper .col-md-6:eq(0)');
    });
</script>