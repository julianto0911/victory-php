<div id="Form_AddSpkSewa" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSpkSewa"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddSpkSewa" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchNotes">
                                        <label class="custom-control-label" for="SwitchNotes">Click here to open your notes</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailNotes"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNotes" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdMsAlat_FormAddSpkSewa" class="form-control" placeholder="Nama Alat" spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="select2 form-control form-control-sm" id="IdSupplier_FormAddSpkSewa" required>
                                        <option value="" disabled hidden selected>Pilih Vendor</option>
                                        <?php
                                        $q4 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y'  ORDER BY NmSupplier");

                                        while ($data_q4 = mysqli_fetch_array($q4)) {
                                            $IdSupplier = $data_q4['IdSupplier'];
                                            $NmSupplier = $data_q4['NmSupplier'];

                                            echo "<option value=" . $IdSupplier . ">" . $IdSupplier . '-' . $NmSupplier . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <input type="text" id="NmProjectDefault_FormAddSpkSewa" class="form-control">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="text-muted small">Budget/Contract No</label>
                                    <select class="form-control" id="IdTrRapHd_FormAddSpkSewa" required>
                                        <option value="" selected disabled>Pilih</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdTrRapHd, KetTrRapHd FROM tr_project_rap_hd WHERE IdProject = '" . $IdProjectDefault . "' AND StatusTrRapHd = 'd'");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdTrRapHd = $data_q1['IdTrRapHd'];
                                            $KetTrRapHd = $data_q1['KetTrRapHd'];
                                            echo "<option value=" . $IdTrRapHd . ">" . $IdTrRapHd . ' - ' . $KetTrRapHd . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="text-muted small">Budget/Contract No</label>
                                    <select class="form-control form-control-sm select2" id="KdMsCoaProjectDt_FormAddSpkSewa" required>
                                        <option value="" selected disabled>Pilih</option>
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT KdMsCoaProjectDt, NmMsCoaProjectDt FROM ms_coa_project_dt WHERE KdMsCoaProjecthd = 5 AND StatusMsCoaProjectDt = 'y'");
                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                            $KdMsCoaProjectDt = $data_q3['KdMsCoaProjectDt'];
                                            $NmMsCoaProjectDt = $data_q3['NmMsCoaProjectDt'];
                                            echo "<option value=" . $KdMsCoaProjectDt . ">" . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">PO Date</label>
                                    <div class="input-group date input-group-sm" id="TglSpkSewaHd" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#TglSpkSewaHd" id="TglSpkSewaHd_FormAddSpkSewa" placeholder="Tanggal PO" />
                                        <div class="input-group-append" data-target="#TglSpkSewaHd" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Awal Sewa</label>
                                    <div class="input-group date" id="TglAwalSewa1" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglAwalSewa1" id="AwalSewa_FormAddSpkSewa" placeholder="Awal sewa" />
                                        <div class="input-group-append" data-target="#TglAwalSewa1" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Akhir Sewa</label>
                                    <div class="input-group date" id="TglAkhirSewa1" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglAkhirSewa1" id="AkhirSewa_FormAddSpkSewa" placeholder="Awal sewa" />
                                        <div class="input-group-append" data-target="#TglAkhirSewa1" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-6">
                                <label for="IdPaymentTerm_FormAddSpkSewa" class="text-muted small">Payment Term</label>
                                <select class="form-control form-control-sm" id="IdPaymentTerm_FormAddSpkSewa" required style="width: 100%;">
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
                                <label for="KetPayTerm_FormAddSpkSewa" class="text-muted small">Payment Description</label>
                                <input type="text" id="KetPayTerm_FormAddSpkSewa" class="form-control form-control-sm" placeholder="optional">
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="KetSpkSewaHd_FormAddSpkSewa" placeholder="Keterangan ini akan muncul pada lembar PO ( Optional )" spellcheck="false" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>


                    <input type="number" id="IdProjectDefault_FormAddSpkSewa" readonly hidden>
                    <input type="number" id="IdAlatReqDt_FormAddSpkSewa" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormAddSpkSewa" readonly hidden>

                    <!-- tele -->
                    <input type="text" id="TelegramNotifDefault_FormAddSpkSewa" readonly hidden>


                    <button type="reset" id="BtnReset_AddSpkSewa"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddSpkSewa">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddSpkSewa" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddSpkSewa" class="btn btn-info btn-xs col-3">Create SPK Sewa</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- table properties -->
<script>
    $('#TglSpkSewaHd').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- Notes switch -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwitchNotes").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdAlatReqDt_FormAddSpkSewa = $('#IdAlatReqDt_FormAddSpkSewa').val();
                var IdProjectDefault_FormAddSpkSewa = $('#IdProjectDefault_FormAddSpkSewa').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailNotes").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkSewa/DetailNotes.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdAlatReqDt_FormAddSpkSewa=' + IdAlatReqDt_FormAddSpkSewa + '&IdProjectDefault_FormAddSpkSewa=' + IdProjectDefault_FormAddSpkSewa,
                success: function(data) {

                    $("#DetailNotes").html(data);
                    $("#loaderIcon-DetailNotes").hide();
                }
            });
        });
    });
</script>

<!-- date -->
<script>
    $('#TglAkhirSewa1').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#TglAwalSewa1').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#TglSpkSewaHd').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>