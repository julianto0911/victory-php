<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableIdMvb">
            <thead>
                <tr>
                    <th>Transaction No</th>
                    <th>Vendor</th>
                    <th>Project</th>
                    <th>Inv No</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Dept</th>
                    <th class="text-right">Amount</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($MyIdDivision == 2) {
                    //FINANCE
                    $IdDivShow = '%';
                } else {
                    $IdDivShow = $MyIdDivision;
                }

                $no = 1;
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_manualbill.IdMvb,
                                                    tr_manualbill.InvNo,
                                                    tr_manualbill.InvDate,
                                                    tr_manualbill.InvDueDate,
                                                    tr_manualbill.PaySchDate,
                                                    tr_manualbill.StatusMvb,
                                                    tr_manualbill.KetMvb,
                                                    tr_manualbill.IdSupplier,
                                                    tr_manualbill.IdProject,
                                                    tr_project.NmProject,
                                                    tr_manualbill.TotalInv,
                                                    tr_manualbill.DivCreate,
                                                    tr_manualbill.IdKategoriBills,
                                                    ms_categorybills.NmKategoriBills,
                                                    sys_division.NmDivision,
                                                    tr_manualbill.InputBy
                                                FROM
                                                    tr_manualbill,
                                                    tr_project,
                                                    ms_categorybills,
                                                    sys_division
                                                WHERE
                                                    tr_manualbill.IdProject = tr_project.IdProject AND
                                                    tr_manualbill.IdKategoriBills  = ms_categorybills.IdKategoriBills AND
                                                    sys_division.IdDivison = tr_manualbill.DivCreate AND
                                                    tr_manualbill.DivCreate like '$IdDivShow'
                                                ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdTransaksi = $data_q1['IdMvb'];
                    $InvNo = $data_q1['InvNo'];
                    $InvDate = $data_q1['InvDate'];
                    $InvDueDate = $data_q1['InvDueDate'];
                    $PaySchDate = $data_q1['PaySchDate'];
                    $TotalInv = $data_q1['TotalInv'];

                    $IdProject = $data_q1['IdProject'];
                    $KetFinInvTag = $data_q1['KetMvb'];
                    $NmProject = $data_q1['NmProject'];

                    $NmKategoriBills = $data_q1['NmKategoriBills'];
                    $NmDivision = $data_q1['NmDivision'];
                    
                    $InputBy = $data_q1['InputBy'];

                    $StatusFinInvTag = $data_q1['StatusMvb'];
                    if ($StatusFinInvTag == 'a') {
                        $StatusKata = '<i class="fa-solid fa-lock-open text-info"></i> Open by ' . $InputBy;
                    } else if ($StatusFinInvTag == 'b') {
                        $StatusKata = '<i class="fa-solid fa-lock text-info"></i>  Submitted';
                    } else if ($StatusFinInvTag == 'c') {
                        $StatusKata = '<i class="fa-solid fa-lock text-warning"></i>   Posted';
                    } else if ($StatusFinInvTag == 'd') {
                        $StatusKata = '<i class="fa-solid fa-lock text-danger"></i>    Completed';
                    } else if ($StatusFinInvTag == 'y') {
                        $StatusKata = '<i class="fa-solid fa-ban text-danger"></i>     Void';
                    }

                    $IdSupplier = $data_q1['IdSupplier'];
                    if (is_numeric($IdSupplier)) {
                        //echo 'Num';
                        $q24 = mysqli_query($koneksi, "SELECT
                                                            NmSupplier
                                                        FROM
                                                            ms_supplier
                                                        WHERE
                                                            IdSupplier = '$IdSupplier'
                                                        ");
                    } else {
                        //echo 'mix';
                        $q24 = mysqli_query($koneksi, "SELECT
                                                            NmMandor AS NmSupplier
                                                        FROM
                                                            ms_mandor
                                                        WHERE
                                                            IdMandor = '$IdSupplier'
                                                        ");
                    }

                    $data_q24 = mysqli_fetch_assoc($q24);
                    $NmSupplier = $data_q24['NmSupplier'];


                ?>
                    <tr>
                        <td><?php echo $IdTransaksi; ?></td>
                        <td>
                            <?php echo '#' . $IdSupplier; ?><br>
                            <?php echo  $NmSupplier; ?>
                        </td>
                        <td>
                            <?php echo '#' . $IdProject; ?><br>
                            <?php echo $NmProject; ?>
                        </td>
                        <td><?php echo $InvNo; ?></td>
                        <td>
                            <?php echo $NmKategoriBills; ?><br>
                            <?php echo $KetFinInvTag; ?>
                        </td>
                        <td>
                            <quote hidden><?php echo  $InvDate; ?></quote>
                            Inv : <?php echo DateToIndo($InvDate); ?><br>
                            Due : <?php echo DateToIndo($InvDueDate); ?><br>
                            Pay Sch : <?php echo DateToIndo($PaySchDate); ?>
                        </td>
                        <td><?php echo $NmDivision; ?></td>
                        <td class="text-right"><?php echo  number_format($TotalInv, 2, ',', '.'); ?></td>
                        <td><?php echo $StatusKata; ?></td>
                        <td>
                            <a href="media?page=d241&<?php echo ('detail_1=1&detail_2=' . $IdTransaksi); ?>" class="btn btn-info btn-xs col-sm">View</a>
                        </td>
                    </tr>

                <?php
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    $(function() {
        $('#TableIdMvb').DataTable({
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
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableIdMvb_wrapper .col-md-6:eq(0)');
    });
</script>