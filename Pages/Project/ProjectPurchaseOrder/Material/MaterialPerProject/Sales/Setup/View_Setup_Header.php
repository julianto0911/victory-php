<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Header Information</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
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

        <div class="row mb-1">
            <label for="IdDraftHd_Form" class="col-4 col-form-label text-muted text-xs">Draft ID</label>
            <div class="col-8 d-flex align-items-center">
                <input type="text" class="form-control form-control-sm" id="IdDraftHd_Form" value="<?php echo $IdDraftHd; ?>" readonly>
            </div>
        </div>

        <div class="row mb-1">
            <label for="IdDraftHd_Form" class="col-4 col-form-label text-muted text-xs">Sales Invoice</label>
            <div class="col-8 d-flex align-items-center">
                <input type="text" class="form-control form-control-sm" id="IdDraftHd_Form" value="<?php echo $IdSalesHd; ?>" readonly>
            </div>
        </div>


        <div class="row mb-1">
            <label for="InvDate_Form" class="col-4 col-form-label text-muted text-xs">Invoice Date</label>
            <div class="col-8">
                <div class="input-group date" id="InvDate" data-target-input="nearest">
                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#InvDate" id="InvDate_Form" placeholder="Inv Date" value="<?php echo DatePendek($InvDate); ?>" />
                    <div class="input-group-append" data-target="#InvDate" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-1">
            <label for="InvDueDate_Form" class="col-4 col-form-label text-muted text-xs">Invoice Due Date</label>
            <div class="col-8">

                <div class="input-group date" id="InvDueDate" data-target-input="nearest">
                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#InvDueDate" id="InvDueDate_Form" placeholder="Inv Due Date" value="<?php echo DatePendek($InvDueDate); ?>" />
                    <div class=" input-group-append" data-target="#InvDueDate" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mb-1">
            <label for="IdCustomer_Form" class="col-4 col-form-label text-muted text-xs">Customer</label>
            <div class="col-8">
                <?php
                if ($StatusSalesHd == 'a' or $StatusSalesHd == 'c') {
                    echo '<select class="form-control form-control-sm select2" style="width: 100%;" id="IdCustomer_Form">';
                } else {
                    echo '<select class="form-control form-control-sm"  id="IdCustomer_Form" style="pointer-events: none;">';
                }
                ?>

                <option value="" hidden disabled>Select Customer</option>
                <?php
                $q211 = mysqli_query($koneksi, "SELECT
                                                        IdCustomer,
                                                        NmCustomer
                                                    FROM
                                                        ms_customer
                                                    WHERE
                                                        StatusCust = 'y'
                                                ");
                while ($data_q211 = mysqli_fetch_assoc($q211)) {
                    $NmCustomer_Sel = htmlspecialchars(trim($data_q211['NmCustomer']));
                    $IdCustomer_Sel = htmlspecialchars(trim($data_q211['IdCustomer']));

                    if ($IdCustomer == $IdCustomer_Sel) {
                        echo "<option value='$IdCustomer_Sel' selected>" . $IdCustomer_Sel . " - " . $NmCustomer_Sel . "</option>";
                    } else {
                        echo "<option value='$IdCustomer_Sel'>" . $IdCustomer_Sel . " - " . $NmCustomer_Sel . "</option>";
                    }
                }
                ?>
                </select>
            </div>
        </div>

        <div class="row mb-1">
            <label for="InvoiceNote_Form" class="col-4 col-form-label text-muted text-xs">Invoice Description</label>
            <div class="col-8">
                <textarea class="form-control form-control-sm" id="InvoiceNote_Form" placeholder="The note will appear on the invoice" <?php echo $ReadOnly; ?> rows="4"><?php echo $InvoiceNote; ?></textarea>
            </div>
        </div>

    </div>
</div>

<!-- datetime -->
<script>
    $(document).ready(function() {
        const InvDate = new tempusDominus.TempusDominus(document.getElementById('InvDate'), {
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

        const InvDueDate = new tempusDominus.TempusDominus(document.getElementById('InvDueDate'), {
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

        <?php
        if ($StatusSalesHd == 'a') {
            echo 'InvDueDate.disable();';
        } else if ($StatusSalesHd == 'b') {
            echo 'InvDate.disable();';
            echo 'InvDueDate.disable();';
        } else if ($StatusSalesHd == 'c') {
            //echo 'InvDate.disable();';
            //echo 'InvDueDate.disable();';
        } else if ($StatusSalesHd == 'd') {
            echo 'InvDate.disable();';
            echo 'InvDueDate.disable();';
        } else if ($StatusSalesHd == 'e') {
            echo 'InvDate.disable();';
            echo 'InvDueDate.disable();';
        } else if ($StatusSalesHd == 'f') {
            echo 'InvDate.disable();';
            echo 'InvDueDate.disable();';
        }

        ?>
    });
</script>