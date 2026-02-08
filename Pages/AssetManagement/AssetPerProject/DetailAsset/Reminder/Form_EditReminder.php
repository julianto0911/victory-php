<div id="Form_EditReminder" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditReminder"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditReminder" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="Aktif_FormEditReminder" class="col-sm col-form-label text-muted">Status</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="Aktif_FormEditReminder">
                                    <option value="Y">Active</option>
                                    <option value="N">Passive</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdReminderHd_FormEditReminder" class="col-sm col-form-label text-muted">ID Reminder</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdReminderHd_FormEditReminder">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdAssetProject_FormEditReminder" class="col-sm col-form-label text-muted">Asset Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdAssetProject_FormEditReminder">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmAsset_FormEditReminder" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmAsset_FormEditReminder">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglReminder_FormEditReminder" class="col-sm col-form-label text-muted">Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="TglReminderEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglReminderEdit" id="TglReminder_FormEditReminder" />
                                    <div class="input-group-append" data-target="#TglReminderEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdMsReminder_FormEditReminder" class="col-sm col-form-label text-muted">Reminder</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="IdMsReminder_FormEditReminder" style="pointer-events: none;">
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdMsReminder,
                                                                        NmMsReminder
                                                                    FROM
                                                                        ms_reminder
                                                                    WHERE
                                                                        StatusMsReminder = 'Y'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdMsReminder = $data_q1['IdMsReminder'];
                                        $NmMsReminder = $data_q1['NmMsReminder'];

                                        echo '<option value="' . $IdMsReminder . '">' . $NmMsReminder . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetReminder_FormEditReminder" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-9">
                                <textarea class="form-control form-control-sm" id="KetReminder_FormEditReminder" placeholder="optional" rows="3"></textarea>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormEditReminder" hidden readonly>


                    <button type="reset" id="BtnReset_EditReminder"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditReminder">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditReminder" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditReminder" class="btn btn-warning btn-xs col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const TglReminderEdit = new tempusDominus.TempusDominus(document.getElementById('TglReminderEdit'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });
    });
</script>