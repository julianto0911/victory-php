<div id="Form_EditManual" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditManual"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditManual" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Asset Code</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdAssetProject_EditManual" class="form-control form-control-sm" spellcheck="false" placeholder="Nama Asset">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Asset Name</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmAsset_EditManual" class="form-control form-control-sm" spellcheck="false" placeholder="Nama Asset">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Categories</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdAssetGroup_EditManual" required style="pointer-events: none;">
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
                                    <select class="form-control select2 form-control-sm" id="IdAssetKat_EditManual" required>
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
                                    <div class="input-group date" id="TanggalPerolehan5" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TanggalPerolehan5" id="TanggalPerolehan_EditManual" placeholder="Date" />
                                        <div class="input-group-append" data-target="#TanggalPerolehan5" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="HargaPerolehan_EditManual" class="form-control form-control-sm" spellcheck="false" placeholder="Price(DPP)">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Quantity</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" placeholder="Qty" spellcheck="false" id="Qty_EditManual">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2 form-control-sm" id="IdMsItemSat_EditManual" required>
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
                                    <select class="form-control select2 form-control-sm" id="IdProject_EditManual" required>
                                        <option value="" hidden selected disabled>Choose Project</option>
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject != 'z' AND IdProject != '0' ORDER BY IdProject");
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
                                <label class="text-muted">Location</label>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2 form-control-sm" id="IdProjectLocation_EditManual" required>
                                        <option value="" hidden selected disabled>Choose Project</option>
                                        <?php
                                        $q5 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject != 'z' AND IdProject != '0' ORDER BY IdProject");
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

                        <input type="number" id="IdTrAsset_EditManual" hidden readonly>
                        <input type="text" id="NmProject_EditManual" readonly hidden>
                    </div>

                    <button type="reset" id="BtnReset_EditManual"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditManual">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditManual" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditManual" class="btn btn-warning btn-sm col-3">Edit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- tanggal skuisisi -->
<script>
    $('#TanggalPerolehan5').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- Qty -->
<script type="text/javascript">
    var rupiah = document.getElementById('Qty_EditManual');
    rupiah.addEventListener('keyup', function(e) {
        rupiah.value = formatRupiah(this.value, '');
    });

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

<!-- Harga -->
<script type="text/javascript">
    var rupiah20 = document.getElementById('HargaPerolehan_EditManual');
    rupiah20.addEventListener('keyup', function(e) {
        rupiah20.value = formatRupiah30(this.value, 'Rp. ');
    });

    function formatRupiah30(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah20 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah20 += separator + ribuan.join('.');
        }

        rupiah20 = split[1] != undefined ? rupiah20 + ',' + split[1] : rupiah20;
        return prefix == undefined ? rupiah20 : (rupiah20 ? 'Rp. ' + rupiah20 : '');
    }
</script>