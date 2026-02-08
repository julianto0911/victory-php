<!-- BUTTON CENTER -->
<div class="row">
    <div class="col-sm-1">
        <a href="media?page=d230&<?php echo ('detail_1=1'); ?>" class="btn btn-xs btn-secondary col-sm"> <i class="fa-solid fa-backward"></i> Back</a>
    </div>

    <?php

    //cek data induk
    $q0 = mysqli_query($koneksi, "SELECT
                                    tr_ncb_hd.StatusNcbHd AS StatusNcbHd_Index,
                                    tr_ncb_hd.CashBank AS CashBank_Index,
                                    tr_ncb_hd.IdCashBankDetail AS IdCashBankDetail_Index,
                                    tr_ncb_hd.IdMsVoucher,
                                    tr_ncb_hd.TotalNcbHd AS TotalNcbHd_Index,
                                    tr_ncb_hd.IdSupplier AS IdSupplier_Index,
                                    tr_ncb_hd.TglNcbHd AS TglNcbHd_Index,
                                    tr_ncb_hd.InternalMemo AS InternalMemo_Index
                                FROM
                                    tr_ncb_hd
                                WHERE
                                    tr_ncb_hd.IdNcbHd = '$IdNcbHd' 
                                ");
    $data_q0 = mysqli_fetch_assoc($q0);
    $StatusNcbHd_Index = $data_q0['StatusNcbHd_Index'];
    $CashBank_Index = $data_q0['CashBank_Index'];
    $IdCashBankDetail_Index = $data_q0['IdCashBankDetail_Index'];
    $IdMsVoucher  = $data_q0['IdMsVoucher'];
    $TotalNcbHd_Index  = $data_q0['TotalNcbHd_Index'];
    $IdSupplier_Index  = $data_q0['IdSupplier_Index'];

    $TglNcbHd_Index = $data_q0['TglNcbHd_Index'];
    $InternalMemo_Index  = $data_q0['InternalMemo_Index'];

    //echo 'TipeTransHd = ' . $TipeTransHd . '<br>';

    if ($StatusNcbHd_Index == 'a') {
        $StatusNcbHd_IndexKata = '<span class = "badge badge-info text-sm col-sm"> O P E N </span>';
    } else  if ($StatusNcbHd_Index == 'g') {
        $StatusNcbHd_IndexKata = '<span class = "badge badge-info text-sm col-sm"> S A V E D </span>';
    } else  if ($StatusNcbHd_Index == 'b') {
        $StatusNcbHd_IndexKata = '<span class = "badge badge-success text-sm col-sm"> S U B M I T T E D </span>';
    } else  if ($StatusNcbHd_Index == 'c') {
        $StatusNcbHd_IndexKata = '<span class = "badge badge-warning text-sm col-sm"> P O S T E D </span>';
    } else  if ($StatusNcbHd_Index == 'd') {
        $StatusNcbHd_IndexKata = '<span class = "badge badge-warning text-sm col-sm"> ON RECEIVED </span>';
    } else  if ($StatusNcbHd_Index == 'e') {
        $StatusNcbHd_IndexKata = '<span class = "badge badge-danger text-sm col-sm"> COMPLETED </span>';
    }

    if ($IdCashBankDetail_Index != '') {
        if ($CashBank_Index == 'cash') {
            $q01 = mysqli_query($koneksi, "SELECT
                                            KdCoaDetail AS KdCoaSumberDana
                                        from
                                            ms_kas
                                        where
                                            IdMsKas  = '$IdCashBankDetail_Index'
                                        ");
        } else if ($CashBank_Index == 'bank') {
            $q01 = mysqli_query($koneksi, "SELECT
                                            KdCoaDetail AS KdCoaSumberDana
                                        from
                                            ms_bank
                                        where
                                            IdMsBank = '$IdCashBankDetail_Index'
                                        ");
        }
        $data_q01 = mysqli_fetch_assoc($q01);
        $KdCoaSumberDana = $data_q01['KdCoaSumberDana'];
    }

    if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_AddInflow" value="Save" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_ResetInflow" value="Reset" class="btn btn-outline-danger btn-xs col-sm text-white" onclick="return confirm(`Vendor akan terbuka kembali dan detail yang sudah tersimpan akan terhapus semua. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_SubmitInflow" value="Submit" class="btn btn-outline-success btn-xs col-sm text-white" onclick="return confirm(`Data yang sudah disubmit akan terbentuk jurnal dan draft voucher. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
    } else if ($StatusNcbHd_Index == 'b') {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_UnsubmitInflow" value="UnSubmit" class="btn btn-outline-success btn-xs col-sm" onclick="return confirm(`Anda akan membuka kembali data yang sudah disubmit. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
        if (in_array('111_y', $ValidasiPost)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="Save_SavePost" value="Posting" class="btn btn-warning btn-xs col-sm" onclick="return confirm(`Pastikan voucher draft sudah ditandatangani. Dengan posting data ini, maka nomor voucher akan tergenerate. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
    } else if ($StatusNcbHd_Index == 'c' and in_array('111_y', $ValidasiApprove)) {
        echo '<div class="col-sm-1">';
        echo '<a data-toggle="modal" data-target="#Form_AddPayment" onclick="AddPayment()" class="btn bg-purple btn-xs col-sm">Receive Payment</a>';
        echo '</div>';
    }

    ?>

    <div class="col-sm"></div>

    <!-- vouceher -->
    <div class="col-sm-2">
        <?php
        if ($StatusNcbHd_Index == 'b') {
            echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> Voucher Draft</a>';
        }
        if ($StatusNcbHd_Index == 'c'  or $StatusNcbHd_Index == 'd'  or $StatusNcbHd_Index == 'e') {
            echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> ' . $IdMsVoucher . '</a>';
        }
        ?>
    </div>

    <div class="col-sm-1">
        <?php echo $StatusNcbHd_IndexKata; ?>
    </div>
</div>

<br>


<!-- DETAIL CASHBANK ITEM -->
<div class="row">
    <div class="col-sm">

        <!-- Cashbank Detail -->
        <div class="row">
            <div class="col-sm">
                <?php
                if ($TipeTransHd == 'C') {
                    include 'ViewFromCustomer.php';
                } else if ($TipeTransHd == 'O') {
                    include 'ViewFromOther.php';
                } else if ($TipeTransHd == 'V') {
                    include 'ViewFromVendor.php';
                }
                ?>
            </div>
        </div>

        <!-- PAYMENT INDEX -->
        <div class="row">
            <div class="col-sm">
                <?php
                if ($StatusNcbHd_Index == 'c' or $StatusNcbHd_Index == 'd' or $StatusNcbHd_Index == 'e') {
                    include 'Payment/index.php';
                }
                ?>
            </div>
        </div>
    </div>



    <!-- DETAIL SPUURSE OF FUND -->
    <div class="col-sm-3">
        <!-- Header Information -->
        <div class="row">
            <div class="col-sm">
                <?php include 'HeaderInfo/index.php'; ?>
            </div>
        </div>
        <!-- detail bank -->
        <div class="row">
            <div class="col-sm">
                <?php include 'Fund/index.php';
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <?php include 'Setting/index.php';
                ?>
            </div>
        </div>
    </div>


    <input type="text" value="<?php echo $IdMsVoucher; ?>" id="IdMsVoucher" readonly name="IdMsVoucher" hidden>
    <input type="text" value="<?php echo $TotalNcbHd_Index; ?>" id="TotalNcbHd" readonly name="TotalNcbHd" hidden>
    <input type="text" value="<?php echo number_format($TotalNcbHd_Index, 2, ',', '.'); ?>" id="TotalNcbHdKata" readonly name="TotalNcbHdKata" hidden>
    <input type="text" value="<?php echo $TotalNcbHd_Index; ?>" id="TotalPaidNow" readonly name="TotalPaidNow" hidden>
    <input type="text" value="<?php echo number_format($TotalNcbHd_Index, 0, ',', '.'); ?>" id="TotalPaidNowKata" readonly name="TotalPaidNowKata" hidden>

    <input type="text" id="StatusNcbHd_Index" value="<?php echo $StatusNcbHd_Index; ?>" name="StatusNcbHd_Index" hidden>
    <input type="text" value="<?php echo $CashBank_Index; ?>" id="CashBank_Index" readonly name="CashBank_Index" hidden>
    <input type="text" value="<?php echo $IdCashBankDetail_Index; ?>" id="IdCashBankDetail_Index" readonly name="IdCashBankDetail_Index" hidden>

    <input type="text" value="<?php echo $KdCoaSumberDana; ?>" id="KdCoaSumberDana_Index" readonly name="KdCoaSumberDana_Index" hidden>

</div>

<!-- remove arrow @ input text -->
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>