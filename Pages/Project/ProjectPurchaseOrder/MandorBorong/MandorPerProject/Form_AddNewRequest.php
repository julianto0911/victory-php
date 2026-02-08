<div id="Form_AddNewRequest" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddNewRequest"></span></h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddNewRequest" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small"> Spk Date </label>
                                    <div class="input-group date" id="reservationdate" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#reservationdate" id="TglPasang" required placeholder="Tgl Spk" />
                                        <div class="input-group-append" data-target="#reservationdate" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Mandor</label>
                                    <select name="IdMandor" id="IdMandor" class="select2 form-control">
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdMandor, NmMandor FROM ms_mandor WHERE StatusMandor = 'y' AND IdTukangHd = '1'");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdMandor = $data_q1['IdMandor'];
                                            $NmMandor = $data_q1['NmMandor'];

                                            echo "<option value=" . $IdMandor . ">" . $NmMandor . " (" . $IdMandor . ")</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <label class="text-muted small"> Retensi </label>
                                <div class="input-group mb-3 input-group-sm">
                                    <input type="number" class="form-control form-control-sm" id="Retensi" value="5">
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small ">Jumlah pekerja </label>
                                    <input type="number" class="form-control form-control-sm" id="JumlahPekerja">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Jenis Pekerjaan</label>
                                    <select name="IdJenisPekerjaan" id="IdJenisPekerjaan" class="form-control form-control-sm">
                                        <option value="" selected disabled>Pilih</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdJenisPekerjaan, NmJenisPekerjaan FROM ms_jenis_pekerjaan WHERE StatusJenisPekerjaan = 'y' ORDER BY NmJenisPekerjaan");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdJenisPekerjaan = $data_q1['IdJenisPekerjaan'];
                                            $NmJenisPekerjaan = $data_q1['NmJenisPekerjaan'];

                                            echo "<option value=" . $IdJenisPekerjaan . ">" . $NmJenisPekerjaan . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Pekerjaan</label>
                                    <input type="text" spellcheck="false" id="NmPekerjaanHd" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Periode Pekerjaan</label>
                                    <div class="input-group date" id="Tgl-Mulai" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#Tgl-Mulai" id="TglMulai" required placeholder="Start" />
                                        <div class="input-group-append" data-target="#Tgl-Mulai" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small"> &nbsp; </label>
                                    <div class="input-group date" id="Tgl-Selesai" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#Tgl-Selesai" id="TglSelesai" required placeholder="Finish" />
                                        <div class="input-group-append" data-target="#Tgl-Selesai" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Price Condition</label>
                                    <select name="IdKetentuan" id="IdKetentuan" class="form-control form-control-sm">
                                        <option value="" selected disabled>Harga satuan yang akan anda input adalah ? </option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT IdKetentuan, NmKetentuan FROM ms_ketentuan_harga_tax WHERE StatusKetentuan = 'y' ORDER BY NmKetentuan");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdKetentuan = $data_q2['IdKetentuan'];
                                            $NmKetentuan = $data_q2['NmKetentuan'];

                                            echo "<option value=" . $IdKetentuan . ">" . $NmKetentuan . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea id='KetSpkUpahHd' class="form-control form-control-sm" placeholder="Isi keterangan ini akan muncul pada lembar SPK (Optional)" rows="3" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProjectDefaultForm_1" readonly hidden>
                    <input type="number" id="TabWindow" value="1" readonly hidden>

                    <button type="reset" id="BtnReset_AddNewRequest"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddNewRequest">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddNewRequest" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddNewUpah" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>



<!--  date picker -->
<script>
    $('#reservationdate').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#Tgl-Mulai').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#Tgl-Selesai').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>


<!-- remove arrow @ input text -->
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>

<script>
    $(document).ready(function() {
        $('#Form_AddNewRequest').on('shown.bs.modal', function() {
            $('.select2').select2({
                dropdownParent: $('#Form_AddNewRequest')
            });
        });
    });
</script>