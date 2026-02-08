<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;" id="PpnTableId">
            <thead>
                <tr>
                    <th>Transaction No</th>
                    <th>Create Date</th>
                    <th>Tax Periode</th>
                    <th>Description</th>
                    <th>Note</th>
                    <th class="text-right">Total DPP</th>
                    <th class="text-right">Total Tax</th>
                    <th class="text-center">Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_tax_vat_hd.IdTaxVatHd,
                                                    tr_tax_vat_hd.TglTaxVatHd,
                                                    tr_tax_vat_hd.TaxPeriode,
                                                    tr_tax_vat_hd.StatusTaxVatHd,
                                                    tr_tax_vat_hd.SelisihDpp,
                                                    tr_tax_vat_hd.SelisihPpn,
                                                    tr_tax_vat_hd.LastUpdateBy
                                                FROM
                                                    tr_tax_vat_hd
                                                WHERE
                                                    tr_tax_vat_hd.TglTaxVatHd >= '2025-01-01'
                                                ORDER BY
                                                    tr_tax_vat_hd.TaxPeriode
                                            ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdTaxPphHd = $data_q1['IdTaxVatHd'];
                    $TglTaxPphHd = $data_q1['TglTaxVatHd'];
                    $TaxPeriode  = $data_q1['TaxPeriode'];
                    $StatusTaxPphHd = $data_q1['StatusTaxVatHd'];

                    $TotalDpp_Cek = $data_q1['SelisihDpp'];
                    $TotalPajak_Cek = $data_q1['SelisihPpn'];

                    $LastUpdateBy = $data_q1['LastUpdateBy'];

                    if ($TotalDpp_Cek < 0) {
                        $TotalDpp = 0 - $TotalDpp_Cek;
                    } else if ($TotalDpp_Cek >= 0) {
                        $TotalDpp = $TotalDpp_Cek;
                    }

                    if ($TotalPajak_Cek < 0) {
                        $TotalPajak = 0 - $TotalPajak_Cek;
                    } else  if ($TotalPajak_Cek >= 0) {
                        $TotalPajak = $TotalPajak_Cek;
                    }

                    if ($TotalPajak_Cek < 0) {
                        $KetPajak = 'Kurang Bayar';
                    } else if ($TotalPajak_Cek > 0) {
                        $KetPajak = 'Lebih Bayar';
                    }


                    if ($StatusTaxPphHd == 'a') {
                        $StatusTaxPphHdKata = '<i class="fa-solid fa-lock-open text-info"></i> Open By ' . $LastUpdateBy;
                    } else if ($StatusTaxPphHd == 'b') {
                        $StatusTaxPphHdKata = '<i class="fa-solid fa-lock text-warning"></i> Saved By ' . $LastUpdateBy;
                    } else if ($StatusTaxPphHd == 'c') {
                        $StatusTaxPphHdKata = '<i class="fa-solid fa-lock text-purple"></i>  Waiting For Payment ';
                    } else if ($StatusTaxPphHd == 'd') {
                        $StatusTaxPphHdKata = '<i class="fa-solid fa-lock text-success"></i>   waiting for finalize';
                    } else if ($StatusTaxPphHd == 'e') {
                        $StatusTaxPphHdKata = '<i class="fa-solid fa-lock text-danger"></i>    Completed ';
                    }


                ?>
                    <tr>
                        <td><?php echo $IdTaxPphHd; ?></td>
                        <td><?php echo datetoindo($TglTaxPphHd); ?></td>
                        <td><?php echo $TaxPeriode; ?></td>
                        <td>
                            <?php
                            if ($StatusTaxPphHd != 'a') {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_tax_hd.IdTax As IdPphSatuan,
                                                                    ms_tax.KetTax
                                                                FROM
                                                                    tr_tax_hd,
                                                                    ms_tax
                                                                WHERE
                                                                    tr_tax_hd.IdTaxPphHd = '$IdTaxPphHd' AND
                                                                    tr_tax_hd.IdTax = ms_tax.IdTax
                                                                GROUP BY
                                                                    tr_tax_hd.IdTax
                                                            ");

                                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                    $IdPphSatuan = $data_q2['IdPphSatuan'];
                                    $KetTax = $data_q2['KetTax'];

                                    echo $KetTax . '<br>';
                                }
                            }
                            ?>
                        </td>
                        <td><?php echo $KetPajak; ?></td>
                        <td class="text-right"><?php echo number_format($TotalDpp, 2, ',', '.'); ?></td>
                        <td class="text-right"><?php echo number_format($TotalPajak, 2, ',', '.'); ?></td>
                        <td class="text-center"><?php echo $StatusTaxPphHdKata; ?></td>
                        <td>
                            <a href="media?page=f402&<?php echo ('detail_1=2&detail_2=' . $IdTaxPphHd); ?>" class="btn btn-outline-warning btn-xs col-sm">View</a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>

        </table>

        <!-- table properties complete -->
        <script>
            $(function() {
                $('#PpnTableId').DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": false,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [2, "desc"],
                    "language": {
                        "decimal": ",",
                        "thousands": "."
                    },
                    "buttons": ["copy", "csv", "excel", "pdf", "print"]
                }).buttons().container().appendTo('#TransaksiId_wrapper .col-md-6:eq(0)');
            });
        </script>
    </div>
</div>