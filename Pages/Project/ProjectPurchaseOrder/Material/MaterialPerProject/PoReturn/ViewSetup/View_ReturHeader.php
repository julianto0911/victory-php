<div class="card card-primary">
    <div class="card-header py-1 px-3">
        <h3 class="card-title text-sm">Header Information</h3>
    </div>
    <div class="card-body">
        <div class=" row">
            <label for="IdPoReturHd_FormAdd" class="col-sm-4 col-form-label text-muted">Return No</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm" value="<?php echo $IdPoReturHd; ?>" readonly required id="IdPoReturHd_FormAdd" name="IdPoReturHd_FormAdd">
            </div>
        </div>
        <div class=" row">
            <label for="NmSupplier_FormAdd" class="col-sm-4 col-form-label text-muted">Supplier</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm" value="<?php echo $NmSupplier; ?>" readonly required id="NmSupplier_FormAdd" name="NmSupplier_FormAdd">
            </div>
        </div>
        <div class=" row">
            <label for="IdPoHd_FormAdd" class="col-sm-4 col-form-label text-muted">PO No</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm" value="<?php echo $IdPoHd; ?>" readonly required name="IdPoHd_FormAdd" id="IdPoHd_FormAdd">
            </div>
        </div>
        <div class=" row">
            <label for="TglPoHd_FormAdd" class="col-sm-4 col-form-label text-muted">Return Date</label>
            <div class="col-sm">
                <div class="input-group date" id="TglPoHd" data-target-input="nearest">
                    <?php
                    if ($StatusPoReturHd == 'a') {
                    ?>
                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglPoHd" id="TglPoHd_FormAdd" name="TglPoHd_FormAdd" value="<?php echo DatePendek($TglPoReturHd); ?>" required />
                        <div class="input-group-append" data-target="#TglPoHd" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    <?php
                    } else {
                    ?>
                        <input type="text" class="form-control form-control-sm" value="<?php echo DatePendek($TglPoReturHd); ?>" required readonly style="pointer-events: none;" />
                        <div class="input-group-append" data-target="#TglPoHd">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    <?php
                    }
                    ?>

                </div>
            </div>
        </div>
        <div class="form-group row">
            <div class="col-sm">
                <?php
                if ($StatusPoReturHd == 'a') {
                ?>
                    <textarea class="form-control form-control-sm" placeholder="Masukan alasan return disini" spellcheck="false" required rows="4" id="KetPoReturHd_FormAdd" name="KetPoReturHd_FormAdd"><?php echo $KetPoReturHd; ?></textarea>
                <?php
                } else {
                ?>
                    <textarea class="form-control form-control-sm" spellcheck="false" required rows="4" id="KetPoReturHd_FormAdd" name="KetPoReturHd_FormAdd" readonly><?php echo $KetPoReturHd; ?></textarea>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>



<script>
    $(document).ready(function() {
        const TglPoHd = new tempusDominus.TempusDominus(document.getElementById('TglPoHd'), {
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