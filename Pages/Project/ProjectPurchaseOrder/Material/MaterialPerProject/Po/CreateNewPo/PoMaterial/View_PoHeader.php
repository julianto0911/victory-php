<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Header Information</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Supplier</label>
                    <select class="form-control form-control-sm select2" id="IdSupplier" name="IdSupplier" required style="width: 100%;">
                        <option value="" hidden disabled>Pilih Supplier</option>
                        <?php
                        $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $NmSupplier = $data_q1['NmSupplier'];
                            $IdSupplier = $data_q1['IdSupplier'];

                            if ($IdSupplier_Dba == $IdSupplier) {
                                echo "<option value=" . $IdSupplier . " selected>" . $NmSupplier . "</option>";
                            } else {
                                echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Po Date</label>
                    <div class="input-group date" id="PoDate2" data-target-input="nearest">
                        <input type="text" class="form-control form-control-sm datepicker-input" data-target="#PoDate2" id="PoDate2_FormAdd" name='PoDate2_FormAdd' placeholder="Tanggal Po" value="<?php echo DatePendek($TglPoHd) ?>" required />
                        <div class="input-group-append" data-target="#PoDate2" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Currency</label>
                    <select class="form-control form-control-sm" id="IdCurrency1" name="IdCurrency1" required>
                        <?php
                        $q6 = mysqli_query($koneksi, "SELECT IdCurrency, NmCurrency, KetCurrency FROM sys_currency WHERE StatusCurrency = 'y'");
                        while ($data_q6 = mysqli_fetch_array($q6)) {
                            $IdCurrency = $data_q6['IdCurrency'];
                            $NmCurrency = $data_q6['NmCurrency'];
                            $KetCurrency = $data_q6['KetCurrency'];

                            if ($IdCurrency_dba == $IdCurrency) {
                                echo "<option value=" . $IdCurrency . " selected>" . $NmCurrency . " - " . $KetCurrency . "</option>";
                            } else {
                                echo "<option value=" . $IdCurrency . ">" . $NmCurrency . " - " . $KetCurrency . "</option>";
                            }
                        }
                        ?>
                    </select>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Document No</label>
                    <input type="text" class="form-control form-control-sm" value="<?php echo $IdPoHd; ?>" name='IdPoHd' readonly required>
                </div>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Ship To</label>
                    <select class="form-control form-control-sm" id="ShipTo" name="ShipTo" required>

                        <?php
                        echo "<option value=" . $IdProject . ">" . $IdProject . " - " . $NmProject . "</option>";
                        $q3 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' AND AsStorage='Y' ORDER BY NmProject");
                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $IdProjectStorage = $data_q3['IdProject'];
                            $NmProjectStorage = $data_q3['NmProject'];

                            if ($ShipTo_Dba == $IdProjectStorage) {
                                echo "<option value=" . $IdProjectStorage . " selected>" . $IdProjectStorage . " - " . $NmProjectStorage . "</option>";
                            } else {

                                echo "<option value=" . $IdProjectStorage . ">" . $IdProjectStorage . " - " . $NmProjectStorage . "</option>";
                            }
                        }


                        ?>
                    </select>
                </div>
            </div>
        </div>



        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted"> Taxes</label>
                    <select class="form-control form-control-sm" id="Ppn" required name="Ppn" style="pointer-events: none;">
                        <?php
                        $q5 = mysqli_query($koneksi, "SELECT IdTax, NmTax, KetTax FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' ORDER BY NmTax");
                        while ($data_q5 = mysqli_fetch_array($q5)) {
                            $NmTax = $data_q5['NmTax'];
                            $IdTax = $data_q5['IdTax'];
                            $KetTax = $data_q5['KetTax'];

                            if ($Ppn_dba == $IdTax) {
                                echo "<option value=" . $IdTax . " selected>" . $KetTax . "</option>";
                            } else if ($Ppn_dba == 0) {
                                echo "<option value=0> No Ppn</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-sm">
                <label class="text-muted small">Pph</label>
                <select class="form-control form-control-sm" id="PphId" name="PphId" required style="pointer-events: none;">
                    <?php
                    $q4 = mysqli_query($koneksi, "SELECT IdTax, KetTax FROM ms_tax WHERE StatusTax = 'y' AND IdTax='" . $PphId . "'");
                    $data_q4 = mysqli_fetch_array($q4);
                    $IdTax = $data_q4['IdTax'];
                    $KetTax = $data_q4['KetTax'];

                    if ($PphId != 0) {
                        echo "<option value='" . $IdTax . "' selected>" . $KetTax . "</option>";
                    } else {
                        echo "<option value=0 selected> 0%</option>";
                    }



                    ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Payment Term</label>
                    <select class="form-control form-control-sm" id="IdPaymentTerm" name="IdPaymentTerm" required style="width: 100%; pointer-events: none;">
                        <option value="" hidden disabled>Pilih Payment Term</option>
                        <?php
                        $q2 = mysqli_query($koneksi, "SELECT IdPaymentTerm, NmPaymentTerm FROM ms_payment_term WHERE StatusPaymentTerm = 'y' ORDER BY NmPaymentTerm");
                        while ($data_q2 = mysqli_fetch_array($q2)) {
                            $IdPaymentTerm = $data_q2['IdPaymentTerm'];
                            $NmPaymentTerm = $data_q2['NmPaymentTerm'];

                            if ($IdPaymentTerm_Dba == $IdPaymentTerm) {
                                echo "<option value=" . $IdPaymentTerm . " selected>" . $NmPaymentTerm . "</option>";
                            } else {
                                echo "<option value=" . $IdPaymentTerm . ">" . $NmPaymentTerm . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-sm">
                <div class="row">
                    <div class="col-sm">
                        <label class="text-muted small">Jumlah DP</label>
                        <input type="number" readonly value="<?php echo $TermPaymentPersen; ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm">
                        <label class="text-muted small">Hari Jatuh Tempo</label>
                        <input type="number" readonly value="<?php echo $TermPaymentHari; ?>" class="form-control form-control-sm">
                    </div>
                </div>

            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Pic Lapangan</label>
                    <select class="form-control form-control-sm select2" id="IdEmployee" name="IdEmployee" style="width: 100%;">
    <option value="" hidden disabled>Pilih</option>
    <option value="">Optional</option>
    <?php
    $q8 = mysqli_query($koneksi, "
        SELECT 
            payroll_ms_employee.IdEmployee, 
            payroll_ms_employee.NmEmployee,
            payroll_ms_employee_contact.NoContact
        FROM 
            payroll_ms_employee
            JOIN payroll_ms_employee_contact 
                ON payroll_ms_employee.IdEmployee = payroll_ms_employee_contact.IdEmployee
        WHERE 
            payroll_ms_employee.IdProject = '$IdProject'
            AND payroll_ms_employee_contact.AsDefaultContact = 'y'
    ");

    while ($data_q8 = mysqli_fetch_assoc($q8)) {
        $IdEmployee = $data_q8['IdEmployee'];
        $NmEmployee = $data_q8['NmEmployee'];
        $NoContact  = $data_q8['NoContact'];

        $selected = ($IdEmployeePic_Dba == $IdEmployee) ? "selected" : "";
        echo "<option value='$IdEmployee' $selected>$IdEmployee - $NmEmployee - $NoContact</option>";
    }
    ?>
</select>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Catatan PO</label>
                    <textarea class="form-control form-control-sm" rows="3" placeholder="Catatan ini akan ditampilkan pada lembar PO (Optional)" id='CatPoHd' name='CatPoHd' spellcheck="false"><?php echo $CatatanPoHd_dba; ?></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#PoDate2').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>