<div id="Form_EditSalary" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditSalary"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditSalary" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="custom-control custom-switch custom-switch-on-danger custom-switch-off-success">
                                <input type="checkbox" class="custom-control-input" id="ConfData_FormSalary" value="1">
                                <label class="custom-control-label" for="ConfData_FormSalary">Green:General Data | Red:Confidential Data</label><br>
                                <i class="text-warning">* Jika anda memilih Confidential Data, maka inputan hanya dapat dilihat oleh user yang memiliki akses saja</i>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="IdEmployee_FormSalary">
                            </div>
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="NmEmployee_FormSalary">
                            </div>
                        </div>

                        <div class="form-group row">

                            <label for="GpProrate_FormSalary" class="col-sm col-form-label text-muted">Gaji Pokok</label>

                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="GpProrate_FormSalary" required onchange="kalkulator()">
                                    <option value="" selected disabled>Conditions</option>
                                    <option value="1">Daily</option>
                                    <option value="2">Hourly</option>
                                    <option value="3">Monthly</option>
                                </select>
                            </div>

                            <div class="col-sm-6">
                                <input type="text" class="form-control text-right  form-control-sm" id="GajiPokok_FormSalary" placeholder="Gaji Pokok" onkeyup="kalkulator()">
                            </div>
                        </div>


                        <div class="form-group row">

                            <label for="ThrCond_FormSalary" class="col-sm col-form-label text-muted">THR</label>

                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="ThrCond_FormSalary" required onchange="kalkulatorThr()">
                                    <option value="" selected disabled>Conditions</option>
                                    <option value="1">Base On GP</option>
                                    <option value="2">Base On UMK</option>
                                    <option value="3">Custom Amount</option>
                                </select>
                            </div>

                            <div class="col-sm">
                                <input type="text" id="BesarThr_FormSalary" class="form-control form-control-sm text-right" placeholder="Thr Amount">
                            </div>

                            <div class="col-sm">
                                <select class="form-control text-right form-control-sm" id="ThrPeriode_FormSalary" required>
                                    <option value="" selected disabled>Pay term</option>
                                    <option value="1">Convert to daily (365days) </option>
                                    <option value="2">Convert to monthly (12months) </option>
                                    <option value="3">Yearly (Will Pay once a year)</option>
                                    <option value="4">No THR</option>
                                </select>
                            </div>

                        </div>

                        <div class="form-group row">
                            <label for="LemburCond_FormSalary" class="col-sm col-form-label text-muted">Uang Lembur</label>

                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="LemburCond_FormSalary" required onchange="kalkulator()">
                                    <option value="" selected disabled>Conditions</option>
                                    <option value="1">Harian Kantor</option>
                                    <option value="2">Harian Mandor</option>
                                    <option value="3">Others</option>
                                </select>
                            </div>

                            <div class="col-sm-6">
                                <input type="text" class="form-control text-right form-control-sm" id="UangLembur_FormSalary" placeholder="Per Hour">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="UangMakan_FormSalary" class="col-sm col-form-label text-muted">Uang Makan</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control text-right form-control-sm" id="UangMakan_FormSalary" placeholder="Per Day">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TunjAbsen_FormSalary" class="col-sm col-form-label text-muted">Tunjangan Absen</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control text-right form-control-sm" id="TunjAbsen_FormSalary" placeholder="100% Kehadiran">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Other_FormSalary" class="col-sm col-form-label text-muted">Other Income</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control text-right form-control-sm" id="Other_FormSalary" placeholder="Pay per month">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <textarea class="form-control form-control-sm" rows="3" spellcheck="false" placeholder=" Catatan (Optional..) " id="CatSalary_FormSalary"></textarea>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProject_FormSalary" readonly hidden>

                    <button type="reset" id="BtnReset_EditSalary"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditSalary">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditSalary" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditSalary" class="btn btn-warning btn-xs col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<!-- GajiPokok_FormSalary -->
<script type="text/javascript">
    var rupiah = document.getElementById('GajiPokok_FormSalary');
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


