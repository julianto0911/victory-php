<div class="row">
    <?php
    if (!in_array('28_y', $ValidasiAccess)) {
        echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
    } else {
        //ambil data dari tr_alat_req_dt
        $q1 = mysqli_query($koneksi, "SELECT
                                        IdAlatReqDt,
                                        KetAlatReqDt,
                                        StatusAlatReqDt,
                                        LastUpdateBy,
                                        TglAlatReqDt,
                                        TglAlatInstallDt,
                                        TypeProses
                                    FROM
                                        tr_alat_req_dt
                                    WHERE
                                        IdProject = '$IdProjectDefault'
                                    ORDER BY
                                        StatusAlatReqDt ASC,
                                        TglAlatReqDt ASC
                                    ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 == 0) {
            echo '<div class="col-sm"><i class="fa-solid fa-circle-info"></i> No Pending Request List </div>';
        } else {
    ?>
            <div class="col-sm">
                <table class="table table-hover table-sm" style="width: 100%;" id="example-Request">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Req ID</th>
                            <th>Req Date</th>
                            <th>Install Date</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $NoReqDo = 1;
                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $IdAlatReqDt = $data_q1['IdAlatReqDt'];
                            $LastUpdateBy = $data_q1['LastUpdateBy'];
                            $KetAlatReqDt = htmlspecialchars($data_q1['KetAlatReqDt']);
                            $StatusAlatReqDt = $data_q1['StatusAlatReqDt'];
                            $TglAlatReqDt = $data_q1['TglAlatReqDt'];
                            $TglAlatInstallDt = $data_q1['TglAlatInstallDt'];
                            $TypeProses = $data_q1['TypeProses'];


                            if ($StatusAlatReqDt == 'a') {
                                $StatusAlatReqDt_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval PM';
                            } else if ($StatusAlatReqDt == 'b') {
                                $StatusAlatReqDt_Kata = '<i class="fa-solid fa-lock text-warning"></i>  Sedang Diproses HO';
                            } else if ($StatusAlatReqDt == 'c') {
                                $StatusAlatReqDt_Kata = '<i class="fa-solid fa-lock text-danger"></i>   Sudah Diorder HO';
                            }

                            if ($TypeProses == 'S') {
                                //cek SPK dari tr_spk_finalsewaalat_hd
                                $q5 = mysqli_query($koneksi, "SELECT
                                                                IdSpkSewaHd,
                                                                StatusSpkSewaHd
                                                            FROM
                                                                tr_spk_finalsewaalat_hd
                                                            WHERE
                                                                IdAlatReqDt = '" . $IdAlatReqDt . "'
                                                            ");
                                $data_q5 = mysqli_fetch_array($q5);
                            } else if ($TypeProses == 'B') {
                                //cek SPK dari tr_spk_finalsewaalat_hd
                                $q5 = mysqli_query($koneksi, "SELECT
                                                                IdSpkAlatbeliHd as IdSpkSewaHd,
                                                                StatusSpkAlatbeliHd as StatusSpkSewaHd
                                                            FROM
                                                                tr_spk_alatbeli_hd
                                                            WHERE
                                                                IdAlatReqDt = '" . $IdAlatReqDt . "'
                                                            ");
                                $data_q5 = mysqli_fetch_array($q5);
                            }

                            $StatusSpkSewaHd_header = $data_q5['StatusSpkSewaHd'];
                            $IdSpkSewaHd_header = $data_q5['IdSpkSewaHd'];

                        ?>
                            <tr>
                                <td><?php echo $NoReqDo; ?></td>
                                <td><?php echo $IdAlatReqDt; ?></td>
                                <td>
                                    <quote hidden><?php echo $TglAlatReqDt; ?></quote>
                                    <?php echo datetoindo($TglAlatReqDt); ?>
                                </td>
                                <td>
                                    <quote hidden><?php echo $TglAlatInstallDt; ?></quote>
                                    <?php echo datetoindo($TglAlatInstallDt); ?>
                                </td>
                                <td class="col-sm-3"><?php echo $KetAlatReqDt; ?></td>
                                <td><?php echo $StatusAlatReqDt_Kata; ?></td>
                                <td class="text-center col-sm-1">
                                    <?php
                                    if ($StatusAlatReqDt == 'a') {
                                        if (in_array('28_y', $ValidasiInput)) {
                                    ?>
                                            <a data-toggle="modal" data-target="#Form_DelReqAlat" onclick="DelReqAlat(<?php echo $NoReqDo; ?>);" class="btn btn-danger btn-xs">Del</a>
                                        <?php
                                        }
                                        if (in_array('28_y', $ValidasiApprove)) {
                                        ?>
                                            <a data-toggle="modal" data-target="#Form_ApproveReqAlat" onclick="ApproveReqAlat(<?php echo $NoReqDo; ?>);" class="btn btn-success btn-xs">Approve</a>
                                    <?php
                                        }
                                    }
                                    ?>
                                </td>
                            </tr>

                            <input type="number" id="IdAlatReqDtDo_view-<?php echo $NoReqDo; ?>" value="<?php echo $IdAlatReqDt; ?>" readonly hidden>
                            <input type="text" id="TglAlatInstallDtDo_view-<?php echo $NoReqDo; ?>" value="<?php echo datetoindo($TglAlatInstallDt); ?>" readonly hidden>
                            <input type="text" id="KetAlatReqDtDo_view-<?php echo $NoReqDo; ?>" value="<?php echo $KetAlatReqDt; ?>" readonly hidden>

                        <?php
                            $NoReqDo++;
                        }
                        ?>

                    </tbody>
                </table>
            </div>
    <?php
        }
    }
    ?>
</div>

<!-- table properties -->
<script>
    $(function() {
        $('#example-Request').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [5, "desc"],
                [1, "asc"]
            ],
            "language": {
                "decimal": ",",
                "thousands": "."
            }
        });
    });
