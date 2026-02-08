<div id="Form_AddReminder" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddReminder"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddReminder" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">



                        <div class="form-group row">
                            <label for="IdAssetProject_FormAddReminder" class="col-sm col-form-label text-muted">Asset Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdAssetProject_FormAddReminder">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmAsset_FormAddReminder" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmAsset_FormAddReminder">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglReminder_FormAddReminder" class="col-sm col-form-label text-muted">Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="TglReminder" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglReminder" id="TglReminder_FormAddReminder" />
                                    <div class="input-group-append" data-target="#TglReminder" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdTipeReminder_FormAddReminder" class="col-sm col-form-label text-muted">Reminder</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm select2" id="IdTipeReminder_FormAddReminder">
                                    <option value="" hidden disabled selected></option>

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
                            <label for="KetReminder_FormAddReminder" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-9">
                                <textarea class="form-control form-control-sm" id="KetReminder_FormAddReminder" placeholder="optional" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-9">
                                <i class="fa-solid fa-circle-info text-info"></i>
                                A reminder will appear on your dashboard 30 days before the specified date.
                                <br>
                                指定日期的前30天，提醒将出现在您的仪表板上。
                            </div>
                        </div>

                    </div>
            </div>

            <input type="number" id="IdProjectDefault_FormAddReminder" hidden readonly>

            <button type="reset" id="BtnReset_AddReminder"></button>

            <div class="modal-footer">
                <div id="Loading_AddReminder">
                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                </div>

                <button type="button" id="BtnClose_AddReminder" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                <button type="button" id="BtnSave_AddReminder" class="btn btn-info btn-xs col-3">Save</button>
            </div>

            </form>

        </div>

    </div>
</div>
</div>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const TglReminder = new tempusDominus.TempusDominus(document.getElementById('TglReminder'), {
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