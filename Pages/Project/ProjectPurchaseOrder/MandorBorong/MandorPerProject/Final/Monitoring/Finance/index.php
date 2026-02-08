<div class="card card-primary">
    <div class="card-header border-0">
        <div class="d-flex justify-content-between">
            <h3 class="card-title text-sm">Finance</h3>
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
    </div>
    <div class="card-body">
        <?php
        if (in_array('83_y', $ValidasiAccess)) {
        ?>
            <div class="row">
                <div class="col-sm">
                    <?php
                    if ($AsalTransaksi == 'Finance') {
                        if ($StatusSpkUpahHd != 'z') {
                            if (in_array('83_y', $ValidasiInput)) {
                    ?>
                                <a data-toggle="modal" data-target="#Form_AddPay" onclick="AddPay();" class="btn btn-warning btn-xs">Matching Payment</a>
                            <?php
                            }
                        } else {
                            ?>
                            <a class="btn btn-warning btn-xs disabled">Add Payment</a>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>

            <br>

            <!-- Progress & DP -->
            <quote class="text-warning text-lg"><i>PROGRESS RECORD</i></quote> <br>
            <?php
            $q6 = mysqli_query($koneksi, "SELECT
                                                            tr_upah_payment.IdTaskHd As IdTaskHd_Finance,
                                                            tr_upah_payment.TglUpahPay AS Tgl_Finane,
                                                            ms_user.UserName AS UserName_Finance,
                                                            tr_upah_payment.StatusUpahPay AS StatusPay_Finance,
                                                            tr_upah_payment.IdUpahPayment  AS IdPayment_Finance,
                                                            tr_upah_payment.DppTagihan,
                                                            tr_upah_payment.TotalTagihan AS TotalTagihan_Finance,
                                                            tr_upah_payment.TagihanPpn,
                                                            tr_upah_payment.TagihanPph,
                                                            tr_upah_payment.TipePembayaran,
                                                            tr_upah_payment.TotalPotonganCn,
                                                            tr_upah_payment.IdOpnameUpahHd AS IdOpnameHd_Finance,
                                                            tr_upah_payment.NoReffBayar,
                                                            tr_upah_payment.DppRetensi,
                                                            tr_spk_upah_hd.TotalSpk
                                                        FROM
                                                            tr_upah_payment,
                                                            ms_user,
                                                            tr_spk_upah_hd
                                                        WHERE
                                                            tr_upah_payment.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            tr_upah_payment.InputBy = ms_user.UserId AND
                                                            tr_upah_payment.TipePembayaran != 3 AND
                                                            tr_spk_upah_hd.IdSpkUpahHd = tr_upah_payment.IdSpkUpahHd
                                                        ORDER BY
                                                            tr_upah_payment.IdTaskHd
                                                    ");
            $ada_q3 = mysqli_num_rows($q6);

            if ($ada_q3 <= 0) {
                echo '<i class="fa-solid fa-circle-info"></i> Belum ada record pembayaran progress dan uang muka untuk SPK mandor ini';
            } else {
            ?>
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pay Id</th>
                                    <th>Task Id</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Document</th>
                                    <th class="text-right">Amount</th>
                                    <th class="text-right">Progress</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoFinance = 1;
                                $Gt_ResumePayment = 0;
                                $Gt_ProgresPayment = 0;
                                $Gt_ppn = 0;
                                $Gt_pph = 0;
                                $Gt_Cn = 0;
                                $Gt_all = 0;


                                while ($data_q6 = mysqli_fetch_array($q6)) {
                                    $IdTaskHd_Finance = $data_q6['IdTaskHd_Finance'];
                                    $Tgl_Finane = $data_q6['Tgl_Finane'];
                                    $UserName_Finance  = $data_q6['UserName_Finance'];

                                    $DppTagihan = $data_q6['DppTagihan'];
                                    $DppRetensi = $data_q6['DppRetensi'];

                                    $TagihanPpn = $data_q6['TagihanPpn'];
                                    $TagihanPph = $data_q6['TagihanPph'];
                                    $TotalTagihan_Finance = $data_q6['TotalTagihan_Finance'];

                                    $TotalSpkHeader = $data_q6['TotalSpk'];

                                    $IdOpnameHd_Finance = $data_q6['IdOpnameHd_Finance'];

                                    $NoReffBayar  = $data_q6['NoReffBayar'];
                                    $TotalPotonganCn = $data_q6['TotalPotonganCn'];

                                    $PersenProgress_Finance = (($TotalTagihan_Finance + $TotalPotonganCn) / $TotalSpkHeader) * 100;
                                    $Gt_ProgresPayment = $Gt_ProgresPayment + $PersenProgress_Finance;

                                    $StatusPay_Finance = $data_q6['StatusPay_Finance'];
                                    if ($StatusPay_Finance == 'a') {
                                        $StatusPay_Finance_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                    } else if ($StatusPay_Finance == 'b') {
                                        $StatusPay_Finance_Kata = '<i class="fa-solid fa-lock-open text-success"></i>  Wait for approval';
                                    } else if ($StatusPay_Finance == 'c') {
                                        $StatusPay_Finance_Kata = '<i class="fa-solid fa-lock text-purple"></i>   Wait for payment';
                                    } else if ($StatusPay_Finance == 'd') {
                                        //ambil tanggal bayar
                                        $StatusPay_Finance_Kata = '<i class="fa-solid fa-lock text-danger"></i>    Paid';
                                    }

                                    $IdPayment_Finance  = $data_q6['IdPayment_Finance'];



                                    $Gt_ResumePayment = $Gt_ResumePayment + $TotalTagihan_Finance;


                                    $Gt_ppn = $Gt_ppn + $TagihanPpn;
                                    $Gt_pph = $Gt_pph + $TagihanPph;
                                    $Gt_Cn = $Gt_Cn + $TotalPotonganCn;
                                    $Gt_all = $Gt_all + $TotalTagihan_Finance;


                                    $TipePembayaran = $data_q6['TipePembayaran'];
                                    if ($TipePembayaran == 1) {
                                        $TipePembayaran_kata = 'Down Payment';
                                    } else if ($TipePembayaran == 2) {
                                        $TipePembayaran_kata = 'Progress Payment';
                                    } else if ($TipePembayaran == 3) {
                                        $TipePembayaran_kata = 'Kasbon';
                                    } else if ($TipePembayaran == 4) {
                                        $TipePembayaran_kata = 'Retensi';
                                    }

                                    $q4 = mysqli_query($koneksi, "SELECT
                                                                    InvNo,
                                                                    InvDate,
                                                                    InvDueDate
                                                                from
                                                                    tr_finance_invtagihan
                                                                where
                                                                    IdTransaksi = '$IdSpkUpahHd' AND
                                                                    IdTaskHd = '$IdTaskHd_Finance' AND
                                                                    IdSupplier = '$IdMandor'
                                                                    or
                                                                    IdTransaksi = '$IdOpnameHd_Finance' AND
                                                                    IdTaskHd = '$IdTaskHd_Finance' AND
                                                                    IdSupplier = '$IdMandor'
                                                            ");

                                    $data_q4 = mysqli_fetch_assoc($q4);
                                    $InvNo = $data_q4['InvNo'];
                                    $InvDate = $data_q4['InvDate'];
                                    $InvDueDate = $data_q4['InvDueDate'];




                                ?>
                                    <tr>
                                        <td><?php echo $NoFinance; ?></td>
                                        <td><?php echo $IdPayment_Finance; ?></td>
                                        <td><?php echo $IdTaskHd_Finance; ?></td>
                                        <td><?php echo $TipePembayaran_kata; ?></td>
                                        <td>
                                            Input : <?php echo datetoindo($Tgl_Finane); ?><br>
                                            Invoice : <?php echo datetoindo($InvDate); ?><br>
                                            Due : <?php echo datetoindo($InvDueDate); ?>
                                        </td>
                                        <td>
                                            Inv No : <?php echo $InvNo; ?><br>

                                            <?php
                                            if ($StatusPay_Finance == 'd') {

                                                $q3 = mysqli_query($koneksi, "SELECT
                                                                                    tr_ncb_payment.FotoBukti,
                                                                                    tr_ncb_hd.IdMsVoucher
                                                                                FROM	
                                                                                    tr_upah_payment,
                                                                                    tr_ncb_hd,
                                                                                    tr_ncb_payment
                                                                                WHERE	
                                                                                    tr_upah_payment.IdUpahPayment = '$IdPayment_Finance' AND
                                                                                    tr_upah_payment.NoReffBayar = tr_ncb_hd.IdNcbHd AND
                                                                                    tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                                                                ");

                                                $data_q3 = mysqli_fetch_assoc($q3);
                                                $FotoBukti = $data_q3['FotoBukti'];
                                                $IdMsVoucher = $data_q3['IdMsVoucher'];

                                                echo '<a href="UploadFile/Finance/BuktiTransfer/' . $FotoBukti . '" rel="noopener" target="_blank" style="text-decoration: none; color:white">Payment : ' . $IdMsVoucher . ' <i class="fa-solid fa-file-arrow-down text-success"></i></a>';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            DPP : <?php echo number_format(($DppTagihan-$DppRetensi), 2, ',', '.'); ?> <br>
                                            PPN : <?php echo number_format($TagihanPpn, 2, ',', '.'); ?> <br>
                                            PPh : <?php echo number_format($TagihanPph, 2, ',', '.'); ?> <br>

                                            <?php
                                            if ($TipePembayaran == 2 or $TipePembayaran == 4) {
                                                //progress
                                                echo 'CN : ' . number_format(0 - $TotalPotonganCn, 2, ',', '.') . ' <br>';
                                            }
                                            ?>

                                            <b>Total : <?php echo number_format($TotalTagihan_Finance, 2, ',', '.'); ?></b>
                                        </td>
                                        <td class="text-right"><?php echo number_format($PersenProgress_Finance, 2, ',', '.'); ?> % </td>
                                        <td class="text-center"><?php echo $StatusPay_Finance_Kata; ?></td>

                                        <td style="width: 50px;" class="text-center">
                                            <div class="row">
                                                <?php
                                                if ($StatusSpkUpahHd != 'z' and $StatusPay_Finance != 'd') {
                                                    if ($StatusPay_Finance == 'a') {
                                                        if (in_array('83_y', $ValidasiInput)) {
                                                            echo '<a class="btn btn-solid btn-danger btn-xs col-sm-12 form-group" data-toggle="modal" data-target="#Form_DelPay" onclick="DelPay(' . $NoFinance . ');">Delete</a>';
                                                        }
                                                        if (in_array('83_y', $ValidasiPost)) {
                                                            echo '<a class="btn btn-solid bg-fuchsia btn-xs col-sm-12 form-group" data-toggle="modal" data-target="#Form_PostPay" onclick="PostPay(' . $NoFinance . ');">Posting</a>';
                                                        }
                                                    }
                                                    if ($StatusPay_Finance == 'b') {
                                                        if (in_array('83_y', $ValidasiApprove)) {
                                                            echo '<a class="btn btn-solid btn-success btn-xs col-sm-12 form-group" data-toggle="modal" data-target="#Form_ApprovePay" onclick="ApprovePay(' . $NoFinance . ');">Approve</a>';
                                                        }
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdPayment_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $IdPayment_Finance; ?>" hidden readonly>
                                    <input type="text" id="TotalTagihan_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo number_format($TotalTagihan_Finance, 0, ',', '.'); ?>" hidden readonly>
                                    <input type="text" id="TipePembayaran_view-<?php echo $NoFinance; ?>" value="<?php echo $TipePembayaran; ?>" hidden readonly>
                                    <input type="text" id="IdOpnameHd_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $IdOpnameHd_Finance; ?>" hidden readonly>

                                    <input type="text" id="InvNo_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $InvNo; ?>" readonly hidden>

                                <?php
                                    $NoFinance++;
                                }
                                ?>
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="6">RESUME PAYMENT</th>
                                    <th class="text-right"><?php echo number_format($Gt_ResumePayment, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?php echo number_format($Gt_ProgresPayment, 2, ',', '.'); ?> % </th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            <?php
            }

            ?>

            <br>
            <br>

            <!-- kasbon -->
            <quote class="text-danger text-lg"><i>KASBON RECORD</i></quote> <br>
            <?php

            $q6 = mysqli_query($koneksi, "SELECT
                                                            tr_upah_payment.IdTaskHd As IdTaskHd_Finance,
                                                            tr_upah_payment.TglUpahPay AS Tgl_Finane,
                                                            ms_user.UserName AS UserName_Finance,
                                                            tr_upah_payment.StatusUpahPay AS StatusPay_Finance,
                                                            tr_upah_payment.IdUpahPayment  AS IdPayment_Finance,
                                                            tr_upah_payment.DppTagihan,
                                                            tr_upah_payment.TotalTagihan AS TotalTagihan_Finance,
                                                            tr_upah_payment.TagihanPpn,
                                                            tr_upah_payment.TagihanPph,
                                                            tr_upah_payment.TipePembayaran,
                                                            tr_upah_payment.TotalPotonganCn,
                                                            tr_upah_payment.IdOpnameUpahHd AS IdOpnameHd_Finance,
                                                            tr_upah_payment.NoReffBayar
                                                        FROM
                                                            tr_upah_payment,
                                                            ms_user
                                                        WHERE
                                                            tr_upah_payment.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            tr_upah_payment.InputBy = ms_user.UserId AND
                                                            tr_upah_payment.TipePembayaran = 3
                                                        ORDER BY
                                                            tr_upah_payment.IdTaskHd
                                                    ");
            $ada_q3 = mysqli_num_rows($q6);

            if ($ada_q3 <= 0) {
                echo '<i class="fa-solid fa-circle-info"></i> Belum ada record Kasbon untuk SPK mandor ini';
            } else {
            ?>
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-sm table-hover ">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pay Id</th>
                                    <th>Task Id</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Document</th>
                                    <th class="text-right">Amount</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoFinanceKas = 10000;
                                $NoTampil = 1;
                                $Gt_ResumePayment = 0;
                                $Gt_ppn = 0;
                                $Gt_pph = 0;
                                $Gt_Cn = 0;
                                $Gt_all = 0;


                                while ($data_q6 = mysqli_fetch_array($q6)) {
                                    $IdTaskHd_Finance = $data_q6['IdTaskHd_Finance'];
                                    $Tgl_Finane = $data_q6['Tgl_Finane'];
                                    $UserName_Finance  = $data_q6['UserName_Finance'];

                                    $DppTagihan = $data_q6['DppTagihan'];
                                    $TagihanPpn = $data_q6['TagihanPpn'];
                                    $TagihanPph = $data_q6['TagihanPph'];
                                    $TotalTagihan_Finance = $data_q6['TotalTagihan_Finance'];

                                    $NoReffBayar = $data_q6['NoReffBayar'];

                                    $PersenProgress_Finance = ($DppTagihan / $TotalSpk) * 100;

                                    $StatusPay_Finance = $data_q6['StatusPay_Finance'];
                                    if ($StatusPay_Finance == 'a') {
                                        $StatusPay_Finance_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                    } else if ($StatusPay_Finance == 'b') {
                                        $StatusPay_Finance_Kata = '<i class="fa-solid fa-lock-open text-success"></i>  Wait for approval';
                                    } else if ($StatusPay_Finance == 'c') {
                                        $StatusPay_Finance_Kata = '<i class="fa-solid fa-lock text-purple"></i>   Wait for payment';
                                    } else if ($StatusPay_Finance == 'd') {

                                        $StatusPay_Finance_Kata = '<i class="fa-solid fa-lock text-danger"></i> Paid';
                                    }

                                    $IdPayment_Finance  = $data_q6['IdPayment_Finance'];

                                    $TotalPotonganCn = $data_q6['TotalPotonganCn'];

                                    $Gt_ResumePayment = $Gt_ResumePayment + $DppTagihan;
                                    $Gt_ProgresPayment = ($Gt_ResumePayment / $TotalSpk) * 100;

                                    $Gt_ppn = $Gt_ppn + $TagihanPpn;
                                    $Gt_pph = $Gt_pph + $TagihanPph;
                                    $Gt_Cn = $Gt_Cn + $TotalPotonganCn;
                                    $Gt_all = $Gt_all + $TotalTagihan_Finance;


                                    $TipePembayaran = $data_q6['TipePembayaran'];
                                    if ($TipePembayaran == 1) {
                                        $TipePembayaran_kata = 'Down Payment';
                                    } else if ($TipePembayaran == 2) {
                                        $TipePembayaran_kata = 'Progress Payment';
                                    } else if ($TipePembayaran == 3) {
                                        $TipePembayaran_kata = 'Kasbon';
                                    }

                                    $IdOpnameHd_Finance = $data_q6['IdOpnameHd_Finance'];

                                    $q4 = mysqli_query($koneksi, "SELECT
                                                                    InvNo,
                                                                    InvDate,
                                                                    InvDueDate
                                                                from
                                                                    tr_finance_invtagihan
                                                                where
                                                                    IdTransaksi = '$IdSpkUpahHd' AND
                                                                    IdTaskHd = '$IdTaskHd_Finance' AND
                                                                    IdSupplier = '$IdMandor'
                                                                    or
                                                                    IdTransaksi = '$IdOpnameHd_Finance' AND
                                                                    IdTaskHd = '$IdTaskHd_Finance' AND
                                                                    IdSupplier = '$IdMandor'
                                                            ");

                                    $data_q4 = mysqli_fetch_assoc($q4);
                                    $InvNo = $data_q4['InvNo'];
                                    $InvDate = $data_q4['InvDate'];
                                    $InvDueDate = $data_q4['InvDueDate'];

                                ?>
                                    <tr>
                                        <td><?php echo $NoTampil; ?></td>
                                        <td><?php echo $IdPayment_Finance; ?></td>
                                        <td><?php echo $IdTaskHd_Finance; ?></td>
                                        <td><?php echo $TipePembayaran_kata; ?><br></td>
                                        <td>
                                            Input : <?php echo datetoindo($Tgl_Finane); ?><br>
                                            Invoice : <?php echo datetoindo($InvDate); ?><br>
                                            Due : <?php echo datetoindo($InvDueDate); ?><br>
                                        </td>
                                        <td>
                                            Inv No : <?php echo $InvNo; ?><br>

                                            <?php
                                            if ($StatusPay_Finance == 'd') {

                                                $q3 = mysqli_query($koneksi, "SELECT
                                                                                    tr_ncb_payment.FotoBukti,
                                                                                    tr_ncb_hd.IdMsVoucher
                                                                                FROM	
                                                                                    tr_upah_payment,
                                                                                    tr_ncb_hd,
                                                                                    tr_ncb_payment
                                                                                WHERE	
                                                                                    tr_upah_payment.IdUpahPayment = '$IdPayment_Finance' AND
                                                                                    tr_upah_payment.NoReffBayar = tr_ncb_hd.IdNcbHd AND
                                                                                    tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                                                                ");

                                                $data_q3 = mysqli_fetch_assoc($q3);
                                                $FotoBukti = $data_q3['FotoBukti'];
                                                $IdMsVoucher = $data_q3['IdMsVoucher'];

                                                echo '<a href="UploadFile/Finance/BuktiTransfer/' . $FotoBukti . '" rel="noopener" target="_blank" style="text-decoration: none; color:white">Payment : ' . $IdMsVoucher . ' <i class="fa-solid fa-file-arrow-down text-success"></i></a>';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            DPP : <?php echo number_format($DppTagihan, 2, ',', '.'); ?> <br>
                                            PPN : <?php echo number_format($TagihanPpn, 2, ',', '.'); ?> <br>
                                            PPh : <?php echo number_format($TagihanPph, 2, ',', '.'); ?> <br>
                                            <b>Total : <?php echo number_format($TotalTagihan_Finance, 2, ',', '.'); ?></b>
                                        </td>
                                        <td class="text-center"><?php echo $StatusPay_Finance_Kata; ?></td>
                                        <td style="width: 50px;" class="text-center">
                                            <div class="row">
                                                <?php
                                                if ($AsalTransaksi == 'Finance' and $StatusSpkUpahHd != 'z' and $StatusPay_Finance != 'd') {
                                                    if ($StatusPay_Finance == 'a') {
                                                        if (in_array('83_y', $ValidasiInput)) {
                                                            echo '<a class="btn btn-solid btn-danger btn-xs col-sm-12 form-group" data-toggle="modal" data-target="#Form_DelPay" onclick="DelPay(' . $NoFinanceKas . ');">Delete</a>';
                                                        }
                                                        if (in_array('83_y', $ValidasiPost)) {

                                                            echo  '<a class="btn btn-solid bg-fuchsia btn-xs col-sm form-group" data-toggle="modal" data-target="#Form_PostPay" onclick="PostPay(' . $NoFinanceKas . ');">Posting</a>';
                                                        }
                                                    }
                                                    if ($StatusPay_Finance == 'b') {
                                                        if (in_array('83_y', $ValidasiApprove)) {

                                                            echo '<a class="btn btn-solid btn-success btn-xs col-sm form-group" data-toggle="modal" data-target="#Form_ApprovePay" onclick="ApprovePay(' . $NoFinanceKas . ');">Approve</a>';
                                                        }
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdPayment_Finance_view-<?php echo $NoFinanceKas; ?>" value="<?php echo $IdPayment_Finance; ?>" hidden>
                                    <input type="text" id="TotalTagihan_Finance_view-<?php echo $NoFinanceKas; ?>" value="<?php echo number_format($TotalTagihan_Finance, 0, ',', '.'); ?>" hidden>
                                    <input type="text" id="TipePembayaran_view-<?php echo $NoFinanceKas; ?>" value="<?php echo $TipePembayaran; ?>" hidden>

                                    <input type="text" id="InvNo_Finance_view-<?php echo $NoFinanceKas; ?>" value="<?php echo $InvNo; ?>" readonly hidden>

                                <?php
                                    $NoFinanceKas++;
                                    $NoTampil++;
                                }
                                ?>
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="6" class="">
                                        TOTAL KASBON
                                    </th>
                                    <th class="text-right">
                                        <?php echo number_format($Gt_all, 0, ',', '.'); ?>
                                    </th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            <?php
            }

            ?>
        <?php
        } else {
            echo 'Sorry, You do not have access to view this menu';
        }
        ?>
    </div>
</div>

<!-- add payment -->
<script>
    function AddPay() {
        $("#PesanError_AddPay, #BtnReset_AddPay, #Loading_AddPay, #DetailPay_Div").hide();
        $("#ModalTitle_AddPay").html("Add Payment");
        $('#Form_AddPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkUpahHd_FormAddPay").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProjectDefault_FormAddPay").val(NmProject_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddPay").val(IdTaskHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormAddPay").val(AsalTransaksi_view).attr("readonly", "readonly");

        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormAddPay").val(TelegramNotif_view).attr("readonly", "readonly");

        var IdMandor_view = $("#IdMandor_view").val();
        $("#IdMandor_FormAddPay").val(IdMandor_view).attr("readonly", "readonly");

    }
</script>

<!-- Delete payment -->
<script>
    function DelPay(NoFinance) {
        $("#PesanError_DelPay, #BtnReset_DelPay, #Loading_DelPay").hide();
        $("#ModalTitle_DelPay").html("Delete Payment");
        $('#Form_DelPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkUpahHd_FormDelPay").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormDelPay").val(IdTaskHd_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormDelPay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPayment_Finance_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormDelPay").val(IdPayment_Finance_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormDelPay").val(AsalTransaksi_view).attr("readonly", "readonly");

        var TipePembayaran_view = $("#TipePembayaran_view-" + NoFinance).val();
        $("#TipePembayaran_FormDelPay").val(TipePembayaran_view).attr("readonly", "readonly");

        var IdOpnameHd_Finance_view = $("#IdOpnameHd_Finance_view-" + NoFinance).val();
        $("#IdOpnameHd_Finance_FormDelPay").val(IdOpnameHd_Finance_view).attr("readonly", "readonly");

        var IdMandor_view = $("#IdMandor_view").val();
        $("#IdMandor_FormDelPay").val(IdMandor_view).attr("readonly", "readonly");


    }
</script>

<!-- post payment -->
<script>
    function PostPay(NoFinance) {
        $("#PesanError_PostPay, #BtnReset_PostPay, #Loading_PostPay").hide();
        $("#ModalTitle_PostPay").html("Posting Payment");
        $('#Form_PostPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkUpahHd_FormPostPay").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPostPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormPostPay").val(IdTaskHd_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormPostPay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPayment_Finance_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormPostPay").val(IdPayment_Finance_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormPostPay").val(AsalTransaksi_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProjectDefault_FormPostPay").val(NmProject_view).attr("readonly", "readonly");

        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormPostPay").val(TelegramNotif_view).attr("readonly", "readonly");


        var InvNo_Finance_view = $("#InvNo_Finance_view-" + NoFinance).val();
        $("#InvNo_FormPostPay").val(InvNo_Finance_view).attr("readonly", "readonly");



    }
</script>

<!-- Approve payment -->
<script>
    function ApprovePay(NoFinance) {
        $("#PesanError_ApprovePay, #BtnReset_ApprovePay, #Loading_ApprovePay").hide();
        $("#ModalTitle_ApprovePay").html("Approve Payment");
        $('#Form_ApprovePay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkUpahHd_FormApprovePay").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormApprovePay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormApprovePay").val(IdTaskHd_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormApprovePay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPayment_Finance_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormApprovePay").val(IdPayment_Finance_view).attr("readonly", "readonly");

        var IdMandor_view = $("#IdMandor_view").val();
        $("#IdMandor_FormApprovePay").val(IdMandor_view).attr("readonly", "readonly");

        //keperluan norif
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormApprovePay").val(TelegramNotif_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProjectDefault_FormApprovePay").val(NmProject_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormApprovePay").val(AsalTransaksi_view).attr("readonly", "readonly");

        var InvNo_Finance_view = $("#InvNo_Finance_view-" + NoFinance).val();
        $("#InvNo_FormApprovePay").val(InvNo_Finance_view).attr("readonly", "readonly");

        var TipePembayaran_view = $("#TipePembayaran_view-" + NoFinance).val();
        $("#TipePembayaran_FormApprovePay").val(TipePembayaran_view).attr("readonly", "readonly");





    }
</script>

<!-- Prossess payment -->
<script>
    function ProsesPay(NoFinance) {
        $("#PesanError_ProsesPay, #BtnReset_ProsesPay, #Loading_ProsesPay, #Detail_Sps_div").hide();
        $("#ModalTitle_ProsesPay").html("Process Payment");
        $('#Form_ProsesPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkUpahHd_FormSps").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormSps").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormSps").val(IdTaskHd_view).attr("readonly", "readonly");

        var IdOpnameHd_Finance_view = $("#IdOpnameHd_Finance_view-" + NoFinance).val();
        $("#IdOpnameHd_FormSps").val(IdOpnameHd_Finance_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormSps").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPayment_Finance_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormSps").val(IdPayment_Finance_view).attr("readonly", "readonly");

        var IdMandor_view = $("#IdMandor_view").val();
        $("#IdLawanTrans_FormSps").val(IdMandor_view).attr("readonly", "readonly");

        var NmMandor_view = $("#NmMandor_view").val();
        $("#NmMandor_FormSps").val(NmMandor_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormSps").val(NmProject_view).attr("readonly", "readonly");

        var TypeTrans_view = $("#TypeTrans_view").val();
        $("#TypeTrans_FormSps").val(TypeTrans_view).attr("readonly", "readonly");


        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormSps").val(AsalTransaksi_view).attr("readonly", "readonly");

        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormSps").val(TelegramNotif_view).attr("readonly", "readonly");
    }
</script>