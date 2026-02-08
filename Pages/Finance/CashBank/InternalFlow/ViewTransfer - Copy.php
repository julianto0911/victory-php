<!-- BUTTON CENTER -->
<div class="row">
    <div class="col-sm-1">
        <a href="media?page=d230&<?php echo ('detail_1=5'); ?>" class="btn btn-xs btn-secondary col-sm"> <i class="fa-solid fa-backward"></i> Back</a>
    </div>

    <?php
    //cek data induk
    $q0 = mysqli_query($koneksi, "SELECT
                                    tr_internaltransfer.StatusIntTrans AS StatusIntTrans_Index,
                                    tr_internaltransfer.CashBankAsal AS CashBankAsal_Index,
                                    tr_internaltransfer.CashBankAsalDetail AS CashBankAsalDetail_Index,
                                    tr_internaltransfer.CashBankTujuan AS CashBankTujuan_Index,
                                    tr_internaltransfer.CashBankTujuanDetail AS CashBankTujuanDetail_Index,
                                    tr_internaltransfer.JumlahIntTrans AS JumlahIntTrans_Index,
                                    tr_internaltransfer.KdCoaCost AS KdCoaCost_Index,
                                    tr_internaltransfer.JumlahCost AS JumlahCost_Index,
                                    tr_internaltransfer.BebanBiayaKe AS BebanBiayaKe_Index,
                                    tr_internaltransfer.KetIntTrans AS KetIntTrans_Index,
                                    tr_internaltransfer.TglIntTrans AS TglIntTrans_Index
                                FROM
                                    tr_internaltransfer
                                WHERE
                                    tr_internaltransfer.IdIntTrans = '$IdIntTrans'
                                ");

    $data_q0 = mysqli_fetch_assoc($q0);
    $StatusIntTrans_Index = $data_q0['StatusIntTrans_Index'];

    $CashBankAsal_Index = $data_q0['CashBankAsal_Index'];
    $CashBankAsalDetail_Index = $data_q0['CashBankAsalDetail_Index'];

    $CashBankTujuan_Index = $data_q0['CashBankTujuan_Index'];
    $CashBankTujuanDetail_Index = $data_q0['CashBankTujuanDetail_Index'];

    $JumlahIntTrans_Index  = $data_q0['JumlahIntTrans_Index'];
    $KdCoaCost_Index = $data_q0['KdCoaCost_Index'];
    $JumlahCost_Index = $data_q0['JumlahCost_Index'];
    $BebanBiayaKe_Index = $data_q0['BebanBiayaKe_Index'];
    $KetIntTrans_Index = $data_q0['KetIntTrans_Index'];
    $TglIntTrans_Index = $data_q0['TglIntTrans_Index'];
    //echo 'IdIntTrans = ' . $IdIntTrans . '<br>';
    echo 'TglIntTrans_Index = ' . $TglIntTrans_Index . '<br>';

    if ($StatusIntTrans_Index == 'a') {
        $StatusIntTrans_Kata = '<span class = "badge badge-info text-sm col-sm"> O P E N </span>';
    } else if ($StatusIntTrans_Index == 'g') {
        $StatusIntTrans_Kata = '<span class = "badge badge-info text-sm col-sm"> S A V E D </span>';
    } else if ($StatusIntTrans_Index == 'b') {
        $StatusIntTrans_Kata = '<span class = "badge badge-info text-sm col-sm"> S U B M I T T E D </span>';
    }

    echo 'StatusIntTrans_Index = ' . $StatusIntTrans_Index . '<br>';

    if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="BttnSave" value="Save" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="BttnDelete" value="Delete" class="btn btn-outline-danger btn-xs col-sm text-white" onclick="return confirm(`Data delete. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="BttnSubmit" value="Submit" class="btn btn-outline-success btn-xs col-sm text-white" onclick="return confirm(`Data yang sudah disubmit sudah dapat diposting. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
    } else if ($StatusIntTrans_Index == 'b') {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="BttnUnsubmit" value="UnSubmit" class="btn btn-outline-success btn-xs col-sm" onclick="return confirm(`Anda akan membuka kembali data yang sudah disubmit. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
        if (in_array('123_y', $ValidasiPost)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="Save_SavePost" value="Posting" class="btn btn-warning btn-xs col-sm" onclick="return confirm(`Pastikan voucher draft sudah ditandatangani. Dengan posting data ini, maka nomor voucher akan tergenerate. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
    }
    ?>

    <div class="col-sm"></div>

    <div class="col-sm-2">
        <?php
        if ($StatusIntTrans_Index == 'b') {
            echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> Voucher Draft</a>';
        }
        if ($StatusIntTrans_Index == 'c'  or $StatusIntTrans_Index == 'd'  or $StatusIntTrans_Index == 'e') {
            echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> ' . $IdMsVoucher . '</a>';
        }
        ?>
    </div>

    <div class="col-sm-1">
        <?php echo $StatusIntTrans_Kata; ?>
    </div>
</div>

<br>

<!-- ASAL -->
<div class="row">
    <div class="col-sm">
        <div class="callout callout-danger">
            <h5>FROM</h5>

            <div class="row">
                <div class="col-sm">
                    <?php
                    if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                        echo '<select class="form-control" id="CashBankAsal" name="CashBankAsal" required>';
                    } else {
                        echo '<select class="form-control" id="CashBankAsal" name="CashBankAsal" required style="pointer-events:none">';
                    }
                    ?>


                    <option value="" disabled selected> Source of funds</option>
                    <?php
                    if ($CashBankAsal_Index == 'cash') {
                        echo '<option value="cash" selected>Cash</option>';
                        echo '<option value="bank">Bank</option>';
                    } else if ($CashBankAsal_Index == 'bank') {
                        echo '<option value="cash">Cash</option>';
                        echo '<option value="bank" selected>Bank</option>';
                    } else {
                        echo '<option value="cash">Cash</option>';
                        echo '<option value="bank">Bank</option>';
                    }
                    ?>
                    </select>
                </div>

                <div class="col-sm">
                    <div id="DetailTampilDivAsal">
                        <?php
                        if ($CashBankAsal_Index == 'cash') {
                        ?>
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <?php
                                        if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                                            echo '<select class="form-control select2" id="CashBankAsalDetail" required name="CashBankAsalDetail">';
                                        } else {
                                            echo '<select class="form-control" id="CashBankAsalDetail" required name="CashBankAsalDetail" style="pointer-events:none;">';
                                        }
                                        ?>

                                        <option value="" selected disabled>Source of funds detail</option>
                                        <?php
                                        $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE StatusMsKas = 'y' ORDER BY NmMsKas");
                                        while ($data_q11 = mysqli_fetch_array($q11)) {
                                            $IdMsKas = $data_q11['IdMsKas'];
                                            $NmMsKas = $data_q11['NmMsKas'];

                                            if ($CashBankAsalDetail_Index == $IdMsKas) {
                                                echo "<option value=" . $IdMsKas . " selected>" . $NmMsKas . "</option>";
                                            } else {
                                                echo "<option value=" . $IdMsKas . ">" . $NmMsKas . "</option>";
                                            }
                                        }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        <?php

                        } else if ($CashBankAsal_Index == 'bank') {

                            if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                                echo '<select class="form-control select2" id="CashBankAsalDetail" required name="CashBankAsalDetail">';
                            } else {
                                echo '<select class="form-control" id="CashBankAsalDetail" required name="CashBankAsalDetail" style="pointer-events:none;">';
                            }
                        ?>
                            ?>

                            <option value="" selected disabled>Source of funds detail</option>
                            <?php
                            $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY NmMsBank");
                            while ($data_q11 = mysqli_fetch_array($q11)) {
                                $IdMsBank = $data_q11['IdMsBank'];
                                $NmMsBank = $data_q11['NmMsBank'];
                                $KetMsBank = $data_q11['KetMsBank'];
                                $NoRekening = $data_q11['NoRekening'];

                                if ($CashBankAsalDetail_Index == $IdMsBank) {
                                    echo "<option value=" . $IdMsBank . " selected>" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                } else {
                                    echo "<option value=" . $IdMsBank . ">" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                }
                            }
                            ?>
                            </select>
                        <?php
                        }
                        ?>
                    </div>

                    <span id="DetailAsal"></span>
                    <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailAsal" style="display:none" />
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ARROW -->
<div class="row">
    <div class="col-sm text-center">
        <div class="form-group">
            <i class="fa-solid fa-angles-down fa-3x text-warning"></i>
        </div>
    </div>
