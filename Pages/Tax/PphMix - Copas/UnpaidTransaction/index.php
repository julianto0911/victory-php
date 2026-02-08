<div class="row">
    <div class="col-sm">
        <?php
        if (!in_array('120_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        } else {
        ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;" id="TableVatInId">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Reference</th>
                            <th>Vendor</th>
                            <th>Npwp/Nik</th>
                            <th>Commercial Inv</th>
                            <th>Project</th>
                            <th>Tax Desc</th>
                            <th class="text-right">DPP</th>
                            <th class="text-right">PPh</th>
                            <th class="text-right">%</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        /*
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
                                                    tr_tax_hd.StatusTaxHd,
                                                    ms_tax.KetTax
                                                FROM
                                                    tr_tax_hd,
                                                    ms_tax,
                                                    tr_finance_invtagihan,
                                                    tr_ncb_dt,
                                                    tr_ncb_payment
                                                WHERE
                                                    tr_tax_hd.NoReferensi  like 'VUK/MPO/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPH' AND
                                                    tr_tax_hd.TglFaktur >= '2024-11-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'a' AND
                                                    tr_finance_invtagihan.IdTransaksi = tr_tax_hd.NoReferensi AND
                                                    tr_finance_invtagihan.InvNo = tr_tax_hd.NoDoc AND
                                                    tr_finance_invtagihan.StatusFinInvTag = 'c' AND
                                                    tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag AND
                                                    tr_ncb_payment.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                    tr_ncb_payment.StatusNcbPayment = 'a'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/MVB/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPH' AND
                                                    tr_tax_hd.TglFaktur >= '2024-11-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'a' AND
                                                    tr_finance_invtagihan.IdTransaksi = tr_tax_hd.NoReferensi AND
                                                    tr_finance_invtagihan.InvNo = tr_tax_hd.NoDoc AND
                                                    tr_finance_invtagihan.StatusFinInvTag = 'c' AND
                                                    tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag AND
                                                    tr_ncb_payment.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                    tr_ncb_payment.StatusNcbPayment = 'a'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/SPS/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPH' AND
                                                    tr_tax_hd.TglFaktur >= '2024-11-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'a' AND
                                                    tr_finance_invtagihan.IdTransaksi = tr_tax_hd.NoReferensi AND
                                                    tr_finance_invtagihan.InvNo = tr_tax_hd.NoDoc AND
                                                    tr_finance_invtagihan.StatusFinInvTag = 'c' AND
                                                    tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag AND
                                                    tr_ncb_payment.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                    tr_ncb_payment.StatusNcbPayment = 'a'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/SPU/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPH' AND
                                                    tr_tax_hd.TglFaktur >= '2024-11-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'a' AND
                                                    tr_finance_invtagihan.IdTransaksi = tr_tax_hd.NoReferensi AND
                                                    tr_finance_invtagihan.InvNo = tr_tax_hd.NoDoc AND
                                                    tr_finance_invtagihan.StatusFinInvTag = 'c' AND
                                                    tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag AND
                                                    tr_ncb_payment.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                    tr_ncb_payment.StatusNcbPayment = 'a'
                                            ");
                        */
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
                                                    tr_tax_hd.StatusTaxHd,
                                                    ms_tax.KetTax,
                                                    tr_ncb_dt.IdNcbHd
                                                FROM
                                                    tr_tax_hd,
                                                    ms_tax,
                                                    tr_finance_invtagihan,
                                                    tr_ncb_dt
                                                WHERE
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPH' AND
                                                    tr_tax_hd.TglFaktur >= '2024-11-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'a' AND
                                                    tr_finance_invtagihan.IdTransaksi = tr_tax_hd.NoReferensi AND
                                                    tr_finance_invtagihan.InvNo = tr_tax_hd.NoDoc AND
                                                    tr_finance_invtagihan.StatusFinInvTag = 'c' AND
                                                    tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag 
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
                            $KetTax = $data_q1['KetTax'];
                            $IdNcbHd =  $data_q1['IdNcbHd'];

                            $StatusTaxHd = $data_q1['StatusTaxHd'];
                            if ($StatusTaxHd == 'a') {
                                $StatusTaxKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                            } else if ($StatusTaxHd == 'b') {
                                $StatusTaxKata = '<i class="fa-solid fa-lock text-warning"></i>  Allocated';
                            }

                            //PECAH NOMOR REFEERNSI
                            $TypeNoRef = substr($NoReferensi, 4, 3);


                            //Material MPO
                            if ($TypeNoRef == 'MPO') {
                                $TypeAsalTrans = '2000';

                                $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_po_hd.IdSupplier AS IdSupplier_General,
                                                            ms_supplier.NmSupplier AS NmSupplier_General,
                                                            ms_supplier.Npwp AS Npwp_General,
                                                            tr_po_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_po_hd,
                                                            ms_supplier,
                                                            tr_project
                                                        WHERE
                                                            tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_po_hd.IdPoHd = '$NoReferensi' AND
                                                            tr_po_hd.IdProject = tr_project.IdProject 
                                                    ");
                            }

                            //Manual Bills
                            else if ($TypeNoRef == 'MVB') {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_manualbill.IdSupplier AS IdSupplier_General,
                                                            ms_supplier.NmSupplier AS NmSupplier_General,
                                                            ms_supplier.Npwp AS Npwp_General,
                                                            tr_manualbill.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_manualbill,
                                                            ms_supplier,
                                                            tr_project
                                                        WHERE
                                                            tr_manualbill.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_manualbill.IdMvb  = '$NoReferensi' AND
                                                            tr_manualbill.IdProject = tr_project.IdProject 
                                                    ");
                            }


                            //3000 subkon
                            else if ($TypeNoRef == 'SPS') {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_subkon_hd.IdSupplier AS IdSupplier_General,
                                                            ms_supplier.NmSupplier AS NmSupplier_General,
                                                            ms_supplier.Npwp AS Npwp_General,
                                                            tr_spk_subkon_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_spk_subkon_hd,
                                                            ms_supplier,
                                                            tr_project
                                                        WHERE
                                                            tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_spk_subkon_hd.IdSpkSubkonHd  = '$NoReferensi' AND
                                                            tr_spk_subkon_hd.IdProject = tr_project.IdProject 
                                                    ");
                            }

                            //4000 Mandor
                            else if ($TypeNoRef == 'SPU') {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_upah_hd.IdMandor AS IdSupplier_General,
                                                            ms_mandor.NmMandor AS NmSupplier_General,
                                                            ms_mandor.NoIdPengenal AS Npwp_General,
                                                            tr_spk_upah_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_spk_upah_hd,
                                                            ms_mandor,
                                                            tr_project
                                                        WHERE
                                                            tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                                            tr_spk_upah_hd.IdSpkUpahHd  = '$NoReferensi' AND
                                                            tr_spk_upah_hd.IdProject = tr_project.IdProject 
                                                    ");
                            }

                            //5000 Maintain
                            else if ($TypeNoRef == 'SMA') {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_maintainalat_hd.IdSupplier AS IdSupplier_General,
                                                                ms_supplier.NmSupplier AS NmSupplier_General,
                                                                ms_supplier.Npwp AS Npwp_General,
                                                                tr_spk_maintainalat_hd.IdProject AS IdProject_General,
                                                                tr_project.NmProject AS NmProject_General
                                                            FROM
                                                                tr_spk_maintainalat_hd,
                                                                ms_supplier,
                                                                tr_project
                                                            WHERE
                                                                tr_spk_maintainalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                tr_spk_maintainalat_hd.IdSpkMainAlatHd = '$NoReferensi' AND
                                                                tr_spk_maintainalat_hd.IdProject = tr_project.IdProject 
                                                        ");
                            }

                            //5000 Beli 
                            else if ($TypeNoRef == 'SBA') {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_alatbeli_hd.IdSupplier AS IdSupplier_General,
                                                                ms_supplier.NmSupplier AS NmSupplier_General,
                                                                ms_supplier.Npwp AS Npwp_General,
                                                                tr_spk_alatbeli_hd.IdProject AS IdProject_General,
                                                                tr_project.NmProject AS NmProject_General
                                                            FROM
                                                                tr_spk_alatbeli_hd,
                                                                ms_supplier,
                                                                tr_project
                                                            WHERE
                                                                tr_spk_alatbeli_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                tr_spk_alatbeli_hd.IdSpkAlatbeliHd  = '$NoReferensi' AND
                                                                tr_spk_alatbeli_hd.IdProject = tr_project.IdProject 
                                                        ");
                            }

                            //5000 sewa
                            else if ($TypeNoRef == 'SSA') {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_finalsewaalat_hd.IdSupplier AS IdSupplier_General,
                                                                ms_supplier.NmSupplier AS NmSupplier_General,
                                                                ms_supplier.Npwp AS Npwp_General,
                                                                tr_spk_finalsewaalat_hd.IdProject AS IdProject_General,
                                                                tr_project.NmProject AS NmProject_General
                                                            FROM
                                                                tr_spk_finalsewaalat_hd,
                                                                ms_supplier,
                                                                tr_project
                                                            WHERE
                                                                tr_spk_finalsewaalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '$NoReferensi' AND
                                                                tr_spk_finalsewaalat_hd.IdProject = tr_project.IdProject 
                                                        ");
                            }


                            //FETCH DATA
                            $data_q2 = mysqli_fetch_assoc($q2);
                            $IdSupplier_General = $data_q2['IdSupplier_General'];
                            $NmSupplier_General = $data_q2['NmSupplier_General'];
                            $Npwp_General = $data_q2['Npwp_General'];
                            $IdProject_General = $data_q2['IdProject_General'];
                            $NmProject_General = $data_q2['NmProject_General'];

                            $PersenPpn = ($NilaiPpn / $Dpp) * 100;

                            if ($KeluarMasuk == 'i') {
                                $KeluarMasukKata = '<i class="fa-solid fa-bookmark text-success"></i>';
                            } else if ($KeluarMasuk == 'o') {
                                $KeluarMasukKata = '<i class="fa-solid fa-bookmark text-danger"></i>';
                            }

                            //hanya tampilkan yang belum dibayar saja
                            $q3 = mysqli_query($koneksi, "SELECT
                                                            IdNcbPayment
                                                        FROM
                                                            tr_ncb_payment
                                                        WHERE
                                                            IdNcbHd = '$IdNcbHd' AND
                                                            StatusNcbPayment = 'b'
                                                        ");
                            $SudahDibayar = mysqli_num_rows($q3);

                            if ($SudahDibayar == 0) {
                        ?>
                                <tr>
                                    <td scope="row">
                                        <?php echo $KeluarMasukKata; ?> <?php echo $IdTaxHd; ?>
                                    </td>
                                    <td><?php echo $NoReferensi; ?></td>
                                    <td><?php echo $IdSupplier_General . ' - ' . $NmSupplier_General; ?></td>
                                    <td><?php echo $Npwp_General; ?></td>
                                    <td><?php echo $ComInv; ?></td>
                                    <td><?php echo $IdProject_General . ' - ' . $NmProject_General; ?></td>
                                    <td><?php echo $KetTax; ?></td>
                                    <td class="text-right"><?php echo number_format($Dpp, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($NilaiPpn, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($PersenPpn); ?></td>
                                    <td class="text-right">
                                        <?php
                                        if ($TypeNoRef == 'MPO') {
                                            echo '<a href="media?page=J201&' . ("detail_1=" . $IdProject_General . "&detail_2=" . $NoReferensi . "&detail_3=Tax&detail_4=0&detail_5=2") . '" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>';
                                        } else if ($TypeNoRef == 'MVB') {
                                            echo '<a href="media?page=d241&' . ("detail_1=2&detail_2=" . $NoReferensi . "&detail_3=Tax") . '" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>';
                                        } else if ($TypeNoRef == 'SPS') {
                                            echo '<a href="media?page=s301&' . ("detail_1=" . $IdProject_General . "&detail_2=" . $NoReferensi . "&detail_3=Tax&detail_4=0&detail_5=2") . '" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>';
                                        } else if ($TypeNoRef == 'SPU') {
                                            echo '<a href="media?page=c268&' . ("detail_1=" . $IdProject_General . "&detail_2=" . $NoReferensi . "&detail_3=Tax&detail_4=0&detail_5=2&detail_6=pph") . '" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>';
                                        } else if ($TypeNoRef == 'SBA') {
                                            echo '<a href="media?page=c297&' . ("detail_1=" . $NoReferensi . "&detail_2=" . $IdProject_General . "&detail_3=Tax&detail_4=0&detail_5=2&detail_6=pph") . '" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>';
                                        } else if ($TypeNoRef == 'SSA') {
                                            echo '<a href="media?page=C287&' . ("detail_1=" . $NoReferensi . "&detail_2=" . $IdProject_General . "&detail_3=Tax&detail_4=0&detail_5=2&detail_6=pph") . '" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>';
                                        } else if ($TypeNoRef == 'SMA') {
                                            echo '<a href="media?page=c293&' . ("detail_1=" . $NoReferensi . "&detail_2=" . $IdProject_General . "&detail_3=Tax&detail_4=0&detail_5=2&detail_6=pph") . '" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                        <?php
                            }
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
        $('#TableVatInId').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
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
        }).buttons().container().appendTo('#TableVatInId_wrapper .col-md-6:eq(0)');
    });
</script>