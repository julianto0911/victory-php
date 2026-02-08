<div id="Form_DelJournal" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelJournal"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelJournal" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="JournalPeriode" class="col-sm col-form-label text-muted">Journal Periode</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="JournalPeriode" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#JournalPeriode" id="Periode_FormDel" placeholder="" required name="Periode_FormDel" />
                                    <div class="input-group-append" data-target="#JournalPeriode" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <label for="IdTrPenyusutanHd_FormDel" class="col-sm col-form-label text-muted">Document No</label>
                            <div class="col-sm-9">
                                <input type="text" id="IdTrPenyusutanHd_FormDel" class="form-control form-control-sm">
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="CheckData_FormDel">
                                        <label class="custom-control-label" for="CheckData_FormDel">Checking Data.... </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailDataDel"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailDataDel" style="display:none" />



                    </div>

                    <button type="reset" id="BtnReset_DelJournal"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelJournal">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelJournal" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelJournal" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- checking data switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#CheckData_FormDel").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var JournalPeriodeForm = $('#Periode_FormDel').val();
                var IdTrPenyusutanHdForm = $('#IdTrPenyusutanHd_FormDel').val();

            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailData").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetJournal/DetailDataPost.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&JournalPeriodeForm=' + JournalPeriodeForm + '&IdTrPenyusutanHdForm=' + IdTrPenyusutanHdForm,
                success: function(data) {

                    $("#DetailDataDel").html(data);
                    $("#loaderIcon-DetailDataDel").hide();
                }
            });
        });
    });
</script>