<div id="Form_KomparasiHarga" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_KomparasiHarga"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_KomparasiHarga" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">

                                <!-- KEBUTUHAN BARANG -->
                                <div class="callout callout-info">
                                    <div class="row">
                                        <span class="badge badge-info text-sm col-sm-3">Request Item</span>
                                    </div>

                                    

                                    <div class="row">
                                        <label for="IdPoReqDtView_FormKomparasi" class="col-sm col-form-label text-muted">Request ID</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control form-control-sm" id='IdPoReqDtView_FormKomparasi' placeholder="Item Code" spellcheck="false">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label for="IdPoReqDtView_FormKomparasi" class="col-sm col-form-label col-sm-3 text-muted">Item Code</label>
                                        <div class="col-sm">
                                            <input type="text" class="form-control form-control-sm" id='IdBarang_FormKomparasi' placeholder="Item Code" spellcheck="false">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label for="IdPoReqDtView_FormKomparasi" class="col-sm col-form-label col-sm-3 text-muted">Item Brand</label>
                                        <div class="col-sm">
                                            <select class="form-control form-control-sm" id="IdMsMerekView_FormKomparasi" required readonly disabled>
                                                <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y' ORDER BY NmMsMerek");
                                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                                    $IdMsMerek = $data_q1['IdMsMerek'];
                                                    $NmMsMerek = $data_q1['NmMsMerek'];

                                                    if ($IdMsMerek < 10) {
                                                        $IdMsMerek_tampil = '00' . $IdMsMerek;
                                                    } else if ($IdMsMerek < 100) {
                                                        $IdMsMerek_tampil = '0' . $IdMsMerek;
                                                    } else {
                                                        $IdMsMerek_tampil = $IdMsMerek;
                                                    }

                                                    echo "<option value=" . $IdMsMerek . ">" . $IdMsMerek_tampil . ' - ' . $NmMsMerek . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label for="NmBarangView_FormKomparasi" class="col-sm col-form-label col-sm-3 text-muted">Item Name</label>
                                        <div class="col-sm">
                                            <input type="text" class="form-control form-control-sm" id='NmBarangView_FormKomparasi' placeholder="Nama Barang" spellcheck="false">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label for="QtyPoReqView_FormKomparasi" class="col-sm col-form-label col-sm-3 text-muted">Request Qty</label>
                                        <div class="col-sm">
                                            <input type="text" class="form-control form-control-sm" id='QtyPoReqView_FormKomparasi' placeholder="Qty Order" spellcheck="false">
                                        </div>
                                        <div class="col-sm">
                                            <select class="form-control form-control-sm" id="IdMsItemSatView_FormKomparasi" required readonly disabled>
                                                <?php
                                                $q3 = mysqli_query($koneksi, "SELECT 
                                                                                    ms_item_satuan.IdMsItemSat, 
                                                                                    ms_item_satuan.NmMsItemSat 
                                                                                FROM 
                                                                                    ms_item_satuan
                                                                                ");

                                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                                    $IdMsItemSat = $data_q3['IdMsItemSat'];
                                                    $NmMsItemSat = $data_q3['NmMsItemSat'];
                                                    echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label for="KetPoReq_FormKomparasi" class="col-sm col-form-label col-sm-3 text-muted">Request Description</label>
                                        <div class="col-sm">
                                            <textarea class="form-control form-control-sm" id='KetPoReq_FormKomparasi' spellcheck="false"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- DETAIL KOMPARASI -->
                                <div class="callout callout-warning">
                                    <div class="row">
                                        <span class="badge badge-warning text-sm col-sm-3">Comparasion</span>
                                    </div>

                                    

                                    <div class="row">
                                        <label for="IdSupplier" class="col-sm col-form-label text-muted">Supplier</label>
                                        <div class="col-sm-9">
                                            <select class="form-control select2" id="IdSupplier" required style="width: 100%;">
                                                <option value="" hidden selected disabled>Choose Supplier</option>
                                                <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                                    $IdSupplier = $data_q2['IdSupplier'];
                                                    $NmSupplier = $data_q2['NmSupplier'];

                                                    echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top: 5px;">
                                        <label for="HargaSatKomparasi" class="col-sm-3 col-form-label text-muted">Unit Price</label>
                                        <div class="col-sm">
                                            <select class="form-control form-control-sm" id="IdPpn" required>
                                                <option value="" selected disabled>Pilih</option>
                                                <option value="0">Exclude PPN</option>
                                                <?php
                                                $q3 = mysqli_query($koneksi, "SELECT
                                                                                    KetTax AS KetPpn,
                                                                                    IdTax AS IdPpn
                                                                                FROM
                                                                                    ms_tax
                                                                                WHERE
                                                                                        NmTax = 'PPN' AND
                                                                                        StatusTax = 'y' AND
                                                                                        Utama = 'y'
                                                                                ");

                                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                                    $IdPpn = $data_q3['IdPpn'];
                                                    $KetPpn = $data_q3['KetPpn'];
                                                    echo "<option value=" . $IdPpn . "> Include PPN </option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm">
                                            <input type="text" class="form-control form-control-sm" id='HargaSatKomparasi' placeholder="Harga Satuan" spellcheck="false">
                                        </div>


                                    </div>
                                    <div class="row">
                                        <label for="LinkBarang" class="col-sm col-form-label col-sm-3 text-muted">Product Link</label>
                                        <div class="col-sm">
                                            <textarea class="form-control form-control-sm" rows="2" required id="LinkBarang" spellcheck="false" placeholder="Optional"></textarea>
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top: 5px;">
                                        <label for="KetKomparasi" class="col-sm col-form-label col-sm-3 text-muted">Description</label>
                                        <div class="col-sm">
                                            <textarea class="form-control form-control-sm" rows="2" required id="KetKomparasi" spellcheck="false" placeholder="Optional"></textarea>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body border border-success">
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="Validasi100">
                                            <label class="custom-control-label" for="Validasi100">Check Historical data</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm" id="Detail_History"></div>
                            </div>
                        </div>
                    </div>
                    
                    <input type="text" value="y" id="ReadyIndent" readonly hidden>
                    <input type="text" value="y" id="NilaiTax_AddBarang_FormKomparasi" readonly hidden>
                    <!--<input type="text" id="IdProjectDefaultView_FormKomparasi" readonly hidden>-->


                    <input type="text" id="IdProjectDefaultView_FormKomparasi" hidden readonly>
        
                    <button type="reset" id="BtnReset_KomparasiHarga"></button>
        
                    <div class="modal-footer">
                        <div id="Loading_KomparasiHarga">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>
        
                        <button type="button" id="BtnClose_KomparasiHarga" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_KomparasiHarga" class="btn btn-warning btn-xs col-3">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- Check Histrocal data -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Validasi100").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdBarang = $('#IdBarang_FormKomparasi').val();
                var IdPoReqDtView_FormKomparasi = $('#IdPoReqDtView_FormKomparasi').val();
            } else {
                var NilaiValidasi = 0;
            }

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Komparasi/DetailHistory.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdBarang=' + IdBarang + '&IdPoReqDtView_FormKomparasi=' + IdPoReqDtView_FormKomparasi,
                success: function(data) {

                    $("#Detail_History").html(data);
                }
            });
        });
    });
</script>

<!-- remove arrow @ input text -->
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>

<!-- Qty format number -->
<script type="text/javascript">
    var rupiahA = document.getElementById('HargaSatKomparasi');
    rupiahA.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahA.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahA = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahA += separator + ribuan.join('.');
        }

        rupiahA = split[1] != undefined ? rupiahA + ',' + split[1] : rupiahA;
        return prefix == undefined ? rupiahA : (rupiahA ? '' + rupiahA : '');
    }
</script>

<!-- select2 -->
<script>
    $(document).ready(function() {
        $('#Form_KomparasiHarga').on('shown.bs.modal', function() {
            $('.select2').select2({
                dropdownParent: $('#Form_KomparasiHarga')
            });
        });
    });
</script>