<div id="Form_EditHujan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditHujan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditHujan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdHd_FormEditHujan" class="col-sm col-form-label text-muted">Adjustment ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormEditHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEvenDt_FormEditHujan" class="col-sm col-form-label text-muted">Force Majeure ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEvenDt_FormEditHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormEditHujan" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormEditHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TipePayrollAdjKata_FormEditHujan" class="col-sm col-form-label text-muted">Even</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="TipePayrollAdjKata_FormEditHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TglPayrollAdjKata_FormEditHujan" class="col-sm col-form-label text-muted">Date</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="TglPayrollAdjKata_FormEditHujan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="StartEven_FormEditHujan" class="col-sm col-form-label text-muted">Start</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="StartEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartEdit" id="StartEven_FormEditHujan" />
                                    <div class="input-group-append" data-target="#StartEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="EndEven_FormEditHujan" class="col-sm col-form-label text-muted">End</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="EndEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#EndEdit" id="EndEven_FormEditHujan" />
                                    <div class="input-group-append" data-target="#EndEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="KetEven_FormEditHujan" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" placeholder="optional" id="KetEven_FormEditHujan"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormEditHujan" hidden readonly>
                        <input type="text" id="TipePayrollAdj_FormEditHujan" hidden readonly>
                        <input type="text" id="TglPayrollAdj_FormEditHujan" hidden readonly>

                        <button type="reset" id="BtnReset_EditHujan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_EditHujan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_EditHujan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_EditHujan" class="btn btn-warning btn-xs col-6">Update</button>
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
        const StartEdit = new tempusDominus.TempusDominus(document.getElementById('StartEdit'), {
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

        const EndEdit = new tempusDominus.TempusDominus(document.getElementById('EndEdit'), {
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