<!-- UangMakan_FormSalary -->
<script type="text/javascript">
    var rupiah1 = document.getElementById('UangMakan_FormSalary');
    rupiah1.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah1.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah1 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah1 += separator + ribuan.join('.');
        }

        rupiah1 = split[1] != undefined ? rupiah1 + ',' + split[1] : rupiah1;
        return prefix == undefined ? rupiah1 : (rupiah1 ? '' + rupiah1 : '');
    }
</script>

<!-- UangLembur_FormSalary -->
<script type="text/javascript">
    var rupiah2 = document.getElementById('UangLembur_FormSalary');
    rupiah2.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah2.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah2 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah2 += separator + ribuan.join('.');
        }

        rupiah2 = split[1] != undefined ? rupiah2 + ',' + split[1] : rupiah2;
        return prefix == undefined ? rupiah2 : (rupiah2 ? '' + rupiah2 : '');
    }
</script>

<!-- TunjAbsen_FormSalary -->
<script type="text/javascript">
    var rupiah3 = document.getElementById('TunjAbsen_FormSalary');
    rupiah3.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah3.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiahss */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah3 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah3 += separator + ribuan.join('.');
        }

        rupiah3 = split[1] != undefined ? rupiah3 + ',' + split[1] : rupiah3;
        return prefix == undefined ? rupiah3 : (rupiah3 ? '' + rupiah3 : '');
    }
</script>

<!-- Other_FormSalary -->
<script type="text/javascript">
    var rupiah4 = document.getElementById('Other_FormSalary');
    rupiah4.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah4.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah4 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah4 += separator + ribuan.join('.');
        }

        rupiah4 = split[1] != undefined ? rupiah4 + ',' + split[1] : rupiah4;
        return prefix == undefined ? rupiah4 : (rupiah4 ? '' + rupiah4 : '');
    }
</script>

<!-- lembur -->
<script>
    function kalkulator() {
        var GpProrate_FormSalary = document.getElementById('GpProrate_FormSalary').value;
        var GajiPokok_FormSalaryKotor = document.getElementById('GajiPokok_FormSalary').value;

        var GajiPokok_FormSalary = GajiPokok_FormSalaryKotor.replace(/\D/g, '');





        if (GpProrate_FormSalary == 2) {
            //haurlt
            UangLembur = GajiPokok_FormSalary * 1.5;

            var number_string = UangLembur.toString(),
                sisa = number_string.length % 3,
                rupiah6 = number_string.substr(0, sisa),
                ribuan = number_string.substr(sisa).match(/\d{3}/g);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah6 += separator + ribuan.join('.');
            }

            document.getElementById('UangLembur_FormSalary').value = '' + rupiah6;
            document.getElementById('LemburCond_FormSalary').value = '3';

        } else {
            //daily

            var LemburCond_FormSalary = document.getElementById('LemburCond_FormSalary').value;

            if (LemburCond_FormSalary == 1) {
                //harian kantor == > bagi 5
                UangLembur = Math.trunc(GajiPokok_FormSalary / 5);




            } else if (LemburCond_FormSalary == 2) {
                //harian mandor == > bagi 6
                UangLembur = Math.trunc(GajiPokok_FormSalary / 6);



            } else if (LemburCond_FormSalary == 3) {
                //others
                UangLembur = 0;

            }

            var number_string = UangLembur.toString(),
                sisa = number_string.length % 3,
                rupiah6 = number_string.substr(0, sisa),
                ribuan = number_string.substr(sisa).match(/\d{3}/g);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah6 += separator + ribuan.join('.');
            }



            document.getElementById('UangLembur_FormSalary').value = '' + rupiah6;

        }



    }
</script>

<!-- thr -->
<script>
    function kalkulatorThr() {
        var ThrCondFormSalary = document.getElementById('ThrCond_FormSalary').value;

        if (ThrCondFormSalary == 3) {
            document.getElementById('BesarThr_FormSalary').value = '';
        } else {
            document.getElementById('BesarThr_FormSalary').value = 0;
        }
    }

    //rupah grouping
    var rupiah7 = document.getElementById('BesarThr_FormSalary');
    rupiah7.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah7.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah7 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah7 += separator + ribuan.join('.');
        }

        rupiah7 = split[1] != undefined ? rupiah7 + ',' + split[1] : rupiah7;
        return prefix == undefined ? rupiah7 : (rupiah7 ? '' + rupiah7 : '');
    }
</script>