<div id="Form_AddNewAssign" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddNewAssign"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddNewAssign" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddNewAssign" class="col-sm-3 col-form-label text-muted">Operating unit ID</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddNewAssign">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdSlot_FormAddNewAssign" class="col-sm-3 col-form-label text-muted">Shift Selection</label>
                            <div class="col-sm">
                                <select class="form-control form-control-sm select2" id="IdSlot_FormAddNewAssign" style="width: 100%;">
                                    <option value="" hidden selected disabled></option>
                                    <?php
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

                                        echo '<option value=' . $IdSlot . '>' . $NmSlot . ' - ' . $StartSlot . ' - ' . $EndSlot . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="StartDate_FormAddNewAssign" class="col-sm-3 col-form-label text-muted">Start Date</label>
                            <div class="col-sm-6">
                                <div class="input-group date" id="StartDate" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#StartDate" id="StartDate_FormAddNewAssign" />
                                    <div class="input-group-append" data-target="#StartDate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                                    </div>
                                    <input type="time" class="form-control form-control-sm text-center" value="00:00" readonly>
                                </div>
                            </div>
                        </div>


                        <div class="row form-group">
                            <label for="Ket_FormAddNewAssign" class="col-sm-3 col-form-label text-muted">Notes</label>
                            <div class="col-sm">
                                <textarea class="form-control form-control-sm" rows="3" placeholder="Optional" id="Ket_FormAddNewAssign"></textarea>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-sm-12">
                                <div class="text-warning">
                                    <i>
                                        This schedule is active until manually deactivated.
                                        此排班将持续有效，直到被停用。
                                    </i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text" class="form-control form-control-sm" id="IdProject_FormAddNewAssign" hidden readonly>
                    <button type="reset" id="BtnReset_AddNewAssign"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddNewAssign">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddNewAssign" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddNewAssign" class="btn btn-info btn-xs col-3">Create</button>
                    </div>

                </form>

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