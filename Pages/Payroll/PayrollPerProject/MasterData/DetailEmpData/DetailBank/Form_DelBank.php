<div id="Form_DelBank" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelBank"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelBank" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="IdEmployee_FormDelBank">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="NmEmployee_FormDelBank">
                            </div>
                        </div>

                        

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="IdBankUmum_FormDelBank" class="col-sm col-form-label text-muted">Bank Name</label>
                                    <div class="col-sm-8">
                                        <select class="form-control"  id="IdBankUmum_FormDelBank" required style="pointer-events: none;">  
                                            <option value="" hidden selected disabled>Pilih Nama Bank</option>
                                                <?php
                                                    $q1 = mysqli_query($koneksi, "SELECT IdBankUmum, NmBankUmum FROM ms_bank_umum WHERE StatusBankUmum = 'y' ORDER BY NmBankUmum");
                                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                $IdBankUmum = $data_q1['IdBankUmum'];
                                                                $NmBankUmum = $data_q1['NmBankUmum'];
                                                                echo "<option value=" . $IdBankUmum . ">" .$NmBankUmum. "</option>";
                                                        }
                                                    ?>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NoRekening_FormDelBank" class="col-sm col-form-label text-muted">Acc No</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control" id="NoRekening_FormDelBank" placeholder="Nomor Rekening">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmRekening_FormDelBank" class="col-sm col-form-label text-muted">Acc Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="NmRekening_FormDelBank" placeholder="Nama Rekening" spellcheck="false">
                            </div>
                        </div>

                        


                    </div>

                    <input type="number"  id="IdProject_FormDelBank" hidden readonly>
                    <input type="number"  id="IdEmpBank_FormDelBank" hidden readonly>

                    <button type="reset" id="BtnReset_DelBank"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelBank">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelBank" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelBank" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>