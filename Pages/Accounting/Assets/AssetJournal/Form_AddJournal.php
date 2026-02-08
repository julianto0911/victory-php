<div id="Form_AddJournal" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddJournal"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddJournal" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div id='wasa'>
                            <div class="row">
                                <label for="JournalPeriode" class="col-sm col-form-label text-muted">Journal Periode</label>
                                <div class="col-sm-9">
                                    <div class="input-group date" id="JournalPeriode" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#JournalPeriode" id="JournalPeriodeForm" placeholder="" required name="JournalPeriodeForm" value="<?php echo date('m-Y'); ?>" />
                                        <div class="input-group-append" data-target="#JournalPeriode" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="CheckData">
                                        <label class="custom-control-label" for="CheckData">Checking Data.... </label>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <span id="DetailData"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailData" style="display:none" />



                    </div>

                    <button type="reset" id="BtnReset_AddJournal"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddJournal">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddJournal" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddJournal" class="btn btn-info btn-xs col-3">Create now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- date properties -->
<script>
    $('#JournalPeriode').datetimepicker({
        format: 'MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- checking data switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#CheckData").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var JournalPeriodeForm = $('#JournalPeriodeForm').val();

                //disable
                $('#wasa input').prop("readonly", "readonly");
            } else {
                var NilaiValidasi = 0;

                $('#wasa input').prop("readonly", "");
            }

            $("#loaderIcon-DetailData").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetJournal/DetailData.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&JournalPeriodeForm=' + JournalPeriodeForm,
                success: function(data) {

                    $("#DetailData").html(data);
                    $("#loaderIcon-DetailData").hide();
                }
            });
        });
    });
</script>