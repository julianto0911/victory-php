<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title text-sm">Header Information</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Project</label>
                    <?php
                    if ($StatusMvbDba == 'a') {
                        echo '<select class="form-control form-control-sm" id="IdProject" required name="IdProject" style="pointer-events: none; width:100%">';
                    } else {
                        echo '<select class="form-control form-control-sm" id="IdProject" required name="IdProject" style="pointer-events: none; width:100%">';
                    }
                    ?>
                    <option value="" hidden selected disabled>Pilih</option>
                    <?php
                    $q40 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                    while ($data_q40 = mysqli_fetch_array($q40)) {
                        $IdProject = $data_q40['IdProject'];
                        $NmProject = $data_q40['NmProject'];
                        if ($IdProjectDba == $IdProject) {
                            echo "<option value=" . $IdProject . " selected>#" . $IdProject . ' - ' . $NmProject . "</option>";
                        } else {
                            echo "<option value=" . $IdProject . ">#" . $IdProject . ' - ' . $NmProject . "</option>";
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
                    <label class="text-muted small">Budgeting</label>
                    <input type="text" id="IdTrRapHd" value="<?php echo $IdTrRapHdDba; ?>" name="IdTrRapHd" class="form-control form-control-sm" readonly>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Vendor</label>
                    <?php
                    if ($StatusMvbDba == 'a') {
                        echo '<select class="form-control select2" id="IdSupplier" required name="IdSupplier" style="width:100%">';
                    } else {
                        echo '<select class="form-control form-control-sm" id="IdSupplier" required name="IdSupplier" style="pointer-events: none; width:100%">';
                    }
                    ?>

                    <option value="" hidden selected disabled>Pilih</option>
                    <?php

                    $q41 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                    while ($data_q41 = mysqli_fetch_assoc($q41)) {
                        $IdSupplier = htmlspecialchars($data_q41['IdSupplier']);
                        $NmSupplier = htmlspecialchars($data_q41['NmSupplier']);
                        $selected = ($IdSupplierDba == $IdSupplier) ? 'selected' : '';
                        echo "<option value=\"$IdSupplier\" $selected>#$IdSupplier - $NmSupplier</option>";
                    }
                    ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Category</label>
                    <?php
                    if ($StatusMvbDba == 'a') {
                        echo '<select class="form-control select2" id="IdKategoriBills" required name="IdKategoriBills" style="width:100%">';
                    } else {
                        echo '<select class="form-control form-control-sm" id="IdKategoriBills" required name="IdKategoriBills" style="pointer-events: none; width:100%">';
                    }
                    ?>
                    <option value="" hidden selected disabled>Pilih</option>
                    <?php
                    $q42 = mysqli_query($koneksi, "SELECT IdKategoriBills , NmKategoriBills, KdCoaDetail FROM ms_categorybills WHERE StatusKategoriBills = 'y' ORDER BY NmKategoriBills");
                    while ($data_q42 = mysqli_fetch_array($q42)) {
                        $IdKategoriBills  = $data_q42['IdKategoriBills'];
                        $NmKategoriBills = $data_q42['NmKategoriBills'];
                        $KdCoaDetail = $data_q42['KdCoaDetail'];

                        if ($NmKategoriBillsDba == $IdKategoriBills) {
                            echo "<option value=" . $IdKategoriBills . ',' . $KdCoaDetail . " selected>" .  $NmKategoriBills . "</option>";
                        } else {
                            echo "<option value=" . $IdKategoriBills . ',' . $KdCoaDetail . ">" .  $NmKategoriBills . "</option>";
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
                    <label class="text-muted">Invoice No</label>
                    <?php
                    if ($StatusMvbDba == 'a') {
                    ?>
                        <input class="form-control form-control-sm" type="text" id="InvNo" name="InvNo" value="<?php echo $InvNo; ?>" onkeypress="return event.charCode != 32" style="text-transform:uppercase" required>
                    <?php
                    } else {
                    ?>
                        <input class="form-control form-control-sm" type="text" id="InvNo" name="InvNo" value="<?php echo $InvNo; ?>" onkeypress="return event.charCode != 32" style="text-transform:uppercase" required readonly>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Invoice Date</label>
                    <div class="input-group date" id="InvDate1" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDate1" id="InvDate" name="InvDate" placeholder="Tanggal invoice" value="<?php echo DatePendek($InvDate); ?>" required />
                        <div class="input-group-append" data-target="#InvDate1" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Invoice Due Date</label>
                    <div class="input-group date" id="InvDueDate1" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDueDate1" id="InvDueDate" name="InvDueDate" placeholder="Tanggal Jatuh tempo" value="<?php echo DatePendek($InvDueDate); ?>" required />
                        <div class="input-group-append" data-target="#InvDueDate1" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Payment Schedule Date</label>
                    <div class="input-group date" id="PaySchDate1" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#PaySchDate1" id="PaySchDate" name="PaySchDate" placeholder="Tanggal Rencana bayar" value="<?php echo DatePendek($PaySchDate); ?>" required />
                        <div class="input-group-append" data-target="#PaySchDate1" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Notes</label>
                    <?php
                    if ($StatusMvbDba == 'a') {
                    ?>
                        <textarea class="form-control form-control-sm" id="KetMvb" name="KetMvb" spellcheck="false"><?php echo $KetMvb; ?></textarea>
                    <?php
                    } else {
                    ?>
                        <textarea class="form-control form-control-sm" id="KetMvb" name="KetMvb" spellcheck="false" readonly><?php echo $KetMvb; ?></textarea>
                    <?php
                    }
                    ?>

                </div>
            </div>
        </div>


    </div>
</div>

<input type="text" id="TotalDpp" value="<?php echo number_format($TotalDpp, 0, ',', '.'); ?>" hidden readonly>


<?php

if ($StatusMvbDba == 'a') {
?>
    <script>
        $('#InvDate1').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#InvDueDate1').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#PaySchDate1').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>
<?php
}

?>