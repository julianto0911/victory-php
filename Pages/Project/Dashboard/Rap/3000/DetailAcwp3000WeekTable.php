<table class="table table-sm table-hover" id="TableId3000" style="width: 100%;">
    <thead>
        <tr>
            <th>Document</th>
            <th>Vendor</th>
            <th class="text-center">SPK Details</th>
            <th class="text-center">Payment Detail</th>
            <th class="text-center">Channel</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php
        //===========================> BANTU
        $Gt_NilaiBantu3000 = 0;
        $q0 = mysqli_query($koneksi, "SELECT
                                        tr_budget_bantu.IdBudgetBantu AS IdBudgetBantu_3000,
                                        tr_budget_bantu.KdMsCoaProjectDt AS KdCoaBantu_3000,
                                        tr_budget_bantu.Keterangan AS KetBantu_3000,
                                        ms_coa_project_dt.nMMsCoaProjectDt AS NmCoaBantu_3000,
                                        tr_budget_bantu.Amount AS AmountBantu_3000
                                    FROM
                                        tr_budget_bantu
                                        JOIN ms_coa_project_dt ON tr_budget_bantu.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                    WHERE
                                        tr_budget_bantu.IdProject = '$IdProjectIndex' AND
                                        tr_budget_bantu.KdMsCoaProjectHd = '3' 
                                    ");
        while ($data_q0 = mysqli_fetch_assoc($q0)) {
            $IdBudgetBantu_3000 = $data_q0['IdBudgetBantu_3000'];
            $KdCoaBantu_3000 = $data_q0['KdCoaBantu_3000'];
            $NmCoaBantu_3000 = $data_q0['NmCoaBantu_3000'];
            $KetBantu_3000 = $data_q0['KetBantu_3000'];
            $Channel = 'SYS';
            $AmountBantu_3000 = $data_q0['AmountBantu_3000'];

        ?>
            <tr>
                <td><?php echo $IdBudgetBantu_3000; ?></td>
                <td>Unsystem</td>
                <td>
                    <table class="table-sm " style="width: 100%;">
                        <?php
                        echo '<tr class="border-0">';
                        echo '<td class="border-0 col-sm-2">-</td>';
                        echo '<td class="border-0 col-sm-5">' . $KetBantu_3000 . '</td>';
                        echo '<td class="border-0 col-sm-2">' . $KdCoaBantu_3000 . '</td>';
                        echo '<td class="border-0 col-sm-3">' . $NmCoaBantu_3000 . '</td>';
                        echo '</tr>';
                        ?>
                    </table>
                </td>
                <td></td>
                <td class="text-center"><?php echo $Channel; ?></td>
                <td class="text-right"><?php echo number_format($AmountBantu_3000); ?></td>
            </tr>
        <?php
            $Gt_NilaiBantu3000 = $Gt_NilaiBantu3000 + $AmountBantu_3000;
        }



        //===========================> SPS
        $Gt_3000SPS = 0;
        $q1 = mysqli_query($koneksi, "SELECT
                                            tr_subkon_payment.IdSpkSubkonHd AS IdSpkSubkonHd_SPS,
                                            ms_supplier.NmSupplier AS NmSupplier_SPS
                                        FROM
                                            tr_subkon_payment
                                            JOIN tr_ncb_payment ON tr_subkon_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                            JOIN tr_spk_subkon_hd ON tr_subkon_payment.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd
                                            JOIN ms_supplier ON tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier
                                        WHERE
                                            tr_subkon_payment.StatusSubPay = 'd' AND
                                            tr_spk_subkon_hd.IdProject = '$IdProjectIndex' AND
                                            tr_ncb_payment.StatusNcbPayment = 'b'
                                        GROUP BY
                                            tr_subkon_payment.IdSpkSubkonHd
                                    ");

        while ($data_q1 = mysqli_fetch_assoc($q1)) {
            $IdSpkSubkonHd_SPS = $data_q1['IdSpkSubkonHd_SPS'];
            $NmSupplier_SPS = $data_q1['NmSupplier_SPS'];
            $Channel = 'SPS';

        ?>
            <tr>
                <td><?php echo $IdSpkSubkonHd_SPS; ?></td>
                <td><?php echo $NmSupplier_SPS; ?></td>
                <td class="text-left">
                    <table class="table-sm " style="width: 100%;">
                        <?php
                        //Isi spk detail
                        $q12 = mysqli_query($koneksi, "SELECT	
                                                            tr_spk_subkon_dt.TypePekerjaan AS TypePekerjaan_SPS,
                                                            tr_spk_subkon_dt.NmPekerjaanSubkonDt AS NmPekerjaanSubkonDt_SPS,
                                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt AS KdCoa_SPS,
                                                            ms_coa_project_dt.NmMsCoaProjectDt AS NmCoa_SPS
                                                        FROM	
                                                            tr_spk_subkon_dt
                                                            JOIN ms_coa_project_dt ON tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                        WHERE	
                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '$IdSpkSubkonHd_SPS'
                                                        ORDER BY
                                                            tr_spk_subkon_dt.TypePekerjaan
                                                    ");

                        while ($data_q12 = mysqli_fetch_assoc($q12)) {
                            $TypePekerjaan_SPS = $data_q12['TypePekerjaan_SPS'];
                            $NmPekerjaanSubkonDt_SPS = $data_q12['NmPekerjaanSubkonDt_SPS'];
                            $KdCoa_SPS = $data_q12['KdCoa_SPS'];
                            $NmCoa_SPS  = $data_q12['NmCoa_SPS'];

                            echo '<tr class="border-0">';
                            echo '<td class="border-0 col-sm-2">' . $TypePekerjaan_SPS . '</td>';
                            echo '<td class="border-0 col-sm-5">' . $NmPekerjaanSubkonDt_SPS . '</td>';
                            echo '<td class="border-0 col-sm-2">' . $KdCoa_SPS . '</td>';
                            echo '<td class="border-0 col-sm-3">' . $NmCoa_SPS . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </table>
                </td>
                <td class="text-left">
                    <table class="table-sm border-0" style="width: 100%;">
                        <?php
                        $TotalPaidQ11 = 0;
                        $q11 = mysqli_query($koneksi, "SELECT
                                                            tr_ncb_payment.TglBayar AS TglBayar_SPS,
                                                            tr_subkon_payment.DppTagihan AS DppTagihan_SPS,
                                                            tr_subkon_payment.DppAdvPayment AS DppAdvPayment_SPS,
                                                            tr_subkon_payment.DppRetensi AS DppRetensi_SPS
                                                        FROM
                                                            tr_ncb_payment
                                                            JOIN tr_subkon_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_subkon_payment.NoReffBayar
                                                        WHERE
                                                            tr_subkon_payment.IdSpkSubkonHd = '$IdSpkSubkonHd_SPS' AND
                                                            tr_ncb_payment.StatusNcbPayment = 'b'
                                                    ");
                        while ($data_q11 = mysqli_fetch_assoc($q11)) {
                            $TglBayar_SPS = $data_q11['TglBayar_SPS'];
                            $DppTagihan_SPS = $data_q11['DppTagihan_SPS'];
                            $DppAdvPayment_SPS = $data_q11['DppAdvPayment_SPS'];
                            $DppRetensi_SPS = $data_q11['DppRetensi_SPS'];

                            $DppPaid_SPS = $DppTagihan_SPS + $DppAdvPayment_SPS + $DppRetensi_SPS;
                            $TotalPaidQ11 = $TotalPaidQ11 + $DppPaid_SPS;

                            echo '<tr class="border-0">';
                            echo '<td class="border-0 col-sm-6">' . DateTigaDigit($TglBayar_SPS) . '</td>';
                            echo '<td class="border-0 col-sm-6 text-right">' . number_format($DppPaid_SPS) . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </table>
                </td>
                <td class="text-center"><?php echo $Channel; ?></td>
                <td class="text-right"><?php echo number_format($TotalPaidQ11); ?></td>
            </tr>
        <?php
            $Gt_3000SPS = $Gt_3000SPS + $TotalPaidQ11;
        }



        //===========================> MVB
        $Gt_3000MVB = 0;
        $q3 = mysqli_query($koneksi, "SELECT
                                            tr_manualbill_dt.IdMvb AS IdMvb_MVB3,
                                            ms_supplier.NmSupplier AS NmSupplier_MVB3
                                        FROM
                                            tr_manualbill
                                            JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                            JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                            JOIN tr_ncb_payment ON tr_manualbill.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                            JOIN ms_supplier ON tr_manualbill.IdSupplier = ms_supplier.IdSupplier
                                        WHERE
                                            tr_manualbill.IdProject = '$IdProjectIndex' AND
                                            ms_coa_project_dt.KdMsCoaProjectHd = '3' AND
                                            tr_ncb_payment.StatusNcbPayment = 'b'
                                        GROUP BY
                                            tr_manualbill.IdMvb
                                    ");

        while ($data_q3 = mysqli_fetch_assoc($q3)) {
            $IdMvb_MVB3 = $data_q3['IdMvb_MVB3'];
            $NmSupplier_MVB3 = $data_q3['NmSupplier_MVB3'];
            $Channel = 'MVB';


        ?>
            <tr>
                <td><?php echo $IdMvb_MVB3; ?></td>
                <td><?php echo ucwords(strtolower($NmSupplier_MVB3)); ?></td>
                <td>
                    <table class="table-sm " style="width: 100%;">
                        <?php
                        $q30 = mysqli_query($koneksi, "SELECT
                                                            tr_manualbill_dt.NmDetailMvb AS NmBarang_MVB3,
                                                            tr_manualbill_dt.KdMsCoaProjectDt AS KdCoa_MVB3,
                                                            ms_coa_project_dt.NmMsCoaProjectDt AS NmCoa_MVB3
                                                        FROM
                                                            tr_manualbill_dt
                                                            JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt  = ms_coa_project_dt.KdMsCoaProjectDt
                                                        WHERE
                                                            tr_manualbill_dt.IdMvb = '$IdMvb_MVB3'
                                                    ");

                        while ($data_q30 = mysqli_fetch_assoc($q30)) {
                            $NmBarang_MVB3 = $data_q30['NmBarang_MVB3'];
                            $KdCoa_MVB3 = $data_q30['KdCoa_MVB3'];
                            $NmCoa_MVB3 = $data_q30['NmCoa_MVB3'];

                            echo '<tr class="border-0">';
                            echo '<td class="border-0 col-sm-8">' . ucwords(strtolower($NmBarang_MVB3)) . '</td>';
                            echo '<td class="border-0 col-sm-2">' . $KdCoa_MVB3 . '</td>';
                            echo '<td class="border-0 col-sm-2">' . $NmCoa_MVB3 . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </table>
                </td>
                <td>
                    <table class="table-sm border-0" style="width: 100%;">
                        <?php
                        $TotalPaidQ31 = 0;
                        $q31 = mysqli_query($koneksi, "SELECT
                                                        tr_ncb_payment.TglBayar AS TglBayar_MVB3,
                                                        tr_manualbill.TotalDpp AS TotalDpp_MVB3
                                                    FROM
                                                        tr_ncb_payment
                                                        JOIN tr_manualbill ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                                    WHERE
                                                        tr_manualbill.IdMvb  = '$IdMvb_MVB3'
                                                    ");
                        while ($data_q31 = mysqli_fetch_assoc($q31)) {
                            $TglBayar_MVB3 = $data_q31['TglBayar_MVB3'];
                            $TotalDpp_MVB3 = $data_q31['TotalDpp_MVB3'];

                            $TotalPaidQ31 = $TotalPaidQ31 + $TotalDpp_MVB3;

                            echo '<tr class="border-0">';
                            echo '<td class="border-0 col-sm-6">' . DateTigaDigit($TglBayar_MVB3) . '</td>';
                            echo '<td class="border-0 col-sm-6 text-right">' . number_format($TotalDpp_MVB3) . '</td>';
                            echo '</tr>';
                        }

                        ?>
                    </table>
                </td>
                <td class="text-center"><?php echo $Channel; ?></td>
                <td class="text-right"><?php echo number_format($TotalPaidQ31); ?></td>
            </tr>
        <?php
            $Gt_3000MVB = $Gt_3000MVB + $TotalPaidQ31;
        }


        $Gt_3000_All = $Gt_3000SPS + $Gt_3000MVB + $Gt_NilaiBantu3000;
        ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5">TOTAL</th>
            <th class="text-right"><?php echo number_format($Gt_3000_All); ?></th>
        </tr>
    </tfoot>
</table>

<script>
    $(function() {
        $('#TableId3000').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [0, "asc"]
            ],
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableId3000_wrapper .col-md-6:eq(0)');
    });
</script>