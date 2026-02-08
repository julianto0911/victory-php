<div class="row">
    <div class="col-sm">
        <?php
        if (!in_array('120_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        } else {
        ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;" id="TableVatInIdAllo">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>References</th>
                            <th>Vendor</th>
                            <th>Npwp</th>
                            <th>Commercial Inv</th>
                            <th>Project</th>
                            <th>Tax Inv No</th>
                            <th>Tax Inv Date</th>
                            <th class="text-right">DPP</th>
                            <th class="text-right">PPN</th>
                            <th class="text-right">%</th>
                            <th>Allocate</th>
                            <th>Status</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_tax_hd.IdTaxHd,
                                                    tr_tax_hd.NoFaktur,
                                                    tr_tax_hd.TglFaktur,
                                                    tr_tax_hd.IdTax,
                                                    tr_tax_hd.NoReferensi,
                                                    tr_tax_hd.NoDoc,
                                                    tr_tax_hd.Amount,
                                                    tr_tax_hd.KeluarMasuk,
                                                    tr_tax_hd.Dpp,
                                                    tr_tax_hd.TaxAllocate,
                                                    tr_tax_hd.StatusTaxHd
                                                FROM
                                                    tr_tax_hd,
                                                    ms_tax
                                                WHERE
                                                    (tr_tax_hd.NoReferensi LIKE 'VUK/INV/%'
                                                        OR tr_tax_hd.NoDoc LIKE 'VUK/IVM/%') AND
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'b' AND
                                                    tr_tax_hd.KeluarMasuk = 'o'
                                            ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdTaxHd = $data_q1['IdTaxHd'];
                            $NoFaktur = $data_q1['NoFaktur'];
                            $TglFaktur = $data_q1['TglFaktur'];
                            $IdTax = $data_q1['IdTax'];
                            $NoReferensi = $data_q1['NoReferensi']; //idpo
                            $ComInv = $data_q1['NoDoc'];
                            $NilaiPpn = $data_q1['Amount'];
                            $KeluarMasuk = $data_q1['KeluarMasuk'];
                            $Dpp  = $data_q1['Dpp'];
                            $TaxAllocate = $data_q1['TaxAllocate'];

                            $StatusTaxHd = $data_q1['StatusTaxHd'];
                            if ($StatusTaxHd == 'a') {
                                $StatusTaxKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                            } else if ($StatusTaxHd == 'b') {
                                $StatusTaxKata = '<i class="fa-solid fa-lock text-warning"></i>  Allocated';
                            }

                            //PECAH NOMOR REFEERNSI
                            $TypeNoRef = substr($NoReferensi, 4, 3);


                            //Material MPO
                            if (strpos($NoReferensi, 'INV') !== false) {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_inv_hd.IdCustomer AS IdSupplier_General,
                                                            ms_customer.NmCustomer AS NmSupplier_General,
                                                            ms_customer.Npwp AS Npwp_General,
                                                            tr_inv_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_inv_hd,
                                                            ms_customer,
                                                            tr_project
                                                        WHERE
                                                            tr_inv_hd.IdCustomer = ms_customer.IdCustomer AND
                                                            tr_inv_hd.IdInvHd  = '$NoReferensi' AND
                                                            tr_inv_hd.IdProject = tr_project.IdProject 
                                                    ");
                            } else if (strpos($NoReferensi, 'IVM') !== false) {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_material_sales_hd.IdCustomer AS IdSupplier_General,
                                                            ms_customer.NmCustomer AS NmSupplier_General,
                                                            ms_customer.Npwp AS Npwp_General,
                                                            tr_material_sales_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General,
                                                            tr_material_sales_hd.IdDraftHd,
                                                            tr_project_setting.PakaiRap
                                                        FROM
                                                            tr_material_sales_hd,
                                                            ms_customer,
                                                            tr_project,
                                                            tr_project_setting
                                                        WHERE
                                                            tr_material_sales_hd.IdCustomer = ms_customer.IdCustomer AND
                                                            tr_material_sales_hd.IdSalesHd  = '$ComInv' AND
                                                            tr_material_sales_hd.IdProject = tr_project.IdProject AND
                                                            tr_material_sales_hd.IdProject = tr_project_setting.IdProject
                                                    ");
                            }



                            //FETCJ DATA
                            $data_q2 = mysqli_fetch_assoc($q2);
                            $IdSupplier_General = $data_q2['IdSupplier_General'];
                            $NmSupplier_General = $data_q2['NmSupplier_General'];
                            $Npwp_General = $data_q2['Npwp_General'];
                            $IdProject_General = $data_q2['IdProject_General'];
                            $NmProject_General = $data_q2['NmProject_General'];
                            $IdDraftHd = $data_q2['IdDraftHd'];
                            $PakaiRap = $data_q2['PakaiRap'];

                            $PersenPpn = ($NilaiPpn / $Dpp) * 100;




                        ?>
                            <tr>
                                <td scope="row">
                                    <?php echo $IdTaxHd; ?>
                                </td>
                                <td><?php echo $NoReferensi; ?></td>
                                <td><?php echo $IdSupplier_General . ' - ' . $NmSupplier_General; ?></td>
                                <td><?php echo $Npwp_General; ?></td>
                                <td><?php echo $ComInv; ?></td>
                                <td><?php echo $IdProject_General . ' - ' . $NmProject_General; ?></td>

                                <td><?php echo $NoFaktur; ?></td>
                                <td>
                                    <quote hidden><?php echo $TglFaktur; ?></quote>
                                    <?php echo datetoindo($TglFaktur); ?>
                                </td>
                                <td class="text-right"><?php echo number_format($Dpp, 2); ?></td>
                                <td class="text-right"><?php echo number_format($NilaiPpn, 2); ?></td>
                                <td class="text-right"><?php echo number_format($PersenPpn); ?></td>
                                <td><?php echo $TaxAllocate; ?></td>
                                <td><?php echo $StatusTaxKata; ?></td>
                                <td>
                                    <?php
                                    if (strpos($NoReferensi, 'INV') !== false) {
                                        echo '<a href="media?page=d252&' . ("detail_1=" . $NoReferensi . "&detail_2=TaxVat&detail_5=2") . '" class="btn btn-outline-danger btn-xs" target="WindowTax"><i class="fa-solid fa-paper-plane"></i></a>';
                                    } else  if (strpos($NoReferensi, 'IVM') !== false) {
                                        echo '<a href="media?page=J501&' . ("detail_1=" . $IdDraftHd . "&detail_2=5&detail_3=" . $PakaiRap) . '" class="btn btn-outline-danger btn-xs" target="WindowTax"><i class="fa-solid fa-paper-plane"></i></a>';
                                    }

                                    ?>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<script>
    $(function() {
        $('#TableVatInIdAllo').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 10,
            "order": [
                [0, "desc"],
            ],
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableVatInIdAllo_wrapper .col-md-6:eq(0)');
    });
</script>