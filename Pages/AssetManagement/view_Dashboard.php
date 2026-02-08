<style>
    /* Coret teks dan ubah warna checkbox */
    .todo-item.completed .text,
    .todo-item.completed .text-muted {
        text-decoration: line-through;
        opacity: 0.6;
    }

    /* Style untuk iCheck saat checked */
    .icheckbox_flat-blue.checked {
        background-color: #4CAF50;
    }
</style>
<div class="row">
    <!-- reminder -->
    <div class="col-sm">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fa-solid fa-volume-high"></i>
                    Reminder
                </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <ul class="todo-list" data-widget="todo-list">
                    <?php
                    $today = date('Y-m-d');
                    //$today = date('2026-05-09');
                    $reminder_date = date('Y-m-d', strtotime($today . ' +30 days'));

                    //echo 'today = ' . $today . '<br>';
                    //echo 'reminder_date = ' . $reminder_date . '<br>';

                    $q000 = mysqli_query($koneksi, "SELECT
                                                        tr_reminder_hd.IdReminderHd,
                                                        ms_reminder.NmMsReminder,
                                                        tr_reminder_hd.CatReminder,
                                                        tr_reminder_hd.IdTransaksi AS IdAsset,
                                                        tr_asset_project_hd.NmAsset,
                                                        tr_reminder_hd.TglReminder AS DueDate,
                                                        tr_asset_project_hd.IdProjectLokasiAlat AS IdProjectLokasiAlat,
                                                        tr_reminder_hd.is_paid,
                                                        tr_reminder_hd.LastPayment
                                                    FROM
                                                        tr_reminder_hd
                                                        JOIN ms_reminder ON tr_reminder_hd.IdMsReminder = ms_reminder.IdMsReminder
                                                        JOIN tr_asset_project_hd ON tr_reminder_hd.IdTransaksi = tr_asset_project_hd.IdAssetProject
                                                    WHERE
                                                        tr_reminder_hd.Module = 'ASM' AND
                                                        tr_reminder_hd.Aktif = 'Y' AND
                                                        -- Cek TglReminder dalam 30 hari ke depan (tanpa tahun)
                                                        DATE_FORMAT(tr_reminder_hd.TglReminder, '%m-%d') BETWEEN DATE_FORMAT('$today', '%m-%d') AND DATE_FORMAT('$reminder_date', '%m-%d')
                                                        AND
                                                        (
                                                            tr_reminder_hd.LastPayment IS NULL
                                                            OR
                                                            YEAR(tr_reminder_hd.LastPayment) < YEAR('$today')
                                                        )
                                                        AND tr_reminder_hd.is_paid = 0  
                                                        OR
                                                        tr_reminder_hd.Module = 'ASM' AND
                                                        tr_reminder_hd.Aktif = 'Y' AND
                                                        tr_reminder_hd.is_paid = 1
                                                    ORDER BY
                                                        tr_reminder_hd.is_paid ASC,
                                                        tr_reminder_hd.TglReminder ASC
                                                    ");

                    $ada_q000 = mysqli_num_rows($q000);
                    if ($ada_q000 > 0) {
                        $NoCheck = 1;
                        while ($data_q000 = mysqli_fetch_assoc($q000)) {
                            $IdReminderHd = $data_q000['IdReminderHd'];
                            $NmMsReminder = $data_q000['NmMsReminder'];
                            $CatReminder = $data_q000['CatReminder'];

                            $IdAsset = $data_q000['IdAsset'];
                            $NmAsset = $data_q000['NmAsset'];

                            $DueDate = $data_q000['DueDate'];

                            $IdProjectLokasiAlat = $data_q000['IdProjectLokasiAlat'];
                            if ($IdProjectLokasiAlat) {
                                $q100 = mysqli_query($koneksi, "SELECT
                                                                    NmProject AS NmProjectLokasiAlat
                                                                FROM
                                                                    tr_project
                                                                WHERE
                                                                    IdProject = '$IdProjectLokasiAlat'
                                                                ");
                                $data_q100 = mysqli_fetch_assoc($q100);
                                $NmProjectLokasiAlat = $data_q100['NmProjectLokasiAlat'];

                                $TampilLokasiAlat = $IdProjectLokasiAlat . '-' . $NmProjectLokasiAlat;
                            } else {
                                $TampilLokasiAlat = 'Not Detected';
                            }



                            $is_paid  = $data_q000['is_paid'];
                            $LastPayment = $data_q000['LastPayment'];



                            // Hitung DueDate baru jika sudah dibayar
                            $NewDueDate = ($is_paid == 0 && !empty($LastPayment))
                                ? date('Y-m-d', strtotime($DueDate . ' +1 year'))
                                : $DueDate;

                            $date1 = new DateTime($today);
                            $date2 = new DateTime($NewDueDate);

                            $diff = $date1->diff($date2);
                            $SelisihHari =  $diff->days;

                            $PersenHari = 100 - (($SelisihHari / 30) * 100);

                            //echo 'DueDate = ' . $DueDate . '<br>';
                            //echo 'NewDueDate = ' . $NewDueDate . '<br>';


                    ?>

                            <div class="card">
                                <div class="card-body">
                                    <li class="<?php echo $is_paid == 1 ? 'completed' : ''; ?> todo-item">
                                        <div class="row">
                                            <div class="col-auto" style="width: 5%;">

                                                <div class="icheck-primary d-inline ml-2">
                                                    <?php
                                                    if ($is_paid == 0) {
                                                        echo '<input type="checkbox" name="todo-' . $NoCheck . '" id="todoCheck-' . $NoCheck . '" disabled>';
                                                    } else {
                                                        echo '<input type="checkbox" name="todo-' . $NoCheck . '" id="todoCheck-' . $NoCheck . '"  disabled checked>';
                                                    }
                                                    ?>

                                                    <label for="todoCheck-<?php echo $NoCheck; ?>"></label>
                                                </div>

                                            </div>
                                            <div class="col-sm">
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <span class="text"><?php echo $IdAsset; ?></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <span class="text text-muted"><?php echo ucwords(strtolower($NmAsset)); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm">
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <span class="text"><?php echo $NmMsReminder; ?></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <span class="text text-muted"><?php echo ucfirst($CatReminder); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="progress-group ">
                                                    Today
                                                    <span class="float-right "><?php echo DateTigaDigit($NewDueDate); ?></span>
                                                    <div class="progress progress-sm">
                                                        <?php
                                                        if ($PersenHari <= 33) {
                                                            echo '<div class="progress-bar bg-success" style="width: ' . $PersenHari . '%"></div>';
                                                        } else if ($PersenHari > 33 && $PersenHari <= 66) {
                                                            echo '<div class="progress-bar bg-warning" style="width: ' . $PersenHari . '%"></div>';
                                                        } else if ($PersenHari > 66) {
                                                            echo '<div class="progress-bar bg-danger" style="width: ' . $PersenHari . '%"></div>';
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </li>

                                    <div class="row">
                                        <div class="col-auto" style="width: 5%;">

                                        </div>
                                        <div class="col-sm text-left">
                                            <i class="fa-solid fa-location-dot"></i> <?php echo $TampilLokasiAlat; ?>
                                        </div>
                                        <div class="col-sm">
                                            <div class="form-group">
                                                <div class="custom-control custom-switch custom-switch-off custom-switch-on-info">
                                                    <input type="checkbox" class="custom-control-input" id="SwitchDetail-<?php echo $NoCheck; ?>">
                                                    <label class="custom-control-label small" for="SwitchDetail-<?php echo $NoCheck; ?>">Click here for Detail</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-2 text-right" style="width: 5%;">
                                            <?php
                                            if ($is_paid == 0) {
                                                echo '<a data-toggle="modal" data-target="#Form_ProsesRem" onclick="ProsesRem(' . $NoCheck . ');" class="btn btn-outline-info btn-xs"><i class="fas fa-edit fa-xs"></i></a>';
                                            } else {
                                                echo '<a data-toggle="modal" data-target="#Form_DelRem" onclick="DelRem(' . $NoCheck . ');" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-trash-can"></i></a>';
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm text-right">
                                            <span id="DetailSpec-<?php echo $NoCheck; ?>"></span>
                                            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIconSpec-<?php echo $NoCheck; ?>" style="display:none" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="text" id="IdReminderHd_view-<?php echo $NoCheck; ?>" value="<?php echo $IdReminderHd; ?>" hidden readonly>
                            <input type="text" id="IdAsset_view-<?php echo $NoCheck; ?>" value="<?php echo $IdAsset; ?>" hidden readonly>
                            <input type="text" id="NmAsset_view-<?php echo $NoCheck; ?>" value="<?php echo ucwords(strtolower($NmAsset)); ?>" hidden readonly>
                            <input type="text" id="DueDate_view-<?php echo $NoCheck; ?>" value="<?php echo DateToIndo($NewDueDate); ?>" readonly hidden>

                            <input type="text" id="NmMsReminder_view-<?php echo $NoCheck; ?>" value="<?php echo $NmMsReminder; ?>" hidden readonly>
                            <input type="text" id="CatReminder_view-<?php echo $NoCheck; ?>" value="<?php echo $CatReminder; ?>" hidden readonly>

                            <input type="text" id="IdProjectLokasiAlat_view-<?php echo $NoCheck; ?>" value="<?php echo $IdProjectLokasiAlat; ?>" hidden readonly>

                            <!-- switch Mode -->
                            <script type="text/javascript">
                                $(document).ready(function() {
                                    $("#SwitchDetail-<?php echo $NoCheck; ?>").on('change', function() {
                                        if ($(this).is(':checked')) {
                                            var NilaiValidasi = 1;
                                            var IdAsset = $('#IdAsset_view-<?php echo $NoCheck; ?>').val();
                                        } else {
                                            var NilaiValidasi = 0;
                                        }

                                        $("#loaderIconSpec-<?php echo $NoCheck; ?>").show();

                                        $.ajax({
                                            cache: false,
                                            type: 'POST',
                                            url: 'Pages/AssetManagement/DetailSpec.php',
                                            data: 'NilaiValidasi=' + NilaiValidasi + '&IdAsset=' + IdAsset,
                                            success: function(data) {

                                                $("#DetailSpec-<?php echo $NoCheck; ?>").html(data);
                                                $("#loaderIconSpec-<?php echo $NoCheck; ?>").hide();
                                            }
                                        });
                                    });
                                });
                            </script>
                    <?php
                            $NoCheck++;
                        }
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-sm-3">
        <div class="row">
            <!-- OUTSANDING ASSET & MANUAL INPUT -->
            <div class="col-sm-12">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h5>Outstanding</h5>
                        <div class="row">
                            <div class="col-sm">
                                Due Today :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Over Due :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <a href="?page=h000" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <!-- ASSET LIST -->
            <div class="col-sm-12">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h5>Asset List</h5>
                        <div class="row">
                            <div class="col-sm">
                                Due Today :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Over Due :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <a href="?page=h001" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <!-- ON SITE REQ -->
            <div class="col-sm-12">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h5>On-site Request</h5>
                        <div class="row">
                            <div class="col-sm">
                                Due Today :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                Over Due :
                            </div>
                            <div class="col-sm">
                            </div>
                        </div>
                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <a href="?page=h100&<?php echo ('detail_1=1'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Proses -->
<script>
    function ProsesRem(NoCheck) {
        $("#PesanError_ProsesRem, #BtnReset_ProsesRem, #Loading_ProsesRem").hide();
        $("#ModalTitle_ProsesRem").html("Processing");

        $('#Form_ProsesRem').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fokuskan ke tombol close atau input pertama agar tidak menabrak aturan aria
            $('#BtnClose_ProsesRem').focus();
        });


        var IdReminderHd_view = $("#IdReminderHd_view-" + NoCheck).val();
        $("#IdReminderHd_FormProsesRem").val(IdReminderHd_view).attr("readonly", "readonly");

        var IdAsset_view = $("#IdAsset_view-" + NoCheck).val();
        $("#IdAsset_FormProsesRem").val(IdAsset_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view-" + NoCheck).val();
        $("#NmAsset_FormProsesRem").val(NmAsset_view).attr("readonly", "readonly");

        var DueDate_view = $("#DueDate_view-" + NoCheck).val();
        $("#DueDate_FormProsesRem").val(DueDate_view).attr("readonly", "readonly");

        var NmMsReminder_view = $("#NmMsReminder_view-" + NoCheck).val();
        $("#NmMsReminder_FormProsesRem").val(NmMsReminder_view).attr("readonly", "readonly");

        var CatReminder_view = $("#CatReminder_view-" + NoCheck).val();
        $("#CatReminder_FormProsesRem").val(CatReminder_view).attr("readonly", "readonly");

        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view-" + NoCheck).val();
        $("#IdProjectLokasiAlat_FormProsesRem").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

    }
</script>


<!-- Delete -->
<script>
    function DelRem(NoCheck) {
        $("#PesanError_DelRem, #BtnReset_DelRem, #Loading_DelRem").hide();
        $("#ModalTitle_DelRem").html("Delete");

        $('#Form_DelRem').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_ProsesRem').focus();
        });


        var IdReminderHd_view = $("#IdReminderHd_view-" + NoCheck).val();
        $("#IdReminderHd_FormDelRem").val(IdReminderHd_view).attr("readonly", "readonly");

        var IdAsset_view = $("#IdAsset_view-" + NoCheck).val();
        $("#IdAsset_FormDelRem").val(IdAsset_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view-" + NoCheck).val();
        $("#NmAsset_FormDelRem").val(NmAsset_view).attr("readonly", "readonly");

        var DueDate_view = $("#DueDate_view-" + NoCheck).val();
        $("#DueDate_FormDelRem").val(DueDate_view).attr("readonly", "readonly");

        var NmMsReminder_view = $("#NmMsReminder_view-" + NoCheck).val();
        $("#NmMsReminder_FormDelRem").val(NmMsReminder_view).attr("readonly", "readonly");

        var CatReminder_view = $("#CatReminder_view-" + NoCheck).val();
        $("#CatReminder_FormDelRem").val(CatReminder_view).attr("readonly", "readonly");

        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view-" + NoCheck).val();
        $("#IdProjectLokasiAlat_FormDelRem").val(IdProjectLokasiAlat_view).attr("readonly", "readonly");

    }
</script>