<div class="card card-outline card-success">
    <div class="card-header">
        <h3 class="card-title text-sm">Customer Invoice List</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-plus fa-xs"></i>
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
                    <?php
                    if ($StatusNcbHd_Index == 'a') {
                        echo '<select class="form-control select2" id="IdCustomer" name="IdCustomer" required style="width:100%">';
                    } else {
                        echo '<select class="form-control form-control-sm" id="IdCustomer" name="IdCustomer" required style="pointer-events: none;"  style="width:100%">';
                    }
                    ?>
                    <option value="" hidden selected disabled>Select vendors</option>
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT IdCustomer, NmCustomer FROM ms_customer WHERE StatusCust = 'y' ORDER BY NmCustomer");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdCustomer = $data_q1['IdCustomer'];
                        $NmCustomer = $data_q1['NmCustomer'];

                        if ($StatusNcbHd_Index == 'a') {
                            echo "<option value=" . $IdCustomer . ">" . $IdCustomer . ' - ' . $NmCustomer . "</option>";
                        } else {
                            if ($IdCustomer == $IdSupplier_Index) {
                                echo "<option value=" . $IdCustomer . " selected>"  . $IdCustomer . ' - ' . $NmCustomer . "</option>";
                            }
                        }
                    }
                    ?>
                    </select>
                </div>

            </div>
        </div>

        <span id="DetailCustomer"></span>
        <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCustomer" style="display:none" />




        <!-- JIKA STATUS SUDAH == g -->
        <?php

        if ($StatusNcbHd_Index == 'g') {
            $q20 = mysqli_query($koneksi, "SELECT
                                                tr_invoice_inflow.IdInvInf AS IdFinInvTag,
                                                tr_invoice_inflow.NoTransaksi AS IdTransaksi,
                                                tr_invoice_inflow.Amount AS FullAmount,
                                                tr_invoice_inflow.StatusInvInf,
                                                tr_invoice_inflow.IdProject AS IdProjectTagihan,
                                                tr_invoice_inflow.InvDate,
                                                tr_invoice_inflow.InvDueDate,
                                                tr_project.NmProject AS NmProjectTagihan,
                                                ms_customer.NmCustomer,
                                                tr_invoice_inflow.IdCustomer,
                                                tr_invoice_inflow.TypeTransaksi AS TypeTransaksiFinInvTag,
                                                tr_invoice_inflow.InvNo
                                            FROM
                                                tr_invoice_inflow,
                                                tr_project,
                                                ms_customer
                                            WHERE
                                                tr_invoice_inflow.IdCustomer = '$IdSupplier_Index' AND
                                                tr_invoice_inflow.StatusInvInf = 'a' AND
                                                tr_invoice_inflow.IdProject = tr_project.IdProject AND
                                                tr_project.IdCustomer = ms_customer.IdCustomer
                                        ");


        ?>
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Invoice No</th>
                        <th>Invoice Date</th>
                        <th>Project</th>
                        <th>Account</th>
                        <th class="text-right">Inv Amount</th>
                        <th class="text-right">Paid Amount</th>
                        <th class="text-right">Balace Amount</th>
                        <th class="text-right">This Voucher</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $NoVb = 1;
                    while ($data_q20 = mysqli_fetch_assoc($q20)) {
                        $IdFinInvTag = $data_q20['IdFinInvTag'];
                        $InvNo = $data_q20['InvNo'];
                        $FullAmount = $data_q20['FullAmount'];
                        $TypeTransaksiFinInvTag  = $data_q20['TypeTransaksiFinInvTag'];
                        $IdTransaksi  = $data_q20['IdTransaksi'];
                        $IdProjectTagihan = $data_q20['IdProjectTagihan'];
                        $InvDate = $data_q20['InvDate'];
                        $NmProjectTagihan = $data_q20['NmProjectTagihan'];

                        //AMBIL COA
                        if ($TypeTransaksiFinInvTag == 'INV') {
                            $q6 = mysqli_query($koneksi, "SELECT
                                                                tr_inv_hd.KdCoaDetailAr
                                                            from
                                                                tr_inv_hd,
                                                                mscoa4_detail
                                                            where
                                                                tr_inv_hd.IdInvHd  = '$IdTransaksi' AND
                                                                mscoa4_detail.KdCoaDetail = tr_inv_hd.KdCoaDetailAr
                                                        ");
                            $data_q6 = mysqli_fetch_assoc($q6);
                            $KdCoaAcc = $data_q6['KdCoaDetailAr'];
                        } else  if ($TypeTransaksiFinInvTag == 'IVM') {
                            $KdCoaAcc = '10004000';
                        }


                        //NAMA COA
                        $q40 = mysqli_query($koneksi, "SELECT
                                                            mscoa4_detail.NmCoaDetail AS NmCoaDetailAr
                                                        FROM
                                                            mscoa4_detail
                                                        WHERE
                                                            mscoa4_detail.KdCoaDetail  = '$KdCoaAcc'
                                                        ");
                        $data_q40 = mysqli_fetch_assoc($q40);
                        $NmCoaAcc = $data_q40['NmCoaDetailAr'];

                        //MENGAMBIL INV YAG SUDAH TERBAYAR
                        $q7 = mysqli_query($koneksi, "SELECT 
                                                            SUM(e_amount) AS TotalPaid
                                                        FROM
                                                            tr_ncb_dt,
                                                            tr_ncb_hd
                                                        WHERE
                                                            tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                            tr_ncb_hd.IdNcbHd != '$IdNcbHd' AND
                                                            tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                            tr_ncb_hd.KeluarMasuk = 'M' 
                                                        ");
                        $data_q7 = mysqli_fetch_assoc($q7);
                        $TotalPaid_cek = $data_q7['TotalPaid'];
                        if ($TotalPaid_cek) {
                            $TotalPaid = $TotalPaid_cek;
                        } else {
                            $TotalPaid = 0;
                        }

                        //mengambil current payment
                        $q8 = mysqli_query($koneksi, "SELECT 
                                                            SUM(e_amount) AS TotalCurrent
                                                        FROM
                                                            tr_ncb_dt
                                                        WHERE
                                                            NoDetailTrans = '$IdFinInvTag' AND
                                                            IdNcbHd = '$IdNcbHd'
                                                    ");
                        $data_q8 = mysqli_fetch_assoc($q8);
                        $TotalCurrentCek = $data_q8['TotalCurrent'];

                        if ($TotalCurrentCek <= 0) {
                            $TotalCurrent = 0;
                        } else {
                            $TotalCurrent = $TotalCurrentCek;
                        }

                        $TotalBalance = $FullAmount - $TotalPaid;


                    ?>

                        <tr>
                            <td scope="row">
                                <?php echo $IdFinInvTag; ?>
                            </td>
                            <td><?php echo $InvNo; ?></td>
                            <td>
                                <?php echo datetoindo($InvDate); ?>
                            </td>
                            <td>
                                <?php echo $KdCoaAcc; ?><br>
                                <quote class="text-muted"><?php echo $NmCoaAcc; ?></quote>
                                <input type="text" name="KdCoaAcc-<?php echo $NoVb; ?>" value="<?php echo $KdCoaAcc; ?>" hidden>
                            </td>

                            <td>
                                <?php echo $IdProjectTagihan; ?><br>
                                <quote class="text-muted"><?php echo $NmProjectTagihan; ?></quote>
                            </td>
                            <td class="text-right"><?php echo number_format($FullAmount, 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($TotalPaid, 0, ',', '.'); ?></td>
                            <td class="text-right">
                                <?php echo number_format($TotalBalance, 0, ',', '.'); ?><br>
                                <input type="text" id="myInput-<?php echo $NoVb; ?>" value="<?php echo round($TotalBalance); ?>" hidden>
                                <a type="button" onclick="myFunction(<?php echo $NoVb; ?>)" value="Copy" class="btn btn-xs btn-warning "> <i class="fa-solid fa-copy fa-xs"></i></a>
                            </td>
                            <td>
                                <?php
                                if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {
                                ?>
                                    <input type="number" class="form-control form-control-sm text-right" name="CurrentPay-<?php echo $NoVb; ?>" onchange="kalkulator()" id="CurrentPay-<?php echo $NoVb; ?>" value="<?php echo $TotalCurrent; ?>" max="<?php echo $TotalBalance; ?>" required='true' onclick="this.value=''">
                                <?php
                                } else {
                                    echo $TotalCurrent;
                                }
                                ?>
                            </td>

                        </tr>

                        <input type="number" name="IdProjectTagihan-<?php echo $NoVb; ?>" value="<?php echo $IdProjectTagihan; ?>" hidden readonly>
                        <input type="text" name="IdFinInvTag-<?php echo $NoVb; ?>" value="<?php echo $IdFinInvTag; ?>" hidden readonly>
                        <input type="text" name="InvDate-<?php echo $NoVb; ?>" value="<?php echo $InvDate; ?>" hidden readonly>

                        <input type="text" name="TipeTrans-<?php echo $NoVb; ?>" value="<?php echo $TipeTransHd; ?>" readonly hidden>
                    <?php
                        $NoVb++;
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="8">TOTAL</th>
                        <th>
                            <?php
                            if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {
                            ?>
                                <input type="number" id="TotalNcbHdSatuan" class="form-control form-control-sm text-right" name="TotalNcbHdSatuan" required='true' min='10' step="any" value="<?php echo $TotalNcbHd_Index; ?>">
                            <?php
                            } else {
                                echo $TotalNcbHd_Index;
                            }
                            ?>
                        </th>
                    </tr>
                </tfoot>
            </table>

            <input type="number" name="JumlahDataVb" value="<?php echo $NoVb - 1; ?>" id="JumlahDataVb" hidden readonly>

            <!-- fungsi calculator subtotal -->
            <script type="text/javascript">
                function kalkulator() {
                    var JumlahDataVb = document.getElementById('JumlahDataVb').value;


                    var TotalVbPilih = 0;
                    for (i = 1; i <= JumlahDataVb; i++) {
                        var CurrentPay = document.getElementById('CurrentPay-' + i).value;
                        var TotalVbPilih = parseInt(TotalVbPilih) + parseInt(CurrentPay);
                    }

                    document.getElementById('TotalNcbHdSatuan').value = '' + TotalVbPilih;

                }
            </script>

            <!-- copy button -->
            <script>
                function myFunction(id) {
                    // Get the text field
                    var copyText = document.getElementById("myInput-" + id);

                    // Select the text field
                    copyText.select();
                    copyText.setSelectionRange(0, 99999); // For mobile devices

                    // Copy the text inside the text field
                    navigator.clipboard.writeText(copyText.value);

                    // Alert the copied text
                    //alert("Copied the text: " + copyText.value);
                }
            </script>
        <?php
        }

        //<!--  Statgus lain -->
        else if ($StatusNcbHd_Index == 'b' or $StatusNcbHd_Index == 'c' or $StatusNcbHd_Index == 'd' or $StatusNcbHd_Index == 'e') {
        ?>
            <table class="table table-sm table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Inv No</th>
                        <th>Inv Date</th>
                        <th>Coa</th>
                        <th>Project</th>
                        <th class="text-right">Inv Amount</th>
                        <th class="text-right">Paid Amount</th>
                        <th class="text-right">Balace Amount</th>
                        <th class="text-right">This Voucher</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q20 = mysqli_query($koneksi, "SELECT
                                                        tr_invoice_inflow.InvNo,
                                                        tr_ncb_dt.NoDetailTrans as IdFinInvTag,
                                                        tr_invoice_inflow.InvDate,
                                                        tr_ncb_dt.KdCoaDetail,
                                                        tr_project.NmProject as NmProject_NcbDt,
                                                        tr_invoice_inflow.IdProject AS IdProject_NcbDt,
                                                        tr_invoice_inflow.Amount AS TotalInv,
                                                        tr_ncb_dt.e_amount,
                                                        mscoa4_detail.NmCoaDetail
                                                    FROM
                                                        tr_ncb_dt,
                                                        tr_invoice_inflow,
                                                        tr_project,
                                                        mscoa4_detail
                                                    WHERE
                                                        tr_ncb_dt.NoDetailTrans = tr_invoice_inflow.IdInvInf AND
                                                        tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                                        tr_project.IdProject = tr_invoice_inflow.IdProject AND
                                                        tr_ncb_dt.e_amount !=0 AND
                                                        mscoa4_detail.KdCoaDetail = tr_ncb_dt.KdCoaDetail
                                                    ");
                    while ($data_q20 = mysqli_fetch_assoc($q20)) {
                        $IdFinInvTag = $data_q20['IdFinInvTag'];
                        $InvNo = $data_q20['InvNo'];
                        $InvDate = $data_q20['InvDate'];
                        $KdCoaAcc = $data_q20['KdCoaDetail'];
                        $IdProject_NcbDt = $data_q20['IdProject_NcbDt'];
                        $NmProject_NcbDt = $data_q20['NmProject_NcbDt'];
                        $FullAmount = $data_q20['TotalInv'];
                        $TotalCurrent = $data_q20['e_amount'];
                        $NmCoaDetail = $data_q20['NmCoaDetail'];

                        /*
                        $q7 = mysqli_query($koneksi, "SELECT 
                                                            SUM(e_amount) AS TotalPaid
                                                        FROM
                                                            tr_ncb_dt,
                                                            tr_ncb_hd
                                                        WHERE
                                                            tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                            NoDetailTrans = '$IdFinInvTag' AND
                                                            IdNcbHd != '$IdNcbHd' AND
                                                            tr_ncb_hd.KeluarMasuk = 'M'
                                                        ");
                        */
                        $q7 = mysqli_query($koneksi, "SELECT 
                                                            SUM(e_amount) AS TotalPaid
                                                        FROM
                                                            tr_ncb_dt,
                                                            tr_ncb_hd
                                                        WHERE
                                                            tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                            tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                            tr_ncb_hd.IdNcbHd != '$IdNcbHd' AND
                                                            tr_ncb_hd.KeluarMasuk = 'M'
                                                        ");

                        $data_q7 = mysqli_fetch_assoc($q7);
                        $TotalPaid_cek2 = $data_q7['TotalPaid'];
                        if ($TotalPaid_cek2) {
                            $TotalPaid = $TotalPaid_cek2;
                        } else {
                            $TotalPaid = 0;
                        }


                        $TotalBalance = $FullAmount - $TotalPaid - $TotalCurrent;

                    ?>
                        <tr>
                            <td scope="row">
                                <?php echo $IdFinInvTag; ?>
                            </td>
                            <td><?php echo $InvNo; ?></td>
                            <td>
                                <?php echo datetoindo($InvDate); ?>
                            </td>
                            <td>
                                <?php echo $KdCoaAcc; ?><br>
                                <quote class="text-muted"><?php echo $NmCoaDetail; ?></quote>
                            </td>

                            <td>
                                <?php echo $IdProject_NcbDt; ?><br>
                                <quote class="text-muted"><?php echo $NmProject_NcbDt; ?></quote>
                            </td>
                            <td class="text-right"><?php echo number_format($FullAmount, 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($TotalPaid, 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($TotalBalance, 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($TotalCurrent, 0, ',', '.'); ?></td>
                        </tr>
                    <?php
                    }
                    ?>


                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="8">TOTAL</th>
                        <th class="text-right"><?php echo number_format($TotalNcbHd_Index, 0, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>
        <?php
        }
        ?>

        <!-- Menarik invoice cust -->
        <script type="text/javascript">
            $(document).ready(function() {
                $('#IdCustomer').change(function() {

                    var IdCustomer = $('#IdCustomer').val();
                    var IdNcbHd = $('#IdNcbHd').val();
                    var TipeTransHd = $('#TipeTransHd').val();

                    $("#loaderIcon-Supplier").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Finance/CashBank/Inflow/DetailCustomerInv.php',
                        data: 'IdCustomer=' + IdCustomer + '&IdNcbHd=' + IdNcbHd + '&TipeTransHd=' + TipeTransHd,
                        success: function(data) {

                            $("#DetailCustomer").html(data);
                            $("#loaderIcon-DetailCustomer").hide();
                        }
                    });
                });
            });
        </script>


    </div>
</div>