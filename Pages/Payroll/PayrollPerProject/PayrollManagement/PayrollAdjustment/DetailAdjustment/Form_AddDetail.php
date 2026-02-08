<style>
    /* Untuk dropdown select2 */
    .select2-container--default .select2-results__option {
        color: #fff;
        background-color: #343a40;
        /* warna gelap */
    }

    /* Untuk input select2 (bagian atas) */
    .select2-container--default .select2-selection--multiple {
        background-color: #343a40;
        border: 1px solid #6c757d;
        color: #fff;
    }

    /* Teks yang dipilih */
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #495057;
        color: #fff;
        border: none;
    }

    /* Placeholder */
    .select2-container--default .select2-selection--multiple .select2-search__field {
        color: #fff;
    }
</style>

<div id="Form_AddDetail" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDetail"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDetail" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProjectDefault_FormAddDetail" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormAddDetail">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdHd_FormAddDetail" class="col-sm col-form-label text-muted">ID Adjustment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormAddDetail">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdKatHd_FormAddDetail" class="col-sm col-form-label text-muted">Id Category</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdKatHd_FormAddDetail">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmKat_FormAddDetail" class="col-sm col-form-label text-muted">Adjustment Type</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmKat_FormAddDetail">
                            </div>
                        </div>

                        <!--
                        <div class="row">
                            <label for="NmKat_FormAddDetail" class="col-sm col-form-label text-muted">Select Employee</label>
                            <div class="col-sm-7">
                                <select class="form-control form-control-sm select2" id="IdEmployee_FormAddDetail">
                                    <option value="" disabled hidden selected>Select</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        payroll_ms_employee.IdEmployee,
                                                                        payroll_ms_employee.NmEmployee
                                                                    FROM
                                                                        payroll_ms_employee
                                                                    WHERE
                                                                        payroll_ms_employee.IdProject = '$IdProjectDefault' AND
                                                                        payroll_ms_employee.StatusEmployee = 'A'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdEmployee = $data_q1['IdEmployee'];
                                        $NmEmployee = $data_q1['NmEmployee'];


                                        echo "<option value='$IdEmployee'>$IdEmployee - $NmEmployee</option>";
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>
                        -->

                        <div class="row">
                            <label for="NmKat_FormAddDetail" class="col-sm col-form-label text-muted">Select Employee(s)</label>
                            <div class="col-sm-7">
                                <select class="form-control form-control-sm select2" id="IdEmployee_FormAddDetail" name="IdEmployee_FormAddDetail[]" multiple="multiple">
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                payroll_ms_employee.IdEmployee,
                                                payroll_ms_employee.NmEmployee
                                            FROM
                                                payroll_ms_employee
                                            WHERE
                                                payroll_ms_employee.IdProject = '$IdProjectDefault' AND
                                                payroll_ms_employee.StatusEmployee = 'A'
                                        ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdEmployee = $data_q1['IdEmployee'];
                                        $NmEmployee = $data_q1['NmEmployee'];
                                        echo "<option value='$IdEmployee'>$IdEmployee - $NmEmployee</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="TambahKurang_FormAddDetail" class="col-sm col-form-label text-muted">Option</label>
                            <div class="col-sm-7">
                                <select class="form-control form-control-sm" id="TambahKurang_FormAddDetail">
                                    <option value=""></option>
                                    <option value="T">Menambah Penghasilan</option>
                                    <option value="K">Mengurangi Penghasilan</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="NominalKoreksi_FormAddDetail" class="col-sm col-form-label text-muted">Adjustment Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NominalKoreksi_FormAddDetail">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="KetAdj_FormAddDetail" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" id="KetAdj_FormAddDetail"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdMsKatAdj_FormAddDetail" hidden readonly>
                        <input type="number" id="IdProjectDefault_FormAddDetail" hidden readonly>
                        <input type="text" id="AsalBack_FormAddDetail" hidden readonly>

                        <button type="reset" id="BtnReset_AddDetail"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddDetail">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddDetail" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddDetail" class="btn btn-warning btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    //number format
    var rupiah = document.getElementById('NominalKoreksi_FormAddDetail');
    rupiah.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
    }
</script>