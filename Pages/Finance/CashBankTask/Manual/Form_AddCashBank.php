<div id="Form_AddCashBank" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddCashBank"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddCashBank" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <select class="form-control select2"  id="IdProject_FormAdd" required style="width: 100%;">  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                                    
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdProject = $data_q1['IdProject'];
                                                        $NmProject = $data_q1['NmProject'];
                                                        
                                                        echo "<option value=" . $IdProject . ">".$NmProject. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Lawan Transksi</label>
                                    <select class="form-control select2"  id="IdLawanTransaksi_FormAdd" required style="width: 100%;">  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdManualCashbank, NmManualCashbank FROM ms_cashbank_manual_lawantransaksi WHERE StatusManualCashbank = 'y' ORDER BY NmManualCashbank");
                                                    
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                        $IdManualCashbank = $data_q2['IdManualCashbank'];
                                                        $NmManualCashbank = $data_q2['NmManualCashbank'];
                                                        
                                                        echo "<option value=" . $IdManualCashbank . ">".$NmManualCashbank. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Jenis Transaksi</label>
                                    <select class="form-control form-control-sm"  id="KeluarMasuk_FormAdd" required>  
                                        <option value="" selected disabled>Pilih</option>
                                        <option value="i">Penerimaan</option>
                                        <option value="o">Pengeluaran</option>  
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Tanggal</label>
                                        <div class="input-group date" id="TglCashBank" data-target-input="nearest" >
                                            <input type="text" class="form-control form-control-sm datepicker-input" data-target="#TglCashBank" id="TglCashBank_FormAdd" placeholder=""/>
                                            <div class="input-group-append" data-target="#TglCashBank" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                        

                        <div class="row">
                            <div class='col-sm'>
                                <span id="DetailController"></span> 
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailController" style="display:none" />
                            </div>
                        </div>
                        
                    </div>

                    <button type="reset" id="BtnReset_AddCashBank"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddCashBank">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddCashBank" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddCashBank" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- JenisTrans_FormAdd -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#KeluarMasuk_FormAdd').change(function() {

                var KeluarMasuk_FormAdd = $('#KeluarMasuk_FormAdd').val();

                $("#loaderIcon-DetailController").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/Manual/DetailController.php',
                    data: 'KeluarMasuk_FormAdd=' + KeluarMasuk_FormAdd,
                    success: function(data) {

                        $("#DetailController").html(data);
                        $("#loaderIcon-DetailController").hide();
                    }
                });
            });
        });
    </script>

<!-- Tgl -->   
    <script>
        $('#TglCashBank').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>
