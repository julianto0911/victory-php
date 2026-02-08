<div id="Form_AddSpkBeli" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSpkBeli"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddSpkBeli" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchNotesBeli">
                                        <label class="custom-control-label" for="SwitchNotesBeli">Click here to open your notes</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailNotesBeli"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNotesBeli" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <input type="text" id="NmProjectDefault_FormAddSpkBeli" class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Order Date</label>
                                    <div class="input-group date input-group-sm" id="TglSpkBeliHd" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#TglSpkBeliHd" id="TglSpkBeliHd_FormAddSpkBeli" placeholder="Tanggal PO" />
                                        <div class="input-group-append" data-target="#TglSpkBeliHd" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="IdPaymentTerm" class="text-muted small">Budgeting</label>
                                    <select class="form-control form-control-sm" id="PakaiBudgeting_FormAddSpkBeli" required>
                                        <option value="" selected disabled>Pakai Budgeting ?</option>
                                        <option value="y">Pakai</option>
                                        <option value="n">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="IdPaymentTerm" class="text-muted small">&nbsp;</label>
                                    <span id="DetailPakaiBudget"></span>
                                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPakaiBudget" style="display:none" />
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="IdPaymentTerm" class="text-muted small">Vendor</label>
                                    <select class="select2 form-control form-control-sm" id="IdSupplier_FormAddSpkBeli" required>
                                        <option value="" disabled hidden selected>Pilih Vendor</option>
                                        <?php
                                        $q4 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y'  ORDER BY NmSupplier");

                                        while ($data_q4 = mysqli_fetch_array($q4)) {
                                            $IdSupplier = $data_q4['IdSupplier'];
                                            $NmSupplier = $data_q4['NmSupplier'];

                                            echo "<option value=" . $IdSupplier . ">" . $IdSupplier . ' - ' . $NmSupplier . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="IdPaymentTerm" class="text-muted small">Currency</label>
                                    <select class="form-control" id="IdCurrency_FormAddSpkBeli" required>
                                        <option value="" selected disabled>Pilih Currency</option>
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT IdCurrency, NmCurrency, KetCurrency FROM sys_currency WHERE StatusCurrency = 'y'  ORDER BY NmCurrency");
                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                            $IdCurrency = $data_q3['IdCurrency'];
                                            $NmCurrency = $data_q3['NmCurrency'];
                                            $KetCurrency = $data_q3['KetCurrency'];

                                            echo "<option value=" . $IdCurrency . ">" . $NmCurrency . " - " . $KetCurrency . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-6">
                                <label for="IdPaymentTerm" class="text-muted small">Payment Term</label>
                                <select class="form-control form-control-sm" id="IdPaymentTerm" required style="width: 100%;">
                                    <option value="" selected disabled>Pilih</option>
                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT IdPaymentTerm, NmPaymentTerm FROM ms_payment_term WHERE StatusPaymentTerm = 'y' ORDER BY NmPaymentTerm");
                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                        $IdPaymentTerm = $data_q2['IdPaymentTerm'];
                                        $NmPaymentTerm = $data_q2['NmPaymentTerm'];
                                        echo "<option value=" . $IdPaymentTerm . ">" . $NmPaymentTerm . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label for="KetPayTerm" class="text-muted small">Payment Description</label>
                                <input type="text" id="KetPayTerm" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="KetAlatbeliHd_FormAddSpkBeli" placeholder="Keterangan ini akan muncul pada lembar PO ( Optional )" spellcheck="false" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>



                    <input type="number" id="IdProjectDefault_FormAddSpkBeli" readonly hidden>
                    <input type="number" id="IdAlatReqDt_FormAddSpkBeli" readonly hidden>
                    <input type="number" id="KdMsCoaProjectHd_FormAddSpkBeli" value="5" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormAddSpkBeli" readonly hidden>

                    <!-- tele dedfault -->
                    <input type="text" id="TelegramNotifDefault_FormAddSpkBeli" readonly hidden>


                    <button type="reset" id="BtnReset_AddSpkBeli"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddSpkBeli">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddSpkBeli" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSpkBeli" class="btn btn-info btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Notes switch -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwitchNotesBeli").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdAlatReqDt_FormAddSpkSewa = $('#IdAlatReqDt_FormAddSpkBeli').val();
                var IdProjectDefault_FormAddSpkSewa = $('#IdProjectDefault_FormAddSpkBeli').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailNotesBeli").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkBeli/DetailNotes.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdAlatReqDt_FormAddSpkSewa=' + IdAlatReqDt_FormAddSpkSewa + '&IdProjectDefault_FormAddSpkSewa=' + IdProjectDefault_FormAddSpkSewa,
                success: function(data) {

                    $("#DetailNotesBeli").html(data);
                    $("#loaderIcon-DetailNotesBeli").hide();
                }
            });
        });
    });
</script>

<!-- dropdown budgeting -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#PakaiBudgeting_FormAddSpkBeli').change(function() {

            var PakaiBudgeting_FormAddSpkBeli = $('#PakaiBudgeting_FormAddSpkBeli').val();
            var IdProjectDefault_FormAddSpkBeli = $('#IdProjectDefault_FormAddSpkBeli').val();

            $("#loaderIcon-DetailPakaiBudget").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkBeli/DetailPakaiBudget.php',
                data: 'PakaiBudgeting_FormAddSpkBeli=' + PakaiBudgeting_FormAddSpkBeli + '&IdProjectDefault_FormAddSpkBeli=' + IdProjectDefault_FormAddSpkBeli,
                success: function(data) {

                    $("#DetailPakaiBudget").html(data);
                    $("#loaderIcon-DetailPakaiBudget").hide();
                }
            });
        });
    });
</script>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const TglSpkBeliHd = new tempusDominus.TempusDominus(document.getElementById('TglSpkBeliHd'), {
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