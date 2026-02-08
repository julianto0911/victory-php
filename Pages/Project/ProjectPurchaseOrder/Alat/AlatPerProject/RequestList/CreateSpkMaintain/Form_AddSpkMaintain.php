<div id="Form_AddSpkMaintain" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSpkMaintain"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddSpkMaintain" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="KetAlatReqDt_FormAddSpkMaintain" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchNotesMaintain">
                                        <label class="custom-control-label" for="SwitchNotesMaintain">Click here to open your notes</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailNotesMaintain"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNotesMaintain" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <input type="text" id="NmProjectDefault_FormAddSpkMaintain" class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Order Date</label>
                                    <div class="input-group date input-group-sm" id="TglSpkMaintainHd" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#TglSpkMaintainHd" id="TglSpkMaintainHd_FormAddSpkBeli" placeholder="Tanggal PO" />
                                        <div class="input-group-append" data-target="#TglSpkMaintainHd" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="PakaiBudgeting_FormAddSpkMaintain" required>
                                        <option value="" selected disabled>Pakai Budgeting ?</option>
                                        <option value="y">Pakai</option>
                                        <option value="n">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <span id="DetailPakaiBudgetMaintain"></span>
                                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPakaiBudgetMaintain" style="display:none" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="select2 form-control form-control-sm" id="IdSupplier_FormAddSpkMaintain" required>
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
                                    <select class="form-control" id="IdCurrency_FormAddSpkMaintain" required>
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
                                <label for="IdPaymentTerm_FormAddSpkMaintain" class="text-muted small">Payment Term</label>
                                <select class="form-control form-control-sm" id="IdPaymentTerm_FormAddSpkMaintain" required style="width: 100%;">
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
                                <label for="KetPayTerm_FormAddSpkMaintain" class="text-muted small">Payment Description</label>
                                <input type="text" id="KetPayTerm_FormAddSpkMaintain" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="KetAlatbeliHd_FormAddSpkMaintain" placeholder="Keterangan ini akan muncul pada lembar PO ( Optional )" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>
                        </div>




                    </div>

                    <button type="reset" id="BtnReset_AddSpkMaintain"></button>

                    <input type="number" id="IdProjectDefault_FormAddSpkMaintain" readonly hidden>
                    <input type="number" id="IdAlatReqDt_FormAddSpkMaintain" readonly hidden>
                    <input type="number" id="KdMsCoaProjectHd_FormAddSpkMaintain" value="5" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormAddSpkMaintain" readonly hidden>

                    <div class="modal-footer">
                        <div id="Loading_AddSpkMaintain">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>


                        <button type="button" id="BtnClose_AddSpkMaintain" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSpkMaintain" class="btn btn-info btn-xs col-3">Create</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Notes switch -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwitchNotesMaintain").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdAlatReqDt_FormAddSpkSewa = $('#IdAlatReqDt_FormAddSpkMaintain').val();
                var IdProjectDefault_FormAddSpkSewa = $('#IdProjectDefault_FormAddSpkMaintain').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailNotesMaintain").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkMaintain/DetailNotes.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdAlatReqDt_FormAddSpkSewa=' + IdAlatReqDt_FormAddSpkSewa + '&IdProjectDefault_FormAddSpkSewa=' + IdProjectDefault_FormAddSpkSewa,
                success: function(data) {

                    $("#DetailNotesMaintain").html(data);
                    $("#loaderIcon-DetailNotesMaintain").hide();
                }
            });
        });
    });
</script>



<!-- dropdown budgeting -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#PakaiBudgeting_FormAddSpkMaintain').change(function() {

            var PakaiBudgeting_FormAddSpkBeli = $('#PakaiBudgeting_FormAddSpkMaintain').val();
            var IdProjectDefault_FormAddSpkBeli = $('#IdProjectDefault_FormAddSpkMaintain').val();

            $("#loaderIcon-DetailPakaiBudgetMaintain").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkMaintain/DetailPakaiBudgetMaintain.php',
                data: 'PakaiBudgeting_FormAddSpkBeli=' + PakaiBudgeting_FormAddSpkBeli + '&IdProjectDefault_FormAddSpkBeli=' + IdProjectDefault_FormAddSpkBeli,
                success: function(data) {

                    $("#DetailPakaiBudgetMaintain").html(data);
                    $("#loaderIcon-DetailPakaiBudgetMaintain").hide();
                }
            });
        });
    });
</script>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const TglSpkMaintainHd = new tempusDominus.TempusDominus(document.getElementById('TglSpkMaintainHd'), {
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