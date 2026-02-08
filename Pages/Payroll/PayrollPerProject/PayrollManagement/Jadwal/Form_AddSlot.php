<div id="Form_AddSlot" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSlot"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddSlot" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddSlot" class="col-sm col-form-label text-muted">Operating Unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddSlot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmSlot_FormAddSlot" class="col-sm col-form-label text-muted">Slot Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmSlot_FormAddSlot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="StartSlot_FormAddSlot" class="col-sm col-form-label text-muted">Clock-in</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="StartSlot" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartSlot" id="StartSlot_FormAddSlot" />
                                    <div class="input-group-append" data-target="#StartSlot" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <label for="BreakOut_FormAddSlot" class="col-sm col-form-label text-muted">Break-out</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="BreakOut" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#BreakOut" id="BreakOut_FormAddSlot" />
                                    <div class="input-group-append" data-target="#BreakOut" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <label for="BreakIn_FormAddSlot" class="col-sm col-form-label text-muted">Break-in</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="BreakIn" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#BreakIn" id="BreakIn_FormAddSlot" />
                                    <div class="input-group-append" data-target="#BreakIn" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="EndSlot_FormAddSlot" class="col-sm col-form-label text-muted">Clock-out</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="EndSlot" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#EndSlot" id="EndSlot_FormAddSlot" />
                                    <div class="input-group-append" data-target="#EndSlot" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetSlot_FormAddSlot" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetSlot_FormAddSlot" placeholder="Oprional"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="AsDefault_FormAddSlot" class="col-sm col-form-label text-muted">Set As Default</label>
                            <div class="col-sm-8">
                                <div class='custom-control custom-checkbox'>
                                    <input type='checkbox' name='AsDefault_FormAddSlot' value='1' id='AsDefault_FormAddSlot' class='custom-control-input'>
                                    <label for='AsDefault_FormAddSlot' class='custom-control-label'></label>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormAddSlot" hidden readonly>

                    <button type="reset" id="BtnReset_AddSlot"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddSlot">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddSlot" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSlot" class="btn btn-info btn-xs col-3">Create</button>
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
        
        const BreakOut = new tempusDominus.TempusDominus(document.getElementById('BreakOut'), {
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
        
        const BreakIn = new tempusDominus.TempusDominus(document.getElementById('BreakIn'), {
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