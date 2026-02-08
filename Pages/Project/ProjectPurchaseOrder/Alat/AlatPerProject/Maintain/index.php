<div class="row">
    <div class="col-sm">
        <?php
        if (!in_array('130_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        } else {
            $noMaintain = 1;
            $q1 = mysqli_query($koneksi, "SELECT
                                            tr_spk_maintainalat_hd.IdSpkMainAlatHd,
                                            tr_spk_maintainalat_hd.IdAlatReqDt,
                                            tr_spk_maintainalat_hd.IdTrRapHd,
                                            tr_spk_maintainalat_hd.TglSpkAlatMainHd,
                                            ms_supplier.NmSupplier,
                                            tr_spk_maintainalat_hd.StatusSpkAlatMainHd,
                                            tr_alat_req_dt.KetAlatReqDt,
                                            tr_spk_maintainalat_hd.KetAlatMainHd
                                        FROM
                                            tr_spk_maintainalat_hd,
                                            ms_supplier,
                                            tr_alat_req_dt
                                        WHERE
                                            tr_spk_maintainalat_hd.IdProject = '" . $IdProjectDefault . "' AND
                                            ms_supplier.IdSupplier = tr_spk_maintainalat_hd.IdSupplier AND
                                            tr_alat_req_dt.IdAlatReqDt = tr_spk_maintainalat_hd.IdAlatReqDt
                                        ");

            $ada_q1 = mysqli_num_rows($q1);

            if ($ada_q1 == 0) {
                echo '<i class="fa-solid fa-circle-info"></i> No Transaction';
            } else {
        ?>

                <table class="table table-hover table-SM" id="TableMaintain" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Request</th>
                            <th>SPK</th>
                            <th>SPK Date</th>
                            <th>Vendor</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $IdSpkMainAlatHd = $data_q1['IdSpkMainAlatHd'];
                            $IdAlatReqDt = $data_q1['IdAlatReqDt'];
                            $IdTrRapHd = $data_q1['IdTrRapHd'];
                            $TglSpkAlatMainHd = $data_q1['TglSpkAlatMainHd'];
                            $NmSupplier = $data_q1['NmSupplier'];
                            $StatusSpkAlatMainHd = $data_q1['StatusSpkAlatMainHd'];
                            $KetAlatReqDt  = $data_q1['KetAlatReqDt'];
                            $KetAlatMainHd  = $data_q1['KetAlatMainHd'];


                            if ($StatusSpkAlatMainHd == 'a') {
                                $StatusSpkAlatMainHd_Kata = '<i class="fa-solid fa-lock-open text-info"></i>Open';
                            } else if ($StatusSpkAlatMainHd == 'h') {
                                $StatusSpkAlatMainHd_Kata = '<i class="fa-solid fa-lock text-info"></i> Submitted';
                            } else if ($StatusSpkAlatMainHd == 'b') {
                                $StatusSpkAlatMainHd_Kata = '<i class="fa-solid fa-lock text-success"></i>  Wait for approval';
                            } else if ($StatusSpkAlatMainHd == 'e') {
                                $StatusSpkAlatMainHd_Kata = '<i class="fa-solid fa-lock text-warning"></i>   SPK Released ';
                            } else if ($StatusSpkAlatMainHd == 'f') {
                                $StatusSpkAlatMainHd_Kata = '<i class="fa-solid fa-lock text-danger"></i>    Completed ';
                            } else if ($StatusSpkAlatMainHd == 'r') {
                                $StatusSpkAlatMainHd_Kata = '<i class="fa-solid fa-lock text-danger"></i>     Refund ';
                            } else if ($StatusSpkAlatMainHd == 'v') {
                                $StatusSpkAlatMainHd_Kata = '<i class="fa-solid fa-ban text-danger"></i>      Void ';
                            } else {
                                $StatusSpkAlatMainHd_Kata = '<i class="fa-solid fa-lock"></i>    checked';
                            }

                        ?>
                            <tr>
                                <td class="col-sm-3">
                                    # <?php echo $IdAlatReqDt; ?>
                                    <br>
                                    <quote class="text-muted"><?php echo $KetAlatReqDt; ?></quote>
                                </td>
                                <td class="col-sm-3">
                                    <?php echo $IdSpkMainAlatHd; ?>
                                    <br>
                                    <quote class="text-muted"><?php echo ucfirst($KetAlatMainHd); ?></quote>
                                </td>
                                <td><?php echo datetoindo($TglSpkAlatMainHd); ?></td>
                                <td><?php echo $NmSupplier; ?></td>
                                <td><?php echo $StatusSpkAlatMainHd_Kata; ?></td>
                                <td>
                                    <?php
                                    if ($StatusSpkAlatMainHd == 'a') {
                                        echo '<a data-toggle="modal" data-target="#Form_DelMaintain" onclick="DelMaintain(' . $noMaintain . ');" class="btn btn-danger btn-xs">Del</a>';
                                    }

                                    if ($StatusSpkAlatMainHd == 'a' or $StatusSpkAlatMainHd == 'h' or $StatusSpkAlatMainHd == 'b') {
                                        echo '<a href="media?page=c292&' . ('detail_1=' . $IdSpkMainAlatHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=5') . '" class="btn btn-info btn-xs ">Setup</a>';
                                    } else {
                                        echo '
                                            <a href="media?page=c293&' . ('detail_1=' . $IdSpkMainAlatHd . '&detail_2=' . $IdProjectDefault . '&detail_3=AdminHo&detail_4=0&detail_5=5') . '" class="btn bg-info btn-xs ">Monitoring</a>
                                        ';
                                    }



                                    /*
                                    if ($StatusSpkAlatMainHd == 'a') {
                                        if (in_array('130_y', $ValidasiInput)) {
                                            echo '
                                                <a data-toggle="modal" data-target="#Form_DelMaintain" onclick="DelMaintain(' . $noMaintain . ');" class="btn btn-danger btn-xs">Del</a>
                                                <a href="media?page=c292&' . ('detail_1=' . $IdSpkMainAlatHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=5') . '" class="btn btn-info btn-xs ">Setup</a>
                                            ';
                                        }
                                    }

                                    if ($StatusSpkAlatMainHd == 'h' or $StatusSpkAlatMainHd == 'b') {
                                        if (in_array('130_y', $ValidasiInput)) {
                                            echo '
                                                <a href="media?page=c292&' . ('detail_1=' . $IdSpkMainAlatHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=5') . '" class="btn btn-info btn-xs ">Setup</a>
                                            ';
                                        }
                                    }

                                    if ($StatusSpkAlatMainHd != 'a' and $StatusSpkAlatMainHd != 'b' and $StatusSpkAlatMainHd != 'h') {
                                        echo '
                                            <a href="media?page=c293&' . ('detail_1=' . $IdSpkMainAlatHd . '&detail_2=' . $IdProjectDefault . '&detail_3=AdminHo&detail_4=0&detail_5=5') . '" class="btn bg-info btn-xs ">Monitoring</a>
                                        ';
                                    }
                                    */
                                    ?>

                                </td>
                            </tr>

                            <input type="number" id="IdAlatReqDtDelMain_view-<?php echo $noMaintain; ?>" value="<?php echo $IdAlatReqDt; ?>" readonly hidden>
                            <input type="text" id="IdSpkMainAlatHd_view-<?php echo $noMaintain; ?>" value="<?php echo $IdSpkMainAlatHd; ?>" readonly hidden>
                            <input type="text" id="NmSupplierBeli_view-<?php echo $noMaintain; ?>" value="<?php echo $NmSupplier; ?>" readonly hidden>

                        <?php
                            $noMaintain++;
                        }
                        ?>
                    </tbody>
                </table>
        <?php
            }
        }
        ?>
    </div>
</div>


<!-- table properties -->
<script>
    $(function() {
        $('#TableMaintain').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [4, "desc"],
                [2, "desc"]
            ],
            "language": {
                "decimal": ",",
                "thousands": "."
            }
        });
    });
