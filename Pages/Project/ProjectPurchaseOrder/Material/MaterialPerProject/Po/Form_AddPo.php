<div id="Form_AddPo" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label for="NmMandor" class="text-muted small">Order Type</label>
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectHd_FormAdd" required style="pointer-events: none;">
                                        <option value="2" selected>MATERIAL</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Po Date</label>
                                    <div class="input-group date" id="TglPoHd1" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglPoHd1" id="TglPoHd_FormAdd" placeholder="Tanggal Po" value="<?php echo date('d-m-Y'); ?>" />
                                        <div class="input-group-append" data-target="#TglPoHd1" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label for="IdSupplierAddPo" class="text-muted small">Supplier</label>
                                    <select class="form-control form-control-sm select2" id="IdSupplierAddPo" required style="width: 100%;">
                                        <option value="" hidden selected disabled>Pilih</option>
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
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label for="NmMandor" class="text-muted small">Ship to</label>
                                    <select class="form-control form-control-sm" id="ShipTo" required>
                                        <option value="" disabled>All goods will deliver to</option>
                                        <option value="<?php echo $IdProject; ?>" selected>#<?php echo $IdProject; ?> - <?php echo $NmProject; ?></option>
                                        <!--<option value="1">Head Office Jakarta</option>-->
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' AND AsStorage='Y' ORDER BY NmProject");
                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                            $IdProjectStorage = $data_q3['IdProject'];
                                            $NmProjectStorage = $data_q3['NmProject'];
                                            echo "<option value=" . $IdProjectStorage . ">#" . $IdProjectStorage . ' - ' . $NmProjectStorage . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label for="IdCurrencyAddPo" class="text-muted small">Currency</label>
                                    <select class="form-control form-control-sm" id="IdCurrencyAddPo" required>
                                        <!-- <option value="" selected disabled>Pilih</option>-->
                                        <?php
                                        $q6 = mysqli_query($koneksi, "SELECT IdCurrency, NmCurrency, KetCurrency FROM sys_currency WHERE StatusCurrency = 'y' AND IdCurrency = 1 ORDER BY NmCurrency");
                                        while ($data_q6 = mysqli_fetch_array($q6)) {
                                            $IdCurrency = $data_q6['IdCurrency'];
                                            $NmCurrency = $data_q6['NmCurrency'];
                                            $KetCurrency = $data_q6['KetCurrency'];

                                            echo "<option value=" . $IdCurrency . ">" . $NmCurrency . " - " . ucwords($KetCurrency) . "</option>";
                                        }
                                        ?>

                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted"> PPN</label>
                                    <select class="form-control form-control-sm" id="Ppn" required>
                                        <option value="" selected disabled>Choose PPN</option>
                                        <?php
                                        $q5 = mysqli_query($koneksi, "SELECT IdTax, NmTax, KetTax FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' AND IdTax != '1'  ORDER BY NmTax");
                                        while ($data_q5 = mysqli_fetch_array($q5)) {
                                            $NmTax = $data_q5['NmTax'];
                                            $IdTax = $data_q5['IdTax'];
                                            $KetTax = $data_q5['KetTax'];
                                            echo "<option value=" . $IdTax . ">" . $KetTax . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted"> PPH</label>
                                    <select class="form-control form-control-sm" id="Pph" required>
                                        <option value="" selected disabled>Choose PPH</option>
                                        <?php
                                        $q50 = mysqli_query($koneksi, "SELECT IdTax, NmTax, KetTax FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' ORDER BY NmTax");
                                        while ($data_q50 = mysqli_fetch_array($q50)) {
                                            $NmTax = $data_q50['NmTax'];
                                            $IdTax = $data_q50['IdTax'];
                                            $KetTax = $data_q50['KetTax'];
                                            echo "<option value=" . $IdTax . ">" . $KetTax . "</option>";
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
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
                            </div>
                            <div class='col-sm'>
                                <span id="DetailPayment"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPayment" style="display:none" />
                            </div>

                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label for="IdPaymentTerm" class="text-muted small">Pic Lapangan</label>
                                    <select class="form-control form-control-sm select2" id="IdEmployee" required style="width: 100%;">
                                        <option value="" selected disabled>Optional</option>
                                        <?php
                                        $q4 = mysqli_query($koneksi, "SELECT 
                                                                            payroll_ms_employee.IdEmployee, 
                                                                            payroll_ms_employee.NmEmployee,
                                                                            payroll_ms_employee_contact.NoContact
                                                                        FROM 
                                                                            payroll_ms_employee
                                                                            JOIN payroll_ms_employee_contact ON payroll_ms_employee.IdEmployee = payroll_ms_employee_contact.IdEmployee
                                                                        WHERE 
                                                                            payroll_ms_employee.IdProject = '$IdProject' AND
                                                                            payroll_ms_employee_contact.AsDefaultContact = 'y' AND
                                                                            payroll_ms_employee.StatusEmployee = 'A'
                                                                        ");
                                        while ($data_q4 = mysqli_fetch_assoc($q4)) {
                                            $IdEmployee = $data_q4['IdEmployee'];
                                            $NmEmployee = $data_q4['NmEmployee'];
                                            $NoContact =  $data_q4['NoContact'];
                                            echo "<option value=" . $IdEmployee . ">" . $IdEmployee . ' - ' . $NmEmployee . ' - ' . $NoContact . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label for="NmMandor" class="text-muted small">Catatan</label>
                                    <textarea class="form-control form-control-sm" rows="3" required id="CatatanPoHd" spellcheck="false" placeholder="Catatan ini akan ditampilkan pada lembar PO (Optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_Default_Form" readonly hidden>
                    <input type="text" id="TelegramNotif_Default_Form" readonly hidden>
                    <input type="text" id="PakaiRapDefault_Default_Form" readonly hidden>



                    <button type="reset" id="BtnReset_AddPo"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddPo" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPo" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- PPH Dropdown 
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdSupplierAddPo').change(function() {

            var IdSupplierAddPo = $('#IdSupplierAddPo').val();

            $("#loaderIcon-DetailPph").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/Detail_Pph.php',
                data: 'IdSupplierAddPo=' + IdSupplierAddPo,
                success: function(data) {

                    $("#DetailPph").html(data);
                    $("#loaderIcon-DetailPph").hide();
                }
            });
        });
    });
</script>
-->

<!-- DetailPayment Dropdown -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdPaymentTerm').change(function() {

            var IdPaymentTerm = $('#IdPaymentTerm').val();

            $("#loaderIcon-DetailPayment").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Detail_Payment.php',
                data: 'IdPaymentTerm=' + IdPaymentTerm,
                success: function(data) {

                    $("#DetailPayment").html(data);
                    $("#loaderIcon-DetailPayment").hide();
                }
            });
        });
    });
</script>

<script>
    $('#TglPoHd1').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- select2 -->
<script>
    $(document).ready(function() {
        $('#Form_AddPo').on('shown.bs.modal', function() {
            $('.select2').select2({
                dropdownParent: $('#Form_AddPo')
            });
        });
    });
</script>