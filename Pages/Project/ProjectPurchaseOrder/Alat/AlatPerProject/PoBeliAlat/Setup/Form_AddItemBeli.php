<div id="Form_AddItemBeli" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddItemBeli"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddItemBeli" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="text-muted">Klasifikasi Alat</label>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="KlasifikasiAlat_FormAdditem" required>
                                        <option value="" selected disabled>Pilih</option>
                                        <option value="assy">Alat ini masuk kedalam Under Construction Asset (ASSY)</option>
                                        <option value="only">Alat ini hanya 1 bagian utuh (ONLY)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <span id="DetailKlasifikasiAlat"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailKlasifikasiAlat" style="display:none" />
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="text-muted">Nama Alat</label>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmItem_FormAddItem" placeholder="input asset name">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Satuan</label>
                            </div>
                            <div class="col-sm">
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <select class="select2 form-control form-control-sm" id="IdMsItemSat_FormAddItem" required>
                                                <option value="" selected disabled>Satuan</option>
                                                <?php
                                                $q1 = mysqli_query($koneksi, "SELECT
                                                                                            IdMsItemSat,
                                                                                            NmMsItemSat
                                                                                        FROM
                                                                                            ms_item_satuan
                                                                                        WHERE
                                                                                            StatusIdMsItemSat = 'y' 
                                                                                        ORDER BY
                                                                                            NmMsItemSat
                                                                                    ");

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
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Order Detail</label>
                            </div>
                            <div class="col-sm">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control text-right form-control-sm"
                                                placeholder="Qty"
                                                id="Qty_view"
                                                oninput="formatNumberWithDecimal(this, 'Qty_FormAddItem'); kalkulator();" />

                                            <input type="hidden" id="Qty_FormAddItem" name="Qty_FormAddItem">

                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <input type="text" class="form-control text-right form-control-sm"
                                                placeholder="Dpp"
                                                id="HargaSatuan_view"
                                                oninput="formatNumberWithDecimal(this, 'HargaSatuan_FormAddItem'); kalkulator();" />

                                            <input type="hidden" id="HargaSatuan_FormAddItem" name="HargaSatuan_FormAddItem">
                                        </div>

                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">


                                            <input type="text" class="form-control text-right form-control-sm"
                                                placeholder="Total"
                                                id="Subtotal_view"
                                                oninput="formatNumberWithDecimal(this, 'Subtotal_FormAddItem'); kalkulator();" />

                                            <input type="hidden" id="Subtotal_FormAddItem" name="Subtotal_FormAddItem">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Taxes</label>
                            </div>
                            <div class="col-sm">
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <select class="form-control form-control-sm" id="IdPpn_AddForm" required>
                                                <option value="" selected disabled>Pilih PPN</option>
                                                <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdTax AS IdPph, KetTax AS KetPph FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' AND IdTax != 1 ORDER BY NmTax");
                                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                                    $IdPpn = $data_q2['IdPph'];
                                                    $KetPpn = $data_q2['KetPph'];

                                                    echo "<option value=" . $IdPpn . ">" . $KetPpn . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <select class="form-control form-control-sm" id="IdPph_AddForm" required>
                                                <option value="" selected disabled>Pilih Pph</option>
                                                <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdTax AS IdPph, KetTax AS KetPph FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH'  ORDER BY NmTax");
                                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                                    $IdPph = $data_q2['IdPph'];
                                                    $KetPph = $data_q2['KetPph'];

                                                    echo "<option value=" . $IdPph . ">" . $KetPph . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <select class="form-control form-control-sm" id="IdBea_AddForm" required>
                                                <?php
                                                $q3 = mysqli_query($koneksi, "SELECT IdTax AS IdBea, KetTax AS KetBea FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'BEA' AND IdTax='102' ORDER BY NmTax");
                                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                                    $IdBea = $data_q3['IdBea'];
                                                    $KetBea = $data_q3['KetBea'];

                                                    echo "<option value=" . $IdBea . ">" . $KetBea . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="Uraian_FormAddItem" placeholder="uraian(Optional)" rows="3" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- BUDGETING AREA --->
                        <br>

                        <div class="card">
                            <span class="badge badge-danger text-xs">Budgeting Area</span>
                            <div class="card-body border border-danger">


                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label class="text-muted small">RAP</label>
                                            <input type="text" class="form-control" id="IdTrRapHd_FormAddItem" value="<?php echo $IdTrRapHd; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label class="text-muted small">Budget Account</label>
                                            <select class="select2 form-control" id="KdMsCoaProjectDt_FormAddItem" required>
                                                <option value="" disabled hidden selected>Pilih</option>
                                                <?php
                                                $q5 = mysqli_query($koneksi, "SELECT 
                                                                            tr_project_rap_dt.KdMsCoaProjectDt, 
                                                                            ms_coa_project_dt.NmMsCoaProjectDt 
                                                                        FROM 
                                                                            ms_coa_project_dt,
                                                                            tr_project_rap_dt,
                                                                            tr_project_rap_hd
                                                                        WHERE 
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                            ms_coa_project_dt.KdMsCoaProjectHd = '5'  AND
                                                                            tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                                                                            tr_project_rap_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                            tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                                            tr_project_rap_hd.IdTrRapHd = '" . $IdTrRapHd . "'
                                                                        GROUP BY
                                                                            tr_project_rap_dt.KdMsCoaProjectDt
                                                                        ORDER BY 
                                                                            tr_project_rap_dt.KdMsCoaProjectDt
                                                                    ");

                                                while ($data_q5 = mysqli_fetch_array($q5)) {
                                                    $KdMsCoaProjectDt = $data_q5['KdMsCoaProjectDt'];
                                                    $NmMsCoaProjectDt = $data_q5['NmMsCoaProjectDt'];

                                                    echo "<option value=" . $KdMsCoaProjectDt . ">" . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <span id="DetailBudget"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailBudget" style="display:none" />
                            </div>
                        </div>

                    </div>

                    <input type="text" id="Asal_FormAddItemBeli" readonly hidden>
                    <input type="text" id="IdProjectDefault_FormAddItemBeli" readonly hidden>
                    <input type="text" id="IdSpkAlatbeliHd_FormAddItemBeli" readonly hidden>
                    <input type="text" id="IdTrRapHd_FormAddItemBeli" readonly hidden>

                    <input type="text" id="TelegramNotif_FormAddItemBeli" readonly hidden>
                    <input type="text" id="NmProject_FormAddItemBeli" readonly hidden>


                    <button type="reset" id="BtnReset_AddItemBeli"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddItemBeli">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddItemBeli" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddItemBeli" class="btn btn-warning btn-xs col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- DetailKlasifikasiAlat -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#KlasifikasiAlat_FormAdditem').change(function() {

            var KlasifikasiAlat_FormAdditem = $('#KlasifikasiAlat_FormAdditem').val();
            var IdProjectDefault_FormAdditem1 = $('#IdProjectDefault_FormAddItemBeli').val();
            var IdSpkAlatbeliHd_FormAddItemBeli20 = $('#IdSpkAlatbeliHd_FormAddItemBeli').val();


            $("#loaderIcon-DetailKlasifikasiAlat").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoBeliAlat/Setup/Form_AddItemBeli_2.php',
                data: 'KlasifikasiAlat_FormAdditem=' + KlasifikasiAlat_FormAdditem + '&IdProjectDefault_FormAdditem1=' + IdProjectDefault_FormAdditem1 + '&IdSpkAlatbeliHd_FormAddItemBeli20=' + IdSpkAlatbeliHd_FormAddItemBeli20,
                success: function(data) {

                    $("#DetailKlasifikasiAlat").html(data);
                    $("#loaderIcon-DetailKlasifikasiAlat").hide();
                }
            });
        });
    });
