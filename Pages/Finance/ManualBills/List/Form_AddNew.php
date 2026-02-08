<div id="Form_AddNew" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddNew"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddNew" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdProject" class="col-sm col-form-label text-muted text-sm">Project</label>
                            <div class="col-sm-9">
                                <select class="form-control select2" id="IdProject" required>
                                    <option value="" hidden selected disabled>Pilih Project</option>
                                    <?php
                                    $q3 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY IdProject");
                                    while ($data_q3 = mysqli_fetch_assoc($q3)) {
                                        $IdProject = $data_q3['IdProject'];
                                        $NmProject = $data_q3['NmProject'];
                                        echo "<option value=" . $IdProject . ">#" . $IdProject . ' - ' . $NmProject . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <span id="DetailBudget"></span>
                        <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailBudget" style="display:none" />






                        <div class="form-group row">
                            <label for="IdSupplier" class="col-sm col-form-label text-muted text-sm">Vendor</label>
                            <div class="col-sm-9">
                                <select class="form-control select2" id="IdSupplier" required>
                                    <option value="" hidden selected disabled>Pilih Vendor/Supplier</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdSupplier = $data_q1['IdSupplier'];
                                        $NmSupplier = $data_q1['NmSupplier'];
                                        echo "<option value=" . $IdSupplier . ">#" . $IdSupplier . ' - ' . $NmSupplier . "</option>";
                                    }


                                    $q2 = mysqli_query($koneksi, "SELECT IdMandor, NmMandor FROM ms_mandor WHERE StatusMandor = 'y' ORDER BY NmMandor");
                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $IdMandor = $data_q2['IdMandor'];
                                        $NmMandor = $data_q2['NmMandor'];
                                        echo "<option value=" . $IdMandor . ">#" .  $IdMandor . ' - ' . $NmMandor . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="IdKategoriBills" class="col-sm col-form-label text-muted text-sm">Transaction Category</label>
                            <div class="col-sm-9">
                                <select class="form-control select2" id="IdKategoriBills" required>
                                    <option value="" hidden selected disabled>Pilih kategori transaksi</option>
                                    <?php
                                    $q4 = mysqli_query($koneksi, "SELECT IdKategoriBills, NmKategoriBills FROM ms_categorybills WHERE StatusKategoriBills = 'y' ORDER BY NmKategoriBills");
                                    while ($data_q4 = mysqli_fetch_assoc($q4)) {
                                        $IdKategoriBills = $data_q4['IdKategoriBills'];
                                        $NmKategoriBills = $data_q4['NmKategoriBills'];
                                        echo "<option value=" . $IdKategoriBills . ">".$NmKategoriBills . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="KetFinInvTag" class="col-sm col-form-label text-muted text-sm">Description</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="KetFinInvTag" placeholder="required">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="InvNo" class="col-sm col-form-label text-muted text-sm">Invoice No</label>
                            <div class="col-sm-9">
                                <!--<input type="text" class="form-control form-control-sm" id="InvNo" placeholder="Nomor Invoice" onkeypress="return event.charCode != 32" style="text-transform:uppercase">-->
                                <input type="text" class="form-control form-control-sm" id="InvNo"
                                       placeholder="Nomor Invoice"
                                       oninput="this.value = this.value.replace(/[^A-Z0-9.\/-]/gi, '').toUpperCase();"
                                       style="text-transform:uppercase">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="InvDate" class="col-sm col-form-label text-muted text-sm">Invoice Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="InvDate1" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDate1" id="InvDate" placeholder="Tanggal invoice" />
                                    <div class="input-group-append" data-target="#InvDate1" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="InvDueDate" class="col-sm col-form-label text-muted text-sm">Invoice Due Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="InvDueDate1" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDueDate1" id="InvDueDate" placeholder="Tanggal Jatuh tempo" />
                                    <div class="input-group-append" data-target="#InvDueDate1" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="PaySchDate" class="col-sm col-form-label text-muted text-sm">Payment Schedule Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="PaySchDate1" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#PaySchDate1" id="PaySchDate" placeholder="Tanggal Rencana bayar" />
                                    <div class="input-group-append" data-target="#PaySchDate1" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_AddNew"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddNew">
                            <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddNew" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddNew" class="btn btn-info btn-xs col-3">Save</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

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


<!-- dropdown mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdProject').change(function() {

            var IdProject = $('#IdProject').val();

            $("#loaderIcon-DetailBudget").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Finance/ManualBills/List/DetailBudget.php',
                data: 'IdProject=' + IdProject,
                success: function(data) {

                    $("#DetailBudget").html(data);
                    $("#loaderIcon-DetailBudget").hide();
                }
            });
        });
    });
</script>