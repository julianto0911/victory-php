<div class="card card-warning card-outline collapsed-card">
    <div class="card-header">
        <h3 class="card-title text-sm">Payment Voucher List</h3>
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
                <table class="table table-hover table-sm" style="width: 100%;" id="VoucherList">
                    <thead>
                        <tr>
                            <th>Voucher No</th>
                            <th>Payee</th>
                            <th>Voucher Date</th>
                            <th>Schedule Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-center col-1">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $TglSkrg = date('Y-m-d');
                        $NoUrutVi = 1;
                        $q1 = mysqli_query($koneksi, "SELECT
                                                            tr_finance_voucher_hd.IdVoucherHd,
                                                            tr_finance_voucher_hd.IdSupplier,
                                                            tr_finance_voucher_hd.DateVoucherHd,
                                                            tr_finance_voucher_hd.DueDateVoucherHd,
                                                            tr_finance_voucher_hd.TotalVoucherHd,
                                                            tr_finance_voucher_hd.StatusVoucherHd,
                                                            tr_finance_voucher_hd.TypeVoucher
                                                        FROM
                                                            tr_finance_voucher_hd
                                                        WHERE
                                                            tr_finance_voucher_hd.StatusVoucherHd in('a','b','c')  
                                                        ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdVoucherHd = $data_q1['IdVoucherHd'];
                            $DateVoucherHd = $data_q1['DateVoucherHd'];
                            $DueDateVoucherHd = $data_q1['DueDateVoucherHd'];
                            $TotalVoucherHd = $data_q1['TotalVoucherHd'];
                            $StatusVoucherHd = $data_q1['StatusVoucherHd'];
                            $IdSupplier  = $data_q1['IdSupplier'];

                            if ($StatusVoucherHd == 'a') {
                                $StatusVoucherHdKata = '<quote class="text-success"><i class="fa-solid fa-lock-open"></i> Waiting For Payment</quote>';
                            } else if ($StatusVoucherHd == 'b') {
                                $StatusVoucherHdKata = '<quote class="text-danger"><i class="fa-solid fa-lock"></i>  Completed</quote>';
                            } else if ($StatusVoucherHd == 'c') {
                                $StatusVoucherHdKata = '<quote class=""><i class="fa-solid fa-ban text-danger"></i>   Canceled </quote>';
                            }

                            $TypeVoucher = $data_q1['TypeVoucher'];
                            if ($TypeVoucher == 1) {
                                //external payment
                                $q21 = mysqli_query($koneksi, "SELECT 
                                                            NmSupplier
                                                        FROM
                                                            ms_supplier
                                                        WHERE
                                                            IdSupplier = '" . $IdSupplier . "'
                                                    ");

                                $data_q21 = mysqli_fetch_assoc($q21);
                                $NmSupplier = $data_q21['NmSupplier'];
                            } else if ($TypeVoucher == 2 OR $TypeVoucher == 3) {
                                //internal paymant
                                $Pecah = explode(",", $IdSupplier);
                                $IdSumber = $Pecah[0];
                                $IdSumberDetail = $Pecah[1];

                                if ($IdSumber == 'cash') {
                                    $q21 = mysqli_query($koneksi, "SELECT
                                                            NmMsKas AS NmPayee
                                                        FROM
                                                            ms_kas
                                                        WHERE
                                                            IdMsKas = '" . $IdSumberDetail . "'
                                                        ");
                                } else {
                                    $q21 = mysqli_query($koneksi, "SELECT
                                                            NmMsBank AS NmPayee
                                                        FROM
                                                            ms_bank
                                                        WHERE
                                                            IdMsBank = '" . $IdSumberDetail . "'
                                                        ");
                                }

                                $data_q21 = mysqli_fetch_assoc($q21);
                                $NmPayee = $data_q21['NmPayee'];

                                $NmSupplier = $NmPayee;
                                
                                
                                
                                /*
                                if($StatusVoucherHd =='c'){
                                    $TotalVoucherHd = 0;
                                }
                                else {
                                    $TotalVoucherHd = $data_q1['TotalVoucherHd'];
                                }
                                */
                            }

                        ?>
                            <tr>
                                <td><?php echo $IdVoucherHd; ?></td>
                                <td><?php echo $NmSupplier; ?></td>
                                <td><?php echo datetoindo($DateVoucherHd); ?></td>
                                <td><?php echo datetoindo($DueDateVoucherHd); ?></td>
                                <td><?php echo number_format($TotalVoucherHd, 0, ',', '.'); ?></td>
                                <td><?php echo $StatusVoucherHdKata; ?></td>
                                <td>
                                    <?php
                                    if ($StatusVoucherHd == 'b') {
                                        $a1 = ('detail_1=' . $IdVoucherHd . '&detail_2=' . $TypeVoucher);
                                    ?>
                                        <a class='btn btn-secondary btn-xs  col-sm' href="Pages/Finance/Report/PrintVoucher.php?<?php echo $a1; ?>" target="_blank">Voucher</a>
                                    <?php
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php
                            $NoUrutVi++;
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>


<!-- table properties -->
<script>
    $(function() {
        $('#VoucherList').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [5, "desc"],
                [0, "desc"]
            ],
        });
    });
</script>