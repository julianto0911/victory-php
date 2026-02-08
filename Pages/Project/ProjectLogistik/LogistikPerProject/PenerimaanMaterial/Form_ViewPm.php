<div id="Form_ViewPm" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ViewPm"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ViewPm" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-file-circle-check"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id='IdGrHd_FormViewPm' spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-truck"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id='NmSupplier_FormViewPm' spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="Switch_ViewPm">
                                        <label class="custom-control-label" for="Switch_ViewPm">View Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="text" class="form-control" id='IdProject_FormViewPm' spellcheck="false" hidden>
                        <input type="text" class="form-control" id='StatusGrHd_FormViewPm' spellcheck="false" hidden>
                        <input type="text" class="form-control" id='IdPoHd_FormViewPm' spellcheck="false" hidden>
                        <input type="text" class="form-control" id='IdSupplier_FormViewPm' spellcheck="false" hidden>
                        
                        <span id="Detail_View"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-ViewPm" style="display:none" />

                    </div>

                    <button type="reset" id="BtnReset_ViewPm"></button>

                    <div class="modal-footer">
                        <div id="Loading_ViewPm" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_ViewPm" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Close</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- LihatDetailViewPm -->
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Switch_ViewPm").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdGrHd_FormViewPm =  $('#IdGrHd_FormViewPm').val();
                    var IdProject_FormViewPm =  $('#IdProject_FormViewPm').val();
                    var StatusGrHd_FormViewPm =  $('#StatusGrHd_FormViewPm').val();
                    var IdPoHd_FormViewPm =  $('#IdPoHd_FormViewPm').val();
                    var IdSupplier_FormViewPm =  $('#IdSupplier_FormViewPm').val();
                    
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-ViewPm").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectLogistik/ProjectSide/PenerimaanMaterial/Detail_View.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdGrHd_FormViewPm=' + IdGrHd_FormViewPm + '&IdProject_FormViewPm=' + IdProject_FormViewPm + '&StatusGrHd_FormViewPm=' + StatusGrHd_FormViewPm + '&IdPoHd_FormViewPm=' + IdPoHd_FormViewPm + '&IdSupplier_FormViewPm=' + IdSupplier_FormViewPm,
                    success: function(data) {

                        $("#Detail_View").html(data);
                        $("#loaderIcon-ViewPm").hide();
                    }
                });
            });
        });
    </script>
