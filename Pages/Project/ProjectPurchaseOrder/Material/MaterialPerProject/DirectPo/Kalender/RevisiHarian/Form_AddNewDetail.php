<div id="Form_AddNewDetail" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddNewDetail"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddNewDetail" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class=" row">
                            <label for="NmProjectRev_FormAddNewDetail" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-9">
                                <input type="text" id="NmProjectRev_FormAddNewDetail" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="IdMsPrelim_FormAddNewDetail" class="col-sm col-form-label text-muted">Item Code</label>
                            <div class="col-sm-9">
                                <select class="form-control select2" id="IdMsPrelim_FormAddNewDetail" required style="width:100%">
                                    <option value="" hidden selected disabled>Choose One</option>
                                    <?php
                                    $q250 = mysqli_query($koneksi, "SELECT 
                                                                        ms_inventory_barang.IdBarang, 
                                                                        ms_inventory_barang.NmBarang,
                                                                        ms_inventory_merek.NmMsMerek
                                                                    FROM 
                                                                        ms_inventory_barang,
                                                                        ms_inventory_merek
                                                                    WHERE 
                                                                        ms_inventory_barang.StatusBarang = 'y' AND
                                                                        ms_inventory_merek.IdMsMerek = ms_inventory_barang.IdMsMerek 
                                                                    ORDER BY 
                                                                        ms_inventory_barang.IdBarang
                                                                ");

                                    while ($data_q250 = mysqli_fetch_assoc($q250)) {
                                        $IdMsPrelim = $data_q250['IdBarang'];
                                        $NmBarang = $data_q250['NmBarang'];
                                        $NmMsMerek = $data_q250['NmMsMerek'];

                                        echo '<option value=' . $IdMsPrelim . '>' . $IdMsPrelim . ' [' . $NmMsMerek . '] ' . $NmBarang . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class=" row">
                            <label for="NilaiDpp_FormAddNewDetail" class="col-sm-3 col-form-label text-muted">Amount</label>
                            <div class="col-sm">
                                <input type="text" id="Qty_FormAddNewDetail" class="form-control form-control-sm" placeholder="Qty" spellcheck="false">
                            </div>
                            <div class="col-sm">
                                <input type="text" id="NilaiDpp_FormAddNewDetail" class="form-control form-control-sm" placeholder="Dpp Unit Price" spellcheck="false">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdPpn_FormAddNewDetail" class="col-sm col-form-label text-muted">Taxes</label>
                            <div class="col-sm-9">
                                <div class="row">
                                    <div class="col-sm">
                                        <select id="IdPpn_FormAddNewDetail" class="form-control form-control-sm" style="pointer-events: none;">
                                            <option value="100" selected>No PPN </option>
                                            <?php
                                            /*
                                            $q3 = mysqli_query($koneksi, "SELECT IdTax as IdPpn, NilaiTax AS PersenPpn, KetTax as KetPpn FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' AND IdTax != 100 ORDER BY NmTax");
                                            while ($data_q3 = mysqli_fetch_array($q3)) {
                                                $IdPpn = $data_q3['IdPpn'];
                                                $KetPpn = $data_q3['KetPpn'];
                                                $PersenPpn = $data_q3['PersenPpn'];

                                            ?>
                                                <option value="<?php echo $IdPpn; ?>,<?php echo $PersenPpn; ?>"><?php echo $KetPpn; ?></option>
                                            <?php
                                            }
                                            */
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-sm">
                                        <select id="IdPph_FormAddNewDetail" class="form-control form-control-sm" style="pointer-events: none;">
                                            <option value="101" selected>No PPH </option>
                                            <?php
                                            /*
                                            $q4 = mysqli_query($koneksi, "SELECT IdTax as IdPph, KetTax as KetPph, NilaiTax AS PersenPph  FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' AND IdTax != 101 ORDER BY NmTax");
                                            while ($data_q4 = mysqli_fetch_array($q4)) {
                                                $IdPph = $data_q4['IdPph'];
                                                $KetPph = $data_q4['KetPph'];
                                                $PersenPph = $data_q4['PersenPph'];

                                            ?>
                                                <option value="<?php echo $IdPph; ?>,<?php echo $PersenPph; ?>"><?php echo $KetPph; ?></option>
                                            <?php
                                            
                                            }
                                            */
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="FotoBarangKanan_FormAddNewDetail" class="col-3 col-form-label text-muted">Picture</label>
                            <div class="col">
                                <div class="input-group input-group-sm">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="FotoBarangKanan_FormAddNewDetail" accept="image/*">
                                        <label class="custom-file-label" for="FotoBarangKanan_FormAddNewDetail">Upload Detail Foto(Optional)</label>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="form-group row">
                            <label for="KetPrelimReq_FormAddNewDetail" class="col-sm col-form-label text-muted">Keterangan</label>
                            <div class="col-sm-9">
                                <textarea class="form-control form-control-sm" id="KetPrelimReq_FormAddNewDetail" placeholder="Optional" rows="3" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormAddNewDetail" hidden readonly>
                        <input type="number" id="IdTaskHdInduk_FormAddNewDetail" hidden readonly>
                        <input type="number" id="IdPrelim1Lama_FormAddNewDetail" hidden readonly>
                        <input type="number" id="IdPrelim1_Pgt_FormAddNewDetail" hidden readonly>

                        <button type="reset" id="BtnReset_AddNewDetail"></button>

                    </div>

                    <div class="modal-footer">
                        <div id="Loading_AddNewDetail">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddNewDetail" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddNewDetail" class="btn btn-success btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- tanpa rupiah -->
<script type="text/javascript">
    var rupiah = document.getElementById('NilaiDpp_FormAddNewDetail');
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

<!-- tanpa rupiah -->
<script type="text/javascript">
    var rupiah_Qty = document.getElementById('Qty_FormAddNewDetail');
    rupiah_Qty.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah_Qty.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah_Qty = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah_Qty += separator + ribuan.join('.');
        }

        rupiah_Qty = split[1] != undefined ? rupiah_Qty + ',' + split[1] : rupiah_Qty;
        return prefix == undefined ? rupiah_Qty : (rupiah_Qty ? '' + rupiah_Qty : '');
    }
</script>