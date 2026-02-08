<div id="Form_AddNewOp" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddNewOp"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddNewOp" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProjectDefault_FormAddNewOp" class="col col-form-label text-muted">Project</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormAddNewOp">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdSpkUpahHdDefault_FormAddNewOp" class="col col-form-label text-muted">SPK No</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdSpkUpahHdDefault_FormAddNewOp">
                            </div>
                        </div>



                        <div class="row">
                            <label for="JumlahTukang_FormAddNewOp" class="col col-form-label text-muted">Jumlah Tukang</label>
                            <div class="col-7">
                                <input type="number" class="form-control form-control-sm" id="JumlahTukang_FormAddNewOp">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TglOp_FormAddNewOp" class="col col-form-label text-muted">Opname Date</label>
                            <div class="col-7">
                                <div class="input-group date" id="TglOp" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#TglOp" id="TglOp_FormAddNewOp" />
                                    <div class="input-group-append" data-target="#TglOp" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="StartOp_FormAddNewOp" class="col col-form-label text-muted">Progress Start</label>
                            <div class="col-7">
                                <div class="input-group date" id="StartOp" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#StartOp" id="StartOp_FormAddNewOp" />
                                    <div class="input-group-append" data-target="#StartOp" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="EndOp_FormAddNewOp" class="col col-form-label text-muted">Progress End</label>
                            <div class="col-7">
                                <div class="input-group date" id="EndOp" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#EndOp" id="EndOp_FormAddNewOp" />
                                    <div class="input-group-append" data-target="#EndOp" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <textarea id="CatOpnameHd_FormAddNewOp" class="form-control form-control-sm" rows="3" placeholder="Description (Optional)" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormAddNewOp" hidden>
                        <input type="number" id="TabWindowDefault_FormAddNewOp" hidden>


                        <button type="reset" id="BtnReset_AddNewOp"></button>

                        <div class="row">
                            <div class="col text-left">
                                <div id="Loading_AddNewOp">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-6 text-right">
                                <button type="button" id="BtnClose_AddNewOp" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddNewOp" class="btn btn-info btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            <script>
                $(document).ready(function() {
                    const TglOp = new tempusDominus.TempusDominus(document.getElementById('TglOp'), {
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

                    const StartOp = new tempusDominus.TempusDominus(document.getElementById('StartOp'), {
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

                    const EndOp = new tempusDominus.TempusDominus(document.getElementById('EndOp'), {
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
        </div>
    </div>
</div>