<div id="Form_EditPrimary" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditPrimary"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditPrimary" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="IdEmployee_FormEditPrimary">
                            </div>
                        </div>
                        

                        <div class="form-group row">
                            <label for="NmEmployee_FormEditPrimary" class="col-sm col-form-label text-muted">Full Name</label>
                            <div class="col-sm-9">
                                <input type="tezt" class="form-control form-control-sm" id="NmEmployee_FormEditPrimary" placeholder="Nama Lengkap sesuai Id Card">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdProject_FormEditEmp" class="col-sm-3 col-form-label text-muted">Status</label>
                                <div class="col-sm">
                                    <select class="form-control form-control-sm"  id="StatusEmployeePrim_FormEditPrimary" required>  
                                        <option value="" selected disabled>Status</option>
                                        <option value="A">Active</option>
                                        <option value="P">Passive</option>
                                        <option value="B">BlackList</option>  
                                    </select>
                                </div>
                                <div class="col-sm">
                                    <select class="form-control form-control-sm"  id="Gender_FormEditPrimary" required>  
                                        <option value="" selected disabled>Gender</option>
                                        <option value="M">Male</option>
                                        <option value="F">Female</option>  
                                    </select>
                                </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="IdTypePengenal_FormEditPrimary" class="col-sm-3 col-form-label text-muted">Identity</label>
                                    <div class="col-sm">
                                        <select class="form-control form-control-sm"  id="IdTypePengenal_FormEditPrimary" required>  
                                            <option value=""  disabled>Pilih Nama Bank</option>
                                                <?php
                                                    $q1 = mysqli_query($koneksi, "SELECT IdTypePengenal, NmTypePengenal FROM ms_tipe_pengenal WHERE StatusTipePengenal = 'y' ORDER BY NmTypePengenal");
                                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                $IdTypePengenal = $data_q1['IdTypePengenal'];
                                                                $NmTypePengenal = $data_q1['NmTypePengenal'];
                                                                echo "<option value=" . $IdTypePengenal . ">" .$NmTypePengenal. "</option>";
                                                        }
                                                    ?>
                                        </select>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NoKtpPassport_FormEditPrimary" placeholder="No ID">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="IdCountry_FormEditPrimary" class="col-sm-3 col-form-label text-muted">Family Certificate</label>
                                    <div class="col-sm">
                                        <select class="form-control form-control-sm"  id="IdCountry_FormEditPrimary" required>  
                                            <option value=""  disabled>Country</option>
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
                                        <input type="text" class="form-control form-control-sm" id="NoKartuKeluarga_FormEditPrimary" placeholder="No kartu Keluarga">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="BirthPlace_FormEditPrimary" class="col-sm-3 col-form-label text-muted">Birth Information</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="BirthPlace_FormEditPrimary" placeholder="Birth Place">
                                    </div>
                                    <div class="col-sm">
                                        <div class="input-group date" id="BirthDate1" data-target-input="nearest" >
                                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#BirthDate1" id="BirthDate_FormEditPrimary" placeholder="Birth Date"/>
                                            <div class="input-group-append" data-target="#BirthDate1" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>                
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="AlamatKtp_FormEditPrimary" class="col-sm-3 col-form-label text-muted">Address</label>
                                <div class="col-sm">
                                    <textarea class="form-control form-control-sm" id="AlamatKtp_FormEditPrimary" placeholder="Sesuai KTP/Passport" spellcheck="false" rows="3"></textarea>
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetEmployee_FormEditPrimary" class="col-sm-3 col-form-label text-muted">Notes</label>
                                <div class="col-sm">
                                    <textarea class="form-control form-control-sm" id="KetEmployee_FormEditPrimary" placeholder="Catatan (Optional) " spellcheck="false" rows="3"></textarea>
                                </div>
                        </div>


                    </div>

                    <input type="number"  id="IdProject_FormEditPrimary"  readonly hidden>

                    <button type="reset" id="BtnReset_EditPrimary"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditPrimary">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditPrimary" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditPrimary" class="btn btn-warning btn-xs col-3">Update Primary</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- datetime -->
    <script>
        $('#BirthDate1').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script> 