</div>


<!-- TUJUAN -->
<div class="row">
    <div class="col-sm">
        <div class="callout callout-success">
            <h5>TO</h5>

            <div class="row">
                <div class="col-sm">
                    <?php
                    if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                        echo '<select class="form-control" id="CashBankTujuan" required name="CashBankTujuan">';
                    } else {
                        echo '<select class="form-control" id="CashBankTujuan" required name="CashBankTujuan" style="pointer-events:none;">';
                    }
                    ?>

                    <option value="" disabled selected> Funds Receive to</option>
                    <?php
                    if ($CashBankTujuan_Index == 'cash') {
                        echo '<option value="cash" selected>Cash</option>';
                        echo '<option value="bank">Bank</option>';
                    } else if ($CashBankTujuan_Index == 'bank') {
                        echo '<option value="cash">Cash</option>';
                        echo '<option value="bank" selected>Bank</option>';
                    } else {
                        echo '<option value="cash">Cash</option>';
                        echo '<option value="bank">Bank</option>';
                    }
                    ?>
                    </select>
                </div>
                <div class="col-sm">

                    <div id="DetailTampilDivTujuan">
                        <?php
                        if ($CashBankTujuan_Index == 'cash') {
                        ?>
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <?php
                                        if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                                            echo ' <select class="form-control select2" id="CashBankTujuanDetail" required name="CashBankTujuanDetail">';
                                        } else {
                                            echo ' <select class="form-control" id="CashBankTujuanDetail" required name="CashBankTujuanDetail" style="pointer-events:none;">';
                                        }
                                        ?>

                                        <option value="" selected disabled>Source of funds detail</option>
                                        <?php
                                        $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE StatusMsKas = 'y' ORDER BY NmMsKas");
                                        while ($data_q11 = mysqli_fetch_array($q11)) {
                                            $IdMsKas = $data_q11['IdMsKas'];
                                            $NmMsKas = $data_q11['NmMsKas'];

                                            if ($CashBankTujuanDetail_Index == $IdMsKas) {
                                                echo "<option value=" . $IdMsKas . " selected>" . $NmMsKas . "</option>";
                                            } else {
                                                echo "<option value=" . $IdMsKas . ">" . $NmMsKas . "</option>";
                                            }
                                        }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        <?php

                        } else if ($CashBankTujuan_Index == 'bank') {

                            if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                                echo ' <select class="form-control select2" id="CashBankTujuanDetail" required name="CashBankTujuanDetail">';
                            } else {
                                echo ' <select class="form-control" id="CashBankTujuanDetail" required name="CashBankTujuanDetail" style="pointer-events:none;">';
                            }
                        ?>
                            <option value="" selected disabled>Source of funds detail</option>
                            <?php
                            $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY NmMsBank");
                            while ($data_q11 = mysqli_fetch_array($q11)) {
                                $IdMsBank = $data_q11['IdMsBank'];
                                $NmMsBank = $data_q11['NmMsBank'];
                                $KetMsBank = $data_q11['KetMsBank'];
                                $NoRekening = $data_q11['NoRekening'];

                                if ($CashBankTujuanDetail_Index == $IdMsBank) {
                                    echo "<option value=" . $IdMsBank . " selected>" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                } else {
                                    echo "<option value=" . $IdMsBank . ">" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                }
                            }
                            ?>
                            </select>
                        <?php
                        }
                        ?>
                    </div>

                    <span id="DetailTujuan"></span>
                    <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTujuan" style="display:none" />
                </div>
            </div>
        </div>
    </div>
