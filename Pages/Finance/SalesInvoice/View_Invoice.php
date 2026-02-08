<div class="card">
    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableInvId">
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th style="width: 30%;">Customer</th>
                    <th>Contract Details</th>
                    <th>Invoice Date</th>
                    <th>Due date</th>
                    <th>Project</th>
                    <th>Faktur Pajak</th>
                    <th class="text-right">Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_inv_hd.IdInvHd,
                                                    tr_inv_hd.TglInv,
                                                    tr_inv_hd.InvDueDate,
                                                    tr_inv_hd.IdCustomer,
                                                    tr_inv_hd.IdProject,
                                                    tr_inv_hd.StatusInvHd,
                                                    tr_inv_hd.TotalInv,
                                                    tr_inv_hd.NoFaktur,
                                                    tr_inv_hd.TotalInv,
                                                    tr_inv_hd.LastUpdateBy,
                                                    tr_inv_hd.TransCode,
                                                    tr_inv_hd.StatusCode,
                                                    tr_project.NmProject,
                                                    ms_customer.NmCustomer,
                                                    ms_customer.Gelar
                                                FROM
                                                    tr_inv_hd,
                                                    tr_project,
                                                    ms_customer
                                                WHERE
                                                    tr_inv_hd.IdProject = tr_project.IdProject AND
                                                    ms_customer.IdCustomer = tr_inv_hd.IdCustomer

                                                ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdInvHd = $data_q1['IdInvHd'];
                    $TglInv = $data_q1['TglInv'];
                    $InvDueDate = $data_q1['InvDueDate'];
                    $IdCustomer = $data_q1['IdCustomer'];
                    $NmCustomer  = $data_q1['NmCustomer'];
                    $IdProject = $data_q1['IdProject'];
                    $NmProject  = $data_q1['NmProject'];
                    $TotalInv = $data_q1['TotalInv'];
                    $LastUpdateBy = $data_q1['LastUpdateBy'];

                    $StatusInvHd = $data_q1['StatusInvHd'];
                    if ($StatusInvHd == 'a') {
                        $StatusInvHdKata = '<i class="fa-solid fa-lock-open text-info"></i> Draft Open by ' . $LastUpdateBy;
                    } else if ($StatusInvHd == 'b') {
                        $StatusInvHdKata = '<i class="fa-solid fa-lock-open text-info"></i>  Draft Tax Pending';
                    } else if ($StatusInvHd == 'c') {
                        $StatusInvHdKata = '<i class="fa-solid fa-lock-open text-info"></i>   Draft Wait For Posting';
                    } else if ($StatusInvHd == 'd') {
                        $StatusInvHdKata = '<i class="fa-solid fa-lock text-warning"></i>    Invoice Realease';
                    } else if ($StatusInvHd == 'e') {
                        $StatusInvHdKata = '<i class="fa-solid fa-lock text-danger"></i>     Paid';
                    } else if ($StatusInvHd == 'v') {
                        $StatusInvHdKata = '<i class="fa-solid fa-ban text-danger"></i>      Void';
                    }

                    $NoFaktur = $data_q1['NoFaktur'];
                    $TransCode = $data_q1['TransCode'];
                    $StatusCodeCek = $data_q1['StatusCode'];

                    $StatusCode = str_pad($StatusCodeCek, 2, '0', STR_PAD_LEFT);

                    //echo '$StatusCode = '.$StatusCode.'<br>';

                    $Gelar_dba = $data_q1['Gelar'];
                    if ($Gelar_dba != 'NONE') {
                        $Gelar = ', ' . $Gelar_dba;
                    } else {
                        $Gelar = '';
                    }



                ?>
                    <tr>
                        <td scope="row"><?php echo $IdInvHd; ?></td>
                        <td><?php echo $IdCustomer . ' - ' . $NmCustomer . $Gelar; ?></td>
                        <td>
                            <?php
                            //mengambil contract detail
                            $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_inv_dt.NoKontrak
                                                            FROM
                                                                tr_inv_dt
                                                            WHERE
                                                                IdInvHd = '$IdInvHd'
                                                        ");
                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                $NoKontrak = $data_q2['NoKontrak'];

                                echo $NoKontrak . '<br>';
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($TglInv != '') {
                            ?>
                                <quote hidden><?php echo $TglInv; ?></quote>
                                <?php echo datetoindo($TglInv); ?>
                            <?php
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($InvDueDate != '') {
                            ?>
                                <quote hidden><?php echo $InvDueDate; ?></quote>
                                <?php echo datetoindo($InvDueDate); ?>
                            <?php
                            }
                            ?>
                        </td>
                        <td><?php echo $IdProject . ' - ' . $NmProject; ?></td>
                        <td><?php echo $TransCode . $StatusCode . $NoFaktur; ?></td>
                        <td class="text-right"><?php echo number_format($TotalInv, 0, ',', '.'); ?></td>
                        <td><?php echo $StatusInvHdKata; ?></td>
                        <td>
                            <div class="row">
                                <a href="media?page=d252&<?php echo ('detail_1=' . $IdInvHd . '&detail_2=Finance'); ?>" class="btn btn-info btn-solid col-sm btn-xs">View</a>
                                <?php
                                if ($StatusInvHd == 'c') {
                                    echo '<a href="Pages\Finance\SalesInvoice\Report\Invoice?' . ('detail_1=' . $IdInvHd) . '" class="btn btn-outline-secondary btn-xs col-sm-6" target="_new">PRO</a>';
                                } else if ($StatusInvHd == 'd') {
                                    echo '<a href="Pages\Finance\SalesInvoice\Report\Invoice?' . ('detail_1=' . $IdInvHd) . '" class="btn btn-secondary btn-xs col-sm-6" target="_new">INV</a>';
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
                $('#TableInvId').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [8, "desc"],
                    "language": {
                        "decimal": ",",
                        "thousands": "."
                    }
                });
            });
        </script>
    </div>
</div>