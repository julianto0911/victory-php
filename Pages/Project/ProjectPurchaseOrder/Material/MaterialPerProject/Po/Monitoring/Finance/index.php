<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <h3 class="card-title text-sm mb-0">Finance</h3>
                <div class="card-tools ml-auto d-flex align-items-center">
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
                <!--- DP Allocation -->
                <?php
                $q8 = mysqli_query($koneksi, "SELECT
                                                    tr_material_payment.IdMaterialPayment AS IdMaterialPayment_DpOffset,
                                                    tr_material_payment.TotalTagihan AS Pembayaran_DpOffset
                                                FROM
                                                    tr_material_payment
                                                WHERE
                                                    tr_material_payment.IdPoHd = '$IdPoHd' AND
                                                    tr_material_payment.TypePayment = '2' AND
                                                    tr_material_payment.StatusMaterialPay = 'd' AND
                                                    tr_material_payment.DpOffset = 'Y'
                                            ");
                $Ada_DpOffset = mysqli_num_rows($q8);

                if ($Ada_DpOffset > 0) {
                ?>

                    <div class="row">
                        <div class="col-sm">
                            <div class="callout callout-info">


                                <div style="display: flex; justify-content: space-between;">
                                    <div style="width: 45%;">
                                        <h6>Downpayment</h6>
                                        <table class="table table-sm table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Pay ID</th>
                                                    <th class="text-right">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $Gt_Jumlah_DpOffset = 0;
                                                while ($data_q8 = mysqli_fetch_assoc($q8)) {
                                                    $IdMaterialPayment_DpOffset = $data_q8['IdMaterialPayment_DpOffset'];
                                                    $Pembayaran_DpOffset = $data_q8['Pembayaran_DpOffset'];

                                                    $Gt_Jumlah_DpOffset = $Gt_Jumlah_DpOffset + $Pembayaran_DpOffset;
                                                ?>
                                                    <tr>
                                                        <td><?php echo $IdMaterialPayment_DpOffset; ?></td>
                                                        <td class="text-right"><?php echo number_format($Pembayaran_DpOffset, 2); ?></td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                            <tbody>
                                                <tr>
                                                    <th>TOTAL</th>
                                                    <th class="text-right"><?php echo number_format($Gt_Jumlah_DpOffset, 2); ?></th>
                                                </tr>
                                            </tbody>

                                        </table>
                                    </div>


                                    <div style="width: 45%;">
                                        <h6>Allocation</h6>
                                        <table class="table table-sm table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Pay ID</th>
                                                    <th class="text-right">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                //ambil pembayran
                                                $Gt_Jumlah_AloDp = 0;
                                                $q9 = mysqli_query($koneksi, "SELECT
                                                                                    tr_dpoffset.IdPayment AS IdPayment_AloDp,
                                                                                    tr_dpoffset.Amount AS Jumlah_AloDp
                                                                                FROM
                                                                                    tr_dpoffset
                                                                                WHERE
                                                                                    tr_dpoffset.IdTransaksi = '$IdPoHd'
                                                                            ");

                                                while ($data_q9 = mysqli_fetch_assoc($q9)) {
                                                    $IdPayment_AloDp  = $data_q9['IdPayment_AloDp'];
                                                    $Jumlah_AloDp = $data_q9['Jumlah_AloDp'];

                                                    echo '
                                                            <tr>
                                                                <td>' . $IdPayment_AloDp . '</td>
                                                                <td  class="text-right">' . number_format($Jumlah_AloDp, 2) . '</td>
                                                            </tr>
                                                        ';

                                                    $Gt_Jumlah_AloDp = $Gt_Jumlah_AloDp + $Jumlah_AloDp;
                                                }

                                                ?>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th>TOTAL</th>
                                                    <th class="text-right"><?php echo number_format($Gt_Jumlah_AloDp, 2); ?></th>
                                                </tr>
                                            </tfoot>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>


                <?php
                if (in_array('58_y', $ValidasiAccess)) {
                ?>

                    <div class="row">
                        <div class="col-sm">
                            <?php
                            if ($StatusPoHd != 'f' and $AsalTransaksi == 'Finance' and $StatusPoHd != 'y') {
                                if (in_array('58_y', $ValidasiInput)) {
                                    echo '<a data-toggle="modal" data-target="#Form_AddPay" onclick="AddPay();" class="btn btn-warning btn-xs">New Matching</a>';
                                } else {
                                    echo '<a class="btn btn-warning btn-xs disabled">New Matching</a>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <div class="col-sm">
                            <?php
                            $q6 = mysqli_query($koneksi, "SELECT
                                                                tr_material_payment.IdTaskHd As IdTaskHd_Finance,
                                                                tr_material_payment.TglMaterialPay AS Tgl_Finane,
                                                                ms_user.UserName AS UserName_Finance,
                                                                tr_material_payment.StatusMaterialPay AS StatusSubPay_Finance,
                                                                tr_material_payment.IdMaterialPayment  AS IdPoHd_Finance,
                                                                tr_material_payment.TotalTagihan AS TotalTagihan_Finance,
                                                                tr_material_payment.TypePayment AS TypePayment_Finance,
                                                                tr_material_payment.TotalDpp AS TotalDpp_Finance,
                                                                tr_material_payment.TotalPpn AS TotalPpn_Finance,
                                                                tr_material_payment.TotalPph AS TotalPph_Finance,
                                                                tr_material_payment.NoReffBayar AS NoReffBayar_Finance,
                                                                tr_material_payment.Misc AS Misc_Finance,
                                                                tr_material_payment.DppNilaiLain AS DppLain_Finance,
                                                                tr_material_payment.DppCost AS DppCost_Finance,
                                                                tr_material_payment.IdPaymentInduk AS IdPaymentInduk_Finance,
                                                                tr_material_payment.DpOffset AS DpOffset_Finance,
                                                                tr_material_payment.NilaiDpOffset  AS NilaiDpOffset_Finance,
                                                                tr_material_payment.NilaiRefund AS NilaiRefund_Finance
                                                            FROM
                                                                tr_material_payment,
                                                                ms_user
                                                            WHERE
                                                                tr_material_payment.IdPoHd = '" . $IdPoHd . "' AND
                                                                tr_material_payment.InputBy = ms_user.UserId 
                                                            ORDER BY
                                                                tr_material_payment.IdMaterialPayment
                                                            ");
                            $ada_q6 = mysqli_num_rows($q6);

                            if ($ada_q6 <= 0) {
                                echo '<i class="fa-solid fa-circle-info"></i> No finance records for this transaction';
                            } else {
                            ?>
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pay ID</th>
                                            <th>Task ID</th>
                                            <th>Type</th>
                                            <th>Date</th>
                                            <th>Document</th>
                                            <th class="text-right">Amount</th>
                                            <th class="text-right">Progress</th>
                                            <th class="text-center">Status</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $NoFinance = 1;
                                        $Gt_ResumePayment = 0;
                                        $Gt_dpp = 0;
                                        $Gt_ppn = 0;
                                        $Gt_pph = 0;

                                        $Gt_Persen_Progress = 0;


                                        while ($data_q6 = mysqli_fetch_array($q6)) {
                                            $IdTaskHd_Finance = $data_q6['IdTaskHd_Finance'];
                                            $Tgl_Finane = $data_q6['Tgl_Finane'];

                                            $UserName_Finance  = $data_q6['UserName_Finance'];

                                            $Misc_Finance = $data_q6['Misc_Finance'];
                                            $DppCost_Finance = $data_q6['DppCost_Finance'];

                                            $NilaiDpOffset_Finance = $data_q6['NilaiDpOffset_Finance'];
                                            
                                            $NilaiRefund_Finance = abs($data_q6['NilaiRefund_Finance']);

                                            $TypePayment_Finance = $data_q6['TypePayment_Finance'];
                                            $DpOffset_Finance = $data_q6['DpOffset_Finance'];
                                            if ($TypePayment_Finance == 1) {
                                                $TypePaymentKata = 'Single Payment';
                                            } else if ($TypePayment_Finance == 2) {
                                                if ($DpOffset_Finance == 'N') {
                                                    $TypePaymentKata = 'Dp To Vendor';
                                                } else if ($DpOffset_Finance == 'Y') {
                                                    $TypePaymentKata = 'Dp (OFFSET)';
                                                }
                                            } else if ($TypePayment_Finance == 3) {
                                                $TypePaymentKata = 'Dp To Vendor';
                                            } else if ($TypePayment_Finance == 4) {
                                                $TypePaymentKata = '<i class="text-danger">Return</i>';
                                            } else if ($TypePayment_Finance == 5) {
                                                $TypePaymentKata = '<i class="text-danger">DP vendor Return</i>';
                                            } else if ($TypePayment_Finance == 100) {
                                                $TypePaymentKata = 'Invoice Matching';
                                            }

                                            //echo '$TypePayment_Finance = '.$TypePayment_Finance.'<br>';

                                            if ($TypePayment_Finance != '5') {
                                                $TotalDpp_Finance = $data_q6['TotalDpp_Finance'];
                                                $TotalPpn_Finance = $data_q6['TotalPpn_Finance'];
                                                $TotalPph_Finance = $data_q6['TotalPph_Finance'];
                                                $TotalTagihan_Finance = $data_q6['TotalTagihan_Finance']+$NilaiRefund_Finance;
                                            } else {
                                                $TotalDpp_Finance = 0 - $data_q6['TotalDpp_Finance'];
                                                $TotalPpn_Finance = 0 - $data_q6['TotalPpn_Finance'];
                                                $TotalPph_Finance = 0 - $data_q6['TotalPph_Finance'];
                                                $TotalTagihan_Finance = 0 - $data_q6['TotalTagihan_Finance']+$NilaiRefund_Finance;
                                            }

                                            $DppNilaiLain_Finance = $data_q6['DppLain_Finance'];
                                            $IdPaymentInduk_Finance = $data_q6['IdPaymentInduk_Finance'];

                                            $StatusSubPay_Finance = $data_q6['StatusSubPay_Finance'];
                                            $NoReffBayar_Finance = $data_q6['NoReffBayar_Finance'];

                                            if ($StatusSubPay_Finance == 'a') {
                                                $StatusSubPay_Finance_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                            } else if ($StatusSubPay_Finance == 'b') {
                                                $StatusSubPay_Finance_Kata = '<i class="fa-solid fa-lock-open text-warning"></i> Wait for Approval';
                                            } else if ($StatusSubPay_Finance == 'c') {
                                                $StatusSubPay_Finance_Kata = '<i class="fa-solid fa-lock-open text-purple"></i> Wait for payment';
                                            } else if ($StatusSubPay_Finance == 'd') {
                                                if ($TypePayment_Finance == 100) {
                                                    $StatusSubPay_Finance_Kata = '<i class="fa-solid fa-lock text-danger"></i> Matching Completed';
                                                } else {
                                                    $StatusSubPay_Finance_Kata = '<i class="fa-solid fa-lock text-danger"></i> Paid';
                                                }
                                            } else if ($StatusSubPay_Finance == 'e') {
                                                $StatusSubPay_Finance_Kata = '<i class="fa-solid fa-lock text-danger"></i> Matching Completed';
                                            } else if ($StatusSubPay_Finance == 'v') {
                                                $StatusSubPay_Finance_Kata = '<i class="fa-solid fa-ban text-danger"></i> Void';
                                            }

                                            $IdPoHd_Finance  = $data_q6['IdPoHd_Finance'];


                                            if ($Gt_ProgresPayment_cek != '') {
                                                $Gt_ProgresPayment  = $Gt_ProgresPayment_cek;
                                            } else {
                                                $Gt_ProgresPayment  = 0;
                                            }

                                            if ($TypePayment_Finance != 100) {
                                                if ($StatusSubPay_Finance != 'v') {
                                                    $PersenProgress_Finance = ($TotalTagihan_Finance / $GrandTotalpoHd) * 100;
                                                } else {
                                                    $PersenProgress_Finance = 0;
                                                }
                                            } else {
                                                $PersenProgress_Finance = 0;
                                            }


                                            if ($TypePayment_Finance != 100) {
                                                if ($StatusSubPay_Finance == 'v') {
                                                    $Gt_ResumePayment = $Gt_ResumePayment + 0;
                                                } else {
                                                    $Gt_ResumePayment = $Gt_ResumePayment + $TotalTagihan_Finance;
                                                }
                                            } else {
                                                $Gt_ResumePayment = $Gt_ResumePayment + 0;
                                            }

                                            $Gt_ProgresPayment = ($Gt_ResumePayment / $GrandTotalpoHd) * 100;

                                            $Gt_Persen_Progress = $Gt_Persen_Progress + $PersenProgress_Finance;

                                            if ($TypePayment_Finance != 5) {
                                                //mengambil invocei date
                                                $q7 = mysqli_query($koneksi, "SELECT
                                                                                tr_finance_invtagihan.InvDate,
                                                                                tr_finance_invtagihan.InvNo,
                                                                                tr_finance_invtagihan.PaidDate,
                                                                                tr_finance_invtagihan.IdFinInvTag,
                                                                                tr_finance_invtagihan.InvDueDate,
                                                                                tr_finance_invtagihan.PaySchDate
                                                                            FROM
                                                                                tr_finance_invtagihan
                                                                            WHERE
                                                                                tr_finance_invtagihan.IdTransaksi = '" . $IdPoHd . "' AND
                                                                                tr_finance_invtagihan.TotalInv = '" . $TotalTagihan_Finance . "' AND
                                                                                tr_finance_invtagihan.IdSupplier = '" . $IdSupplier . "' AND
                                                                                tr_finance_invtagihan.IdProject = '" . $IdProjectDefault . "' AND
                                                                                tr_finance_invtagihan.IdTaskHd = '" . $IdTaskHd_Finance . "' 
                                                                        ");
                                            }
                                            $data_q7 = mysqli_fetch_assoc($q7);
                                            $InvDate = $data_q7['InvDate'];
                                            $InvNo = $data_q7['InvNo'];
                                            $PaidDate = $data_q7['PaidDate'];
                                            $IdFinInvTag = $data_q7['IdFinInvTag'];
                                            $InvDueDate = $data_q7['InvDueDate'];
                                            $PaySchDate = $data_q7['PaySchDate'];




                                        ?>
                                            <tr>
                                                <td><?php echo $NoFinance; ?></td>
                                                <td><?php echo $IdPoHd_Finance; ?></td>
                                                <td><?php echo $IdTaskHd_Finance; ?></td>
                                                <td><?php echo $TypePaymentKata; ?></td>
                                                <td>
                                                    <?php
                                                    //echo $TypePayment_Finance.'<br>';
                                                    //echo $StatusSubPay_Finance.'<br>';
                                                    if ($TypePayment_Finance == 100) {
                                                        echo 'Matching Date: ' . DateTigaDigit($Tgl_Finane) . '<br>';
                                                    } else {
                                                        echo 'Input Date: ' . DateTigaDigit($Tgl_Finane) . '<br>';
                                                    }

                                                    if ($TypePayment_Finance != '5' and $TypePayment_Finance != '100') {
                                                    ?>
                                                        Inv Date: <?php echo DateTigaDigit($InvDate); ?><br>
                                                        Inv Duedate : <?php echo DateTigaDigit($InvDueDate); ?><br>
                                                        Payment Schedule : <?php echo DateTigaDigit($PaySchDate); ?><br>
                                                    <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if ($TypePayment_Finance == 5) {
                                                        echo 'Payment : ' . $NoReffBayar_Finance;
                                                    } else {
                                                        if ($TypePayment_Finance == 100) {
                                                            $q000 = mysqli_query($koneksi, "SELECT
                                                                                                    tr_finance_invtagihan.InvDate AS InvDate_100,
                                                                                                    tr_finance_invtagihan.InvNo AS InvNo_100
                                                                                                FROM
                                                                                                    tr_finance_invtagihan
                                                                                                WHERE
                                                                                                    tr_finance_invtagihan.IdTransaksi = '" . $IdPoHd . "' AND
                                                                                                    tr_finance_invtagihan.TotalInv = '" . $TotalTagihan_Finance . "' AND
                                                                                                    tr_finance_invtagihan.IdSupplier = '" . $IdSupplier . "' AND
                                                                                                    tr_finance_invtagihan.IdProject = '" . $IdProjectDefault . "' AND
                                                                                                    tr_finance_invtagihan.IdTaskHd = '" . $IdTaskHd_Finance . "' AND
                                                                                                    tr_finance_invtagihan.StatusFinInvTag = 'y'
                                                                                            ");
                                                            $data_q000 = mysqli_fetch_assoc($q000);
                                                            $InvDate_100 = $data_q000['InvDate_100'];
                                                            $InvNo = $data_q000['InvNo_100'];

                                                            echo 'Invoice No : ' . $InvNo . '<br>';
                                                            echo 'Invoice Date : ' . DateTigaDigit($InvDate_100) . '<br>';
                                                        } else {
                                                            echo 'Invoice No : ' . $InvNo . '<br>';
                                                            echo 'Payment Doc : ' . $NoReffBayar_Finance . '<br>';

                                                            if ($StatusSubPay_Finance == 'd') {
                                                                /*
                                                                $q3 = mysqli_query($koneksi, "SELECT
                                                                                                    tr_ncb_payment.FotoBukti,
                                                                                                    tr_ncb_hd.IdMsVoucher
                                                                                                FROM
                                                                                                    tr_finance_invtagihan,
                                                                                                    tr_ncb_dt,
                                                                                                    tr_ncb_payment,
                                                                                                    tr_ncb_hd,
                                                                                                    tr_material_payment
                                                                                                WHERE
                                                                                                    tr_material_payment.IdMaterialPayment = '$IdPoHd_Finance' AND
                                                                                                    tr_finance_invtagihan.IdFinInvTag = tr_ncb_dt.NoDetailTrans AND
                                                                                                    tr_ncb_payment.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                                                                    tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                                                                    tr_material_payment.IdPoHd = tr_finance_invtagihan.IdTransaksi AND
                                                                                                    tr_finance_invtagihan.InvNo = '$InvNo'
                                                                                            ");
                                                                */
                                                                $q3 = mysqli_query($koneksi, "SELECT
                                                                                                    tr_ncb_payment.FotoBukti,
                                                                                                    tr_ncb_hd.IdMsVoucher
                                                                                                FROM
                                                                                                    tr_ncb_payment
                                                                                                    JOIN tr_ncb_hd ON tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                                                                                WHERE
                                                                                                    tr_ncb_hd.IdNcbHd = '$NoReffBayar_Finance' 
                                                                                            ");


                                                                $data_q3 = mysqli_fetch_assoc($q3);
                                                                $FotoBukti = $data_q3['FotoBukti'];
                                                                $IdMsVoucher  = $data_q3['IdMsVoucher'];

                                                                echo '<a href="UploadFile/Finance/BuktiTransfer/' . $FotoBukti . '" rel="noopener" target="_blank">' . $IdMsVoucher . '</a>';
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </td>
                                                <td class="text-right">
                                                    <?php
                                                    if ($TypePayment_Finance != 2) {
                                                        echo 'Dpp Full Items : ' . fmtQty2($TotalDpp_Finance) . '<br>';
                                                        echo 'Dpp Full Cost : ' . fmtQty2($DppCost_Finance) . '<br>';
                                                        echo $KetPpn . ' : ' . fmtQty2($TotalPpn_Finance) . '<br>';
                                                        echo $KetPph . ' : ' . fmtQty2($TotalPph_Finance) . '<br>';
                                                        echo 'Misc : ' . fmtQty2($Misc_Finance) . '<br>';
                                                        echo 'DP Allocated : ' . fmtQty2($NilaiDpOffset_Finance) . '<br>';
                                                        echo 'Refund : ' . fmtQty2($NilaiRefund_Finance) . '<br>';
                                                    }
                                                    ?>
                                                    Totals : <?php echo fmtQty2($TotalTagihan_Finance); ?>
                                                </td>

                                                <td class="text-right">
                                                    <?php
                                                    if ($TypePayment_Finance != 100) {
                                                        echo fmtQty2($PersenProgress_Finance) . '<br>';
                                                    }
                                                    ?>
                                                </td>

                                                <td class="text-center">
                                                    <?php
                                                    echo $StatusSubPay_Finance_Kata;

                                                    if ($TypePayment_Finance == 100) {
                                                        echo '<br>From Pay ID : ' . $IdPaymentInduk_Finance;
                                                    }
                                                    ?>
                                                </td>
                                                <td style="width: 3%;" class="text-right">
                                                    <?php
                                                    if ($StatusSubPay_Finance == 'a') {
                                                        if (in_array('58_y', $ValidasiInput)) {
                                                            echo '<a class="btn btn-danger btn-xs col-sm mb-2" data-toggle="modal" data-target="#Form_DelPay" onclick="DelPay(' . $NoFinance . ')" title="Delete"><i class="fa-solid fa-trash-can"></i></a>';
                                                        }

                                                        if (in_array('58_y', $ValidasiPost)) {
                                                            echo '<a class="btn bg-fuchsia btn-xs col-sm mb-2" data-toggle="modal" data-target="#Form_PostPay" onclick="PostPay(' . $NoFinance . ')"  title="Posting"><i class="fa-solid fa-p"></i></a>';
                                                        }
                                                    } else  if ($StatusSubPay_Finance == 'b') {
                                                        if (in_array('58_y', $ValidasiApprove)) {
                                                            echo '<a class="btn btn-success btn-xs col-sm mb-2" data-toggle="modal" data-target="#Form_ApprovePay" onclick="ApprovePay(' . $NoFinance . ')" title="Approve"><i class="fa-solid fa-a"></i></a>';
                                                        }
                                                    }


                                                    //MATCHING
                                                    if ($TypePayment_Finance == 2 or $TypePayment_Finance == 3) {
                                                        if ($StatusSubPay_Finance == 'd' and $StatusPoHd != 'r' and $DpOffset_Finance == 'N') {
                                                            if (in_array('58_y', $ValidasiInput)) {
                                                                echo '<a data-toggle="modal" data-target="#Form_Matching" onclick="Matching(' . $NoFinance . ');" class="btn btn-warning btn-xs col-sm mb-2"  title="Matching DP"><i class="fa-solid fa-rotate"></i></a>';
                                                            }
                                                        }
                                                    }

                                                    //echo 'StatusSubPay_Finance = ' . $StatusSubPay_Finance . '<br>';
                                                    //echo 'TypePayment_Finance = ' . $TypePayment_Finance . '<br>';

                                                    //VOID MATCHIBG
                                                    if ($TypePayment_Finance == 100) {
                                                        if ($StatusSubPay_Finance == 'd') {
                                                            if (in_array('58_y', $ValidasiApprove)) {
                                                                echo '<a data-toggle="modal" data-target="#Form_VoidMatching" onclick="VoidMatching(' . $NoFinance . ');" class="btn btn-danger btn-xs col-sm mb-2" title="Void"><i class="fa-solid fa-gear"></i></a>';
                                                            }
                                                        }
                                                    } else {
                                                        if ($StatusSubPay_Finance == 'd' or $StatusSubPay_Finance == 'c') {
                                                            if (in_array('58_y', $ValidasiApprove)) {
                                                                echo '<a data-toggle="modal" data-target="#Form_VoidPayment" onclick="VoidPayment(' . $NoFinance . ');" class="btn btn-danger btn-xs col-sm mb-2" title="Void"><i class="fa-solid fa-gear"></i></a>';
                                                            }
                                                        }
                                                    }



                                                    //echo 'TypePayment_Finance = ' . $TypePayment_Finance . '<br>';
                                                    //echo 'StatusSubPay_Finance = ' . $StatusSubPay_Finance . '<br>';


                                                    ?>
                                                </td>
                                            </tr>

                                            <input type="text" id="IdPoHd_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $IdPoHd_Finance; ?>" readonly hidden>
                                            <input type="text" id="TotalTagihan_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo number_format($TotalTagihan_Finance, 0, ',', '.'); ?>" hidden readonly>
                                            <input type="text" id="IdTaskHd_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $IdTaskHd_Finance; ?>" hidden readonly>

                                            <input type="text" id="TypePayment_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $TypePayment_Finance; ?>" readonly hidden>
                                            <input type="text" id="InvDate_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $InvDate; ?>" readonly hidden>
                                            <input type="text" id="InvNo_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $InvNo; ?>" readonly hidden>
                                            <input type="number" id="IdFinInvTag_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $IdFinInvTag; ?>" readonly hidden>

                                            <input type="number" id="TotalPpn_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $TotalPpn_Finance; ?>" readonly hidden>
                                            <input type="number" id="TotalPph_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $TotalPph_Finance; ?>" readonly hidden>
                                            <input type="number" id="DppCost_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $DppCost_Finance; ?>" readonly hidden>
                                            <input type="number" id="TotalDpp_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $TotalDpp_Finance; ?>" readonly hidden>
                                            <input type="number" id="Misc_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $Misc_Finance; ?>" readonly hidden>
                                        <?php
                                            $NoFinance++;
                                        }
                                        ?>
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th colspan="6" class="">
                                                RESUME PAYMENT
                                            </th>
                                            <th class="text-right">
                                                <?php echo fmtQty2($Gt_ResumePayment); ?>
                                            </th>
                                            <th class="text-right">
                                                <?php echo fmtQty2($Gt_Persen_Progress); ?> %
                                            </th>

                                            <th colspan="3"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                <?php
                } else {
                    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                }
                ?>
            </div>
        </div>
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
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormAddPay").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddPay").val(IdTaskHd_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormAddPay").val(NmSupplier_view).attr("readonly", "readonly");

        var PayTermKata_view = $("#PayTermKata_view").val();
        $("#PayTermKata_FormAddPay").val(PayTermKata_view).attr("readonly", "readonly");

        var IdPaymentTerm_view = $("#IdPaymentTerm_view").val();
        $("#IdPaymentTerm_FormAddPay").val(IdPaymentTerm_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormAddPay").val(NmProject_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val(); //
        $("#IdSupplier_FormAddPay").val(IdSupplier_view).attr("readonly", "readonly");

        //var KoefDpp_view = $("#KoefDpp_view").val(); //
        //$("#KoefDpp_FormAddPay").val(KoefDpp_view).attr("readonly", "readonly");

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
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormDelPay").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_FormDelPay").val(IdTaskHd_Finance_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormDelPay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPoHd_Finance_view = $("#IdPoHd_Finance_view-" + NoFinance).val();
        $("#IdMaterialPayment_FormDelPay").val(IdPoHd_Finance_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_FormDelPay").val(IdSupplier_view).attr("readonly", "readonly");

        var TypePayment_Finance_view = $("#TypePayment_Finance_view-" + NoFinance).val();
        $("#TypePayment_FormDelPay").val(TypePayment_Finance_view).attr("readonly", "readonly");

        var InvDate_Finance_view = $("#InvDate_Finance_view-" + NoFinance).val();
        $("#InvDate_FormDelPay").val(InvDate_Finance_view).attr("readonly", "readonly");

        var InvNo_Finance_view = $("#InvNo_Finance_view-" + NoFinance).val();
        $("#InvNo_FormDelPay").val(InvNo_Finance_view).attr("readonly", "readonly");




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
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormPostPay").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPostPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        //task bawaan
        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormPostPay").val(IdTaskHd_view).attr("readonly", "readonly");

        //task form
        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_Finance_FormPostPay").val(IdTaskHd_Finance_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_Finance_FormPostPay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPoHd_Finance_view = $("#IdPoHd_Finance_view-" + NoFinance).val();
        $("#IdMaterialPayment_FormPostPay").val(IdPoHd_Finance_view).attr("readonly", "readonly");

        //tele
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormPostPay").val(TelegramNotif_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormPostPay").val(NmProject_view).attr("readonly", "readonly");


        //tax
        var IdPpn_view = $("#IdPpn_view").val();
        $("#IdPpn_FormPostPay").val(IdPpn_view).attr("readonly", "readonly");

        var IdPph_view = $("#IdPph_view").val();
        $("#IdPph_FormPostPay").val(IdPph_view).attr("readonly", "readonly");

        var InvNo_Finance_view = $("#InvNo_Finance_view-" + NoFinance).val();
        $("#InvNo_FormPostPay").val(InvNo_Finance_view).attr("readonly", "readonly");


        var TypePayment_Finance_view = $("#TypePayment_Finance_view-" + NoFinance).val();
        $("#TypePayment_FormPostPay").val(TypePayment_Finance_view).attr("readonly", "readonly");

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
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormApprovePay").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormApprovePay").val(IdProjectDefault_view).attr("readonly", "readonly");

        //task bawaan
        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormApprovePay").val(IdTaskHd_view).attr("readonly", "readonly");

        //task form approve
        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_Finance_FormApprovePay").val(IdTaskHd_Finance_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_Finance_FormApprovePay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPoHd_Finance_view = $("#IdPoHd_Finance_view-" + NoFinance).val();
        $("#IdMaterialPayment_FormApprovePay").val(IdPoHd_Finance_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_FormApprovePay").val(IdSupplier_view).attr("readonly", "readonly");

        //tele
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormApprovePay").val(TelegramNotif_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormApprovePay").val(NmProject_view).attr("readonly", "readonly");

        var InvNo_Finance_view = $("#InvNo_Finance_view-" + NoFinance).val();
        $("#InvNo_FormApprovePay").val(InvNo_Finance_view).attr("readonly", "readonly");

        var TypePayment_Finance_view = $("#TypePayment_Finance_view-" + NoFinance).val();
        $("#TypePayment_FormApprovePay").val(TypePayment_Finance_view).attr("readonly", "readonly");




        var TotalPpn_Finance_view = $("#TotalPpn_Finance_view-" + NoFinance).val();
        $("#TotalPpn_FormApprovePay").val(TotalPpn_Finance_view).attr("readonly", "readonly");

        var TotalPph_Finance_view = $("#TotalPph_Finance_view-" + NoFinance).val();
        $("#TotalPph_FormApprovePay").val(TotalPph_Finance_view).attr("readonly", "readonly");

        var DppCost_Finance_view = $("#DppCost_Finance_view-" + NoFinance).val();
        $("#DppCost_FormApprovePay").val(DppCost_Finance_view).attr("readonly", "readonly");

        var TotalDpp_Finance_view = $("#TotalDpp_Finance_view-" + NoFinance).val();
        $("#TotalDpp_FormApprovePay").val(TotalDpp_Finance_view).attr("readonly", "readonly");

        var Misc_Finance_view = $("#Misc_Finance_view-" + NoFinance).val();
        $("#Misc_FormApprovePay").val(Misc_Finance_view).attr("readonly", "readonly");

        var IdPpn_view = $("#IdPpn_view").val();
        $("#IdPpn_FormApprovePay").val(IdPpn_view).attr("readonly", "readonly");

        var IdPph_view = $("#IdPph_view").val();
        $("#IdPph_FormApprovePay").val(IdPph_view).attr("readonly", "readonly");







    }
</script>

<!-- Prossess payment -->
<script>
    function ProsesPay(NoFinance) {
        $("#PesanError_ProsesPay, #BtnReset_ProsesPay, #Loading_ProsesPay, #Detail_Sps_div").hide();
        $("#ModalTitle_ProsesPay").html("Process Payment");

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormSps").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormSps").val(IdProjectDefault_view).attr("readonly", "readonly");

        //task bawaan
        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormSps").val(IdTaskHd_view).attr("readonly", "readonly");

        //task form
        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_Finance_FormSps").val(IdTaskHd_Finance_view).attr("readonly", "readonly");

        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormSps").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPoHd_Finance_view = $("#IdPoHd_Finance_view-" + NoFinance).val();
        $("#IdMaterialPayment_FormSps").val(IdPoHd_Finance_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdLawanTrans_FormSps").val(IdSupplier_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormSps").val(NmSupplier_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormSps").val(NmProject_view).attr("readonly", "readonly");

        var TypeTrans_view = $("#TypeTrans_view").val();
        $("#TypeTrans_FormSps").val(TypeTrans_view).attr("readonly", "readonly");

        //tele
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormSps").val(TelegramNotif_view).attr("readonly", "readonly");

    }
</script>

<!-- matching -->
<script>
    function Matching(NoFinance) {
        $("#PesanError_Matching, #BtnReset_Matching, #Loading_Matching, #DetailPay_Div").hide();
        $("#ModalTitle_Matching").html("Matching Invoice");
        $('#Form_Matching').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormMatching").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormMatching").val(IdProjectDefault_view).attr("readonly", "readonly");

        //task bawaan
        /*
        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormMatching").val(IdTaskHd_view).attr("readonly", "readonly");
        */

        //task form approve
        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_FormMatching").val(IdTaskHd_Finance_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_Finance_FormMatching").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPoHd_Finance_view = $("#IdPoHd_Finance_view-" + NoFinance).val();
        $("#IdMaterialPayment_FormMatching").val(IdPoHd_Finance_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_FormMatching").val(IdSupplier_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormMatching").val(NmSupplier_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormMatching").val(NmProject_view).attr("readonly", "readonly");

        var PayTermKata_view = $("#PayTermKata_view").val();
        $("#PayTermKata_FormMatching").val(PayTermKata_view).attr("readonly", "readonly");

        var IdPaymentTerm_view = $("#IdPaymentTerm_view").val();
        $("#IdPaymentTerm_FormMatching").val(IdPaymentTerm_view).attr("readonly", "readonly");

        var IdFinInvTag_Finance_view = $("#IdFinInvTag_Finance_view-" + NoFinance).val();
        $("#IdFinInvTag_FormMatching").val(IdFinInvTag_Finance_view).attr("readonly", "readonly");



    }
</script>

<!-- return matching -->
<script>
    function AddRtrMatch(NoFinance) {
        $("#PesanError_AddRtrMatch, #BtnReset_AddRtrMatch, #Loading_AddRtrMatch, #DetailPayRtr_Div").hide();
        $("#ModalTitle_AddRtrMatch").html("Matching Return");
        $('#Form_AddRtrMatch').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormAddRtrMatch").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddRtrMatch").val(IdProjectDefault_view).attr("readonly", "readonly");

        //task bawaan
        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddRtrMatch").val(IdTaskHd_view).attr("readonly", "readonly");

        //task form approve
        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_Finance_FormAddRtrMatch").val(IdTaskHd_Finance_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_Finance_FormAddRtrMatch").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPoHd_Finance_view = $("#IdPoHd_Finance_view-" + NoFinance).val();
        $("#IdMaterialPayment_FormAddRtrMatch").val(IdPoHd_Finance_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_FormAddRtrMatch").val(IdSupplier_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormAddRtrMatch").val(NmSupplier_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormAddRtrMatch").val(NmProject_view).attr("readonly", "readonly");

        var PayTermKata_view = $("#PayTermKata_view").val();
        $("#PayTermKata_FormAddRtrMatch").val(PayTermKata_view).attr("readonly", "readonly");

        var IdPaymentTerm_view = $("#IdPaymentTerm_view").val();
        $("#IdPaymentTerm_FormAddRtrMatch").val(IdPaymentTerm_view).attr("readonly", "readonly");

    }
</script>

<!-- Void matching -->
<script>
    function VoidMatching(NoFinance) {
        $("#PesanError_VoidMatching, #BtnReset_VoidMatching, #Loading_VoidMatching, #DetailPay_VoidDiv").hide();
        $("#ModalTitle_VoidMatching").html("Matching Void");
        $('#Form_VoidMatching').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormVoidMatching").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormVoidMatching").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_FormVoidMatching").val(IdTaskHd_Finance_view).attr("readonly", "readonly");

        //cpontent
        var IdPayment_view = $("#IdPoHd_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormVoidMatching").val(IdPayment_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormVoidMatching").val(NmSupplier_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormVoidMatching").val(NmProject_view).attr("readonly", "readonly");

        var InvNo_Finance_view = $("#InvNo_Finance_view-" + NoFinance).val();
        $("#InvNo_FormVoidMatching").val(InvNo_Finance_view).attr("readonly", "readonly");


    }
</script>

<!-- Void Payment -->
<script>
    function VoidPayment(NoFinance) {
        $("#PesanError_VoidPayment, #BtnReset_VoidPayment, #Loading_VoidPayment, #DetailPay_VoidPayment").hide();
        $("#ModalTitle_VoidPayment").html("Payment Void");
        $('#Form_VoidPayment').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormVoidPayment").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormVoidPayment").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_FormVoidPayment").val(IdTaskHd_Finance_view).attr("readonly", "readonly");

        //cpontent
        var IdPayment_view = $("#IdPoHd_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormVoidPayment").val(IdPayment_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormVoidPayment").val(NmSupplier_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormVoidPayment").val(NmProject_view).attr("readonly", "readonly");

        var InvNo_Finance_view = $("#InvNo_Finance_view-" + NoFinance).val();
        $("#InvNo_FormVoidPayment").val(InvNo_Finance_view).attr("readonly", "readonly");
    }
</script>