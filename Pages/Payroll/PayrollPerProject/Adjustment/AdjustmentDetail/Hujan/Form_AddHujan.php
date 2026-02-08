<div id="Form_AddHujan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddHujan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddHujan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdHd_FormAddHujan" class="col-sm col-form-label text-muted">Adjustment ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormAddHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormAddHujan" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TipePayrollAdjKata_FormAddHujan" class="col-sm col-form-label text-muted">Even</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="TipePayrollAdjKata_FormAddHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TglPayrollAdjKata_FormAddHujan" class="col-sm col-form-label text-muted">Date</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="TglPayrollAdjKata_FormAddHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="StartEven_FormAddSlot" class="col-sm col-form-label text-muted">Start</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="StartSlot" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartSlot" id="StartEven_FormAddSlot" />
                                    <div class="input-group-append" data-target="#StartSlot" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="EndEven_FormAddSlot" class="col-sm col-form-label text-muted">End</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="EndSlot" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#EndSlot" id="EndEven_FormAddSlot" />
                                    <div class="input-group-append" data-target="#EndSlot" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="KetEven_FormAddHujan" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" placeholder="optional" id="KetEven_FormAddHujan"></textarea>
                            </div>
                        </div>


                        <input type="number" id="IdProject_FormAddHujan" hidden readonly>
                        <input type="text" id="TipePayrollAdj_FormAddHujan" hidden readonly>
                        <input type="text" id="TglPayrollAdj_FormAddHujan" hidden readonly>

                        <button type="reset" id="BtnReset_AddHujan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddHujan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddHujan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddHujan" class="btn btn-info btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const StartSlot = new tempusDominus.TempusDominus(document.getElementById('StartSlot'), {
            localization: {
                dateFormats: {
                    L: 'HH:mm'
                },
                ordinal: (n) => n,
                format: 'L',
                hourCycle: 'h23' // Format 24 jam
            },
            display: {
                viewMode: 'clock', // Fokus ke tampilan jam
                buttons: {
                    today: false
                },
                components: {
                    decades: false,
                    year: false,
                    month: false,
                    date: false,
                    hours: true,
                    minutes: true,
                    seconds: false,
                }
            }
        });

        const EndSlot = new tempusDominus.TempusDominus(document.getElementById('EndSlot'), {
            localization: {
                dateFormats: {
                    L: 'HH:mm'
                },
                ordinal: (n) => n,
                format: 'L',
                hourCycle: 'h23' // Format 24 jam
            },
            display: {
                viewMode: 'clock', // Fokus ke tampilan jam
                buttons: {
                    today: false
                },
                components: {
                    decades: false,
                    year: false,
                    month: false,
                    date: false,
                    hours: true,
                    minutes: true,
                    seconds: false,
                }
            }
        });
    });
</script>