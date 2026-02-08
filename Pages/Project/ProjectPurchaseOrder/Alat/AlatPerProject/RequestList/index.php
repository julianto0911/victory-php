<?php
if (in_array('65_y', $ValidasiAccess)) {
    echo '<div class="row">';
    //ambil data dari tr_alat_req_dt
    $q1 = mysqli_query($koneksi, "SELECT
                                    IdAlatReqDt,
                                    KetAlatReqDt,
                                    StatusAlatReqDt,
                                    LastUpdateBy,
                                    TglAlatReqDt,
                                    TglAlatInstallDt,
                                    NoteHo
                                FROM
                                    tr_alat_req_dt
                                WHERE
                                    IdProject = '" . $IdProjectDefault . "' AND
                                    StatusAlatReqDt = 'b'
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
            <table class="table table-hover table-sm table-bordered" style="width: 100%;" id="example-ReqHo">
                <thead>
                    <tr>
                        <th colspan="4" class="text-center bg-danger">PROJECT REQUEST</th>
                        <th colspan="4" class="text-center bg-success">HEAD OFFICE PROCESSING</th>
                    </tr>
                    <tr>
                        <th>No</th>
                        <th>Req ID</th>
                        <th>Date</th>
                        <th>Req Description</th>
                        <th>Note Comparation</th>
                        <th>Buy Comparation</th>
                        <th>Rent Comparation</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $NoReq = 1;
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdAlatReqDt = $data_q1['IdAlatReqDt'];
                        $LastUpdateBy = $data_q1['LastUpdateBy'];
                        $KetAlatReqDt = $data_q1['KetAlatReqDt'];
                        $StatusAlatReqDt = $data_q1['StatusAlatReqDt'];
                        $TglAlatReqDt = $data_q1['TglAlatReqDt'];
                        $TglAlatInstallDt = $data_q1['TglAlatInstallDt'];

                        if ($StatusAlatReqDt == 'b') {
                            $StatusAlatReqDt_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                        }

                        $NoteHo = $data_q1['NoteHo'];

                    ?>
                        <tr>
                            <td style="width: 5%;"><?php echo $NoReq; ?></td>
                            <td style="width: 5%;">
                                <?php echo $IdAlatReqDt; ?><br>
                                <?php echo $StatusAlatReqDt_Kata; ?>
                            </td>
                            <td style="width: 15%;">
                                Input : <?php echo datetoindo($TglAlatReqDt); ?><br>
                                Pakai : <?php echo datetoindo($TglAlatInstallDt); ?>
                            </td>
                            <td style="width: 20%;"><?php echo ucwords($KetAlatReqDt); ?></td>
                            <td>
                                <div class=" row">
                                    <div class="col-sm">
                                        <?php
                                        if ($NoteHo == '') {
                                        ?>
                                            <div class="row">
                                                <div class="col-sm text-right">
                                                    <br>
                                                    <?php
                                                    if (in_array('65_y', $ValidasiInput)) {
                                                    ?>
                                                        <a data-toggle="modal" data-target="#Form_AddNoteHo" onclick="AddNoteHo(<?php echo $NoReq; ?>)" class="text-success text-bold">Add &nbsp; &nbsp; </a>
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="row">
                                                <div class="col-sm">
                                                    <i class="fa-solid fa-play text-success"></i> &nbsp; <?php echo ucwords($NoteHo); ?>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-sm text-right">
                                                    <?php
                                                    if (in_array('65_y', $ValidasiInput)) {
                                                    ?>
                                                        <a data-toggle="modal" data-target="#Form_EditNoteHo" onclick="EditNoteHo(<?php echo $NoReq; ?>);" class="text-warning text-bold">Edit &nbsp; &nbsp; </a>
                                                        <a data-toggle="modal" data-target="#Form_DelNoteHo" onclick="DelNoteHo(<?php echo $NoReq; ?>);" class="text-danger text-bold">Del &nbsp; &nbsp;</a>
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <!-- Buy Komparasi -->
                                <?php
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_alat_req_komp.IdAlatKomp,
                                                                tr_alat_req_komp.TglAlatKomp,
                                                                ms_supplier.NmSupplier,
                                                                tr_alat_req_komp.DppHargaSatuan
                                                            FROM
                                                                tr_alat_req_komp,
                                                                ms_supplier
                                                            WHERE
                                                                tr_alat_req_komp.IdAlatReqDt = '" . $IdAlatReqDt . "' AND
                                                                tr_alat_req_komp.TypeAlatKomp = 'B' AND
                                                                ms_supplier.IdSupplier = tr_alat_req_komp.IdSupplier
                                                            ");
                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                    $IdAlatKomp = $data_q2['IdAlatKomp'];
                                    $TglAlatKomp  = $data_q2['TglAlatKomp'];
                                    $NmSupplier   = $data_q2['NmSupplier'];
                                    $DppHargaSatuan  = $data_q2['DppHargaSatuan'];

                                ?>
                                    <div class="row">
                                        <div class="col-sm">
                                            <i class="fa-solid fa-play text-success"></i> ID: <?php echo $IdAlatKomp; ?> <br>
                                            <?php echo datetoindo($TglAlatKomp); ?><br>
                                            <?php echo $NmSupplier; ?><br>
                                            <br>
                                        </div>
                                        <div class="col-sm text-right">
                                            <?php echo number_format($DppHargaSatuan, 0, ',', '.'); ?><br>
                                            <?php
                                            if (in_array('65_y', $ValidasiInput)) {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_DelKompAlat" onclick="DelKompAlat(<?php echo $IdAlatKomp; ?>);" class="text-danger text-bold">Del</a>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <input type="number" value="<?php echo $IdAlatKomp; ?>" id="IdAlatKomp_view-<?php echo $IdAlatKomp; ?>" readonly hidden>
                                    <input type="number" value="<?php echo $IdAlatReqDt; ?>" id="IdAlatReqDtDetail_view-<?php echo $IdAlatKomp; ?>" readonly hidden>
                                <?php
                                }


                                ?>
                            </td>
                            <td>
                                <!-- Rental Komparasi -->
                                <?php
                                $q3 = mysqli_query($koneksi, "SELECT
                                                                    tr_alat_req_komp.IdAlatKomp,
                                                                    tr_alat_req_komp.TglAlatKomp,
                                                                    ms_supplier.NmSupplier,
                                                                    tr_alat_req_komp.DppHargaSatuan
                                                                FROM
                                                                    tr_alat_req_komp,
                                                                    ms_supplier
                                                                WHERE
                                                                    tr_alat_req_komp.IdAlatReqDt = '" . $IdAlatReqDt . "' AND
                                                                    tr_alat_req_komp.TypeAlatKomp = 'S' AND
                                                                    ms_supplier.IdSupplier = tr_alat_req_komp.IdSupplier
                                                                ");

                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                    $IdAlatKomp = $data_q3['IdAlatKomp'];
                                    $TglAlatKomp  = $data_q3['TglAlatKomp'];
                                    $NmSupplier   = $data_q3['NmSupplier'];
                                    $DppHargaSatuan  = $data_q3['DppHargaSatuan'];

                                ?>
                                    <div class="row">
                                        <div class="col-sm">
                                            <i class="fa-solid fa-play text-success"></i> ID: <?php echo $IdAlatKomp; ?> <br>
                                            <?php echo datetoindo($TglAlatKomp); ?><br>
                                            <?php echo $NmSupplier; ?><br>
                                            <br>
                                        </div>
                                        <div class="col-sm text-right">
                                            <?php echo number_format($DppHargaSatuan, 0, ',', '.'); ?><br>
                                            <?php
                                            if (in_array('65_y', $ValidasiInput)) {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_DelKompAlat" onclick="DelKompAlat(<?php echo $IdAlatKomp; ?>);" class="text-danger text-bold">Del</a>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <input type="number" value="<?php echo $IdAlatKomp; ?>" id="IdAlatKomp_view-<?php echo $IdAlatKomp; ?>" readonly hidden>
                                    <input type="number" value="<?php echo $IdAlatReqDt; ?>" id="IdAlatReqDtDetail_view-<?php echo $IdAlatKomp; ?>" readonly hidden>
                                <?php
                                }


                                ?>
                            </td>

                            <td class="text-center" style="width: 5%;">
                                <!-- button action -->
                                <div class="btn-group btn-group-sm col-sm">
                                    <button type="button" class="btn btn-default" data-toggle="dropdown">Action</button>
                                    <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown"><span class="sr-only">Toggle Dropdown</span></button>
                                    <div class="dropdown-menu" role="menu">
                                        <?php
                                        if ($StatusAlatReqDt == 'b') {
                                            if (in_array('65_y', $ValidasiInput)) {
                                        ?>
                                                <a class="dropdown-item" data-toggle="modal" data-target="#Form_KompAlat" onclick="KompAlat(<?php echo $NoReq; ?>);">Price Comparasion</a>
                                                <a class="dropdown-item" data-toggle="modal" data-target="#Form_RejectHoAlat" onclick="RejectHoAlat(<?php echo $NoReq; ?>);">Reject Back to Project</a>
                                            <?php
                                            }
                                            if (in_array('65_y', $ValidasiPost)) {
                                            ?>
                                                <a class="dropdown-item" data-toggle="modal" data-target="#Form_AddSpkSewa" onclick="AddSpkSewa(<?php echo $NoReq; ?>);">Create PO Sewa</a>
                                            <?php
                                            }
                                            if (in_array('65_y', $ValidasiPost)) {
                                            ?>
                                                <a class="dropdown-item" data-toggle="modal" data-target="#Form_AddSpkBeli" onclick="AddSpkBeli(<?php echo $NoReq; ?>);">Create PO Beli</a>
                                            <?php
                                            }
                                            if (in_array('65_y', $ValidasiPost)) {
                                            ?>
                                                <a class="dropdown-item" data-toggle="modal" data-target="#Form_AddMaintain" onclick="AddSpkMaintain(<?php echo $NoReq; ?>);">Create PO Maintenance</a>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <input type="text" id="IdAlatReqDt_view-<?php echo $NoReq; ?>" value="<?php echo $IdAlatReqDt; ?>" readonly hidden>
                        <input type="text" id="TglAlatInstallDt_view-<?php echo $NoReq; ?>" value="<?php echo datetoindo($TglAlatInstallDt); ?>" readonly hidden>
                        <input type="text" id="KetAlatReqDt_view-<?php echo $NoReq; ?>" value="<?php echo $KetAlatReqDt; ?>" readonly hidden>
                        <input type="text" id="NoteHo_view-<?php echo $NoReq; ?>" value="<?php echo $NoteHo; ?>" readonly hidden>
                    <?php

                        $NoReq++;
                    }
                    ?>
                </tbody>
            </table>

            <!-- table properties -->
            <script>
                $(function() {
                    $('#example-ReqHo').DataTable({
                        "paging": false,
                        "lengthChange": true,
                        "searching": true,
                        "ordering": true,
                        "info": false,
                        "autoWidth": true,
                        "responsive": true,
                    });
                });
            </script>

            <!-------------------------------------- NOTE -------------------------------->
            <!-- add ho note -->
            <script>
                function AddNoteHo(NoReq) {
                    $("#PesanError_AddNoteHo, #Loading_AddNoteHo, #BtnReset_AddNoteHo").hide();
                    $("#ModalTitle_AddNoteHo").html("Add HO Note");
                    $('#Form_AddNoteHo').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormAddNoteHo").val(IdProject_Default).attr("readonly", "readonly");


                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormAddNoteHo").val(PakaiRapDefault).attr("readonly", "readonly");


                    //conternt
                    var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + NoReq).val();
                    $("#IdAlatReqDt_FormAddNoteHo").val(IdAlatReqDt_view).attr("readonly", "readonly");


                    var KetAlatReqDt_view = $("#KetAlatReqDt_view-" + NoReq).val();
                    $("#KetAlatReqDt_FormAddNoteHo").val(KetAlatReqDt_view).attr("readonly", "readonly");

                    //tele
                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormAddNoteHo").val(NmProject_Default).attr("readonly", "readonly");

                    var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                    $("#TelegramNotifDefault_FormAddNoteHo").val(TelegramNotif_Default).attr("readonly", "readonly");

                }
            </script>

            <!-- edit ho note -->
            <script>
                function EditNoteHo(NoReq) {
                    $("#PesanError_EditNoteHo, #Loading_EditNoteHo, #BtnReset_EditNoteHo").hide();
                    $("#ModalTitle_EditNoteHo").html("Edit HO Note");
                    $('#Form_EditNoteHo').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormEditNoteHo").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormEditNoteHo").val(PakaiRapDefault).attr("readonly", "readonly");


                    //contrent
                    var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + NoReq).val();
                    $("#IdAlatReqDt_FormEditNoteHo").val(IdAlatReqDt_view).attr("readonly", "readonly");

                    var KetAlatReqDt_view = $("#KetAlatReqDt_view-" + NoReq).val();
                    $("#KetAlatReqDt_FormEditNoteHo").val(KetAlatReqDt_view).attr("readonly", "readonly");

                    var NoteHo_view = $("#NoteHo_view-" + NoReq).val();
                    $("#NoteHo_FormEditNoteHo").val(NoteHo_view);

                    //tele
                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormEditNoteHo").val(NmProject_Default).attr("readonly", "readonly");

                    var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                    $("#TelegramNotifDefault_FormEditNoteHo").val(TelegramNotif_Default).attr("readonly", "readonly");


                }
            </script>

            <!-- Del ho note -->
            <script>
                function DelNoteHo(NoReq) {
                    $("#PesanError_DelNoteHo, #Loading_DelNoteHo, #BtnReset_DelNoteHo").hide();
                    $("#ModalTitle_DelNoteHo").html("Delete HO Note");
                    $('#Form_DelNoteHo').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //Default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormDelNoteHo").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormDelNoteHo").val(PakaiRapDefault).attr("readonly", "readonly");

                    //contetnt
                    var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + NoReq).val();
                    $("#IdAlatReqDt_FormDelNoteHo").val(IdAlatReqDt_view).attr("readonly", "readonly");

                    var KetAlatReqDt_view = $("#KetAlatReqDt_view-" + NoReq).val();
                    $("#KetAlatReqDt_FormDelNoteHo").val(KetAlatReqDt_view).attr("readonly", "readonly");

                    var NoteHo_view = $("#NoteHo_view-" + NoReq).val();
                    $("#NoteHo_FormDelNoteHo").val(NoteHo_view).attr("readonly", "readonly");

                    //tele
                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormDelNoteHo").val(NmProject_Default).attr("readonly", "readonly");

                    var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                    $("#TelegramNotifDefault_FormDelNoteHo").val(TelegramNotif_Default).attr("readonly", "readonly");
                }
            </script>

            <!----------------------- REJECT BACK TO PROJECT ----------------------------->
            <script>
                function RejectHoAlat(NoReq) {
                    $("#PesanError_RejectHoAlat, #Loading_RejectHoAlat, #BtnReset_RejectHoAlat").hide();
                    $("#ModalTitle_RejectHoAlat").html("Reject Request Alat");
                    $('#Form_RejectHoAlat').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormRejectHoAlat").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormRejectHoAlat").val(PakaiRapDefault).attr("readonly", "readonly");

                    //content
                    var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + NoReq).val();
                    $("#IdAlatReqDt_FormRejectHoAlat").val(IdAlatReqDt_view).attr("readonly", "readonly");

                    var KetAlatReqDt_view = $("#KetAlatReqDt_view-" + NoReq).val();
                    $("#KetAlatReqDt_FormRejectHoAlat").val(KetAlatReqDt_view).attr("readonly", "readonly");

                    //tele
                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormRejectHoAlat").val(NmProject_Default).attr("readonly", "readonly");

                    var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                    $("#TelegramNotifDefault_FormRejectHoAlat").val(TelegramNotif_Default).attr("readonly", "readonly");
                }
            </script>

            <!-------------------------- PRICE COMPARASION ------------------------------->
            <script>
                function KompAlat(NoReq) {
                    $("#PesanError_KompAlat, #Loading_KompAlat, #BtnReset_KompAlat").hide();
                    $("#ModalTitle_KompAlat").html("Price Comparasion");
                    $('#Form_KompAlat').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormKompAlat").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormKompAlat").val(PakaiRapDefault).attr("readonly", "readonly");


                    //content
                    var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + NoReq).val();
                    $("#IdAlatReqDt_FormKompAlat").val(IdAlatReqDt_view).attr("readonly", "readonly");

                    var KetAlatReqDt_view = $("#KetAlatReqDt_view-" + NoReq).val();
                    $("#KetAlatReqDt_FormKompAlat").val(KetAlatReqDt_view).attr("readonly", "readonly");

                    var NoteHo_view = $("#NoteHo_view-" + NoReq).val();
                    $("#NoteHo_FormKompAlat").val(NoteHo_view).attr("readonly", "readonly");

                    //tele
                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormKompAlat").val(NmProject_Default).attr("readonly", "readonly");

                    var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                    $("#TelegramNotifDefault_FormKompAlat").val(TelegramNotif_Default).attr("readonly", "readonly");

                }
            </script>

            <script>
                function DelKompAlat(IdAlatKomp) {
                    $("#PesanError_DelKompAlat, #Loading_DelKompAlat, #BtnReset_DelKompAlat").hide();
                    $("#ModalTitle_DelKompAlat").html("Delete Price Comparasion");
                    $('#Form_DelKompAlat').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormDelKompAlat").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormDelKompAlat").val(PakaiRapDefault).attr("readonly", "readonly");

                    //content
                    var IdAlatKomp_view = $("#IdAlatKomp_view-" + IdAlatKomp).val();
                    $("#IdAlatKomp_FormDelKompAlat").val(IdAlatKomp_view).attr("readonly", "readonly");

                    var IdAlatReqDtDetail_view = $("#IdAlatReqDtDetail_view-" + IdAlatKomp).val();
                    $("#IdAlatReqDtDetail_FormDelKompAlat").val(IdAlatReqDtDetail_view).attr("readonly", "readonly");

                    //tele
                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormDelKompAlat").val(NmProject_Default).attr("readonly", "readonly");

                    var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                    $("#TelegramNotifDefault_FormDelKompAlat").val(TelegramNotif_Default).attr("readonly", "readonly");


                }
            </script>

            <!-------------------------- CREATE SPK BELI ------------------------------->
            <script>
                function AddSpkBeli(NoReq) {
                    $("#PesanError_AddSpkBeli, #Loading_AddSpkBeli, #BtnReset_AddSpkBeli, #DetailNotesDiv, #DetailPakaiBudgetBeliDiv").hide();
                    $("#ModalTitle_AddSpkBeli").html("Create SPK Beli Alat");
                    $('#Form_AddSpkBeli').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormAddSpkBeli").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormAddSpkBeli").val(PakaiRapDefault).attr("readonly", "readonly");

                    //content
                    var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + NoReq).val();
                    $("#IdAlatReqDt_FormAddSpkBeli").val(IdAlatReqDt_view).attr("readonly", "readonly");

                    //tele
                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormAddSpkBeli").val(NmProject_Default).attr("readonly", "readonly");

                    var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                    $("#TelegramNotifDefault_FormAddSpkBeli").val(TelegramNotif_Default).attr("readonly", "readonly");
                }
            </script>

            <!-------------------------- CREATE SPK SEWA ------------------------------->
            <script>
                function AddSpkSewa(NoReq) {
                    $("#PesanError_AddSpkSewa, #Loading_AddSpkSewa, #BtnReset_AddSpkSewa, #DetailNotesDiv").hide();
                    $("#ModalTitle_AddSpkSewa").html("Create SPK Sewa Alat");
                    $('#Form_AddSpkSewa').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormAddSpkSewa").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormAddSpkSewa").val(PakaiRapDefault).attr("readonly", "readonly");

                    //content
                    var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + NoReq).val();
                    $("#IdAlatReqDt_FormAddSpkSewa").val(IdAlatReqDt_view).attr("readonly", "readonly");

                    //tele
                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormAddSpkSewa").val(NmProject_Default).attr("readonly", "readonly");

                    var TelegramNotif_Default = $("#TelegramNotif_Default").val();
                    $("#TelegramNotifDefault_FormAddSpkSewa").val(TelegramNotif_Default).attr("readonly", "readonly");


                }
            </script>

            <!-------------------------- CREATE SPK MAINTAIN ------------------------------->
            <script>
                function AddSpkMaintain(NoReq) {
                    $("#PesanError_AddSpkMaintain, #Loading_AddSpkMaintain, #BtnReset_AddSpkMaintain, #DetailNotesDiv, #DetailPakaiBudgetMaintainDiv").hide();
                    $("#ModalTitle_AddSpkMaintain").html("Create SPK Maintenance ");
                    $('#Form_AddSpkMaintain').modal({
                        backdrop: 'static',
                        keyboard: false
                    });

                    //default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormAddSpkMaintain").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormAddSpkMaintain").val(PakaiRapDefault).attr("readonly", "readonly");

                    //content
                    var IdAlatReqDt_view = $("#IdAlatReqDt_view-" + NoReq).val();
                    $("#IdAlatReqDt_FormAddSpkMaintain").val(IdAlatReqDt_view).attr("readonly", "readonly");

                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormAddSpkMaintain").val(NmProject_Default).attr("readonly", "readonly");

                    var KetAlatReqDt_view = $("#KetAlatReqDt_view-" + NoReq).val();
                    $("#KetAlatReqDt_FormAddSpkMaintain").val(KetAlatReqDt_view).attr("readonly", "readonly");


                }
            </script>

        </div>
<?php
    }
    echo '</div>';
} else {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
}
?>