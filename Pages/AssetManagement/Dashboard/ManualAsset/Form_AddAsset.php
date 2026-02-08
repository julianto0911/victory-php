<div id="Form_AddAsset" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddAsset"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddAsset" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Asset Name</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmAsset_AddAsset" class="form-control form-control-sm" spellcheck="false" placeholder="Nama Asset">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Categories</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdAssetGroup_AddAsset" required>
                                        <option value="" hidden selected disabled>Code Group</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdAssetGroup, NmAssetGroup FROM ms_assetgroup WHERE StatusAssetGroup = 'y' ORDER BY NmAssetGroup");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdAssetGroup = $data_q1['IdAssetGroup'];
                                            $NmAssetGroup = $data_q1['NmAssetGroup'];
                                            echo "<option value=" . $IdAssetGroup . ">" . $NmAssetGroup . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdAssetKat_AddAsset" required>
                                        <option value="" hidden selected disabled>Asset Group</option>
                                        <?php
                                        $q4 = mysqli_query($koneksi, "SELECT IdAssetKat, NmAssetKat FROM ms_asset_kategori WHERE StatusAssetKat = 'y' ORDER BY NmAssetKat");
                                        while ($data_q4 = mysqli_fetch_array($q4)) {
                                            $IdAssetKat = $data_q4['IdAssetKat'];
                                            $NmAssetKat = $data_q4['NmAssetKat'];
                                            echo "<option value=" . $IdAssetKat . ">" . $NmAssetKat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Acquisition</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <div class="input-group date" id="TanggalPerolehan1" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TanggalPerolehan1" id="TanggalPerolehan_AddAsset" placeholder="Date" />
                                        <div class="input-group-append" data-target="#TanggalPerolehan1" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="HargaPerolehan_AddAsset" class="form-control form-control-sm" spellcheck="false" placeholder="Unit Price (DPP)">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Quantity</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" placeholder="Qty" spellcheck="false" id="Qty_AddAsset">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2 form-control-sm" id="IdMsItemSat_AddAsset" required>
                                        <option value="" hidden selected disabled>Uom</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdMsItemSat = $data_q2['IdMsItemSat'];
                                            $NmMsItemSat = $data_q2['NmMsItemSat'];
                                            echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Owner</label>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2 form-control-sm" id="IdProject_AddAsset" required>
                                        <option value="" hidden selected disabled></option>
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject != 'z' AND IdProject != 0 ORDER BY IdProject");
                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                            $IdProject = $data_q3['IdProject'];
                                            $NmProject = $data_q3['NmProject'];
                                            echo "<option value=" . $IdProject . ">#" . $IdProject . ' - ' . $NmProject . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Loacation</label>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2 form-control-sm" id="IdProjectLocation_AddAsset" required>
                                        <option value="" hidden selected disabled></option>
                                        <?php
                                        $q5 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject != 'z' AND IdProject != 0 ORDER BY IdProject");
                                        while ($data_q5 = mysqli_fetch_array($q5)) {
                                            $IdProject = $data_q5['IdProject'];
                                            $NmProject = $data_q5['NmProject'];
                                            echo "<option value=" . $IdProject . ">#" . $IdProject . ' - ' . $NmProject . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>



                    </div>

                    <button type="reset" id="BtnReset_AddAsset"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddAsset">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddAsset" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddAsset" class="btn btn-info btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- tanggal skuisisi 
<script>
    $('#TanggalPerolehan1').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $(".js-example-theme-single").select2({
        theme: "classic"
    });
</script>
-->
<script>
    $(document).ready(function() {
        const TglAwalFilter = new tempusDominus.TempusDominus(document.getElementById('TanggalPerolehan1'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });
    });
</script>

<!-- Qty -->
<script type="text/javascript">
    var rupiah201 = document.getElementById('Qty_AddAsset');
    rupiah201.addEventListener('keyup', function(e) {
        rupiah201.value = formatRupiah201(this.value, '');
    });

    function formatRupiah201(angka201, prefix201) {
        var number_string201 = angka201.replace(/[^,\d]/g, '').toString(),
            split201 = number_string201.split(','),
            sisa201 = split201[0].length % 3,
            rupiah201 = split201[0].substr(0, sisa201),
            ribuan201 = split201[0].substr(sisa201).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan201) {
            separator = sisa201 ? '.' : '';
            rupiah201 += separator + ribuan201.join('.');
        }

        rupiah201 = split201[1] != undefined ? rupiah201 + ',' + split201[1] : rupiah201;
        return prefix201 == undefined ? rupiah201 : (rupiah201 ? '' + rupiah201 : '');
    }
</script>

<!-- Harga -->
<script type="text/javascript">
    var rupiah301 = document.getElementById('HargaPerolehan_AddAsset');
    rupiah301.addEventListener('keyup', function(e) {
        rupiah301.value = formatRupiah301(this.value, 'Rp. ');
    });

    function formatRupiah301(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah301 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah301 += separator + ribuan.join('.');
        }

        rupiah301 = split[1] != undefined ? rupiah301 + ',' + split[1] : rupiah301;
        return prefix == undefined ? rupiah301 : (rupiah301 ? '' + rupiah301 : '');
    }
</script>