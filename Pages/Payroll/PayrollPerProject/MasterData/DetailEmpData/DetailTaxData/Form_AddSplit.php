<div id="Form_AddSplit" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSplit"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddSplit" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group row">
                                    <label for="IdProject_FormAddSplit" class="col-sm-4 col-form-label">Project</label>
                                    <div class="col-sm">
                                        <input type="number" class="form-control form-control-sm" id="IdProject_FormAddSplit">
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmProject_FormAddSplit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="IdEmp_FormAddSplit" class="col-sm-4 col-form-label">Employee ID</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="IdEmp_FormAddSplit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NmTax_FormAddSplit" class="col-sm-4 col-form-label">Employee Name</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmTax_FormAddSplit" placeholder="employee name">
                                    </div>
                                </div>

                                <div class="custom-file custom-file-sm">
                                    <input type="file" class="custom-file-input" id="ktpUpload_FormAddSplit" accept="image/*" onchange="processKTPAdd(event)" name="ktpUpload_FormAddSplit" required>
                                    <label class="custom-file-label" for="ktpUpload_FormAddSplit">Foto KTP</label>
                                </div>
                                <!-- Preview Gambar -->

                                <div class="form-group">
                                    <div class="text-center">
                                        <img id="ktpPreview" src="" style="max-width: 500px; display: none" class="img-fluid mx-auto d-block">
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-6">

                                <div class="form-group row">
                                    <label for="RasioDummy_FormAddSplit" class="col-sm-4 col-form-label">Rasio</label>
                                    <div class="col-sm">
                                        <input type="number" class="form-control form-control-sm" id="RasioDummy_FormAddSplit" placeholder="Persen" min="0" max="100" oninput="this.value = Math.min(Math.max(this.value, 0), 100);">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NmEmpDummy_FormAddSplit" class="col-sm-4 col-form-label">Name</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmEmpDummy_FormAddSplit" placeholder="full name">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="IdNumber_FormAddSplit" class="col-sm-4 col-form-label">NIK</label>
                                    <div class="col-sm">

                                        <input type="text" class="form-control form-control-sm"
                                            id="IdNumber_FormAddSplit"
                                            placeholder="16 digits"
                                            maxlength="16"
                                            oninput="validasi16Digit(this)"
                                            onfocus="showInfo(this)"
                                            onblur="hideInfoIfInvalid(this, 'infoNIK').style.display='none'">

                                        <small id="infoNIK" class="text-danger" style="display:none">
                                            ⚠ NIK harus 16 digit angka
                                        </small>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NoKartuKeluarga_FormAddSplit" class="col-sm-4 col-form-label">Kartu Keluarga</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm"
                                            id="NoKartuKeluarga_FormAddSplit"
                                            placeholder="16 digits"
                                            maxlength="16"
                                            oninput="validasi16Digit(this)"
                                            onfocus="showInfo(this)"
                                            onblur="hideInfoIfInvalid(this, 'infoKK').style.display='none'">

                                        <small id="infoKK" class="text-danger" style="display:none">
                                            ⚠ NIK harus 16 digit angka
                                        </small>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label for="IdStatusPtkp_FormAddSplit" class="col-sm-4 col-form-label">PTKP</label>
                                    <div class="col-sm">
                                        <select class="form-control form-control-sm select2" id="IdStatusPtkp_FormAddSplit">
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
                                    <label for="IdBankUmum_FormAddSplit" class="col-sm-4 col-form-label">Bank</label>
                                    <div class="col-sm">
                                        <select class="form-control form-control-sm select2" id="IdBankUmum_FormAddSplit">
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
                                    <label for="NoRekening_FormAddSplit" class="col-sm-4 col-form-label">No Rekening</label>
                                    <div class="col-sm">
                                        <input type="number" class="form-control form-control-sm" id="NoRekening_FormAddSplit" placeholder="optional">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NmRekening_FormAddSplit" class="col-sm-4 col-form-label">Nama Rekening</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmRekening_FormAddSplit" placeholder="optional">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="KetEmpDt_FormAddSplit" class="col-sm-4 col-form-label">Note</label>
                                    <div class="col-sm">
                                        <textarea class="form-control form-control-sm" placeholder="Optional" id="KetEmpDt_FormAddSplit"></textarea>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>


                    <button type="reset" id="BtnReset_AddSplit"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddSplit">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddSplit" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSplit" class="btn btn-success btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- select2 kalo ga bisa di klick -->
<script>
    $(document).ready(function() {
        $('#Form_AddSplit').on('shown.bs.modal', function() {
            $('.select2').select2({
                dropdownParent: $('#Form_AddSplit')
            });
        });
    });


    function processKTPAdd(event) {
        const input = event.target;
        const file = input.files[0];

        if (file) {
            // Tampilkan preview gambar
            const preview = document.getElementById("ktpPreview");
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

<script>
    function validasi16Digit(input) {
        let nilai = input.value.replace(/\D/g, ''); // Hanya angka
        if (nilai.length > 16) {
            nilai = nilai.slice(0, 16);
        }
        input.value = nilai;

        // Dapatkan ID target info dari input
        let infoId = "";
        if (input.id === "IdNumber_FormAddSplit") {
            infoId = "infoNIK";
        } else if (input.id === "NoKartuKeluarga_FormAddSplit") {
            infoId = "infoKK";
        }

        // Tampilkan atau sembunyikan pesan
        const infoBox = document.getElementById(infoId);
        if (infoBox) {
            if (nilai.length === 16) {
                infoBox.style.display = "none";
            } else {
                infoBox.style.display = "block";
            }
        }
    }


    function hideInfoIfInvalid(input, infoId) {
        const nilai = input.value.replace(/\D/g, '');
        const infoBox = document.getElementById(infoId);

        if (nilai.length === 16) {
            infoBox.style.display = "none";
        } else {
            infoBox.style.display = "block";
        }
    }
</script>