</script>

<!-- Approval alat -->
<script>
    function ApproveReqAlat(Id) {
        $("#PesanError_ApproveReqAlat, #Loading_ApproveReqAlat, #BtnReset_ApproveReqAlat").hide();
        $("#ModalTitle_ApproveReqAlat").html("Alat Approval");
        $('#Form_ApproveReqAlat').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProject_Default_FormApproveReqAlat").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormApproveReqAlat").val(PakaiRapDefault).attr("readonly", "readonly");

        //contetn
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProject_Default_FormApproveReqAlat").val(NmProject_Default).attr("readonly", "readonly");

        var TglAlatInstallDtDo_view = $("#TglAlatInstallDtDo_view-" + Id).val();
        $("#TglAlatInstallDt_FormApproveReqAlat").val(TglAlatInstallDtDo_view).attr("readonly", "readonly");

        var KetAlatReqDtDo_view = $("#KetAlatReqDtDo_view-" + Id).val();
        $("#KetAlatReqDt_FormApproveReqAlat").val(KetAlatReqDtDo_view).attr("readonly", "readonly");

        var IdAlatReqDtDo_view = $("#IdAlatReqDtDo_view-" + Id).val();
        $("#IdAlatReqDt_FormApproveReqAlat").val(IdAlatReqDtDo_view).attr("readonly", "readonly");



        //tele
        var TelegramNotif_Default = $("#TelegramNotif_Default").val();
        $("#TelegramNotif_FormApproveReqAlat").val(TelegramNotif_Default).attr("readonly", "readonly");
    }
</script>

<!-- Del alat -->
<script>
    function DelReqAlat(Id) {
        $("#PesanError_DelReqAlat, #Loading_DelReqAlat, #BtnReset_DelReqAlat").hide();
        $("#ModalTitle_DelReqAlat").html("Delete Request");
        $('#Form_DelReqAlat').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProject_Default_FormDelReqAlat").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormDelReqAlat").val(PakaiRapDefault).attr("readonly", "readonly");


        //content
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProject_Default_FormDelReqAlat").val(NmProject_Default).attr("readonly", "readonly");

        var TglAlatInstallDtDo_view = $("#TglAlatInstallDtDo_view-" + Id).val();
        $("#TglAlatInstallDt_FormDelReqAlat").val(TglAlatInstallDtDo_view).attr("readonly", "readonly");

        var KetAlatReqDtDo_view = $("#KetAlatReqDtDo_view-" + Id).val();
        $("#KetAlatReqDt_FormDelReqAlat").val(KetAlatReqDtDo_view).attr("readonly", "readonly");

        var IdAlatReqDtDo_view = $("#IdAlatReqDtDo_view-" + Id).val();
        $("#IdAlatReqDt_FormDelReqAlat").val(IdAlatReqDtDo_view).attr("readonly", "readonly");


        //tele
        var TelegramNotif_Default = $("#TelegramNotif_Default").val();
        $("#TelegramNotif_FormDelReqAlat").val(TelegramNotif_Default).attr("readonly", "readonly");
    }
</script>