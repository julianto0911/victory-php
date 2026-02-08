<div id="FormSetup_HitungBobot" class="modal fade bg-black">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_HitungBobot"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_HitungBobot" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    Pastikan anda sudah mengisi selesai semua harga dan bobot sebelum mengitung bobot ini.
                                </div>
                            </div>
                        </div>

                         <!-- validasi with loader gif-->               
                         <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchHitung">
                                        <label class="custom-control-label" for="SwitchHitung">Check disini untuk menghitung</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailHitung"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailHitung" style="display:none" />

                    </div>


                    <input type="text" id="IdProject_FormHitungBobot" hidden>
                    <input type="text" id="IdProjectBqHd_FormHitungBobot" hidden>

                    <button type="reset" id="BtnReset_HitungBobot"></button>

                    <div class="modal-footer">
                        <div id="Loading_HitungBobot">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_HitungBobot" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_HitungBobot" class="btn btn-warning btn-sm col-3">Proses</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
<script type="text/javascript">
        $(document).ready(function() {
            $("#SwitchHitung").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdProject_FormHitungBobot =  $('#IdProject_FormHitungBobot').val();
                    var IdProjectBqHd_FormHitungBobot =  $('#IdProjectBqHd_FormHitungBobot').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailHitung").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/DetailHitung.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdProject_FormHitungBobot=' + IdProject_FormHitungBobot + '&IdProjectBqHd_FormHitungBobot=' + IdProjectBqHd_FormHitungBobot,
                    success: function(data) {

                        $("#DetailHitung").html(data);
                        $("#loaderIcon-DetailHitung").hide();
                    }
                });
            });
        });
    </script>
