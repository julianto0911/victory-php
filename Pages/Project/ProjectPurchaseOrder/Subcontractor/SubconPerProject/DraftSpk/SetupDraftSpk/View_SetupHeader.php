<?php
    //card header
    if($StatusSubkonHd == 'p' or $StatusSubkonHd == 'r' or $StatusSubkonHd == 's' OR $StatusSubkonHd == 't'  OR $StatusSubkonHd == 'u'  or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z'){
        ?>
            <div class="card card-outline card-primary collapsed-card">
                <div class="card-header">
                    <h3 class="card-title text-sm">Header</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-plus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times  fa-xs"></i>
                        </button>
                    </div>
                </div>
        <?php
    }
    else {
        ?>
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title text-sm">Header</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times  fa-xs"></i>
                        </button>
                    </div>
                </div>
        <?php
    }
?>

    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Draft No</label>
                    <input type="text" class="form-control form-control-sm" value="<?php echo $IdDraftHd; ?>" name='IdDraftHd_SetupHeader' id="IdDraftHd_SetupHeader" readonly required>
                </div>
            </div>
        </div>

        <!-- vendor -->
        <?php
            if($StatusSubkonHd != 'm' and $StatusSubkonHd != 'n' and $StatusSubkonHd != 'p' and $StatusSubkonHd != 'r' and $StatusSubkonHd != 's' and $StatusSubkonHd != 't'  and $StatusSubkonHd != 'u' and $StatusSubkonHd != 'v' and $StatusSubkonHd != 'w'){
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <label class="text-muted small">Vendor</label>
                                    <select class="form-control form-control-sm"  id="IdSupplierIndex_Form" required  style="pointer-events: none;">  
                                        <?php
                                            $q3 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE IdSupplier = '".$IdSupplierIndex."'");
                                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                                    $IdSupplier = $data_q3['IdSupplier'];
                                                    $NmSupplier = $data_q3['NmSupplier'];
                                                    echo "<option value=" . $IdSupplier . ">" .$NmSupplier. "</option>";
                                                }
                                        ?>
                                    </select>
                            </div>
                        </div>
                    </div>
                <?php
            }
        ?>

        <!-- tgl spk -->
        <?php
            if($StatusSubkonHd != 'm' and $StatusSubkonHd != 'n' and $StatusSubkonHd != 'p' and $StatusSubkonHd != 'r' and $StatusSubkonHd != 's'  and $StatusSubkonHd != 't' and $StatusSubkonHd != 'u' and $StatusSubkonHd != 'v' ){
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <label class="text-muted small">
                                    <?php
                                        if($StatusSubkonHd == 'w'){
                                            echo '<i class="fa-solid fa-bell fa-fade text-warning"></i>';
                                        }
                                    ?>
                                    SPK Date
                                </label>
                                    <?php
                                        if($StatusSubkonHd != 'b'){
                                            ?>
                                                <div class="input-group date" id="TglSpkSubkonHd" data-target-input="nearest" >
                                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglSpkSubkonHd" id="TglSpkSubkonHd_SetupHeader" placeholder="Tanggal" value="<?php echo DatePendek(date('Y-m-d')); ?>"/>
                                                    <div class="input-group-append" data-target="#TglSpkSubkonHd" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>
                                            <?php
                                        }
                                        else { 
                                            ?>
                                                <div class="input-group date" id="00" data-target-input="nearest" >
                                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#00" id="00" placeholder="Tanggal" value="<?php echo DatePendek($TglSpkSubkonHd); ?>" style="pointer-events: none;"/>
                                                    <div class="input-group-append" data-target="#00" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>
                                            <?php
                                        }
                                    ?>
                                    
                            </div>
                        </div>
                    </div>
                <?php
            }
            
        ?>
        
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Pekerjaan</label>
                    <?php
                        if($StatusSubkonHd == 'm'){
                            ?>
                                <input type="text" class="form-control form-control-sm" value="<?php echo $NmPekerjaanSubkonHd; ?>" id="NmPekerjaanDraftHd_SetupHeader" name="NmPekerjaanDraftHd_SetupHeader" spellcheck="false" required>
                            <?php
                        }
                        else {
                            ?>
                                <input type="text" class="form-control form-control-sm" value="<?php echo $NmPekerjaanSubkonHd; ?>" id="NmPekerjaanDraftHd_SetupHeader" name="NmPekerjaanDraftHd_SetupHeader" spellcheck="false" required readonly>
                            <?php
                        }
                    ?>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Budgeting No</label>
                    <input type="text" class="form-control form-control-sm" value="<?php echo $IdTrRapHd; ?>" id="IdTrRapHd_SetupHeader" name="IdTrRapHd_SetupHeader" spellcheck="false" required readonly>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">
                        <?php
                            if($StatusSubkonHd == 'w'){
                                echo '<i class="fa-solid fa-bell fa-fade text-warning"></i>';
                            }
                        ?>
                        Estimasi Pekerjaan
                    </label>
                    

                        <?php
                            if($StatusSubkonHd == 'm' or $StatusSubkonHd == 'w'){
                                ?>
                                <div class="input-group date input-group-sm" id="datepick-22" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input" data-target="#datepick-22" id="TglMulaiDraftHd_SetupHeader" name="TglMulaiDraftHd_SetupHeader" required placeholder="Mulai" value="<?php echo DatePendek($TglMulaiSubkonHd); ?>" />
                                    <div class="input-group-append" data-target="#datepick-22" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                <?php
                            }
                            else{
                                ?>
                                    <div class="input-group date input-group-sm" id="datepick-22" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input" data-target="#datepick-22" id="TglMulaiDraftHd_SetupHeader" name="TglMulaiDraftHd_SetupHeader" required placeholder="Mulai" value="<?php echo DatePendek($TglMulaiSubkonHd); ?>" style="pointer-events: none;"/>

                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
            
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">&nbsp</label>

                        <?php
                            if($StatusSubkonHd == 'm' or $StatusSubkonHd == 'w'){
                                ?>
                                    <div class="input-group date input-group-sm" id="datepick-33" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#datepick-33" id="TglSelesaiDraftHd_SetupHeader" name="TglSelesaiDraftHd_SetupHeader" required placeholder="Selesai" value="<?php echo DatePendek($TglSelesaiSubkonHd); ?>" />

                                        <div class="input-group-append" data-target="#datepick-33" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                <?php
                            }
                            else{
                                ?>
                                    <div class="input-group date input-group-sm" id="datepick-33" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#datepick-33" id="TglSelesaiDraftHd_SetupHeader" name="TglSelesaiDraftHd_SetupHeader" required placeholder="Selesai" value="<?php echo DatePendek($TglSelesaiSubkonHd); ?>" style="pointer-events: none;"/>

                                        <div class="input-group-append">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                <?php
                            }
                        ?>
                        
                </div>
            </div>
        </div>

        


        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Catatan</label>
                    <?php
                        if($StatusSubkonHd == 'm' or $StatusSubkonHd == 'w'){
                            ?>
                                <textarea id="KetDraftHd_SetupHeader" name="KetDraftHd_SetupHeader" class="form-control form-control-sm" rows="3" spellcheck="false" placeholder="Optional"><?php echo $KetSubkonHd; ?></textarea>
                            <?php
                        }
                        else {
                            ?>
                                <textarea id="KetDraftHd_SetupHeader" name="KetDraftHd_SetupHeader" class="form-control form-control-sm" rows="3" spellcheck="false" placeholder="Optional" readonly><?php echo $KetSubkonHd; ?></textarea>
                            <?php
                        }
                    ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<!-- datepick -->
    <script>
        $('#datepick-22').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#datepick-33').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#TglSpkSubkonHd').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>











