<div id="Form_Add" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Add"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Add" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <label for="NmBank_Form" class="col-sm col-form-label text-muted">Bank Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmBank_Form" spellcheck="false">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NoRek_Form" class="col-sm col-form-label text-muted">Bank Acc No</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NoRek_Form" spellcheck="false">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmRek_Form" class="col-sm col-form-label text-muted">Bank Account Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmRek_Form" spellcheck="false">
                            </div>
                        </div>

                        <div class="row">
                            <label for="CabRek_Form" class="col-sm col-form-label text-muted">Bank Branch</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="CabRek_Form" spellcheck="false" placeholder="Optional">
                            </div>
                        </div>

                        <div class="row">
                            <label for="SwiftCode_Form" class="col-sm col-form-label text-muted">Swift Code</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="SwiftCode_Form" spellcheck="false" placeholder="Optional">
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="KdCoaAcc_Form" class="col-sm col-form-label text-muted">COA No</label>

                            <div class="col-sm-8">
                                <select id="KdCoaAcc_Form" class="form-control select2">
                                    <option class="hidden selected disabled"></option>

                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        KdCoaDetail,
                                                                        NmCoaDetail
                                                                    FROM
                                                                        mscoa4_detail
                                                                    WHERE
                                                                        StatusCoaDetail = 'y'
                                                                ");
                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $KdCoaDetail = $data_q2['KdCoaDetail'];
                                        $NmCoaDetail = $data_q2['NmCoaDetail'];

                                        echo "<option value='$KdCoaDetail'>$KdCoaDetail - $NmCoaDetail</option>";
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdRecon_Form" class="col-sm col-form-label text-muted">Reconcile Code</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="IdRecon_Form">
                                    <option class="disabled hidden selected"></option>
                                    <?php
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                        IdSysBankRekon,
                                                                        NmSysBankRekon
                                                                    FROM
                                                                        sys_bank_rekon
                                                                    WHERE
                                                                        StatusSysBankRekon = 'y'
                                                                ");
                                    while ($data_q3 = mysqli_fetch_assoc($q3)) {
                                        $IdSysBankRekon = $data_q3['IdSysBankRekon'];
                                        $NmSysBankRekon = $data_q3['NmSysBankRekon'];

                                        echo "<option value='$IdSysBankRekon'>$NmSysBankRekon</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="Ket_Form" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-8">
                                <textarea class="form-control form-control-sm" id="Ket_Form" placeholder="Optional" rows="3"></textarea>
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_Add"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Add">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Add" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Add" class="btn btn-primary btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>