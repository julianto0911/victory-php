<div id="Form_AddItemSpk" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddItemSpk"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddItemSpk" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted"> Name</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="NmAlatDt_FormAddIsiDraft" placeholder="Detail" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted"> Order Qty</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="QtyAlatDt_FormAddIsiDraft" placeholder="Qty">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted"> Uom</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2" id="IdMsItemSat_FormAddIsiDraft" required>
                                        <option value="" selected hidden disabled>Satuan</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");

                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdMsItemSat = $data_q1['IdMsItemSat'];
                                            $NmMsItemSat = $data_q1['NmMsItemSat'];

                                            echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted"> Ppn</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2" id="IdPpn_FormAddIsiDraft" required>
                                        <option value="" selected hidden disabled>Choose PPN</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT IdTax, KetTax, NilaiTax FROM ms_tax WHERE StatusTax = 'y' AND StatusTax = 'y' AND NmTax = 'PPN' ORDER BY NmTax");

                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdPpn = $data_q2['IdTax'];
                                            $KetPpn = $data_q2['KetTax'];
                                            $NilaiPpn = $data_q2['NilaiTax'];

                                            echo "<option value=" . $IdPpn . ',' . $NilaiPpn . ">" . $KetPpn . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted"> Pph</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2" id="IdPph_FormAddIsiDraft" required>
                                        <option value="" selected hidden disabled>Choose PPh</option>
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT IdTax, KetTax, NilaiTax FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' ORDER BY NmTax");

                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                            $IdPph = $data_q3['IdTax'];
                                            $KetPph = $data_q3['KetTax'];
                                            $NilaiPph = $data_q3['NilaiTax'];

                                            echo "<option value=" . $IdPph . ',' . $NilaiPph . ">" . $KetPph . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted"> Price</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="DppSatuan_FormAddIsiDraft" placeholder="DPP">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="UraianSewaDt_FormAddIsiDraft" placeholder="Description (Optional..)" spellcheck="false" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="Asal_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="IdProjectDefault_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="IdSpkSewaAlatHd_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="TelegramNotif_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="KdMsCoaProjectDt_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="AvailBudget_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="PakaiRap_FormAddIsiDraft" readonly hidden>



                    <button type="reset" id="BtnReset_AddItemSpk"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddItemSpk">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddItemSpk" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddItemSpk" class="btn btn-warning btn-xs col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Qty -->
<script type="text/javascript">
    var rupiah = document.getElementById('QtyAlatDt_FormAddIsiDraft');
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

<!-- Unit price -->
<script type="text/javascript">
    var rupiahPrice = document.getElementById('DppSatuan_FormAddIsiDraft');
    rupiahPrice.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahPrice.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahPrice = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahPrice += separator + ribuan.join('.');
        }

        rupiahPrice = split[1] != undefined ? rupiahPrice + ',' + split[1] : rupiahPrice;
        return prefix == undefined ? rupiahPrice : (rupiahPrice ? '' + rupiahPrice : '');
    }
</script>