<div id="Form_EditBank" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditBank"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditBank" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="IdEmployee_FormEditBank">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="NmEmployee_FormEditBank">
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="StatusRekening_FormEditBank" class="col-sm col-form-label text-muted">Status</label>
                                    <div class="col-sm-8">
                                        <select class="form-control"  id="StatusRekening_FormEditBank" required>  
                                            <option value="" selected disabled>Pilih Status</option>
                                                <option value="y">Aktive</option>
                                                <option value="n">Passive</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="IdBankUmum_FormEditBank" class="col-sm col-form-label text-muted">Bank Name</label>
                                    <div class="col-sm-8">
                                        <select class="form-control select2"  id="IdBankUmum_FormEditBank" required>  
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
                            <label for="NoRekening_FormEditBank" class="col-sm col-form-label text-muted">Acc No</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control" id="NoRekening_FormEditBank" placeholder="Nomor Rekening">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmRekening_FormEditBank" class="col-sm col-form-label text-muted">Acc Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="NmRekening_FormEditBank" placeholder="Nama Rekening" spellcheck="false">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmCabang_FormEditBank" class="col-sm col-form-label text-muted">Branch Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="NmCabang_FormEditBank" placeholder="Cabang pembuka rekening (optional)" spellcheck="false">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="CatCabang_FormEditBank" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-8">
                                <textarea  class="form-control" id="CatCabang_FormEditBank" placeholder="Catatan (Optional)" rows="3" spellcheck="false"></textarea>
                            </div>
                        </div>

                    
                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="AsDefault_FormEditBank" value="true" required>
                                            <label class="form-check-label" for="AsDefault_FormEditBank">
                                                Check disini jika ini adalah default rekening. <br> 1 Employee ID hanya boleh memiliki 1 Account bank default
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <input type="number"  id="IdProject_FormEditBank" hidden readonly>
                    <input type="number"  id="IdEmpBank_FormEditBank" hidden readonly>

                    <button type="reset" id="BtnReset_EditBank"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditBank">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditBank" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditBank" class="btn btn-warning btn-xs col-3">Update Bank</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>