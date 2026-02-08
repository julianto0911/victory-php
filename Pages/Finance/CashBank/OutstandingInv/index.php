<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableInvAtas">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Aging</th>
                    <th>Payor</th>
                    <th>Inv No</th>
                    <th>Project</th>
                    <th>Inv Date</th>
                    <th>Inv DueDate</th>
                    <th class="text-right">Inv Amount</th>
                    <th class="text-right">Paid</th>
                    <th class="text-right">Balance</th>
                    <th class="text-right">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $TglSekarang = date('Y-m-d');
                $NoUrutInv = 1;

                // -------- FROM TAGIHAN harusnya StatusInvInf in('a'b'c) 
                $q2 = mysqli_query($koneksi, "SELECT
                                    tr_invoice_inflow.InvNo,
                                    tr_invoice_inflow.InvDate,
                                    tr_invoice_inflow.InvDueDate,
                                    tr_invoice_inflow.Amount AS TotalInv,
                                    tr_invoice_inflow.StatusInvInf AS StatusFinInvTag,
                                    tr_invoice_inflow.IdCustomer AS IdSupplier,
                                    tr_invoice_inflow.IdInvInf  AS IdFinInvTag,
                                    tr_invoice_inflow.NoTransaksi AS IdTransaksi,
                                    tr_invoice_inflow.IdProject,
                                    tr_project.NmProject,
                                    tr_invoice_inflow.TypeTransaksi
                                FROM
                                    tr_invoice_inflow,
                                    tr_project
                                WHERE
                                    tr_invoice_inflow.StatusInvInf in('a','b','c') AND
                                    tr_invoice_inflow.IdProject = tr_project.IdProject
                                ORDER BY
                                    tr_invoice_inflow.InvDueDate asc
                                ");

                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                    $InvNo = $data_q2['InvNo'];
                    $InvDate = $data_q2['InvDate'];
                    $InvDueDate = $data_q2['InvDueDate'];
                    $PaySchDate = $data_q2['PaySchDate'];
                    $TotalInv = $data_q2['TotalInv'];
                    $StatusFinInvTag = $data_q2['StatusFinInvTag'];
                    $IdTaskHd = $data_q2['IdTaskHd'];
                    $IdFinInvTag  = $data_q2['IdFinInvTag'];
                    $IdSupplier_Dba  = $data_q2['IdSupplier'];
                    $IdTransaksi  = $data_q2['IdTransaksi'];
                    $NmProject = $data_q2['NmProject'];
                    $IdProject = $data_q2['IdProject'];
                    $TypeTransaksi  = $data_q2['TypeTransaksi'];

                    //echo 'IdSupplier = ' . $IdSupplier . '<br>';
                    //echo 'InvNo = ' . $InvNo . '<br>';

                    if ($StatusFinInvTag == 'a') {
                        $StatusFinInvTagKata = '<i class="fa-solid fa-lock-open text-success"></i> Waiting for payment';
                    } else if ($StatusFinInvTag == 'b') {
                        $StatusFinInvTagKata = '<i class="fa-solid fa-lock text-danger"></i>  Completed';
                    }

                    $Jarak = strtotime($InvDate) - strtotime($TglSekarang);
                    $SelisihHari = $Jarak / 60 / 60 / 24;

                    //NmPayee
                    if ($TypeTransaksi == 'INV') {
                        $q3 = mysqli_query($koneksi, "SELECT
                                                            NmCustomer
                                                        FROM
                                                            ms_customer
                                                        WHERE
                                                            IdCustomer = '$IdSupplier_Dba'
                                                    ");
                    } else if ($TypeTransaksi == 'MPO' or $TypeTransaksi == 'SBA'  or $TypeTransaksi == 'SMA') {
                        $q3 = mysqli_query($koneksi, "SELECT
                                                            NmSupplier AS NmCustomer
                                                        FROM
                                                            ms_supplier
                                                        WHERE
                                                            IdSupplier = '$IdSupplier_Dba'
                                                    ");
                    }
                    
                    //echo '$TypeTransaksi = '.$TypeTransaksi.'<br>';

                    $data_q3 = mysqli_fetch_assoc($q3);
                    $NmCustomer = $data_q3['NmCustomer'];
                    $NmSupplierTampil = $IdSupplier_Dba . ' - ' . $NmCustomer;


                    //cek yg sudah terbayar
                    $q23 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_ncb_dt.e_amount) AS TotalPaid
                                                    FROM
                                                        tr_ncb_dt,
                                                        tr_ncb_hd
                                                    WHERE
                                                        tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                        tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                        tr_ncb_hd.KeluarMasuk = 'M'
                                                ");
                    $data_q23 = mysqli_fetch_assoc($q23);
                    $TotalPaid = $data_q23['TotalPaid'];

                    $TotalBalance = $TotalInv - $TotalPaid;

                ?>
                    <tr>
                        <td><?php echo $IdFinInvTag; ?></td>
                        <td class="text-center"><?php echo $SelisihHari; ?></td>
                        <td><?php echo $NmSupplierTampil; ?></td>
                        <td>
                            <?php
                            if ($InvNo == "PPO") {
                                echo $IdTransaksi;
                            } else {
                                echo $InvNo;
                            }
                            ?>
                        </td>
                        <td><?php echo $IdProject . '-' . $NmProject; ?></td>
                        <td>
                            <quote hidden><?php echo $InvDate; ?></quote>
                            <?php echo datetoindo($InvDate); ?>
                        </td>
                        <td>
                            <quote hidden><?php echo $InvDueDate; ?></quote>
                            <?php echo datetoindo($InvDueDate); ?>
                        </td>
                        <td class="text-right"><?php echo number_format($TotalInv, 0, ',', '.'); ?></td>
                        <td class="text-right"><?php echo number_format($TotalPaid, 0, ',', '.'); ?></td>
                        <td class="text-right"><?php echo number_format($TotalBalance, 0, ',', '.'); ?></td>
                        <td class="text-right"><?php echo $StatusFinInvTagKata; ?></td>
                    </tr>

                <?php
                    $NoUrutInv++;
                }


                ?>
            </tbody>
        </table>

        <!-- table properties -->
        <script>
            $(function() {
                $('#TableInvAtas').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": false,
                    "order": [10, "desc"],
                    "language": {
                        "decimal": ",",
                        "thousands": "."
                    },
                    "buttons": ["copy", "csv", "excel", "pdf", "print"]
                }).buttons().container().appendTo('#TableInvAtas_wrapper .col-md-6:eq(0)');
            });
        </script>
    </div>
</div>