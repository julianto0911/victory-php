<div id="Form_EditEmp" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditEmp"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditEmp" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                    
                        <div class="form-group row">
                            <label for="IdProject_FormEditEmp" class="col-sm-2 col-form-label">Project</label>
                                <div class="col-sm-5">
                                    <input type="number" class="form-control form-control-sm border-danger" id="IdProject_FormEditEmp">
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm border-danger" id="NmProject_FormEditEmp">
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdEmp_FormEditEmp" class="col-sm-2 col-form-label">Employee</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control form-control-sm border-danger" id="IdEmp_FormEditEmp">
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm" id="NmEmp_FormEditEmp" placeholder="employee name">
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdProject_FormEditEmp" class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-5">
                                    <select class="form-control form-control-sm"  id="StatusEmployee_FormEditEmp" required>  
                                        <option value="" selected disabled>Status</option>
                                        <option value="A">Active</option>
                                        <option value="P">Passive</option>  
                                    </select>
                                </div>
                                <div class="col-sm">
                                    <select class="form-control form-control-sm"  id="Gender_FormEditEmp" required>  
                                        <option value="" selected disabled>Jenis Identitas</option>
                                        <option value="M">Male</option>
                                        <option value="F">Female</option>  
                                    </select>
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdEmp_FormEditEmp" class="col-sm-2 col-form-label">Identity</label>
                                <div class="col-sm-5">
                                    <select class="form-control form-control-sm"  id="IdTypePengenal_FormEditEmp" required>  
                                        <option value="" selected disabled>Type of Identity</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdTypePengenal, NmTypePengenal FROM ms_tipe_pengenal WHERE StatusTipePengenal = 'y' ORDER BY IdTypePengenal");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdTypePengenal = $data_q1['IdTypePengenal'];
                                                        $NmTypePengenal = $data_q1['NmTypePengenal'];
                                                        echo "<option value=" . $IdTypePengenal . ">" .$NmTypePengenal. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm" id="IdNumber_FormEditEmp" placeholder="Id Number">
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdEmp_FormEditEmp" class="col-sm-2 col-form-label">Kartu Keluarga</label>
                                <div class="col-sm-5">
                                    <select class="form-control form-control-sm"  id="IdCountry_FormEditEmp" required>  
                                        <option value="" selected disabled>Type of Identity</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdCountry, NmCountry FROM ms_country WHERE StatusCountry = 'y' ORDER BY NmCountry");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                        $IdCountry = $data_q2['IdCountry'];
                                                        $NmCountry = $data_q2['NmCountry'];
                                                        echo "<option value=" . $IdCountry . ">" .$NmCountry. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm" id="NoKk_FormEditEmp" placeholder="No Kartu Keluarga">
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdEmp_FormEditEmp" class="col-sm-2 col-form-label">Birth Info</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control form-control-sm" id="BirthPlace_FormEditEmp" placeholder="Birth Place">
                                </div>
                                <div class="col-sm">
                                    <div class="input-group date" id="BirthDate" data-target-input="nearest" >
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#BirthDate" id="BirthDate_FormEditEmp" placeholder="Birth Date"/>
                                        <div class="input-group-append" data-target="#BirthDate" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>                
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="AlamatKtp_FormEditEmp" class="col-sm-2 col-form-label">Address</label>
                                <div class="col-sm">
                                    <textarea class="form-control form-control-sm" id="AlamatKtp_FormEditEmp" placeholder="Sesuai KTP/Passport" spellcheck="false" rows="3"></textarea>
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetEmployee_FormEditEmp" class="col-sm-2 col-form-label">Notes</label>
                                <div class="col-sm">
                                    <textarea class="form-control form-control-sm" id="KetEmployee_FormEditEmp" placeholder="Catatan" spellcheck="false" rows="3"></textarea>
                                </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_EditEmp"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditEmp">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditEmp" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditEmp" class="btn btn-warning btn-xs col-3">Update Primary Data</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- datetime -->
    <script>
        $('#BirthDate').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script> 
