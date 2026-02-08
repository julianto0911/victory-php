<div class="row">
    <div class="col-sm">
        <?php
        if (!in_array('130_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        } else {
            //echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
            $noBeli = 1;
            $q1 = mysqli_query($koneksi, "SELECT
                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd,
                                            tr_spk_alatbeli_hd.IdAlatReqDt,
                                            tr_spk_alatbeli_hd.IdTrRapHd,
                                            tr_spk_alatbeli_hd.TgkSpkAlatbeliHd,
                                            ms_supplier.NmSupplier,
                                            tr_spk_alatbeli_hd.StatusSpkAlatbeliHd,
                                            tr_spk_alatbeli_hd.KetAlatbeliHd,
                                            tr_alat_req_dt.KetAlatReqDt
                                        FROM
                                            tr_spk_alatbeli_hd,
                                            ms_supplier,
                                            tr_alat_req_dt
                                        WHERE
                                            tr_spk_alatbeli_hd.IdProject = '$IdProjectDefault' AND
                                            ms_supplier.IdSupplier = tr_spk_alatbeli_hd.IdSupplier AND
                                            tr_alat_req_dt.IdAlatReqDt = tr_spk_alatbeli_hd.IdAlatReqDt
                                        ");

            $ada_q1 = mysqli_num_rows($q1);

            if ($ada_q1 == 0) {
                echo '<i class="fa-solid fa-circle-info"></i> No Transaction';
            } else {
        ?>
                <table class="table table-hover table-sm" id="TableBeli" style="width: 100%;">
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
                            $IdSpkAlatbeliHd = $data_q1['IdSpkAlatbeliHd'];
                            $IdAlatReqDt = $data_q1['IdAlatReqDt'];
                            $IdTrRapHd = $data_q1['IdSpkAlatbeliHd'];
                            $TgkSpkAlatbeliHd = $data_q1['TgkSpkAlatbeliHd'];
                            $NmSupplier = $data_q1['NmSupplier'];
                            $StatusSpkAlatbeliHd = $data_q1['StatusSpkAlatbeliHd'];
                            $KetAlatbeliHd = htmlspecialchars($data_q1['KetAlatbeliHd']);

                            if ($StatusSpkAlatbeliHd == 'a') {
                                $StatusSpkAlatbeliHd_Kata = '<i class="fa-solid fa-lock-open text-info"></i>Open';
                            } else if ($StatusSpkAlatbeliHd == 'h') {
                                $StatusSpkAlatbeliHd_Kata = '<i class="fa-solid fa-lock text-info"></i>  Submitted';
                            } else if ($StatusSpkAlatbeliHd == 'b') {
                                $StatusSpkAlatbeliHd_Kata = '<i class="fa-solid fa-lock text-success"></i>  Wait for Posting';
                            } else if ($StatusSpkAlatbeliHd == 'c') {
                                $StatusSpkAlatbeliHd_Kata = '<i class="fa-solid fa-lock text-warning"></i>   SPK Released';
                            } else if ($StatusSpkAlatbeliHd == 'f') {
                                $StatusSpkAlatbeliHd_Kata = '<i class="fa-solid fa-lock text-danger"></i>    Completed';
                            } else if ($StatusSpkAlatbeliHd == 'r') {
                                $StatusSpkAlatbeliHd_Kata = '<i class="fa-solid fa-ban text-danger"></i>     Cancelled';
                            } else if ($StatusSpkAlatbeliHd == 'v') {
                                $StatusSpkAlatbeliHd_Kata = '<i class="fa-solid fa-ban text-danger"></i>      Void';
                            }

                            $KetAlatReqDt  = htmlspecialchars($data_q1['KetAlatReqDt']);

                        ?>
                            <tr>
                                <td class="col-sm-3">
                                    # <?php echo $IdAlatReqDt; ?>
                                    <br>
                                    <quote class="text-muted"><?php echo $KetAlatReqDt; ?></quote>
                                </td>
                                <td class="col-sm-3">
                                    <?php echo $IdSpkAlatbeliHd; ?>
                                    <br>
                                    <quote class="text-muted"><?php echo ucfirst($KetAlatbeliHd); ?></quote>
                                </td>
                                <td><?php echo datetoindo($TgkSpkAlatbeliHd); ?></td>
                                <td><?php echo $NmSupplier; ?></td>
                                <td><?php echo $StatusSpkAlatbeliHd_Kata; ?></td>
                                <td>
                                    <?php
                                    if ($StatusSpkAlatbeliHd == 'a') {
                                        echo '<a data-toggle="modal" data-target="#Form_DelBeli" onclick="DelBeli(' . $noBeli . ');" class="btn btn-danger btn-xs">Del</a>';
                                    }
                                    if ($StatusSpkAlatbeliHd == 'a' or $StatusSpkAlatbeliHd == 'h' or $StatusSpkAlatbeliHd == 'b') {
                                    ?>
                                        <a href="media?page=c291&<?php echo ('detail_1=' . $IdSpkAlatbeliHd . '&detail_2=Setup&detail_3=' . $IdProjectDefault . '&detail_4=3'); ?>" class="btn btn-info btn-xs ">Setup</a>
                                    <?php
                                    } else {
                                    ?>
                                        <a href="media?page=c297&<?php echo ('detail_1=' . $IdSpkAlatbeliHd . '&detail_2=' . $IdProjectDefault . '&detail_3=AdminHo&detail_4=0'); ?>" class="btn bg-info btn-xs ">Monitoring</a>
                                    <?php
                                    }
                                    ?>
                                </td>
                            </tr>

                            <input type="number" id="IdAlatReqDtDelBeli_view-<?php echo $noBeli; ?>" value="<?php echo $IdAlatReqDt; ?>" readonly hidden>
                            <input type="text" id="IdSpkAlatbeliHd_view-<?php echo $noBeli; ?>" value="<?php echo $IdSpkAlatbeliHd; ?>" readonly hidden>
                            <input type="text" id="NmSupplierBeli_view-<?php echo $noBeli; ?>" value="<?php echo $NmSupplier; ?>" readonly hidden>

                        <?php
                            $noBeli++;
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
        $('#TableBeli').DataTable({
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

<!-- del spk -->
<script>
    function DelBeli(noBeli) {
        $("#PesanError_DelBeli, #BtnReset_DelBeli, #Loading_DelBeli").hide();
        $("#ModalTitle_DelBeli").html("Delete SPK");

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProjectDefault_FormDelBeli").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormDelBeli").val(PakaiRapDefault).attr("readonly", "readonly");

        $('#Form_DelBeli').modal({
            backdrop: 'static',
            keyboard: false
        });



        //contetn
        var IdAlatReqDtDelBeli_view = $("#IdAlatReqDtDelBeli_view-" + noBeli).val();
        $("#IdAlatReqDt_FormDelBeli").val(IdAlatReqDtDelBeli_view).attr("readonly", "readonly");

        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view-" + noBeli).val();
        $("#IdSpkAlatbeliHd_FormDelBeli").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var NmSupplierBeli_view = $("#NmSupplierBeli_view-" + noBeli).val();
        $("#NmSupplier_FormDelBeli").val(NmSupplierBeli_view).attr("readonly", "readonly");

        //tele
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProjectDefault_FormDelBeli").val(NmProject_Default).attr("readonly", "readonly");

        var TelegramNotif_Default = $("#TelegramNotif_Default").val();
        $("#TelegramNotifDefault_FormDelBeli").val(TelegramNotif_Default).attr("readonly", "readonly");
    }
</script>