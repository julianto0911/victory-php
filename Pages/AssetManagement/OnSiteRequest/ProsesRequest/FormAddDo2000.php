<div id="Form_AddDo2000" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDo2000"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDo2000" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdOnsiteReq_FormAddDo2000" class="col-sm col-form-label text-muted">Request ID</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control form-control-sm" id="IdOnsiteReq_FormAddDo2000">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdMsMerek_FormAddDo2000" class="col-sm col-form-label text-muted">Parts Brand</label>
                            <div class="col-sm-8">
                                <select class="form-control select2" id="IdMsMerek_FormAddDo2000" required style="width: 100%;">
                                    <option value="" selected disabled hidden>Choose Item Brand</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y' ORDER BY NmMsMerek");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdMsMerek = $data_q1['IdMsMerek'];
                                        $NmMsMerek = $data_q1['NmMsMerek'];

                                        if ($IdMsMerek < 10) {
                                            $IdMsMerek_tampil = '00' . $IdMsMerek;
                                        } else if ($IdMsMerek < 100) {
                                            $IdMsMerek_tampil = '0' . $IdMsMerek;
                                        } else {
                                            $IdMsMerek_tampil = $IdMsMerek;
                                        }

                                        echo "<option value=" . $IdMsMerek . ">" . $IdMsMerek_tampil . ' - ' . $NmMsMerek . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                        <span id="FormAddDo2000_Det_1"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-FormAddDo2000_Det_1" style="display:none" />


                        <input type="number" id="TabWindow_FormAddDo2000" readonly hidden>
                        <input type="number" id="IdProjectLokasiAlat_FormAddDo2000" readonly hidden>

                        <input type="text" id="IdAssetProject_FormAddDo2000" readonly hidden>
                        <input type="text" id="NmAsset_FormAddDo2000" readonly hidden>
                        <input type="text" id="IdSolusi_FormAddDo2000" readonly hidden>
                        <input type="text" id="StatusOnsiteReq_FormAddDo200T" readonly hidden>


                        <button type="reset" id="BtnReset_AddDo2000"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddDo2000">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddDo2000" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddDo2000" class="btn btn-success btn-xs col-6">Save</button>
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
        $('#IdMsMerek_FormAddDo2000').change(function() {

            var IdMsMerek = $('#IdMsMerek_FormAddDo2000').val();
            var IdProjectDefaultForm_1 = $('#IdProjectLokasiAlat_FormAddDo2000').val();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/OnSiteRequest/ProsesRequest/FormAddDo2000_Det_1.php',
                data: 'IdMsMerek=' + IdMsMerek + '&IdProjectDefaultForm_1=' + IdProjectDefaultForm_1,
                success: function(data) {
                    $("#FormAddDo2000_Det_1").html(data);
                    $("#loaderIcon-FormAddDo2000_Det_1").hide();
                }
            });
        });
    });
</script>