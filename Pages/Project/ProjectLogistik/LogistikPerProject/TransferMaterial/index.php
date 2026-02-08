<?php
if (!in_array('75_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
    if (in_array($IdProjects, $IdProjectAccess)) {
        echo '<i class="fa-solid fa-eye-low-vision"></i> You can not access this project';
    } else {
?>
        <div class="row">
            <div class="col-sm">
                <table class="table table-hover table-sm" id="TableTransfer" style="width: 100%;">
                    <thead>
                        <tr>
                            <th class="col-sm-1 text-center">Type</th>
                            <th>Doc Number</th>
                            <th>Doc Date</th>
                            <th>Stock Transfer</th>
                            <th>Desc</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 3%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_mac_hd.IdMacHd,
                                                    tr_mac_hd.TglMacHd,
                                                    tr_mac_hd.StatusMacHd,
                                                    tr_mac_hd.TypeMacDiAsal,
                                                    tr_mac_hd.IdProjectTujuan,
                                                    tr_mac_hd.IdProjectAsal,
                                                    tr_mac_hd.KetMac
                                                FROM
                                                    tr_mac_hd
                                                WHERE
                                                    tr_mac_hd.IdProjectAsal = '" . $IdProject . "' 
                                                    OR
                                                    tr_mac_hd.IdProjectTujuan = '" . $IdProject . "'
                                            ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdMacHd = $data_q1['IdMacHd'];
                            $TglMacHd = $data_q1['TglMacHd'];

                            $TypeMacDiAsal = $data_q1['TypeMacDiAsal'];

                            $IdProjectTujuan = $data_q1['IdProjectTujuan'];
                            $IdProjectAsal  = $data_q1['IdProjectAsal'];



                            $KetMac = $data_q1['KetMac'];

                            $StatusMacHd = $data_q1['StatusMacHd'];
                            if ($StatusMacHd == 'a') {
                                $StatusMacHd_kata = '<i class="fa-solid fa-lock-open text-info"></i>New';
                            } else if ($StatusMacHd == 'b') {
                                $StatusMacHd_kata = '<i class="fa-solid fa-lock-open text-warning"></i> Waiting for PM Approval(Origin)';
                            } else if ($StatusMacHd == 'c') {
                                $StatusMacHd_kata = '<i class="fa-solid fa-lock-open text-warning"></i>  Waiting for HO Approval';
                            } else if ($StatusMacHd == 'd') {
                                $StatusMacHd_kata = '<i class="fa-solid fa-lock-open text-warning"></i>   Waiting for PM Approval(Destination)';
                            } else if ($StatusMacHd == 'e') {
                                $StatusMacHd_kata = '<i class="fa-solid fa-lock text-danger"></i>     Transfer Completed';
                            }


                            if ($IdProjectAsal == $IdProject) {
                                //minta
                                $TypeMacDiAsal_Kata = '<span class="badge badge-success col-12 text-sm">IN </span>';
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                            NmProject AS NmlawanMac
                                                                        FROM
                                                                            tr_project
                                                                        WHERE
                                                                            IdProject = '" . $IdProjectTujuan . "'
                                                                        ");
                                $data_q2 = mysqli_fetch_assoc($q2);
                                $NmlawanMac = $data_q2['NmlawanMac'];

                                $ToFrom = $NmProject . ' <i class="fa-solid fa-angles-left text-warning"></i><i class="fa-solid fa-angles-left text-warning"></i> ' . $NmlawanMac;
                            } else {
                                //kasih
                                $TypeMacDiAsal_Kata = '<span class="badge badge-danger col-12 text-sm">OUT </span>';
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                            NmProject AS NmlawanMac
                                                                        FROM
                                                                            tr_project
                                                                        WHERE
                                                                            IdProject = '" . $IdProjectAsal . "'
                                                                        ");
                                $data_q2 = mysqli_fetch_assoc($q2);
                                $NmlawanMac = $data_q2['NmlawanMac'];

                                $ToFrom = $NmProject . ' <i class="fa-solid fa-angles-right text-warning"></i><i class="fa-solid fa-angles-right text-warning"></i> ' . $NmlawanMac;
                            }
                        ?>
                            <tr>
                                <td class="col-sm-1"><?php echo $TypeMacDiAsal_Kata; ?></td>
                                <td><?php echo $IdMacHd; ?>
                                </td>
                                <td>
                                    <quote hidden><?php echo $TglMacHd; ?></quote>
                                    <?php echo datetoindo($TglMacHd); ?>
                                </td>
                                <td><?php echo $ToFrom; ?></td>
                                <td><?php echo $KetMac; ?></td>
                                <td><?php echo $StatusMacHd_kata; ?></td>
                                <td class="text-center" style="width: 3%;">
                                    <a href="media?page=c224&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $IdMacHd . '&detail_3=' . $TypeMacDiAsal . '&detail_4=' . $IdProjectAsal . '&detail_5=' . $IdProjectTujuan); ?>" class="btn btn-info btn-solid btn-xs">Detail</a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>

                <!-- table properties -->
                <script>
                    $(function() {
                        $('#TableTransfer').DataTable({
                            "paging": true,
                            "lengthChange": true,
                            "searching": true,
                            "ordering": true,
                            "info": true,
                            "autoWidth": false,
                            "responsive": true,
                            "order": [
                                [5, "desc"],
                                [2, "desc"]
                            ],
                        });
                    });
                </script>

            </div>
        </div>
<?php
    }
}
?>