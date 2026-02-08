<div class="row">
    <div class="col-sm">
        <div class="card card-outline card-success">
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
                <?php
                if ($StatusNcbHd_Index == 'a') {
                ?>
                    <div class="form-group row">
                        <label for="TglGlHdEditWrapper" class="col-sm col-form-label text-muted text-xs">Date</label>
                        <div class="col-sm-9">
                            <div class="input-group date" id="TglGlHdEditWrapper" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglGlHdEditWrapper" id="TglNcbHd_Form" name="TglNcbHd_Form" placeholder="Outflow transaction Date" value="<?php echo date('d-m-Y'); ?>" required />
                                <div class="input-group-append" data-target="#TglGlHdEditWrapper" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="InternalMemo" class="col-sm col-form-label text-muted text-xs">Internal Memo</label>
                        <div class="col-sm-9">
                            <input type="text" id="InternalMemo_Form" placeholder="Optional" class="form-control form-control-sm" name="InternalMemo_Form" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                        </div>
                    </div>
                <?php
                } else if ($StatusNcbHd_Index == 'g') {
                ?>
                    <div class="form-group row">
                        <label for="TglGlHdEditWrapper" class="col-sm col-form-label text-muted text-xs">Date</label>
                        <div class="col-sm-9">
                            <div class="input-group date" id="TglGlHdEditWrapper" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglGlHdEditWrapper" id="TglNcbHd_Form" name="TglNcbHd_Form" placeholder="Outflow transaction Date" value="<?php echo DatePendek($TglNcbHd_Index); ?>" required />
                                <div class="input-group-append" data-target="#TglGlHdEditWrapper" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="InternalMemo" class="col-sm col-form-label text-muted text-xs">Internal Memo</label>
                        <div class="col-sm-9">
                            <input type="text" id="InternalMemo_Form" placeholder="Optional" class="form-control form-control-sm" name="InternalMemo_Form" onkeypress="return event.charCode != 32" style="text-transform:uppercase" value="<?php echo $InternalMemo_Index; ?>">
                        </div>
                    </div>
                <?php
                } else if ($StatusNcbHd_Index == 'b' or $StatusNcbHd_Index == 'c'  or $StatusNcbHd_Index == 'd' or $StatusNcbHd_Index == 'e') {
                ?>
                    <div class="form-group row">
                        <label for="TglGlHdEditWrapper" class="col-sm col-form-label text-muted text-xs">Date</label>
                        <div class="col-sm-9">
                            <div class="input-group date" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglGlHdEditWrapper" id="TglNcbHd_Form" name="TglNcbHd_Form" placeholder="Outflow transaction Date" value="<?php echo DatePendek($TglNcbHd_Index); ?>" required readonly />
                                <div class="input-group-append" data-target="#TglGlHdEditWrapper" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="InternalMemo" class="col-sm col-form-label text-muted text-xs">Internal Memo</label>
                        <div class="col-sm-9">
                            <input type="text" id="InternalMemo_Form" placeholder="Optional" class="form-control form-control-sm" name="InternalMemo_Form" onkeypress="return event.charCode != 32" style="text-transform:uppercase" value="<?php echo $InternalMemo_Index; ?>" readonly>
                        </div>
                    </div>
                <?php
                }
                ?>

            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        const datetimepicker = new tempusDominus.TempusDominus(document.getElementById('TglGlHdEditWrapper'), {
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