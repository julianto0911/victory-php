<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableVbAtas">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Aging</th>
                    <th>Payee</th>
                    <th>Inv No</th>
                    <th>Project</th>
                    <th>Inv Date</th>
                    <th>Inv DueDate</th>
                    <th>Pay Schedule</th>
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

                // -------- FROM TAGIHAN
                $q2 = mysqli_query($koneksi, "SELECT
                                    tr_finance_invtagihan.InvNo,
                                    tr_finance_invtagihan.InvDate,
                                    tr_finance_invtagihan.InvDueDate,
                                    tr_finance_invtagihan.PaySchDate,
                                    tr_finance_invtagihan.TotalInv,
                                    tr_finance_invtagihan.StatusFinInvTag,
                                    tr_finance_invtagihan.IdTaskHd,
                                    tr_finance_invtagihan.IdSupplier,
                                    tr_finance_invtagihan.IdFinInvTag,
                                    tr_finance_invtagihan.IdTransaksi,
                                    tr_finance_invtagihan.IdProject,
                                    tr_project.NmProject
                                FROM
                                    tr_finance_invtagihan,
                                    tr_project
                                WHERE
                                    tr_finance_invtagihan.StatusFinInvTag in('a','b','c') AND
                                    tr_finance_invtagihan.IdProject = tr_project.IdProject
                                ORDER BY
                                    tr_finance_invtagihan.PaySchDate asc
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

                    //echo 'IdSupplier = ' . $IdSupplier . '<br>';
                    //echo 'InvNo = ' . $InvNo . '<br>';

                    if ($StatusFinInvTag == 'a') {
                        $StatusFinInvTagKata = '<i class="fa-solid fa-hourglass-start text-info"></i>   Waiting for production approval';
                    } else if ($StatusFinInvTag == 'b') {
                        $StatusFinInvTagKata = '<i class="fa-solid fa-lock-open text-success"></i> Waiting for payment';
                    } else if ($StatusFinInvTag == 'c') {
                        $StatusFinInvTagKata = '<i class="fa-solid fa-lock text-danger"></i>  Completed';
                    }

                    $Jarak = strtotime($PaySchDate) - strtotime($TglSekarang);
                    $SelisihHari = $Jarak / 60 / 60 / 24;

                    if (preg_match("/,/", $IdSupplier_Dba)) {
                        $KasBankKriteia = 'Kas';
                    } else {
                        $KasBankKriteia = 'Other';
                    }

                    //echo '$InvNo = '.$InvNo.'<br>';
                    //echo '$KasBankKriteia = '.$KasBankKriteia.'<br>';

                    if ($KasBankKriteia == 'Kas') {
                        //prelim
                        $Pecah = explode(",", $IdSupplier_Dba);
                        $IdSumber = $Pecah[0];
                        $IdSumberDetail = $Pecah[1];

                        if ($IdSumber == 'cash') {
                            $q21 = mysqli_query($koneksi, "SELECT
                                            NmMsKas AS NmPayee
                                        FROM
                                            ms_kas
                                        WHERE
                                            IdMsKas = '" . $IdSumberDetail . "'
                                        ");
                        } else {
                            $q21 = mysqli_query($koneksi, "SELECT
                                            NmMsBank AS NmPayee
                                        FROM
                                            ms_bank
                                        WHERE
                                            IdMsBank = '" . $IdSumberDetail . "'
                                        ");
                        }

                        $data_q21 = mysqli_fetch_assoc($q21);
                        $NmPayee = $data_q21['NmPayee'];

                        $NmSupplier = $NmPayee;
                    } else {
                        if (is_numeric($IdSupplier_Dba)) {
                            //echo 'Num';
                            $q21 = mysqli_query($koneksi, "SELECT
                                                                NmSupplier
                                                            FROM
                                                                ms_supplier
                                                            WHERE
                                                                IdSupplier = '$IdSupplier_Dba'
                                                            ");
                        } else {
                            //echo 'mix';
                            $q21 = mysqli_query($koneksi, "SELECT
                                                                NmMandor AS NmSupplier
                                                            FROM
                                                                ms_mandor
                                                            WHERE
                                                                IdMandor = '$IdSupplier_Dba'
                                                            ");
                        }


                        $data_q21 = mysqli_fetch_assoc($q21);
                        $NmSupplier = $data_q21['NmSupplier'];

                        $NmSupplier = '# ' . $IdSupplier_Dba . ' - ' . $NmSupplier;
                    }

                    //cek yg sudah terbayar
                    $q23 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_ncb_dt.e_amount) AS TotalPaid
                                                    FROM
                                                        tr_ncb_dt,
                                                        tr_ncb_hd
                                                    WHERE
                                                        tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                        tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                        tr_ncb_hd.KeluarMasuk = 'K'
                                                ");
                    $data_q23 = mysqli_fetch_assoc($q23);
                    $TotalPaid = $data_q23['TotalPaid'];

                    $TotalBalance = $TotalInv - $TotalPaid;

                ?>
                    <tr>
                        <td><?php echo $IdFinInvTag; ?></td>
                        <td class="text-center"><?php echo $SelisihHari; ?></td>
                        <td><?php echo $NmSupplier; ?></td>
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
                        <td>
                            <quote hidden><?php echo $PaySchDate; ?></quote>
                            <?php echo datetoindo($PaySchDate); ?>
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
                $('#TableVbAtas').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": false,
                    "order": [11, "desc"],
                    "language": {
                        "decimal": ",",
                        "thousands": "."
                    },
                    "buttons": ["copy", "csv", "excel", "pdf", "print"]
                }).buttons().container().appendTo('#TableVbAtas_wrapper .col-md-6:eq(0)');
            });
        </script>
    </div>
</div>