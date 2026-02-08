<div id="Form_AddDo200T" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDo200T"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDo200T" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdOnsiteReq_FormAddDo200T" class="col-sm col-form-label text-muted">Request ID</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control form-control-sm" id="IdOnsiteReq_FormAddDo200T">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdMacHd_FormAddDo200T" class="col-sm col-form-label text-muted">Parts Brand</label>
                            <div class="col-sm-8">
                                <select class="form-control select2" id="IdMacHd_FormAddDo200T" required style="width: 100%;">
                                    <option value="" selected disabled hidden>Choose Document</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdMacHd, TglMacHd FROM tr_mac_hd WHERE StatusMacHd = 'e' AND IdProjectAsal = '$IdProjectLokasiAlat' ORDER BY IdMacHd");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdMacHd = $data_q1['IdMacHd'];
                                        $TglMacHd = $data_q1['TglMacHd'];

                                        echo "<option value=" . $IdMacHd . ">" . $IdMacHd . '-' . datetoindo($TglMacHd) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                        <span id="FormAddDo200T_Det_1"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-FormAddDo200T_Det_1" style="display:none" />


                        <input type="number" id="TabWindow_FormAddDo200T" readonly hidden>
                        <input type="number" id="IdProjectLokasiAlat_FormAddDo200T" readonly hidden>

                        <input type="text" id="IdAssetProject_FormAddDo200T" readonly hidden>
                        <input type="text" id="NmAsset_FormAddDo200T" readonly hidden>
                        <input type="text" id="IdSolusi_FormAddDo200T" readonly hidden>


                        <button type="reset" id="BtnReset_AddDo200T"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddDo200T">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddDo200T" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddDo200T" class="btn btn-success btn-xs col-6">Save</button>
                            </div>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Detail_Order_2_1 -->
<script>
    $(document).ready(function() {
        $('#IdMacHd_FormAddDo200T').change(function() {

            var IdMacHd = $('#IdMacHd_FormAddDo200T').val();
            var IdProjectDefaultForm_1 = $('#IdProjectLokasiAlat_FormAddDo200T').val();
            var IdOnsiteReq_1 = $('#IdOnsiteReq_FormAddDo200T').val();


            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/OnSiteRequest/ProsesRequest/FormAddDo200T_Det_1.php',
                data: 'IdMacHd=' + IdMacHd + '&IdProjectDefaultForm_1=' + IdProjectDefaultForm_1 + '&IdOnsiteReq_1=' + IdOnsiteReq_1,
                success: function(data) {
                    $("#FormAddDo200T_Det_1").html(data);
                    $("#loaderIcon-FormAddDo200T_Det_1").hide();
                }
            });
        });
    });
</script>