<div id="Form_KompAlat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_KompAlat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_KompAlat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Request ID</label>
                                    <input type="number" class="form-control form-control-sm" id="IdAlatReqDt_FormKompAlat">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Project Requirement</label>
                                    <textarea class="form-control form-control-sm" id="KetAlatReqDt_FormKompAlat" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Your Note</label>
                                    <textarea class="form-control form-control-sm" id="NoteHo_FormKompAlat" rows="3" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Comparasion Data</label>
                                    <select class="form-control" id="TypeAlatKomp_FormKompAlat" required>
                                        <option value="" selected disabled>Select comparasion type</option>
                                        <option value="B">Buy</option>
                                        <option value="S">Rent</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2" id="IdSupplier_FormKompAlat" required>
                                        <option value="" hidden selected disabled>Select vendor or supplier</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdSupplier = $data_q1['IdSupplier'];
                                            $NmSupplier = $data_q1['NmSupplier'];
                                            echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="DppHargaSatuan_FormKompAlat" class="form-control" placeholder="Unit Price exclude Tax">
                                </div>
                            </div>
                        </div>


                    </div>

                    <input type="number" id="IdProjectDefault_FormKompAlat" hidden readonly>
                    <input type="text" id="PakaiRapDefault_FormKompAlat" hidden readonly>

                    <!-- tele -->
                    <input type="text" id="TelegramNotifDefault_FormKompAlat" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormKompAlat" readonly hidden>

                    <button type="reset" id="BtnReset_KompAlat"></button>

                    <div class="modal-footer">
                        <div id="Loading_KompAlat">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_KompAlat" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_KompAlat" class="btn btn-info btn-xs col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<!-- tanpa DppHargaSatuan_FormKompAlat -->
<script type="text/javascript">
    var rupiah = document.getElementById('DppHargaSatuan_FormKompAlat');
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