<div class="card card-outline card-success">
    <div class="card-header">
        <h3 class="card-title text-sm">HEADER INFORMATION</h3>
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
        <div class="row mb-1">
            <div class="col-sm-3">
                <label for="IdSlot_Form" class="col-sm col-form-label text-muted">Shift Selection</label>
            </div>
            <div class="col-sm">
                <?php
                if ($StatusShiftAssign_Header == 'a') {
                    echo '<select class="form-control form-control-sm select2" id="IdSlot_Form" style="width: 100%;" name="IdSlot_Form" required>';
                } else {
                    echo '<select class="form-control form-control-sm" id="IdSlot_Form" style="width: 100%;" name="IdSlot_Form" disabled>';
                }

                echo '<option value="" hidden selected disabled></option>';

                $q1 = mysqli_query($koneksi, "SELECT
                                                        IdSlot AS IdSlot,
                                                        NmSlot AS NmSlot,
                                                        StartSlot,
                                                        EndSlot
                                                    FROM
                                                        tr_timeslot
                                                    WHERE
                                                        IdProject = '$IdProjectDefault' AND
                                                        Tipe = '2' AND
                                                        AsDefault = 'N'
                                                ");

                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdSlot = $data_q1['IdSlot'];
                    $NmSlot = $data_q1['NmSlot'];
                    $StartSlot = $data_q1['StartSlot'];
                    $EndSlot = $data_q1['EndSlot'];

                    if ($IdSlot_Header ==  $IdSlot) {
                        echo '<option value=' . $IdSlot . ' selected>' . $NmSlot . ' - ' . $StartSlot . ' - ' . $EndSlot . '</option>';
                    } else {
                        echo '<option value=' . $IdSlot . '>' . $NmSlot . ' - ' . $StartSlot . ' - ' . $EndSlot . '</option>';
                    }
                }

                echo '</select>';
                ?>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-3">
                <label for="StartDate_Form" class="col-sm col-form-label text-muted">Start Date</label>
            </div>
            <div class="col-sm">
                <div class="input-group date" id="StartDate" data-target-input="nearest">
                    <?php
                    if ($StatusShiftAssign_Header == 'a') {
                        echo '<input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartDate" id="StartDate_Form" value="' . DatePendek($StartDate_Header) . '" name="StartDate_Form" required />';
                    } else {
                        echo '<input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartDate" id="StartDate_Form" value="' . DatePendek($StartDate_Header) . '" name="StartDate_Form" disabled/>';
                    }
                    ?>
                    <div class="input-group-append" data-target="#StartDate" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                    </div>
                    <input type="time" class="form-control form-control-sm text-center" value="00:00" readonly>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-3">
                <label for="Ket_Form" class="col-sm col-form-label text-muted">Note</label>
            </div>
            <div class="col-sm">
                <?php
                if ($StatusShiftAssign_Header == 'a') {
                    echo '<textarea class="form-control form-control-sm" placeholder="Optional" spellcheck="false" id="Ket_Form" name="Ket_Form">' . $KetShift_Header . '</textarea>';
                } else {
                    echo '<textarea class="form-control form-control-sm" placeholder="Optional" spellcheck="false" id="Ket_Form" name="Ket_Form" readonly>' . $KetShift_Header . '</textarea>';
                }
                ?>

            </div>
        </div>

    </div>
</div>


<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const StartDate = new tempusDominus.TempusDominus(document.getElementById('StartDate'), {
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