</script>

<!-- del spk maintain -->
<script>
    function DelMaintain(noMaintain) {
        $("#PesanError_DelMaintain, #BtnReset_DelMaintain, #Loading_DelMaintain").hide();
        $("#ModalTitle_DelMaintain").html("Delete SPK Maintain");
        $('#Form_DelMaintain').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProjectDefault_FormDelMaintain").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault-" + noMaintain).val();
        $("#PakaiRapDefault_FormDelMaintain").val(PakaiRapDefault).attr("readonly", "readonly");


        //content
        var IdAlatReqDtDelMain_view = $("#IdAlatReqDtDelMain_view-" + noMaintain).val();
        $("#IdAlatReqDt_FormDelMaintain").val(IdAlatReqDtDelMain_view).attr("readonly", "readonly");


        var IdSpkMainAlatHd_view = $("#IdSpkMainAlatHd_view-" + noMaintain).val();
        $("#IdSpkMainAlatHd_FormDelMaintain").val(IdSpkMainAlatHd_view).attr("readonly", "readonly");

        var NmSupplierBeli_view = $("#NmSupplierBeli_view-" + noMaintain).val();
        $("#NmSupplier_FormDelMaintain").val(NmSupplierBeli_view).attr("readonly", "readonly");



        //tele
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProjectDefault_FormDelMaintain").val(NmProject_Default).attr("readonly", "readonly");

        var TelegramNotif_Default = $("#TelegramNotif_Default").val();
        $("#TelegramNotifDefault_FormDelMaintain").val(TelegramNotif_Default).attr("readonly", "readonly");
    }
</script>