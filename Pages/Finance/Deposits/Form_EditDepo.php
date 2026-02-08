<div id="Form_EditDepo" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditDepo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditDepo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row mb-1">
                            <label for="IdDraft_EditDepo" class="col col-form-label text-muted">Draft ID</label>
                            <div class="col-8">
                                <input id="IdDraft_EditDepo" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="TipeDeposit_EditDepo" class="col col-form-label text-muted">Deposit type</label>
                            <div class="col-8">
                                <select class="form-control" id="TipeDeposit_EditDepo">
                                    <option value="a"> Deposit to Vendor</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="IdVendor_EditDepo" class="col col-form-label text-muted">Counterparty</label>
                            <div class="col-8">
                                <select class="form-control form-control-sm select2" id="IdVendor_EditDepo" style="width: 100%;">
                                    <option value="" hidden disabled selected>Select one</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                    IdSupplier,
                                                                    NmSupplier
                                                                FROM
                                                                    ms_supplier
                                                                WHERE
                                                                    StatusSupplier = 'y'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdSupplier = $data_q1['IdSupplier'];
                                        $NmSupplier = $data_q1['NmSupplier'];


                                        echo "<option value='$IdSupplier'> $IdSupplier - $NmSupplier</option>";
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="IdProject_EditDepo" class="col col-form-label text-muted">Operating Unit</label>
                            <div class="col-8">
                                <select class="form-control form-control-sm select2" id="IdProject_EditDepo" style="width: 100%;">
                                    <option value="" hidden disabled selected>Select a project</option>
                                    <?php
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                    IdProject,
                                                                    NmProject
                                                                FROM
                                                                    tr_project
                                                                WHERE
                                                                    StatusProject = 'a'
                                                                ");
                                    while ($data_q3 = mysqli_fetch_assoc($q3)) {
                                        $IdProject = $data_q3['IdProject'];
                                        $NmProject = $data_q3['NmProject'];

                                        echo "<option value='$IdProject'> $IdProject - $NmProject</option>";
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="DateDepo_EditDepo" class="col col-form-label text-muted">Deposit Date</label>
                            <div class="col-8">
                                <div class="input-group date" id="DateDepoEdit" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#DateDepoEdit" id="DateDepo_EditDepo" placeholder="Accounting Date" />
                                    <div class="input-group-append" data-target="#DateDepoEdit" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="KdCoaAcc_EditDepo" class="col col-form-label text-muted">Deposit Account</label>
                            <div class="col-8">
                                <select class="form-control form-control-sm select2" id="KdCoaAcc_EditDepo" style="width: 100%;">
                                    <option value="" hidden disabled selected>Select one</option>
                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                    KdCoaDetail,
                                                                    NmCoaDetail
                                                                FROM
                                                                    mscoa4_detail
                                                                WHERE
                                                                    StatusCoaDetail = 'y'
                                                                ");
                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $KdCoaDetail = $data_q2['KdCoaDetail'];
                                        $NmCoaDetail = $data_q2['NmCoaDetail'];


                                        echo "<option value='$KdCoaDetail'> $KdCoaDetail - $NmCoaDetail</option>";
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="TotalDeposit_EditDepo" class="col col-form-label text-muted">Deposit Amount</label>
                            <div class="col-8">
                                <input id="TotalDeposit_EditDepo" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="InvNo_EditDepo" class="col col-form-label text-muted">Doc/Inv No</label>
                            <div class="col-8">
                                <input id="InvNo_EditDepo" class="form-control form-control-sm" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="KetDeposit_EditDepo" class="col col-form-label text-muted">Description</label>
                            <div class="col-8">
                                <textarea class="form-control form-control-sm" id="KetDeposit_EditDepo" placeholder="required" rows="4"></textarea>
                            </div>
                        </div>




                        <button type="reset" id="BtnReset_EditDepo"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_EditDepo">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_EditDepo" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_EditDepo" class="btn btn-warning btn-xs col-6">Update</button>
                            </div>
                        </div>

                    </div>


                    <!-- Format rupiah otomatis -->
                    <script>
                        //format rupiah
                        document.getElementById('TotalDeposit_EditDepo').addEventListener('input', function() {
                            const raw = this.value.replace(/[^\d]/g, ''); // hapus karakter non angka
                            if (!raw) return this.value = ''; // kosongkan jika input kosong
                            const formatted = new Intl.NumberFormat('id-ID').format(raw);
                            this.value = '' + formatted;
                        });

                        //datetime
                        $(document).ready(function() {
                            const DateDepoEdit = new tempusDominus.TempusDominus(document.getElementById('DateDepoEdit'), {
                                localization: {
                                    dateFormats: {
                                        L: 'dd-MM-yyyy'
                                    },
                                    ordinal: (n) => n,
                                    format: 'L'
                                },
                                display: {
                                    viewMode: 'calendar',
                                    buttons: {
                                        today: true,
                                    },
                                    components: {
                                        decades: false,
                                        year: true,
                                        month: true,
                                        date: true,
                                        clock: false
                                    }
                                }
                            });
                        });
                    </script>


                </form>
            </div>
        </div>
    </div>
</div>