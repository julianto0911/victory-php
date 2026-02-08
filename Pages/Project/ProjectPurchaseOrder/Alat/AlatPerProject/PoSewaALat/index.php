<?php
if (in_array('130_y', $ValidasiAccess)) {
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd,
                                        tr_spk_finalsewaalat_hd.TglSpKSewaHd,
                                        tr_spk_finalsewaalat_hd.IdMsAlat,
                                        tr_spk_finalsewaalat_hd.AwalSewa,
                                        tr_spk_finalsewaalat_hd.AkhirSewa,
                                        tr_spk_finalsewaalat_hd.StatusSpkSewaHd,
                                        tr_spk_finalsewaalat_hd.IdSupplier,
                                        ms_supplier.NmSupplier,
                                        tr_spk_finalsewaalat_hd.IdAlatReqDt,
                                        tr_spk_finalsewaalat_hd.IdTrRapHd,
                                        tr_alat_req_dt.KetAlatReqDt,
                                        tr_spk_finalsewaalat_hd.KetSpkSewaHd
                                    FROM
                                        tr_spk_finalsewaalat_hd,
                                        ms_supplier,
                                        tr_alat_req_dt
                                    WHERE
                                        tr_spk_finalsewaalat_hd.IdProject = '$IdProjectDefault' AND
                                        ms_supplier.IdSupplier = tr_spk_finalsewaalat_hd.IdSupplier  AND
                                        tr_spk_finalsewaalat_hd.StatusSpkSewaHd != 'z' AND
                                        tr_alat_req_dt.IdAlatReqDt = tr_spk_finalsewaalat_hd.IdAlatReqDt
                                    ");
    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 == 0) {
        echo '<i class="fa-solid fa-circle-info"></i> No Transaction';
    } else {
?>
        <table id='TableSewa-FinalSpk' class="table table-hover table-sm" style="width: 100%;">
            <thead>
                <tr>
                    <th>Request</th>
                    <th>SPK</th>
                    <th>Alat</th>
                    <th>SPK Date</th>
                    <th>Vendor</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $IdSpkSewaHd = $data_q1['IdSpkSewaHd'];
                    $TglSpKSewaHd = $data_q1['TglSpKSewaHd'];
                    $IdMsAlat = $data_q1['IdMsAlat'];
                    $NmMsAlat = $data_q1['NmMsAlat'];
                    $KetSpkSewaHd = $data_q1['KetSpkSewaHd'];
                    $AwalSewa = $data_q1['AwalSewa'];
                    $AkhirSewa = $data_q1['AkhirSewa'];
                    $NmSupplier = $data_q1['NmSupplier'];

                    $StatusSpkSewaHd  = $data_q1['StatusSpkSewaHd'];
                    if ($StatusSpkSewaHd == 'a') {
                        $StatusSpkSewaHd_Kata = '<i class="fa-solid fa-lock-open text-info"></i> Open';
                    } else if ($StatusSpkSewaHd == 'h') {
                        $StatusSpkSewaHd_Kata = '<i class="fa-solid fa-lock-open text-info"></i>  Submitted';
                    } else if ($StatusSpkSewaHd == 'b') {
                        $StatusSpkSewaHd_Kata = '<i class="fa-solid fa-lock text-success"></i>   Wait for Posting';
                    } else if ($StatusSpkSewaHd == 'c') {
                        $StatusSpkSewaHd_Kata = '<i class="fa-solid fa-lock text-warning"></i>    SPK Released';
                    } else if ($StatusSpkSewaHd == 'f') {
                        $StatusSpkSewaHd_Kata = '<i class="fa-solid fa-lock text-danger"></i>     Completed';
                    } else if ($StatusSpkSewaHd == 'r') {
                        $StatusSpkSewaHd_Kata = '<i class="fa-solid fa-lock text-danger"></i>      Return';
                    } else if ($StatusSpkSewaHd == 'v') {
                        $StatusSpkSewaHd_Kata = '<i class="fa-solid fa-ban text-danger"></i>       Void';
                    }

                    $IdAlatReqDt = $data_q1['IdAlatReqDt'];
                    $KetAlatReqDt = $data_q1['KetAlatReqDt'];
                    $IdTrRapHdDefault = $data_q1['IdTrRapHd'];
                    $TypeTransaksiAlat = 'S';

                ?>
                    <tr>
                        <td class="col-sm-2">
                            # <?php echo $IdAlatReqDt; ?>
                            <br>
                            <quote class="text-muted"><?php echo $KetAlatReqDt; ?></quote>
                        </td>
                        <td class="col-sm-2">
                            <?php echo $IdSpkSewaHd; ?>
                            <br>
                            <quote class="text-muted"><?php echo ucfirst($KetSpkSewaHd); ?></quote>
                        </td>
                        <td><?php echo $IdMsAlat . ' - ' . $NmMsAlat; ?></td>
                        <td><?php echo datetoindo($TglSpKSewaHd); ?></td>
                        <td><?php echo $NmSupplier; ?></td>
                        <td><?php echo 'From : ' . datetoindo($AwalSewa) . ' <br> To : ' . datetoindo($AkhirSewa); ?></td>
                        <td><?php echo $StatusSpkSewaHd_Kata; ?></td>
                        <td>
                            <?php
                            if ($StatusSpkSewaHd == 'a') {
                                echo '<a data-toggle="modal" data-target="#Form_DelSewa" onclick="DelSewa(' . $no . ');" class="btn btn-danger btn-xs">Del</a>';
                            }

                            if ($StatusSpkSewaHd == 'a' or $StatusSpkSewaHd == 'h' or $StatusSpkSewaHd == 'b') {
                            ?>
                                <a href="media?page=c299&<?php echo ('detail_1=' . $IdSpkSewaHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=4'); ?>" class="btn btn-info btn-xs">Setup</a>
                            <?php
                            } else if ($StatusSpkSewaHd == 'c' or $StatusSpkSewaHd == 'd' or $StatusSpkSewaHd == 'e'  or $StatusSpkSewaHd == 'f') {
                            ?>
                                <a href="media?page=C287&<?php echo ('detail_1=' . $IdSpkSewaHd . '&detail_2=' . $IdProjectDefault . '&detail_3=AdminHo&detail_4=0&detail_5=4'); ?>" class="btn bg-info btn-xs col">Monitoring</a>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>

                    <input type="number" id="IdAlatReqDtDel_view-<?php echo $no; ?>" value="<?php echo $IdAlatReqDt; ?>" hidden readonly>
                    <input type="text" id="IdSpkSewaHd_view-<?php echo $no; ?>" value="<?php echo $IdSpkSewaHd; ?>" hidden readonly>
                    <input type="text" id="NmSupplier_view-<?php echo $no; ?>" value="<?php echo $NmSupplier; ?>" readonly hidden>
                <?php
                    $no++;
                }
                ?>
            </tbody>
        </table>

        <!-- table properties -->
        <script>
            $(function() {
                $('#TableSewa-FinalSpk').DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": false,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [
                        [6, "desc"],
                        [3, "desc"]
                    ],
                    "language": {
                        "decimal": ",",
                        "thousands": "."
                    }
                });
            });
        </script>


        <!--del spk-->
        <script>
            function DelSewa(no) {
                $("#PesanError_DelSewa, #BtnReset_DelSewa, #Loading_DelSewa").hide();
                $("#ModalTitle_DelSewa").html("Delete SPK");
                $('#Form_DelSewa').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                //default
                var IdProject_Default = $("#IdProject_Default").val();
                $("#IdProjectDefault_FormDelSewa").val(IdProject_Default).attr("readonly", "readonly");

                var PakaiRapDefault = $("#PakaiRapDefault").val();
                $("#PakaiRapDefault_FormDelSewa").val(PakaiRapDefault).attr("readonly", "readonly");


                //comtemnt
                var IdAlatReqDtDel_view = $("#IdAlatReqDtDel_view-" + no).val();
                $("#IdAlatReqDt_FormDelSewa").val(IdAlatReqDtDel_view).attr("readonly", "readonly");

                var IdSpkSewaHd_view = $("#IdSpkSewaHd_view-" + no).val();
                $("#IdSpkSewaHd_FormDelSewa").val(IdSpkSewaHd_view).attr("readonly", "readonly");

                var NmSupplier_view = $("#NmSupplier_view-" + no).val();
                $("#NmSupplier_FormDelSewa").val(NmSupplier_view).attr("readonly", "readonly");

                //tele
                var NmProject_Default = $("#NmProject_Default").val();
                $("#NmProjectDefault_FormDelSewa").val(NmProject_Default).attr("readonly", "readonly");

                var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                $("#TelegramNotifDefault_FormDelSewa").val(TelegramNotif_Default).attr("readonly", "readonly");
            }
        </script>



<?php
    }
} else {
    echo '<i class="fa-solid fa-circle-info"></i> You dont have access to show this data ';
}
?>