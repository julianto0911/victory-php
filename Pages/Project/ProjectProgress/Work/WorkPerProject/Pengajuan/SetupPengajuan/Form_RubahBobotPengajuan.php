<div id="Form_RubahPersen" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RubahPersen"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RubahPersen" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdTrPengajuanHd_FormRubah">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmSetupHd_FormRubah">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <textarea type="text" class="form-control form-control-sm" id="NmSetupDt_FormRubah" cols="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <textarea type="text" class="form-control form-control-sm" id="KetSetupDtRubah_FormRubah" rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control form-control-lg" placeholder="Prestasi terakhir" id="PersenBobotTerakhir_FormRubah" onfocus="this.value=''">
                                        <div class="input-group-append">
                                            <span class="input-group-text">%</span>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <input type="number" id="IdProject_FormRubah" hidden>
                    <input type="text" id="IdProjectBqHd_FormRubah" hidden>
                    <input type="number" id="IdSetupDt_FormRubah" hidden>
                    <input type="number" id="IdSetupHd_FormRubah" hidden>
                    <input type="number" id="PersenBobotTerakhir_Start_FormRubah" hidden>
                    <input type="number" id="BobotSetupDt_FormRubah" hidden>
                    
                    

                    <button type="reset" id="BtnReset_RubahPersen"></button>

                    <div class="modal-footer">
                        <div id="Loading_RubahPersen">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_RubahPersen" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_RubahPersen" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
