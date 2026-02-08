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
                                    tr_internaltransfer.TglIntTrans AS TglIntTrans_Index,
                                    tr_internaltransfer.BankRefAsal AS BankRefAsal_Index,
                                    tr_internaltransfer.BankRefTujuan AS BankRefTujuan_Index,
                                    tr_internaltransfer.TglRecIntTrans AS TglRecIntTrans_Index,
                                    tr_internaltransfer.IdMsVoucher  AS IdMsVoucher_Index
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

    //cost
    $BankRefAsal_Index = $data_q0['BankRefAsal_Index'];
    $BankRefTujuan_Index = $data_q0['BankRefTujuan_Index'];
    $TglRecIntTrans_Index = $data_q0['TglRecIntTrans_Index'];
    $IdMsVoucher_Index = $data_q0['IdMsVoucher_Index'];

    //echo 'TglRecIntTrans_Index = ' . $TglRecIntTrans_Index;
    if ($StatusIntTrans_Index == 'a') {
        $StatusIntTrans_Kata = '<span class = "badge badge-info text-sm col-sm"> O P E N </span>';
    } else if ($StatusIntTrans_Index == 'g') {
        $StatusIntTrans_Kata = '<span class = "badge badge-info text-sm col-sm"> S A V E D </span>';
    } else if ($StatusIntTrans_Index == 'b') {
        $StatusIntTrans_Kata = '<span class = "badge badge-info text-sm col-sm"> S U B M I T T E D </span>';
    } else if ($StatusIntTrans_Index == 'c') {
        $StatusIntTrans_Kata = '<span class = "badge badge-info text-sm col-sm"> P O S T E D </span>';
    } else if ($StatusIntTrans_Index == 'e') {
        $StatusIntTrans_Kata = '<span class = "badge badge-danger text-sm col-sm"> COMPLETED </span>';
    } else if ($StatusIntTrans_Index == 'v') {
        $StatusIntTrans_Kata = '<span class = "badge badge-danger text-sm col-sm"> <i class="fa-solid fa-ban"></i> VOID </span>';
    }


    if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
        if (in_array('123_y', $ValidasiInput)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="BttnSave" value="Save" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />';
            echo '</div>';
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="BttnDelete" value="Delete" class="btn btn-outline-danger btn-xs col-sm text-white" onclick="return confirm(`Data delete. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="BttnSubmit" value="Submit" class="btn btn-outline-success btn-xs col-sm text-white" onclick="return confirm(`Data yang sudah disubmit sudah dapat diposting. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
    } else if ($StatusIntTrans_Index == 'b') {
        if (in_array('123_y', $ValidasiInput)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="BttnUnsubmit" value="UnSubmit" class="btn btn-outline-success btn-xs col-sm" onclick="return confirm(`Anda akan membuka kembali data yang sudah disubmit. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
        if (in_array('123_y', $ValidasiPost)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="BttnPost" value="Posting" class="btn btn-warning btn-xs col-sm" onclick="return confirm(`Posting transaksi akan membentuk journal. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
    } else if ($StatusIntTrans_Index == 'c') {
        if (in_array('123_y', $ValidasiApprove)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="BttnReceived" value="Received" class="btn bg-purple btn-xs col-sm" onclick="return confirm(`Receive transaksi akan membentuk journal dan menutup transaksi. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
    }

    ?>

    <div class="col-sm"></div>

    <div class="col-sm-1">
        <?php
        if ($StatusIntTrans_Index == 'c') {
            echo '<input type="submit" name="BttnCancel" value="Cancel" class="btn btn-outline-danger btn-xs w-100" formnovalidate onclick="return confirm(\'Are you sure you want to cancel this transaction?\')" />';
        } else if ($StatusIntTrans_Index == 'e') {
            echo '<input type="submit" name="BttnVoid" value="Void" class="btn btn-danger btn-xs w-100" formnovalidate onclick="return confirm(\'Are you sure you want to void this transaction?\')" />';
        }
        ?>
    </div>


    <div class="col-sm-2">
        <?php
        if ($StatusIntTrans_Index == 'b' or $StatusIntTrans_Index == 'c') {
            echo '<a href="Pages/Finance/CashBank/Report/InternalVoucherDraft?' . ('detail_1=' . $IdIntTrans) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> Voucher Draft</a>';
        } else if ($StatusIntTrans_Index == 'e' or $StatusIntTrans_Index == 'v') {
            echo '<a href="Pages/Finance/CashBank/Report/InternalVoucherDraft?' . ('detail_1=' . $IdIntTrans) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> ' . $IdMsVoucher_Index . '</a>';
        }
        ?>
    </div>

    <div class="col-sm-1">
        <?php echo $StatusIntTrans_Kata; ?>
    </div>
</div>

<br>


<div class="row">
    <!-- BANK INFO -->
    <div class="col-sm">
        <!-- ASAL -->
        <div class="row">
            <div class="col-sm">
                <div class="callout callout-danger">
                    <p>FROM : </p>
                    <div class="row form-group">
                        <div class="col-sm-4">
                            <?php
                            if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                                echo '<select class="form-control" id="CashBankAsal" name="CashBankAsal" required>';
                            } else {
                                echo '<select class="form-control form-control-sm" id="CashBankAsal" name="CashBankAsal" required style="pointer-events:none">';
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
                                                    echo '<select class="form-control form-control-sm" id="CashBankAsalDetail" required name="CashBankAsalDetail" style="pointer-events:none;">';
                                                }
                                                ?>

                                                <option value="" selected disabled>Source of funds detail</option>
                                                <?php
                                                $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas, KdCoaDetail FROM ms_kas WHERE StatusMsKas = 'y' ORDER BY NmMsKas");
                                                while ($data_q11 = mysqli_fetch_array($q11)) {
                                                    $IdMsKas = $data_q11['IdMsKas'];
                                                    $NmMsKas = $data_q11['NmMsKas'];
                                                    $KdCoaKas = $data_q11['KdCoaDetail'];

                                                    if ($CashBankAsalDetail_Index == $IdMsKas) {
                                                        echo "<option value=" . $IdMsKas . ',' . $KdCoaKas . " selected>" . $NmMsKas . "</option>";
                                                    } else {
                                                        echo "<option value=" . $IdMsKas . ',' . $KdCoaKas . "</option>";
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
                                        echo '<select class="form-control form-control-sm" id="CashBankAsalDetail" required name="CashBankAsalDetail" style="pointer-events:none;">';
                                    }
                                ?>
                                    ?>

                                    <option value="" selected disabled>Source of funds detail</option>
                                    <?php
                                    $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening, KdCoaDetail FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY NmMsBank");
                                    while ($data_q11 = mysqli_fetch_array($q11)) {
                                        $IdMsBank = $data_q11['IdMsBank'];
                                        $NmMsBank = $data_q11['NmMsBank'];
                                        $KetMsBank = $data_q11['KetMsBank'];
                                        $NoRekening = $data_q11['NoRekening'];
                                        $KdCoaBank = $data_q11['KdCoaDetail'];

                                        if ($CashBankAsalDetail_Index == $IdMsBank) {
                                            echo "<option value=" . $IdMsBank . ',' . $KdCoaBank . " selected>" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                        } else {
                                            echo "<option value=" . $IdMsBank . ',' . $KdCoaBank . ">" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                        }
                                    }
                                    ?>
                                    </select>
                                <?php
                                }
                                ?>
                            </div>

                            <span id="DetailAsal"></span>
                            <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailAsal"
                                style="display:none" />
                        </div>
                    </div>

                    <?php
                    if ($StatusIntTrans_Index == 'c') {
                    ?>
                        <div class="row form-group">
                            <div class="col-sm-4">
                                Bank Reference
                            </div>
                            <div class="col-sm">
                                <input type="text" id="BankRefAsal" name="BankRefAsal" class="form-control form-control-sm"
                                    placeholder="input nomor referensi bank asal" required>
                            </div>
                        </div>
                    <?php
                    } else  if ($StatusIntTrans_Index == 'e') {
                    ?>
                        <div class="row form-group">
                            <div class="col-sm-4">
                                Bank Reference
                            </div>
                            <div class="col-sm">
                                <input type="text" id="BankRefAsal" name="BankRefAsal" class="form-control form-control-sm"
                                    placeholder="input nomor referensi bank asal" required
                                    value="<?php echo $BankRefAsal_Index ?>" readonly>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- TUJUAN -->
        <div class="row">
            <div class="col-sm">
                <div class="callout callout-success">
                    <p>TO</p>
                    <div class="row form-group">
                        <div class="col-sm-4">
                            <?php
                            if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                                echo '<select class="form-control" id="CashBankTujuan" required name="CashBankTujuan">';
                            } else {
                                echo '<select class="form-control form-control-sm" id="CashBankTujuan" required name="CashBankTujuan" style="pointer-events:none;">';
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
                                                    echo ' <select class="form-control form-control-sm" id="CashBankTujuanDetail" required name="CashBankTujuanDetail" style="pointer-events:none;">';
                                                }
                                                ?>

                                                <option value="" selected disabled>Source of funds detail</option>
                                                <?php
                                                $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas, KdCoaDetail FROM ms_kas WHERE StatusMsKas = 'y' ORDER BY NmMsKas");
                                                while ($data_q11 = mysqli_fetch_array($q11)) {
                                                    $IdMsKas = $data_q11['IdMsKas'];
                                                    $NmMsKas = $data_q11['NmMsKas'];
                                                    $KdCoaKas = $data_q11['KdCoaDetail'];

                                                    if ($CashBankTujuanDetail_Index == $IdMsKas) {
                                                        echo "<option value=" . $IdMsKas . ',' . $KdCoaKas . " selected>" . $NmMsKas . "</option>";
                                                    } else {
                                                        echo "<option value=" . $IdMsKas . ',' . $KdCoaKas . ">" . $NmMsKas . "</option>";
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
                                        echo ' <select class="form-control form-control-sm" id="CashBankTujuanDetail" required name="CashBankTujuanDetail" style="pointer-events:none;">';
                                    }
                                ?>
                                    <option value="" selected disabled>Source of funds detail</option>
                                    <?php
                                    $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening, KdCoaDetail FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY NmMsBank");
                                    while ($data_q11 = mysqli_fetch_array($q11)) {
                                        $IdMsBank = $data_q11['IdMsBank'];
                                        $NmMsBank = $data_q11['NmMsBank'];
                                        $KetMsBank = $data_q11['KetMsBank'];
                                        $NoRekening = $data_q11['NoRekening'];
                                        $KdCoaBank = $data_q11['KdCoaDetail'];

                                        if ($CashBankTujuanDetail_Index == $IdMsBank) {
                                            echo "<option value=" . $IdMsBank . ',' . $KdCoaBank . " selected>" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                        } else {
                                            echo "<option value="  . $IdMsBank . ',' . $KdCoaBank . ">" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                        }
                                    }
                                    ?>
                                    </select>
                                <?php
                                }
                                ?>
                            </div>

                            <span id="DetailTujuan"></span>
                            <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTujuan"
                                style="display:none" />
                        </div>
                    </div>

                    <?php
                    if ($StatusIntTrans_Index == 'c') {
                    ?>
                        <div class="row form-group">
                            <div class="col-sm-4">
                                Bank Reference
                            </div>
                            <div class="col-sm">
                                <input type="text" id="BankRefTujuan" name="BankRefTujuan" class="form-control form-control-sm" placeholder="input nomor referensi bank tujuan" required>
                            </div>
                        </div>
                    <?php
                    } else  if ($StatusIntTrans_Index == 'e') {
                    ?>
                        <div class="row form-group">
                            <div class="col-sm-4">
                                Bank Reference
                            </div>
                            <div class="col-sm">
                                <input type="text" id="BankRefTujuan" name="BankRefTujuan" class="form-control form-control-sm" placeholder="input nomor referensi bank asal" required value="<?php echo $BankRefTujuan_Index ?>" readonly>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- TRANSKASI -->
    <div class="col-sm">
        <div class="row">
            <div class="col-sm">
                <div class="callout callout-warning">

                    <div class="form-group row">
                        <label for="aaaaa" class="col-sm-3 col-form-label text-muted">Transfer</label>
                        <div class="col-sm">
                            <div class="input-group date" id="TglIntTrans" data-target-input="nearest">
                                <?php
                                if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                                ?>
                                    <input type="text" class="form-control datepicker-input" data-target="#TglIntTrans"
                                        id="TglIntTrans_Form" name="TglIntTrans_Form" placeholder="Date" required
                                        value="<?php echo DatePendek($TglIntTrans_Index); ?>" />
                                    <div class="input-group-append" data-target="#TglIntTrans" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                <?php
                                } else {
                                ?>
                                    <input type="text" class="form-control datepicker-input form-control-sm"
                                        data-target="#TglIntTrans" id="TglIntTrans_Form" name="TglIntTrans_Form"
                                        placeholder="Date" required value="<?php echo DatePendek($TglIntTrans_Index); ?>"
                                        readonly />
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
                                <input type="text" id="JumlahIntTrans" class="form-control" name="JumlahIntTrans" required
                                    placeholder="transfer amount exclude cost"
                                    value="<?php echo number_format($JumlahIntTrans_Index, 2, ',', '.'); ?>">
                            <?php
                            } else {
                            ?>
                                <input type="text" id="JumlahIntTrans" class="form-control form-control-sm"
                                    name="JumlahIntTrans" required placeholder="transfer amount exclude cost"
                                    value="<?php echo number_format($JumlahIntTrans_Index, 2, ',', '.'); ?>" readonly>
                            <?php
                            }
                            ?>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="KetIntTrans" class="col-sm-3 col-form-label text-muted">Internal Memo</label>
                        <div class="col-sm">
                            <?php
                            if ($StatusIntTrans_Index == 'a' or $StatusIntTrans_Index == 'g') {
                                echo '<textarea class="form-control form-control-sm" placeholder="Internal Memo" id="KetIntTrans" name="KetIntTrans" required>' . $KetIntTrans_Index . '</textarea>';
                            } else {
                                echo '<textarea class="form-control form-control-sm" placeholder="Internal Memo" id="KetIntTrans" name="KetIntTrans" required readonly>' . $KetIntTrans_Index . '</textarea>';
                            }
                            ?>
                        </div>
                    </div>

                    <?php
                    if ($StatusIntTrans_Index == 'c') {
                    ?>
                        <div class="row form-group">
                            <div class="col-sm-3 text-muted">
                                Received Date
                            </div>
                            <div class="col-sm">
                                <div class="input-group date" id="TglRecIntTrans" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglRecIntTrans" id="TglRecIntTrans_Form" name="TglRecIntTrans_Form" placeholder="Date" required />
                                    <div class="input-group-append" data-target="#TglRecIntTrans"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-sm-3 text-muted">
                                Bank Cost Account
                            </div>
                            <div class="col-sm">
                                <select class="form-control select2" id="KdCoaCost" required name="KdCoaCost" required>
                                    <option value="" disabled> Bank Cost Account</option>
                                    <option value="0" selected>No Cost</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $KdCoaDetail = $data_q1['KdCoaDetail'];
                                        $NmCoaDetail = $data_q1['NmCoaDetail'];

                                        echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                    }
                                    ?>

                                </select>
                            </div>
                        </div>


                        <div class="row form-group">
                            <div class="col-sm-3 text-muted">
                                Cost Amount
                            </div>
                            <div class="col-sm">
                                <input type="text" id="JumlahCost" class="form-control form-control-sm" name="JumlahCost" required placeholder="Cost Amount">
                            </div>
                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="BebanBiayaKe" name="BebanBiayaKe" required
                                    required>
                                    <option value="" disabled> Cost will charge to</option>
                                    <option value="0" selected>No Term</option>
                                    <option value="asal"> Asal</option>
                                    <option value="tujuan"> Tujuan</option>
                                </select>
                            </div>
                        </div>
                    <?php
                    } else if ($StatusIntTrans_Index == 'e' or $StatusIntTrans_Index == 'v') {
                    ?>
                        <div class="row form-group">
                            <div class="col-sm-3 text-muted">
                                Received Date
                            </div>
                            <div class="col-sm">
                                <div class="input-group date" id="TglRecIntTrans" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#" id="TglRecIntTrans_Form" name="TglRecIntTrans_Form" placeholder="Date" required value="<?php echo DatePendek($TglRecIntTrans_Index); ?>" />
                                    <div class="input-group-append" data-target="#" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-sm-3 text-muted">
                                Bank Cost Account
                            </div>
                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="KdCoaCost" required name="KdCoaCost" required style="pointer-events: none;">
                                    <?php
                                    if ($KdCoaCost_Index == 0) {
                                        echo '<option value="0"> No Cost</option>';
                                    }


                                    $q1 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE KdCoaDetail = '$KdCoaCost_Index'");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $KdCoaDetail = $data_q1['KdCoaDetail'];
                                        $NmCoaDetail = $data_q1['NmCoaDetail'];

                                        echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                        <div class="row form-group">
                            <div class="col-sm-3 text-muted">
                                Cost Amount
                            </div>
                            <div class="col-sm">
                                <input type="text" id="JumlahCost" class="form-control form-control-sm" name="JumlahCost" required placeholder="Cost Amount" value="<?php echo  number_format($JumlahCost_Index, 2, ',', '.'); ?>" readonly>
                            </div>
                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="BebanBiayaKe" name="BebanBiayaKe" required required style="pointer-events: none;">
                                    <?php
                                    if ($BebanBiayaKe_Index == 'asal') {
                                        echo '<option value="asal" selected> Asal</option>';
                                    } else if ($BebanBiayaKe_Index == 'tujuan') {
                                        echo '<option value="asal" selected> Tujuan</option>';
                                    } else {
                                        echo ' <option value="0" selected>No Term</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>




<!-- GL -->
<?php
if ($StatusIntTrans_Index == 'c' or $StatusIntTrans_Index == 'e' or $StatusIntTrans_Index == 'v') {
    echo '<br><br>';
    echo '<div class="card">';
    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_gl_hd.IdGlHd,
                                        tr_gl_hd.TglGlHd,
                                        tr_gl_hd.KetGlHd,
                                        tr_gl_hd.StatusGlHd
                                    FROM
                                        tr_gl_hd
                                    WHERE
                                        tr_gl_hd.NoRef = '$IdIntTrans' 
                                ");

    while ($data_q2 = mysqli_fetch_assoc($q2)) {
        $IdGlHd = $data_q2['IdGlHd'];
        $TglGlHd = $data_q2['TglGlHd'];
        $KetGlHd = $data_q2['KetGlHd'];
        $StatusGlHd = $data_q2['StatusGlHd'];

        if ($StatusGlHd == 'c') {
            $StatusGlHdKata = '<span class="badge badge-danger text-sm">Posted</span>';
        }
?>
        <div class="card-body">
            <div class="row">
                <div class="col-sm">

                    <div class="row text-warning text-bold">
                        <div class="col-sm">
                            <li><?php echo datetoindo($TglGlHd); ?>
                        </div>
                        <div class="col-sm">
                            <?php echo $IdGlHd; ?>
                        </div>
                        <div class="col-sm">
                            <?php echo $KetGlHd; ?>
                        </div>
                        <div class="col-sm">
                            <?php echo $StatusGlHdKata; ?> </li>
                        </div>
                    </div>



                    <?php
                    //menga,bil detail gl
                    $q3 = mysqli_query($koneksi, "SELECT
                                                        tr_gl_dt.IdGlDt,
                                                        tr_gl_dt.KdCoaDetail,
                                                        mscoa4_detail.NmCoaDetail,
                                                        tr_gl_dt.Posisi,
                                                        tr_gl_dt.NilaiDt
                                                    FROM
                                                        tr_gl_dt,
                                                        mscoa4_detail
                                                    WHERE
                                                        tr_gl_dt.IdGlHd = '$IdGlHd' AND
                                                        mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail
                                                ");
                    while ($data_q3 = mysqli_fetch_assoc($q3)) {
                        $IdGlDt = $data_q3['IdGlDt'];
                        $KdCoaDetail = $data_q3['KdCoaDetail'];
                        $NmCoaDetail = $data_q3['NmCoaDetail'];
                        $Posisi = $data_q3['Posisi'];
                        $NilaiDt = $data_q3['NilaiDt'];

                        if ($Posisi == 'D') {
                            $PosisiKata = '<span class="badge badge-success text-sm">Dr</span>';
                        } else {
                            $PosisiKata = '<span class="badge badge-danger text-sm">Cr</span>';
                        }

                    ?>
                        <div class="row">
                            <div class="col-sm"><?php echo $IdGlDt; ?></div>
                            <div class="col-sm"><?php echo $KdCoaDetail . ' - ' . $NmCoaDetail; ?></div>
                            <div class="col-sm"><?php echo $PosisiKata; ?></div>
                            <div class="col-sm"><?php echo number_format($NilaiDt, 2, ',', '.'); ?></div>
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

<?php
    echo '</div>';
}





if ($StatusIntTrans_Index == 'e') {
    echo '<input type="text" name="IdMsVoucher" value="' . $IdMsVoucher_Index . '" hidden>';
}
?>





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

    $('#TglRecIntTrans').datetimepicker({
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