</script>


<!--
<script>
    function formatNumberWithDecimal(el, hiddenId) {
        let value = el.value.replace(/,/g, "");
        if (value === "" || isNaN(value)) {
            document.getElementById(hiddenId).value = "";
            el.value = "";
            // trigger change
            $("#" + hiddenId).trigger("change");
            return;
        }

        let parts = value.split(".");
        let integerPart = parts[0];
        let decimalPart = parts.length > 1 ? "." + parts[1] : "";

        // update hidden input
        document.getElementById(hiddenId).value = value;

        // trigger change supaya listener jalan
        $("#" + hiddenId).trigger("change");

        // format tampilan
        let formatted = new Intl.NumberFormat().format(integerPart) + decimalPart;
        el.value = formatted;
    }
</script>
-->




<script>
    function formatNumberWithDecimal(el, hiddenId) {
        // ambil value asli
        let rawValue = el.value;
    
        // hapus pemisah ribuan (titik), ubah koma → titik (supaya bisa diparse numerik)
        let value = rawValue.replace(/\./g, "").replace(",", ".");
    
        if (value === "" || isNaN(value)) {
            document.getElementById(hiddenId).value = "";
            el.value = "";
            $("#" + hiddenId).trigger("change");
            return;
        }
    
        // update hidden input (numeric standard)
        document.getElementById(hiddenId).value = value;
        $("#" + hiddenId).trigger("change");
    
        // format tampilan: locale Indonesia (ribuan = titik, desimal = koma)
        let parts = value.split(".");
        let integerPart = parts[0];
        let decimalPart = parts.length > 1 ? "," + parts[1] : "";
    
        let formatted = new Intl.NumberFormat("id-ID").format(integerPart) + decimalPart;
        el.value = formatted;
    }