</div>



<!-- TRANSFER DETAIL -->
<div class="row">
    <div class="col-sm">
        <div class="callout callout-warning">
            <h5>TRANSFER DETAIL</h5>


            <div class="form-group row">
                <label for="aaaaa" class="col-sm-3 col-form-label text-muted">Transfer</label>
                <div class="col-sm">
                    <div class="input-group date" id="TglIntTrans" data-target-input="nearest">
                        <?php
                        if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                        ?>
                            <input type="text" class="form-control datepicker-input" data-target="#TglIntTrans" id="TglIntTrans_Form" name="TglIntTrans_Form" placeholder="Accounting Date" required value="<?php echo DatePendek($TglIntTrans_Index); ?>" />
                            <div class="input-group-append" data-target="#TglIntTrans" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        <?php
                        } else {
                        ?>
                            <input type="text" class="form-control datepicker-input" data-target="#TglIntTrans" id="TglIntTrans_Form" name="TglIntTrans_Form" placeholder="Accounting Date" required value="<?php echo DatePendek($TglIntTrans_Index); ?>" readonly />
                            <div class="input-group-append" data-target="#" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>

                <div class="col-sm">
                    <?php
                    if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                    ?>
                        <input type="text" id="JumlahIntTrans" class="form-control" name="JumlahIntTrans" required placeholder="transfer amount exclude cost" value="<?php echo number_format($JumlahIntTrans_Index, 2, ',', '.'); ?>">
                    <?php
                    } else {
                    ?>
                        <input type="text" id="JumlahIntTrans" class="form-control" name="JumlahIntTrans" required placeholder="transfer amount exclude cost" value="<?php echo number_format($JumlahIntTrans_Index, 2, ',', '.'); ?>" readonly>
                    <?php
                    }
                    ?>
                </div>
            </div>

            <div class="form-group row">
                <label for="KdCoaCost" class="col-sm-3 col-form-label text-muted">Costs</label>
                <div class="col-sm">
                    <?php
                    if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                        echo '<select class="form-control select2" id="KdCoaCost" required name="KdCoaCost" required>';
                    } else {
                        echo '<select class="form-control" id="KdCoaCost" required name="KdCoaCost" required style="pointer-events:none;">';
                    }
                    ?>
                    <option value="" hidden selected disabled>Pilih</option>
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $KdCoaDetail = $data_q1['KdCoaDetail'];
                        $NmCoaDetail = $data_q1['NmCoaDetail'];

                        if ($KdCoaCost_Index ==  $KdCoaDetail) {
                            echo "<option value=" . $KdCoaDetail . " selected>" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                        } else {
                            echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                        }
                    }
                    ?>
                    </select>
                </div>

                <div class="col-sm">
                    <input type="text" id="JumlahCost" class="form-control" name="JumlahCost" required placeholder="Cost Amount" value="<?php echo number_format($JumlahCost_Index, 2, ',', '.'); ?>">
                </div>

                <div class="col-sm">
                    <?php
                    if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                        echo '<select class="form-control" id="BebanBiayaKe" name="BebanBiayaKe" required required>';
                    } else {
                        echo '<select class="form-control" id="BebanBiayaKe" name="BebanBiayaKe" required required style="pointer-events:none;">';
                    }
                    ?>

                    <option value="" selected disabled> Cost will charge to</option>
                    <?php
                    if ($BebanBiayaKe_Index == 'asal') {
                        echo '<option value="asal" selected> Asal</option>';
                        echo '<option value="tujuan"> Tujuan</option>';
                    } else if ($BebanBiayaKe_Index == 'bank') {
                        echo '<option value="asal"> Asal</option>';
                        echo '<option value="tujuan" selected> Tujuan</option>';
                    } else {
                        echo '<option value="asal"> Asal</option>';
                        echo '<option value="tujuan"> Tujuan</option>';
                    }
                    ?>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label for="KetIntTrans" class="col-sm-3 col-form-label text-muted">Description</label>
                <div class="col-sm">
                    <?php
                    if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                        echo '<textarea class="form-control form-control-sm" placeholder="Required" id="KetIntTrans" name="KetIntTrans" required>' . $KetIntTrans_Index . '</textarea>';
                    } else {
                        echo '<textarea class="form-control form-control-sm" placeholder="Required" id="KetIntTrans" name="KetIntTrans" required readonly>' . $KetIntTrans_Index . '</textarea>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ARROW -->
<div class="row">
    <div class="col-sm text-center">
        <div class="form-group">
            <i class="fa-solid fa-angles-down fa-3x text-warning"></i>
        </div>
    </div>
</div>






<!-- dropdown Asal -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#CashBankAsal').change(function() {

            var CashBankAsal = $('#CashBankAsal').val();

            $("#loaderIcon-DetailAsal").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBank/InternalFlow/DetailAsal.php',
                data: 'CashBankAsal=' + CashBankAsal,
                success: function(data) {

                    $("#DetailAsal").html(data);
                    $("#loaderIcon-DetailAsal").hide();
                }
            });
        });
    });
