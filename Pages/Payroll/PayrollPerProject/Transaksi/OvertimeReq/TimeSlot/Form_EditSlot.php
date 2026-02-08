<div id="Form_EditSlot" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditSlot"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_EditSlot" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="StatusSlot_FormEditSlot" class="col-sm col-form-label text-muted">Status</label>
                            <div class="col-sm-8">
                                <select id="StatusSlot_FormEditSlot" class="form-control form-control-sm">
                                    <option value="Y">Active</option>
                                    <option value="N">Passive</option>
                                </select>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="NmProject_FormEditSlot" class="col-sm col-form-label text-muted">Operating Unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormEditSlot">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmSlot_FormEditSlot" class="col-sm col-form-label text-muted">Slot Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmSlot_FormEditSlot">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="StartSlot_FormEditSlot" class="col-sm col-form-label text-muted">Start</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="StartSlot" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartSlot" id="StartSlot_FormEditSlot" />
                                    <div class="input-group-append" data-target="#StartSlot" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="EndSlot_FormEditSlot" class="col-sm col-form-label text-muted">End</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="EndSlot" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#EndSlot" id="EndSlot_FormEditSlot" />
                                    <div class="input-group-append" data-target="#EndSlot" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetSlot_FormEditSlot" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetSlot_FormEditSlot" placeholder="Oprional"></textarea>
                            </div>
                        </div>

                    </div>


                    <input type="text" id="IdProject_FormEditSlot" hidden readonly>
                    <input type="text" id="IdSlot_FormEditSlot" hidden readonly>

                    <button type="reset" id="BtnReset_EditSlot"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditSlot">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditSlot" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditSlot" class="btn btn-warning btn-xs col-3">Update</button>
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
                format: 'L'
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
                    useTwentyfourHour: true, // Format 24 jam
                }
            }
        });

        const EndSlot = new tempusDominus.TempusDominus(document.getElementById('EndSlot'), {
            localization: {
                dateFormats: {
                    L: 'HH:mm'
                },
                ordinal: (n) => n,
                format: 'L'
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
                    useTwentyfourHour: true, // Format 24 jam
                }
            }
        });
    });
</script>