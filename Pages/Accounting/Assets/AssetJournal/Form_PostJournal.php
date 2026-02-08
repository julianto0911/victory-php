<div id="Form_PostJournal" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostJournal"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostJournal" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="JournalPeriode" class="col-sm col-form-label text-muted">Journal Periode</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="JournalPeriode" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#JournalPeriode" id="Periode_FormPost" placeholder="" required name="Periode_FormPost" />
                                    <div class="input-group-append" data-target="#JournalPeriode" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <label for="IdTrPenyusutanHd_FormPost" class="col-sm col-form-label text-muted">Document No</label>
                            <div class="col-sm-9">
                                <input type="text" id="IdTrPenyusutanHd_FormPost" class="form-control form-control-sm">
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="CheckData_FormPost">
                                        <label class="custom-control-label" for="CheckData_FormPost">Checking Data.... </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailDataPost"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailDataPost" style="display:none" />



                    </div>

                    <button type="reset" id="BtnReset_PostJournal"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostJournal">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_PostJournal" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostJournal" class="btn btn-success btn-xs col-3">Post now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- checking data switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#CheckData_FormPost").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var JournalPeriodeForm = $('#Periode_FormPost').val();
                var IdTrPenyusutanHdForm = $('#IdTrPenyusutanHd_FormPost').val();

            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailData").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetJournal/DetailDataPost.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&JournalPeriodeForm=' + JournalPeriodeForm + '&IdTrPenyusutanHdForm=' + IdTrPenyusutanHdForm,
                success: function(data) {

                    $("#DetailDataPost").html(data);
                    $("#loaderIcon-DetailDataPost").hide();
                }
            });
        });
    });
</script>