</script>



<script>
    function kalkulator() {
        let qty = document.getElementById('Qty_FormAddItem').value.replace(/,/g, "") || 0;
        let harga = document.getElementById('HargaSatuan_FormAddItem').value.replace(/,/g, "") || 0;

        let subtotal = parseFloat(qty) * parseFloat(harga);

        // update hidden
        document.getElementById('Subtotal_FormAddItem').value = subtotal;

        // update yang kelihatan (view)
        document.getElementById('Subtotal_view').value =
            new Intl.NumberFormat().format(subtotal.toFixed(2));

        // trigger supaya AJAX jalan
        $("#Subtotal_FormAddItem").trigger("change");
    }
</script>











<!-- DetailBudget -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#KdMsCoaProjectDt_FormAddItem, #IdTrRapHd_FormAddItem, #Qty_FormAddItem, #HargaSatuan_FormAddItem, #Subtotal_FormAddItem').change(function() {

            var KdMsCoaProjectDt_FormAddItem = $('#KdMsCoaProjectDt_FormAddItem').val();
            var IdProjectDefault_FormAdditem2 = $('#IdProjectDefault_FormAddItemBeli').val();
            var IdSpkUpaIdSpkAlatHd_FormAdditem = $('#IdSpkAlatbeliHd_FormAddItemBeli').val();
            var IdTrRapHd_FormAddItem = $('#IdTrRapHd_FormAddItem').val();

            var Qty_FormAddItem = $('#Qty_FormAddItem').val();
            var HargaSatuan_FormAddItem = $('#HargaSatuan_FormAddItem').val();
            var Subtotal_FormAddItem = $('#Subtotal_FormAddItem').val();

            var IdCurrency_FormAdditem = $('#IdCurrency_FormAdditem').val();

            $("#loaderIcon-DetailBudget").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoBeliAlat/Setup/DetailBudget.php',
                data: 'KdMsCoaProjectDt_FormAddItem=' + KdMsCoaProjectDt_FormAddItem + '&IdProjectDefault_FormAdditem2=' + IdProjectDefault_FormAdditem2 + '&IdSpkUpaIdSpkAlatHd_FormAdditem=' + IdSpkUpaIdSpkAlatHd_FormAdditem + '&IdTrRapHd_FormAddItem=' + IdTrRapHd_FormAddItem + '&Subtotal_FormAddItem=' + Subtotal_FormAddItem + '&Qty_FormAddItem=' + Qty_FormAddItem + '&HargaSatuan_FormAddItem=' + HargaSatuan_FormAddItem + '&IdCurrency_FormAdditem=' + IdCurrency_FormAdditem,
                success: function(data) {

                    $("#DetailBudget").html(data);
                    $("#loaderIcon-DetailBudget").hide();
                }
            });
        });
    });
</script>

<!-- select2 kalo ga bisa di klick -->
<script>
    $(document).ready(function() {
        $('#Form_AddItemBeli').on('shown.bs.modal', function() {
            $('.select2').select2({
                dropdownParent: $('#Form_AddItemBeli')
            });
        });
    });
</script>