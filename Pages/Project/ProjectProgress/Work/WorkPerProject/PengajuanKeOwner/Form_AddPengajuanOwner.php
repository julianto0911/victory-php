<div id="Form_AddPengajuanOwner" class="modal fade bg-black">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPengajuanOwner"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPengajuanOwner" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <input type="number" id="IdProject_FormAddPengajuanOwner" readonly hidden>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <input type="text" class="form-control form-control-sm"  id="NmProject_FormAddPengajuanOwner">
                                </div>
                            </div>
                            <div class='col-sm text-center'>
                                <div class="form-group">
                                    <label class="text-muted small">&nbsp;</label>
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchDetailProgresIntern">
                                        <label class="custom-control-label" for="SwitchDetailProgresIntern">Validasi untuk melihat progress aktif</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class='col-sm'>
                                <span id="DetailProgresIntern"></span> 
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailProgresIntern" style="display:none" />
                            </div>
                        </div>

                    </div>


                    

                    <button type="reset" id="BtnReset_AddPengajuanOwner"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPengajuanOwner">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddPengajuanOwner" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPengajuanOwner" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#SwitchDetailProgresIntern").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdProject_FormAddPengajuanOwner =  $('#IdProject_FormAddPengajuanOwner').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailProgresIntern").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectProgress/Work/WorkPerProject/PengajuanKeOwner/DetailProgresIntern.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdProject_FormAddPengajuanOwner=' + IdProject_FormAddPengajuanOwner,
                    success: function(data) {

                        $("#DetailProgresIntern").html(data);
                        $("#loaderIcon-DetailProgresIntern").hide();
                    }
                });
            });
        });
    </script>
