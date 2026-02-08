<div class="row">
    <div class="col-sm">
        <a data-toggle="modal" data-target="#Form_AddReminder" onclick="AddReminder();" class="btn btn-primary btn-xs col-2">Add New</a>
    </div>
</div>

<br>
<?php include 'Function/DatePendek.php'; ?>

<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Status</th>
                    <th>Reminder Date</th>
                    <th>Description</th>
                    <th>Create</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $No = 1;
                $q60 = mysqli_query($koneksi, "SELECT
                                                    tr_reminder_hd.TglReminder,
                                                    tr_reminder_hd.IdReminderHd,
                                                    ms_reminder.NmMsReminder,
                                                    tr_reminder_hd.CatReminder,
                                                    tr_reminder_hd.Aktif,
                                                    tr_reminder_hd.LastUpdateBy AS CreateBy,
                                                    tr_reminder_hd.LastUpdateDate AS CreateDate,
                                                    tr_reminder_hd.IdMsReminder
                                                FROM
                                                    tr_reminder_hd
                                                    JOIN ms_reminder ON tr_reminder_hd.IdMsReminder = ms_reminder.IdMsReminder
                                                WHERE
                                                    tr_reminder_hd.Module = 'ASM' AND
                                                    tr_reminder_hd.IdTransaksi = '$IdAssetProject'
                                            ");
                while ($data_q60 = mysqli_fetch_assoc($q60)) {
                    $IdReminderHd  = $data_q60['IdReminderHd'];
                    $TglReminder = $data_q60['TglReminder'];
                    $NmMsReminder = $data_q60['NmMsReminder'];
                    $CatReminder = $data_q60['CatReminder'];

                    $Aktif = $data_q60['Aktif'];
                    if ($Aktif == 'Y') {
                        $AktifKata = '<quote class="text-success"><i class="fa-regular fa-bell"></i></quote>';
                    } else {
                        $AktifKata = '<quote class="text-danger"><i class="fa-regular fa-bell-slash"></i></quote>';
                    }

                    $CreateBy = $data_q60['CreateBy'];
                    $CreateDate = $data_q60['CreateDate'];

                    $IdMsReminder = $data_q60['IdMsReminder'];

                ?>
                    <tr>
                        <td class="text-center"><?php echo $IdReminderHd; ?></td>
                        <td class="text-center"><?php echo $AktifKata; ?></td>
                        <td><?php echo datetoindo($TglReminder); ?></td>
                        <td><?php echo  $NmMsReminder . '<br><quote class="text-muted">' . $CatReminder . '</quote>'; ?></td>
                        <td><?php echo $CreateBy . '<br><quote class="text-muted">' . $CreateDate . '</quote>'; ?></td>
                        <td class="text-right">
                            <a data-toggle="modal" data-target="#Form_DelReminder" onclick="DelReminder(<?php echo $No; ?>);" class="btn btn-danger btn-xs" title="Delete"><i class="fa-solid fa-trash-can"></i></a>
                            <a data-toggle="modal" data-target="#Form_EditReminder" onclick="EditReminder(<?php echo $No; ?>);" class="btn btn-warning btn-xs" title="Update"><i class="fa-solid fa-pen-to-square"></i></a>
                        </td>
                    </tr>

                    <input type="text" id="CatReminder_view-<?php echo $No; ?>" value="<?php echo $CatReminder; ?>" hidden readonly>
                    <input type="text" id="IdMsReminder_view-<?php echo $No; ?>" value="<?php echo $IdMsReminder; ?>" hidden readonly>
                    <input type="text" id="TglReminder_view-<?php echo $No; ?>" value="<?php echo DatePendek($TglReminder); ?>" hidden readonly>
                    <input type="text" id="IdReminderHd_view-<?php echo $No; ?>" value="<?php echo $IdReminderHd; ?>" hidden readonly>

                    <input type="text" id="Aktif_view-<?php echo $No; ?>" value="<?php echo $Aktif; ?>" readonly hidden>
                <?php
                    $No++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>



<!-- add spec -->
<script>
    function AddReminder() {
        $("#PesanError_AddReminder, #Loading_AddReminder, #BtnReset_AddReminder").hide();
        $("#ModalTitle_AddReminder").html("Add New Reminder");
        $('#Form_AddReminder').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormAddReminder").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormAddReminder").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormAddReminder").val(NmAsset_view).attr("readonly", "readonly");

    }
</script>

<!-- Del spec -->
<script>
    function DelReminder(No) {
        $("#PesanError_DelReminder, #Loading_DelReminder, #BtnReset_DelReminder").hide();
        $("#ModalTitle_DelReminder").html("Delete Reminder");
        $('#Form_DelReminder').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fokuskan ke tombol close atau input pertama agar tidak menabrak aturan aria
            $('#BtnClose_DelReminder').focus();
        });

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormDelReminder").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormDelReminder").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormDelReminder").val(NmAsset_view).attr("readonly", "readonly");

        var CatReminder_view = $("#CatReminder_view-" + No).val();
        $("#KetReminder_FormDelReminder").val(CatReminder_view).attr("readonly", "readonly");

        var IdMsReminder_view = $("#IdMsReminder_view-" + No).val();
        $("#IdMsReminder_FormDelReminder").val(IdMsReminder_view).attr("readonly", "readonly");


        var TglReminder_view = $("#TglReminder_view-" + No).val();
        $("#TglReminder_FormDelReminder").val(TglReminder_view).attr("readonly", "readonly");

        var IdReminderHd_view = $("#IdReminderHd_view-" + No).val();
        $("#IdReminderHd_FormDelReminder").val(IdReminderHd_view).attr("readonly", "readonly");



    }
</script>


<!-- update spec -->
<script>
    function EditReminder(No) {
        $("#PesanError_EditReminder, #Loading_EditReminder, #BtnReset_EditReminder").hide();
        $("#ModalTitle_EditReminder").html("Update Reminder");
        $('#Form_EditReminder').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_EditReminder').focus();
        });

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormEditReminder").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormEditReminder").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormEditReminder").val(NmAsset_view).attr("readonly", "readonly");

        var CatReminder_view = $("#CatReminder_view-" + No).val();
        $("#KetReminder_FormEditReminder").val(CatReminder_view);

        var IdMsReminder_view = $("#IdMsReminder_view-" + No).val();
        $("#IdMsReminder_FormEditReminder").val(IdMsReminder_view).attr("readonly", "readonly");


        var TglReminder_view = $("#TglReminder_view-" + No).val();
        $("#TglReminder_FormEditReminder").val(TglReminder_view);

        var IdReminderHd_view = $("#IdReminderHd_view-" + No).val();
        $("#IdReminderHd_FormEditReminder").val(IdReminderHd_view).attr("readonly", "readonly");

        var Aktif_view = $("#Aktif_view-" + No).val();
        $("#Aktif_FormEditReminder").val(Aktif_view);




    }
</script>