<div id="Form_AddPersediaan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPersediaan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPersediaan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddPersediaan" class="col-sm col-form-label text-muted">Location</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddPersediaan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdLogSet_FormAddPersediaan" class="col-sm col-form-label text-muted">Transaction</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="IdLogSet_FormAddPersediaan">
                                    <option value="" disabled selected>Select One</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        ms_logistik_setting.IdLogSet,
                                                                        ms_logistik_setting.NmLogSet
                                                                    FROM
                                                                        ms_logistik_setting
                                                                    WHERE
                                                                        ms_logistik_setting.StatusLogSet = 'y'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdLogSet = $data_q1['IdLogSet'];
                                        $NmLogSet = $data_q1['NmLogSet'];

                                        echo "<option value='$IdLogSet'>$NmLogSet</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="PersDateHd_FormAddPersediaan" class="col-sm col-form-label text-muted">Date</label>
                            <div class="col-8">
                                <div class="input-group date" id="PersDateHd" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#PersDateHd" id="PersDateHd_Form" placeholder="Accounting Date" />
                                    <div class="input-group-append" data-target="#PersDateHd" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetPersHd_FormAddPersediaan" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-8">
                                <textarea class="form-control form-control-sm" id="KetPersHd_FormAddPersediaan" placeholder="Optional"></textarea>
                            </div>
                        </div>

                        <input id="IdProject_FormAddPersediaan" hidden readonly>
                        <button type="reset" id="BtnReset_AddPersediaan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddPersediaan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddPersediaan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddPersediaan" class="btn btn-warning btn-xs col-6">Add</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const PersDateHd = new tempusDominus.TempusDominus(document.getElementById('PersDateHd'), {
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