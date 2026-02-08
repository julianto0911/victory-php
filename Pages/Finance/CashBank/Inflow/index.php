<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;" id="InflowIdTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Transaction No</th>
                    <th>Create Date</th>
                    <th>Receive</th>
                    <th>Receive Account</th>
                    <th>Vendor</th>
                    <th>Voucher</th>
                    <th>Memo</th>
                    <th class="text-right">Amount</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $No = 1;
                $tanggal_bulan_lalu = date("Y-m-d", strtotime("-1 month"));
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_ncb_hd.IdNcbHd,
                                                    tr_ncb_hd.TglNcbHd,
                                                    tr_ncb_hd.TotalNcbHd,
                                                    tr_ncb_hd.KetNcbHd,
                                                    tr_ncb_hd.CashBank,
                                                    tr_ncb_hd.IdCashBankDetail,
                                                    tr_ncb_hd.StatusNcbHd,
                                                    tr_ncb_hd.IdMsVoucher,
                                                    tr_ncb_hd.TipeTransHd,
                                                    tr_ncb_hd.IdSupplier,
                                                    tr_ncb_hd.InputBy,
                                                    tr_ncb_hd.InternalMemo
                                                FROM
                                                    tr_ncb_hd
                                                WHERE
                                                    tr_ncb_hd.KeluarMasuk = 'M' AND
                                                    tr_ncb_hd.TglNcbHd >= '$tanggal_bulan_lalu' 
                                                ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdNcbHd = $data_q1['IdNcbHd'];
                    $TglNcbHd = $data_q1['TglNcbHd'];
                    $TotalNcbHd = $data_q1['TotalNcbHd'];
                    $KetNcbHd = $data_q1['KetNcbHd'];
                    $CashBank = $data_q1['CashBank'];
                    $IdCashBankDetail = $data_q1['IdCashBankDetail'];
                    $StatusNcbHd = $data_q1['StatusNcbHd'];
                    $IdMsVoucher  = $data_q1['IdMsVoucher'];
                    $TipeTransHd = $data_q1['TipeTransHd'];
                    $IdSupplier = $data_q1['IdSupplier'];
                    $InputBy = $data_q1['InputBy'];

                    $InternalMemo = $data_q1['InternalMemo'];



                    if ($CashBank == 'cash') {
                        $q21 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE IdMsKas = '$IdCashBankDetail'");
                        while ($data_q21 = mysqli_fetch_array($q21)) {
                            $NmCashBankDetail = $data_q21['NmMsKas'];
                        }
                    } else if ($CashBank == 'bank') {
                        $q22 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE IdMsBank = '$IdCashBankDetail'");
                        while ($data_q22 = mysqli_fetch_array($q22)) {
                            $NmMsBank = $data_q22['NmMsBank'];
                            $NoRekening = $data_q22['NoRekening'];
                            $KetMsBank = $data_q22['KetMsBank'];

                            $NmCashBankDetail =  $NoRekening . ' <br><quote class="text-muted">' . $KetMsBank . '</quote>';
                        }
                    } else {
                        $NmCashBankDetail = '';
                    }

                    if ($StatusNcbHd == 'a') {
                        $StatusNcbHd_Kata = '<i class="fa-solid fa-lock-open text-info"></i> Open by ' . $InputBy;
                    } else if ($StatusNcbHd == 'g') {
                        $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-success"></i>  Saved';
                    } else if ($StatusNcbHd == 'b') {
                        $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-success"></i>  Submitted';
                    } else if ($StatusNcbHd == 'c') {
                        $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-warning"></i>   Voucher Issued';
                    } else if ($StatusNcbHd == 'd') {
                        $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-purple"></i>    On Payment';
                    } else if ($StatusNcbHd == 'e') {
                        $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-danger"></i>     Completed';
                    }


                ?>
                    <tr>
                        <td scope="row"><?php echo $No; ?></td>
                        <td><?php echo $IdNcbHd; ?></td>
                        <td>
                            <quote hidden> <?php echo $TglNcbHd; ?></quote>
                            <?php echo DateToIndo($TglNcbHd); ?>
                        </td>
                        <td><?php echo strtoupper($CashBank); ?></td>
                        <td><?php echo $NmCashBankDetail; ?></td>
                        <td>
                            <?php
                            if (is_numeric($IdSupplier)) {
                                $q24 = mysqli_query($koneksi, "SELECT
                                                                    NmSupplier AS NmCustomer
                                                                FROM
                                                                    ms_supplier
                                                                WHERE
                                                                    IdSupplier = '$IdSupplier'
                                                                ");
                            } else {
                                $q24 = mysqli_query($koneksi, "SELECT
                                                                    NmCustomer
                                                                FROM
                                                                    ms_customer
                                                                WHERE
                                                                    IdCustomer = '$IdSupplier'
                                                                ");
                            }

                            $data_q24 = mysqli_fetch_assoc($q24);
                            $NmSupplier = $data_q24['NmCustomer'];

                            echo '#' . $IdSupplier . '<br>' . $NmSupplier;

                            ?>
                        </td>
                        <td><?php echo $IdMsVoucher; ?></td>
                        <td><?php echo $InternalMemo; ?></td>
                        <td class="text-right"><?php echo number_format($TotalNcbHd, 2, ',', '.'); ?></td>
                        <td class="text-left"><?php echo $StatusNcbHd_Kata; ?></td>
                        <td>
                            <div class="row">
                                <a href="media?page=d233&<?php echo ('detail_1=' . $TabWindow . '&detail_2=' . $KeluarMasuk . '&detail_3=' . $IdNcbHd . '&detail_4=' . $TipeTransHd); ?>" class="btn btn-info btn-xs col-sm">view</a>

                                <?php
                                if ($StatusNcbHd == 'b') {
                                    echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-outline-secondary btn-xs col-sm" target="_new">Draft</a>';
                                } else if ($StatusNcbHd == 'c' or $StatusNcbHd == 'd' or $StatusNcbHd == 'e') {
                                    echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-secondary btn-xs  col-sm" target="_new">Voucher</a>';
                                }
                                ?>
                            </div>
                        </td>
                    </tr>
                <?php
                    $No++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- table properties -->
<script>
    $(function() {
        $('#InflowIdTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [9, "desc"],
            "language": {
                "decimal": ",",
                "thousands": "."
            }
        });
    });
</script>