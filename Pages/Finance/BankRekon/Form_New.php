<div id="Form_New" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_New"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_New" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <select class="form-control select2" id="MixBankFilter_FormNew" required style="width: 100%;">
                                        <option value="" hidden selected disabled>Select an account</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdMsBank, KetMsBank, NoRekening, KdCoaDetail FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY KetMsBank");
                                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                            $IdMsBank = $data_q1['IdMsBank'];
                                            $KetMsBank = $data_q1['KetMsBank'];
                                            $NoRekening = $data_q1['NoRekening'];
                                            $KdCoaDetail = $data_q1['KdCoaDetail'];
                                            echo "<option value='" . $IdMsBank . "," . $KetMsBank . "," . $NoRekening . "," . $KdCoaDetail . "' >" . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <div class="input-group date" id="Periode" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#Periode" name="Periode_FormNew" id="Periode_FormNew" placeholder="Periode" required />
                                        <div class="input-group-append" data-target="#Periode" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <button type="reset" id="BtnReset_New"></button>

                    <div class="modal-footer">
                        <div id="Loading_New">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_New" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_New" class="btn btn-info btn-xs col-3">Create Now</button>
                    </div>

                </form>


            </div>

        </div>
    </div>
</div>

<!-- date -->
<script>
    $('#Periode').datetimepicker({
        format: 'MM-YYYY',
        autoclose: true,
        todayHighlight: true,
    });
</script>