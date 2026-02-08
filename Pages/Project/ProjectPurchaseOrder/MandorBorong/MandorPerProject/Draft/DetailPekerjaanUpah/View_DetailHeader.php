<div class="card card-primary">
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
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">No Spk</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd" name="IdSpkUpahHd" value="<?php echo $IdSpkUpahHd; ?>" readonly>
                        <div class="input-group-append">
                            <span class="input-group-text bg-danger"><i class="fa-solid fa-key"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Mandor</label>
                    <?php
                    if ($StatusSpkUpahHd == 'a') {
                    ?>
                        <select class="form-control select2" id="IdMandor" name="IdMandor" required>
                        <?php
                    } else {
                        ?>
                            <select class="form-control form-control-sm" id="IdMandor" name="IdMandor" required style="pointer-events: none;">
                            <?php
                        }
                            ?>
                            <option value="" hidden disabled>Pilih</option>
                            <?php
                            $q1 = mysqli_query($koneksi, "SELECT IdMandor, NmMandor FROM ms_mandor WHERE StatusMandor = 'y' AND IdTukangHd = '1' ORDER BY NmMandor");
                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdMandor_dba = $data_q1['IdMandor'];
                                $NmMandor_dba = $data_q1['NmMandor'];

                                if ($IdMandor_dba == $IdMandor) {
                                    echo "<option value=" . $IdMandor_dba . " selected>" . $NmMandor_dba . ' #ID ' . $IdMandor_dba . "</option>";
                                } else {
                                    echo "<option value=" . $IdMandor_dba . ">" . $NmMandor_dba . ' #ID ' . $IdMandor_dba . "</option>";
                                }
                            }
                            ?>
                            </select>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted small"> Retensi </label>
                <div class="input-group mb-3">
                    <?php
                    if ($StatusSpkUpahHd == 'a') {
                    ?>
                        <input type="number" class="form-control text-right form-control-sm" id="Retensi" name="Retensi" value="<?php echo $Retensi; ?>" required>
                    <?php
                    } else {
                    ?>
                        <input type="number" class="form-control text-right form-control-sm" id="Retensi" name="Retensi" value="<?php echo $Retensi; ?>" required readonly>
                    <?php
                    }
                    ?>
                    <div class="input-group-append">
                        <span class="input-group-text"><i class="fa-solid fa-percent"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Jumlah pekerja </label>
                    <?php
                    if ($StatusSpkUpahHd == 'a') {
                    ?>
                        <input type="number" class="form-control text-right form-control-sm" id="JumlahPekerja" name="JumlahPekerja" value="<?php echo $JumlahPekerja; ?>">
                    <?php
                    } else {
                    ?>
                        <input type="number" class="form-control text-right form-control-sm" id="JumlahPekerja" name="JumlahPekerja" value="<?php echo $JumlahPekerja; ?>" readonly>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Pekerjaan</label>
                    <?php
                    if ($StatusSpkUpahHd == 'a') {
                    ?>
                        <select class="form-control form-control-sm" id="IdJenisPekerjaan" name="IdJenisPekerjaan" required>
                        <?php
                    } else {
                        ?>
                            <select class="form-control form-control-sm" id="IdJenisPekerjaan" name="IdJenisPekerjaan" required style="pointer-events: none;">
                            <?php
                        }
                            ?>
                            <option value="" disabled>Pilih</option>
                            <?php
                            $q2 = mysqli_query($koneksi, "SELECT IdJenisPekerjaan, NmJenisPekerjaan FROM ms_jenis_pekerjaan WHERE StatusJenisPekerjaan = 'y' ORDER BY NmJenisPekerjaan");
                            while ($data_q2 = mysqli_fetch_array($q2)) {
                                $IdJenisPekerjaan_dba = $data_q2['IdJenisPekerjaan'];
                                $NmJenisPekerjaan_dba = $data_q2['NmJenisPekerjaan'];

                                if ($IdJenisPekerjaan_dba == $IdJenisPekerjaan) {
                                    echo "<option value=" . $IdJenisPekerjaan_dba . " selected>" . $NmJenisPekerjaan_dba . "</option>";
                                } else {
                                    echo "<option value=" . $IdJenisPekerjaan_dba . ">" . $NmJenisPekerjaan_dba . "</option>";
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
                    <?php
                    if ($StatusSpkUpahHd == 'a') {
                    ?>
                        <textarea name="NmPekerjaan" id="NmPekerjaan" rows="3" class="form-control form-control-sm" spellcheck="false" required><?php echo $NmPekerjaan; ?></textarea>
                    <?php
                    } else {
                    ?>
                        <textarea name="NmPekerjaan" id="NmPekerjaan" rows="3" class="form-control form-control-sm" spellcheck="false" required readonly><?php echo $NmPekerjaan; ?></textarea>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            if ($StatusSpkUpahHd == 'a') {
            ?>
                <div class="col-sm">
                    <div class="form-group">
                        <label class="text-muted small">Tanggal Mulai</label>
                        <div class="input-group date" id="Tgl-Mulai" data-target-input="nearest">
                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#Tgl-Mulai" id="TglMulai" name="TglMulai" required placeholder="Mulai" value="<?php echo DatePendek($TglMulai); ?>" />
                            <div class="input-group-append" data-target="#Tgl-Mulai" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <label class="text-muted small">Tanggal Selesai</label>
                        <div class="input-group date" id="Tgl-Selesai" data-target-input="nearest">
                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#Tgl-Selesai" id="TglSelesai" name="TglSelesai" required placeholder="Selesai" value="<?php echo DatePendek($TglSelesai); ?>" />
                            <div class="input-group-append" data-target="#Tgl-Selesai" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            } else {
            ?>
                <div class="col-sm">
                    <div class="form-group">
                        <label class="text-muted small">Tanggal Mulai</label>
                        <div class="input-group date" id="Tgl-Mulai-post" data-target-input="nearest">
                            <input type="text" class="form-control form-control-sm" data-target="#Tgl-Mulai" id="TglMulai" name="TglMulai" required placeholder="Mulai" value="<?php echo DatePendek($TglMulai); ?>" />
                            <div class="input-group-append" data-target="#Tgl-Mulai" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <label class="text-muted small">Tanggal Selesai</label>
                        <div class="input-group date" id="Tgl-Selesai-post" data-target-input="nearest">
                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#Tgl-Selesai" id="TglSelesai" name="TglSelesai" required placeholder="Selesai" value="<?php echo DatePendek($TglSelesai); ?>" />
                            <div class="input-group-append" data-target="#Tgl-Selesai" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted small">Price Condition</label>
                    <?php
                    if ($StatusSpkUpahHd == 'a') {
                    ?>
                        <select class="form-control form-control-sm" id="IdKetentuan" name="IdKetentuan" required>
                        <?php
                    } else {
                        ?>
                            <select class="form-control form-control-sm" id="IdKetentuan" name="IdKetentuan" required style="pointer-events: none;">
                            <?php
                        }
                            ?>
                            <option value="" hidden disabled>Pilih</option>
                            <?php
                            $q3 = mysqli_query($koneksi, "SELECT IdKetentuan, NmKetentuan FROM ms_ketentuan_harga_tax WHERE StatusKetentuan = 'y' ORDER BY NmKetentuan ASC");
                            while ($data_q3 = mysqli_fetch_array($q3)) {
                                $IdKetentuan_dba = $data_q3['IdKetentuan'];
                                $NmKetentuan_dba = $data_q3['NmKetentuan'];

                                if ($IdKetentuan_dba == $IdKetentuan) {
                                    echo "<option value=" . $IdKetentuan_dba . " selected>" . $NmKetentuan_dba . "</option>";
                                } else {
                                    echo "<option value=" . $IdKetentuan_dba . ">" . $NmKetentuan_dba . "</option>";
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
                    <?php
                    if ($StatusSpkUpahHd == 'a') {
                    ?>
                        <textarea id='KetSpkUpahHd' name='KetSpkUpahHd' class="form-control form-control-sm" placeholder="Isi keterangan ini akan muncul pada lembar SPK (Optional)" rows="3" spellcheck="false"><?php echo $KetSpkUpahHd; ?></textarea>
                    <?php
                    } else {
                    ?>
                        <textarea id='KetSpkUpahHd' name='KetSpkUpahHd' class="form-control form-control-sm" placeholder="Isi keterangan ini akan muncul pada lembar SPK (Optional)" rows="3" spellcheck="false" readonly><?php echo $KetSpkUpahHd; ?></textarea>
                    <?php
                    }
                    ?>

                </div>
            </div>
        </div>


        <!-- after tax review -->
        <?php
            if ($StatusSpkUpahHd == 'n') {
                ?>
                    <div class="form-group">
                        <?php if($StatusSpkUpahHd == 'n'){echo '<i class="fa-solid fa-bell fa-beat text-warning"></i>'; } ;?>
                        <label class="text-muted small">PPN</label>
                        <select name="IdPpn" id="IdPpn" class="form-control form-control-sm select2" required>
                            <option value="" selected disabled>Pilih PPN </option>
                            <?php
                                $qPpn = mysqli_query($koneksi, "SELECT IdTax as IdPpn, KetTax as KetPpn FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' ORDER BY NmTax");
                                while ($data_qPpn = mysqli_fetch_array($qPpn)) {
                                    $IdPpn = $data_qPpn['IdPpn'];
                                    $KetPpn = $data_qPpn['KetPpn'];

                                    echo "<option value=" . $IdPpn . ">" . $KetPpn . "</option>";
                                }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <?php if($StatusSpkUpahHd == 'n'){echo '<i class="fa-solid fa-bell fa-beat text-warning"></i>'; } ;?>
                        
                        <label class="text-muted small">PPh</label>
                        <select name="IdPph" id="IdPph" class="form-control form-control-sm select2" required>
                            <option value="" selected disabled>Pilih PPh </option>
                            <?php
                                $qPph = mysqli_query($koneksi, "SELECT IdTax as IdPph, KetTax as KetPph FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' ORDER BY NmTax");
                                while ($data_qPph = mysqli_fetch_array($qPph)) {
                                    $IdPph = $data_qPph['IdPph'];
                                    $KetPph = $data_qPph['KetPph'];

                                    echo "<option value=" . $IdPph . ">" . $KetPph . "</option>";
                                }
                            ?>
                        </select>
                    </div>
                <?php
            }
            //approval tax
            else if ($StatusSpkUpahHd == 'p' or $StatusSpkUpahHd == 'q'){
                ?>
                    <div class="form-group">
                        <label class="text-muted small">PPN</label>
                        <select name="IdPpn" id="IdPpn" class="form-control form-control-sm" required style="pointer-events: none;">
                            <option value="" selected disabled>Pilih PPN </option>
                            <?php
                                $qPpn = mysqli_query($koneksi, "SELECT IdTax as IdPpn, KetTax as KetPpn FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' ORDER BY NmTax");
                                while ($data_qPpn = mysqli_fetch_array($qPpn)) {
                                    $IdPpn = $data_qPpn['IdPpn'];
                                    $KetPpn = $data_qPpn['KetPpn'];

                                    if($IdPpn == $IdPpn_Dba){
                                        echo "<option value=" . $IdPpn . " selected>" . $KetPpn . "</option>";
                                    }

                                    
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="text-muted small">PPh</label>
                        <select name="IdPph" id="IdPph" class="form-control form-control-sm" required style="pointer-events: none;">
                            <option value="" selected disabled>Pilih PPh </option>
                            <?php
                                $qPph = mysqli_query($koneksi, "SELECT IdTax as IdPph, KetTax as KetPph FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' ORDER BY NmTax");
                                while ($data_qPph = mysqli_fetch_array($qPph)) {
                                    $IdPph = $data_qPph['IdPph'];
                                    $KetPph = $data_qPph['KetPph'];

                                    if($IdPph == $IdPph_Dba){
                                        echo "<option value=" . $IdPph . " selected>" . $KetPph . "</option>";
                                    }

                                }
                            ?>
                        </select>
                    </div>
                <?php
            }
        ?>


    </div>
</div>