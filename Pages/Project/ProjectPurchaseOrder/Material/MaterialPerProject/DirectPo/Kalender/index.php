<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    IdDpo1,
                                    TglDpo1,
                                    StatusDpo1,
                                    Total,
                                    SystemNote
                                FROM
                                    tr_dpo_1
                                WHERE
                                    IdProject = '" . $IdProject . "'  
                        ");

$AdaQ1Cek = mysqli_num_rows($q1);

if ($AdaQ1Cek == 0) {
    echo 'No Transaction';
} else {


?>

    <table id='DailyListTable' class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 10%;">Date</th>
                <th class="text-right" style="width: 15%;">Total Transaction </th>
                <th class="text-right" style="width: 15%;">Total On Submit </th>
                <th class="text-right">Total Need Revision </th>
                <th>System</th>
                <th style="width: 20%;">Status</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $NoKalender = 1;
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $TglDoc = $data_q1['TglDpo1'];
                $StatusTrPrelim = $data_q1['StatusDpo1'];
                $IdPrelimTgl = $data_q1['IdDpo1'];

                $SystemNote  = $data_q1['SystemNote'];
                $TotalRupiahPengajuan = $data_q1['Total'];

                $a1 = ('detail_1=' . $IdPrelimTgl . '&detail_2=' . $IdProject);

                //=== MENGAMBIL JUMLAH KELUAR
                $q101 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_dpo_3.TotalKeluar) AS JumlahKasOnHold_Kalender
                                                FROM
                                                    tr_dpo_3,
                                                    tr_dpo_2,
                                                    tr_dpo_1
                                                WHERE
                                                    tr_dpo_3.IdProject = '" . $IdProject . "' AND
                                                    tr_dpo_3.KdMsCoaProjectHd = 2 AND
                                                    tr_dpo_3.StatusDpo3 in ('a') AND
                                                    tr_dpo_1.IdDpo1 = '" . $IdPrelimTgl . "' AND
                                                    tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1  AND
                                                    tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2 AND
                                                    tr_dpo_2.StatusDpo2 not in ('x')
                                                ");
                $data_q101 = mysqli_fetch_array($q101);
                $JumlahKasOnHold_Kalender = $data_q101['JumlahKasOnHold_Kalender'];


                //mengambil jumbah yang direvisi

                $q2 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_dpo_3.TotalKeluar) AS JumlahKasOnRevision_Kalender
                                                FROM
                                                    tr_dpo_3,
                                                    tr_dpo_2,
                                                    tr_dpo_1
                                                WHERE
                                                    tr_dpo_3.IdProject = '" . $IdProject . "' AND
                                                    tr_dpo_3.KdMsCoaProjectHd = 2 AND
                                                    tr_dpo_3.StatusDpo3 in ('a') AND
                                                    tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2 AND
                                                    tr_dpo_2.StatusDpo2 = 'x'  AND
                                                    tr_dpo_1.IdDpo1  = '" . $IdPrelimTgl . "' AND
                                                    tr_dpo_1.IdDpo1  = tr_dpo_2.IdDpo1  AND
                                                    tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2
                                                ");


                $data_q2 = mysqli_fetch_array($q2);
                $JumlahKasOnRevision_Kalender = $data_q2['JumlahKasOnRevision_Kalender'];


                if ($TglDoc < $TglTerakhir) {
                    //EXPIRED
                    if ($StatusTrPrelim == 'f') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-success"></i>      Menunggu Reimburse';
                    } else if ($StatusTrPrelim == 'g') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-warning"></i>       Dalam proses reimburse';
                    } else {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-ban text-danger"></i> Expired';
                    }
                } else {
                    if ($StatusTrPrelim == 'a') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                    } else if ($StatusTrPrelim == 'b') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-success"></i> Menunggu Approval PM';
                    } else if ($StatusTrPrelim == 'c') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-success"></i>  Menunggu Validasi Purchasing';
                    } else if ($StatusTrPrelim == 'd') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-danger"></i>     PO Realeased';
                    } else if ($StatusTrPrelim == 'e') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-warning"></i>     Menunggu Posting Finance Mgr';
                    } else if ($StatusTrPrelim == 'f') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-success"></i>      Menunggu Reimburse';
                    } else if ($StatusTrPrelim == 'g') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-warning"></i>       Dalam proses reimburse';
                    } else if ($StatusTrPrelim == 'v') {
                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-ban text-danger"></i>        Void';
                    }
                }

                if ($StatusTrPrelim == 'h') {
                    $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-danger"></i>        Completed';
                }

                //echo 'TglDoc = ' . $TglDoc . '<br>';
                //echo 'TglTerakhir = ' . $TglTerakhir . '<br>';

            ?>
                <tr>
                    <td><?php echo $IdPrelimTgl; ?></td>
                    <td>
                        <quote hidden><?php echo $TglDoc; ?></quote>
                        <?php echo datetoindo($TglDoc); ?>
                    </td>
                    <td class="text-right"><?php echo number_format($JumlahKasOnHold_Kalender, 2, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($TotalRupiahPengajuan, 2, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($JumlahKasOnRevision_Kalender, 2, ',', '.'); ?></td>
                    <td class=""><?php echo '<quote class="text-danger">' . $SystemNote . '</quote>'; ?></td>
                    <td class=""><?php echo $StatusTrPrelim_Kata; ?></td>
                    <td class="text-center">
                        <div class="row">
                            <a href="media?page=J301&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $TglDoc . '&detail_3=' . $IdPrelimTgl . '&detail_6=5&detail_7=1'); ?>" class="btn btn-info btn-xs col-sm">Detail</a>
                            <?php
                            if ($StatusTrPrelim == 'a' and in_array('109_y', $ValidasiInput)) {
                            ?>
                                <a data-toggle="modal" data-target="#Form_DelKalender" onclick="DelKalender(<?php echo $NoKalender; ?>);" class="btn btn-danger btn-xs col-sm">Del</a>
                            <?php
                            } else if ($StatusTrPrelim == 'd' or $StatusTrPrelim == 'g' or $StatusTrPrelim == 'h') {
                                //print po
                                echo '<a class="btn btn-secondary btn-xs col-sm" href="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/Report/PrintPo.php?' . $a1 . '" target="_new">Report</a>';
                            }
                            ?>
                        </div>
                    </td>
                </tr>

                <input type="text" value="<?php echo $TglDoc; ?>" id="TglDoc_ViewKalender-<?php echo $NoKalender; ?>" readonly hidden>
                <input type="text" value="<?php echo datetoindo($TglDoc); ?>" id="TglDocTampil_ViewKalender-<?php echo $NoKalender; ?>" readonly hidden>
                <input type="number" value="<?php echo $IdPrelimTgl; ?>" id="IdPrelimTgl_ViewKalender-<?php echo $NoKalender; ?>" readonly hidden>

            <?php
                $NoKalender++;
            }
            ?>
        </tbody>
    </table>

    <!-- table dailtlist properties -->
    <script>
        $(function() {
            $('#DailyListTable').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": false,
                "autoWidth": true,
                "responsive": true,
                "order": [
                    [6, "desc"]
                ],
            });
        });
    </script>

    <!-- del harian calender -->
    <script>
        function DelKalender(id) {
            $("#PesanError_DelKalender, #BtnReset_DelKalender, #Loading_DelKalender").hide();
            $("#ModalTitle_DelKalender").html("Delete All Daily Data");
            $('#Form_DelKalender').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProject_FormDelKalender").val(IdProject_Default).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormDelKalender").val(PakaiRapDefault).attr("readonly", "readonly");


            var NmProject_Default = $("#NmProject_Default").val();
            $("#NmProject_FormDelKalender").val(NmProject_Default).attr("readonly", "readonly");


            //content
            var IdPrelimTgl_ViewKalender = $("#IdPrelimTgl_ViewKalender-" + id).val();
            $("#IdPrelimTgl_FormDelKalender").val(IdPrelimTgl_ViewKalender).attr("readonly", "readonly");

            var TglDoc_ViewKalender = $("#TglDoc_ViewKalender-" + id).val();
            $("#TglDoc_FormDelKalender").val(TglDoc_ViewKalender).attr("readonly", "readonly");

            var TglDocTampil_ViewKalender = $("#TglDocTampil_ViewKalender-" + id).val();
            $("#TglDocTampil_FormDelKalender").val(TglDocTampil_ViewKalender).attr("readonly", "readonly");



        }
    </script>

<?php
}
?>