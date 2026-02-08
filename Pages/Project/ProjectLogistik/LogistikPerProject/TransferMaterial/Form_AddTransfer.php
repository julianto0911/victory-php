<div id="Form_AddTransfer" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddTransfer"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddTransfer" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="TglMacHd_FormAddTransfer" class="col-sm-3 col-form-label text-muted">Document Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="TglMacHd" data-target-input="nearest" >
                                    <input type="text" class="form-control datepicker-input" data-target="#TglMacHd" id="TglMacHd_FormAddTransfer" placeholder="Tanggal Document" value="<?php echo date('d-m-Y'); ?>"/>
                                    <div class="input-group-append" data-target="#TglMacHd" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="NmProjectAsal_FormAddTransfer" class="col-sm-3 col-form-label text-muted">Request From</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="NmProjectAsal_FormAddTransfer" readonly>
                                <input type="number" id="IdProjectAsal_FormAddTransfer" readonly hidden>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="IdProjectTujuan_FormAddTransfer" class="col-sm-3 col-form-label text-muted">Request To</label>
                            <div class="col-sm-9">
                            
                                <select class="form-control select2"  id="IdProjectTujuan_FormAddTransfer" required>  
                                    <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                            $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                                    $IdProject_Pilih = $data_q1['IdProject'];
                                                    $NmProject_Pilih = $data_q1['NmProject'];
                                                    echo "<option value=" . $IdProject_Pilih . ">" .$NmProject_Pilih. "</option>";
                                                }
                                        ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <textarea class="form-control form-control-sm" placeholder="Request Note please insert here ( Required )" rows="3" spellcheck="false" id="KetMac_FormAddTransfer"></textarea>
                        </div>







                    </div>
                    

                    <button type="reset" id="BtnReset_AddTransfer"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddTransfer">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddTransfer" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddTransfer" class="btn btn-warning btn-xs col-3">Add Request</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<!-- tanggal -->
    <script>
        $('#TglMacHd').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>