</script>

<!-- dropdown Tujuan -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#CashBankTujuan').change(function() {

            var CashBankTujuan = $('#CashBankTujuan').val();

            $("#loaderIcon-DetailTujuan").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBank/InternalFlow/DetailTujuan.php',
                data: 'CashBankTujuan=' + CashBankTujuan,
                success: function(data) {

                    $("#DetailTujuan").html(data);
                    $("#loaderIcon-DetailTujuan").hide();
                }
            });
        });
    });
</script>

<!-- date -->
<script>
    $('#TglIntTrans').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- jumlah transfer -->
<script type="text/javascript">
    var rupiahBc = document.getElementById('JumlahIntTrans');
    rupiahBc.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahBc.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahBc = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahBc += separator + ribuan.join('.');
        }

        rupiahBc = split[1] != undefined ? rupiahBc + ',' + split[1] : rupiahBc;
        return prefix == undefined ? rupiahBc : (rupiahBc ? '' + rupiahBc : '');
    }
</script>


<!-- CostAmpnt -->
<script type="text/javascript">
    var rupiahCa = document.getElementById('JumlahCost');
    rupiahCa.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahCa.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahCa = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahCa += separator + ribuan.join('.');
        }

        rupiahCa = split[1] != undefined ? rupiahCa + ',' + split[1] : rupiahCa;
        return prefix == undefined ? rupiahCa : (rupiahCa ? '' + rupiahCa : '');
    }
</script>