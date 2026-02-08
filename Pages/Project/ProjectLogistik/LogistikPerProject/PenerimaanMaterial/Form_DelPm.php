<div id="Form_DelPm" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelPm"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelPm" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-file-circle-check"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id='IdGrHd_FormDelPm' spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-truck"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id='NmSupplier_FormDelPm' spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormDelPm" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormDelPm">
                                            <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                                            <quote class="text-danger"> Yakin akan menghapus data ini ?</quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="Switch_DelPm">
                                        <label class="custom-control-label" for="Switch_DelPm">View Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="text" class="form-control" id='IdProject_FormDelPm' hidden readonly>
                        <input type="text" class="form-control" id='IdSupplier_FormDelPm' hidden readonly>

                        <span id="Detail_DelPm"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DelPm" style="display:none" />

                    </div>

                    <button type="reset" id="BtnReset_DelPm"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelPm" class="col-sm-5">
                            <b class='small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelPm" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelPm" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- LihatDetail_DeletePm -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Switch_DelPm").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdGrHd_FormDelPm = $('#IdGrHd_FormDelPm').val();
                var IdProject_FormDelPm = $('#IdProject_FormDelPm').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DelPm").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanMaterial/Detail_DelPm.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdGrHd_FormDelPm=' + IdGrHd_FormDelPm + '&IdProject_FormDelPm=' + IdProject_FormDelPm,
                success: function(data) {

                    $("#Detail_DelPm").html(data);
                    $("#loaderIcon-DelPm").hide();
                }
            });
        });
    });
</script>