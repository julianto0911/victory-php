<div id="Form_DelSplit" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSplit"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelSplit" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group row">
                                    <label for="IdProject_FormDelSplit" class="col-sm-4 col-form-label">Project</label>
                                    <div class="col-sm">
                                        <input type="number" class="form-control form-control-sm" id="IdProject_FormDelSplit">
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmProject_FormDelSplit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="IdEmp_FormDelSplit" class="col-sm-4 col-form-label">Employee ID</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="IdEmp_FormDelSplit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NmTax_FormDelSplit" class="col-sm-4 col-form-label">Employee Name</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmTax_FormDelSplit" placeholder="employee name">
                                    </div>
                                </div>

                                <div class="custom-file custom-file-sm">
                                    <input type="file" class="custom-file-input" id="ktpUpload_FormDelSplit" accept="image/*" onchange="processKTP(event)" name="ktpUpload_FormDelSplit" required onclick="return false;">
                                    <label class="custom-file-label" for="ktpUpload_FormDelSplit">Foto KTP</label>
                                </div>
                                <!-- Preview Gambar -->

                                <div class="form-group">
                                    <div class="text-center">
                                        <img id="ktpPreviewDel" src="" style="max-width: 500px;" class="img-fluid mx-auto d-block">
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group row">
                                    <label for="Status_FormDelSplit" class="col-sm-4 col-form-label">Status</label>
                                    <div class="col-sm">
                                        <select id="StatusEmpDtDummy_FormDelSplit" class="form-control form-control-sm" disabled>
                                            <option value="Y">Active</option>
                                            <option value="N">Passive</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="RasioDummy_FormAddSplit" class="col-sm-4 col-form-label">Rasio</label>
                                    <div class="col-sm">
                                        <input type="number" class="form-control form-control-sm" id="RasioDummy_FormDelSplit" placeholder="Persen">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NmEmpDummy_FormDelSplit" class="col-sm-4 col-form-label">Name</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmEmpDummy_FormDelSplit" placeholder="full name">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="IdNumber_FormDelSplit" class="col-sm-4 col-form-label">NIK</label>
                                    <div class="col-sm">
                                        <input type="number" class="form-control form-control-sm" id="IdNumber_FormDelSplit" placeholder="16 digits">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NoKartuKeluarga_FormDelSplit" class="col-sm-4 col-form-label">Kartu Keluarga</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NoKartuKeluarga_FormDelSplit" placeholder="16 digits">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="IdStatusPtkp_FormDelSplit" class="col-sm-4 col-form-label">PTKP</label>
                                    <div class="col-sm">
                                        <select class="form-control form-control-sm" id="IdStatusPtkp_FormDelSplit" disabled>
                                            <option value="" hidden disabled selected>Required</option>

                                            <?php
                                            $q2 = mysqli_query($koneksi, "SELECT
                                                                        ms_status_ptkp.IdStatusPtkp,
                                                                        ms_status_ptkp.NmStatusPtkp
                                                                    FROM
                                                                        ms_status_ptkp
                                                                    WHERE
                                                                        StatusId = 'y'
                                                                ");
                                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                                $IdStatusPtkp = $data_q2['IdStatusPtkp'];
                                                $NmStatusPtkp = $data_q2['NmStatusPtkp'];

                                                echo "<option value='$IdStatusPtkp'>$NmStatusPtkp</option>";
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="IdBankUmum_FormDelSplit" class="col-sm-4 col-form-label">Bank</label>
                                    <div class="col-sm">
                                        <select class="form-control form-control-sm" id="IdBankUmum_FormDelSplit" disabled>
                                            <option value="" selected>optional</option>

                                            <?php
                                            $q1 = mysqli_query($koneksi, "SELECT
                                                                        ms_bank_umum.IdBankUmum,
                                                                        ms_bank_umum.NmBankUmum
                                                                    FROM
                                                                        ms_bank_umum
                                                                    WHERE
                                                                        StatusBankUmum = 'Y'
                                                                ");
                                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                                $IdBankUmum = $data_q1['IdBankUmum'];
                                                $NmBankUmum = $data_q1['NmBankUmum'];

                                                echo "<option value='$IdBankUmum'>$NmBankUmum</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NoRekening_FormDelSplit" class="col-sm-4 col-form-label">No Rekening</label>
                                    <div class="col-sm">
                                        <input type="number" class="form-control form-control-sm" id="NoRekening_FormDelSplit" placeholder="optional">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NmRekening_FormDelSplit" class="col-sm-4 col-form-label">Nama Rekening</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmRekening_FormDelSplit" placeholder="optional">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="KetEmpDt_FormDelSplit" class="col-sm-4 col-form-label">Note</label>
                                    <div class="col-sm">
                                        <textarea class="form-control form-control-sm" placeholder="Optional" id="KetEmpDt_FormDelSplit"></textarea>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdMsEmpDtDummy_FormDelSplit" hidden>

                    <button type="reset" id="BtnReset_DelSplit"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSplit">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelSplit" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSplit" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- select2 kalo ga bisa di klick  -->
<script>
    $(document).ready(function() {
        $('#Form_DelSplit').on('shown.bs.modal', function() {
            $('.select2').select2({
                dropdownParent: $('#Form_DelSplit')
            });
        });
    });


    function processKTP(event) {
        const input = event.target;
        const file = input.files[0];

        if (file) {
            // Tampilkan preview gambar
            const preview = document.getElementById("ktpPreviewEdit");
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = "block";
            };
            reader.readAsDataURL(file);
        }
    }
</script>


<style>
    .custom-file-sm .custom-file-input,
    .custom-file-sm .custom-file-label {
        height: calc(1.5em + .5rem + 2px);
        padding: .25rem .5rem;
        font-size: .875rem;
    }
</style>