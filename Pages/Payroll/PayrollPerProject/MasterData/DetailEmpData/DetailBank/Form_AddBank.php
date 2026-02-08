<div id="Form_AddBank" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddBank"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddBank" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-success form-control-sm" id="IdEmployee_FormAddbank">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-success form-control-sm" id="NmEmployee_FormAddBank">
                            </div>
                        </div>
                        

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="IdBankUmum_FormAddbank" class="col-sm col-form-label text-muted">Bank Name</label>
                                    <div class="col-sm-8">
                                        <select class="form-control select2"  id="IdBankUmum_FormAddbank" required>  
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
                            <label for="NoRekening_FormAddbank" class="col-sm col-form-label text-muted">Acc No</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control" id="NoRekening_FormAddbank" placeholder="Nomor Rekening">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmRekening_FormAddbank" class="col-sm col-form-label text-muted">Acc Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="NmRekening_FormAddbank" placeholder="Nama Rekening" spellcheck="false">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmCabang_FormAddbank" class="col-sm col-form-label text-muted">Branch Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="NmCabang_FormAddbank" placeholder="Cabang pembuka rekening (optional)" spellcheck="false">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="CatCabang_FormAddbank" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-8">
                                <textarea  class="form-control" id="CatCabang_FormAddbank" placeholder="Catatan (Optional)" rows="3" spellcheck="false"></textarea>
                            </div>
                        </div>

                    
                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="AsDefault_FormAddbank" value="true" required>
                                            <label class="form-check-label" for="AsDefault_FormAddbank">
                                                Check disini jika ini adalah default rekening. <br> 1 Employee ID hanya boleh memiliki 1 Account bank default
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number"  id="IdProject_FormAddBank" readonly hidden>

                    <button type="reset" id="BtnReset_AddBank"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddBank">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddBank" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddBank" class="btn btn-info btn-xs col-3">Add Bank</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>