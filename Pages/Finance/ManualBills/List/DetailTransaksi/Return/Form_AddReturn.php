<div id="Form_AddReturn" class="modal fade">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddReturn"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddReturn" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div id="wasa1">
                            <div class="row">
                                <label for="IdProject_FormAddReturn" class="col-sm-3 col-form-label text-muted">Project</label>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm" id="IdProject_FormAddReturn">
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm" id="NmProjectDba_FormAddReturn">
                                </div>
                            </div>

                            <div class="row ">
                                <label for="IdMvb_FormAddReturn" class="col-sm-3 col-form-label text-muted">Doc No</label>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm" id="IdMvb_FormAddReturn" readonly>
                                </div>
                                <div class="col-sm">
                                    <div class="input-group date" id="RtrDate" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#RtrDate" id="RtrDate_FormAddReturn" placeholder="Return Date" />
                                        <div class="input-group-append" data-target="#RtrDate" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row form-group">
                                <label for="KetReturBill_FormAddReturn" class="col-sm-3 col-form-label text-muted">Description</label>
                                <div class="col-sm">
                                    <textarea class="form-control form-control-sm" id="KetReturBill_FormAddReturn"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Validasi">
                                        <label class="custom-control-label" for="Validasi">Check transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="text" id="TabWindow_FormAddReturn" value="1" hidden readonly>

                        <span id="DetailReturn"></span>
                        <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailReturn" style="display:none" />

                        <button type="reset" id="BtnReset_AddReturn"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddReturn">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-4 text-right">
                                <button type="button" id="BtnClose_AddReturn" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddReturn" class="btn btn-warning btn-xs col-6">Save</button>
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
        // Inisialisasi TempusDominus
        const RtrDate = new tempusDominus.TempusDominus(document.getElementById('RtrDate'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar',
                buttons: {
                    today: true,
                },
                components: {
                    decades: false,
                    year: true,
                    month: true,
                    date: true,
                    clock: false
                }
            }
        });

        $("#Validasi").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdProject = $('#IdProject_FormAddReturn').val();
                var IdMvb = $('#IdMvb_FormAddReturn').val();

                // Nonaktifkan semua input
                $('#wasa1 textarea').prop('readonly', true);
                $('#wasa1 .input-group-append').hide();
                $('#wasa1 select').prop('disabled', true);
                //$('#wasa1 input').prop('readonly', true);

                // Nonaktifkan TempusDominus
                RtrDate.disable();
                $('#RtrDate').addClass('disabled-datepicker');
                $('#RtrDate_FormAddReturn').prop('readonly', true).css('pointer-events', 'none');
                $('#RtrDate .input-group-append').css('pointer-events', 'none');

            } else {
                var NilaiValidasi = 0;

                // Aktifkan semua input
                $('#wasa1 textarea').prop('readonly', false);
                $('#wasa1 .input-group-append').show();
                $('#wasa1 select').prop('disabled', false);
                //$('#wasa1 input').prop('readonly', false);

                // Aktifkan TempusDominus
                RtrDate.enable();
                $('#RtrDate').removeClass('disabled-datepicker');
                $('#RtrDate_FormAddReturn').prop('readonly', false).css('pointer-events', '');
                $('#RtrDate .input-group-append').css('pointer-events', '');
            }

            $("#loaderIcon-DetailReturn").show();
            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Return/DetailReturn.php',
                data: {
                    NilaiValidasi: NilaiValidasi,
                    IdProject: IdProject,
                    IdMvb: IdMvb
                },
                success: function(data) {
                    $("#DetailReturn").html(data);
                    $("#loaderIcon-DetailReturn").hide();
                }
            });
        });
    });
</script>

<style>
    #Form_AddReturn .modal-dialog {
        width: 95%;
        max-width: 95%;
        height: auto;
        margin: 50px auto;
    }

    #Form_AddReturn .modal-content {
        border-radius: 0;
        height: auto;
    }
</style>