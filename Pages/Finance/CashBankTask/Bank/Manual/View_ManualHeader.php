<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Header Data</h3>
        <div class="card-tools">                     
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <div class="callout callout-danger">
                    <p>
                        <qupte class="text-muted">Manual Input </qupte><br>
                        <?php echo strtoupper($NmHeader); ?><br>
                        <?php echo $NmMasukDana.' | '.$KetMasukDana; ?>
                    </p>
                  
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Document No</label>
                    <input type="text" class="form-control" value="<?php echo $IdTrCashBankHd; ?>" name = 'IdTrCashBankHd_ManualHeader' id="IdTrCashBankHd_ManualHeader" readonly required>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Tanggal</label>
                        <div class="input-group date" id="TglCashBank" data-target-input="nearest" >
                            <input type="text" class="form-control datepicker-input" data-target="#TglCashBank" id="TglCashBank_ManualHeader" name="TglCashBank_ManualHeader" placeholder="" value="<?php echo DatePendek($TglCashBank); ?>"/>
                                <div class="input-group-append" data-target="#TglCashBank" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                        </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Project</label>
                        <select class="form-control select2"  id="IdProject_ManualHeader" name="IdProject_ManualHeader" required style="width: 100%;">  
                            <option value="" hidden selected disabled>Pilih</option>
                                <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                                    
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdProject = $data_q1['IdProject'];
                                            $NmProject = $data_q1['NmProject'];

                                            if($IdProject == $IdProjectDba){
                                                echo "<option value=" . $IdProject . " selected>".$NmProject. "</option>";
                                            }
                                            else{
                                                echo "<option value=" . $IdProject . ">".$NmProject. "</option>";
                                            }
                                        }
                                ?>
                        </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Lawan Transksi</label>
                        <select class="form-control select2"  id="IdLawanTransaksi_ManualHeader"  name="IdLawanTransaksi_ManualHeader"  required style="width: 100%;">  
                            <option value="" hidden selected disabled>Pilih</option>
                                <?php
                                    $q2 = mysqli_query($koneksi, "SELECT IdManualCashbank, NmManualCashbank FROM ms_cashbank_manual_lawantransaksi WHERE StatusManualCashbank = 'y' ORDER BY NmManualCashbank");
                                                    
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdManualCashbank = $data_q2['IdManualCashbank'];
                                            $NmManualCashbank = $data_q2['NmManualCashbank'];

                                            if($IdLawanTransaksi == $IdManualCashbank){
                                                echo "<option value=".$IdManualCashbank." selected>".$NmManualCashbank. "</option>";
                                            }
                                            else{
                                                echo "<option value=" . $IdManualCashbank . ">".$NmManualCashbank. "</option>";
                                            }
                                        }
                                ?>
                        </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Keterangan</label>
                    <textarea class="form-control form-control-sm" rows="3" id="KetHd_ManualHeader" name="KetHd_ManualHeader"><?php echo $KetHd; ?></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tgl -->   
    <script>
        $('#TglCashBank').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>