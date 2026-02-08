<?php
if (!in_array('123_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <table class="table table-sm table-hover" style="width: 100%;" id="TableInternal">
        <thead>
            <tr>
                <th>Transaction No</th>
                <th>Sent Date</th>
                <th>From</th>
                <th>To</th>
                <th class="text-right">Amount</th>
                <th>Memo</th>
                <th>Voucher</th>
                <th>Status</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q1 = mysqli_query($koneksi, "SELECT
                                            IdIntTrans,
                                            TglIntTrans,
                                            CashBankAsal,
                                            CashBankAsalDetail,
                                            CashBankTujuan,
                                            CashBankTujuanDetail,
                                            JumlahIntTrans,
                                            KetIntTrans,
                                            StatusIntTrans,
                                            IdMsVoucher,
                                            LastUpdateBy
                                        FROM
                                            tr_internaltransfer
                                    ");
            while ($data_q1 = mysqli_fetch_array($q1)) {
                $IdIntTrans = $data_q1['IdIntTrans'];
                $TglIntTrans = $data_q1['TglIntTrans'];
                $CashBankAsal = $data_q1['CashBankAsal'];
                $CashBankAsalDetail = $data_q1['CashBankAsalDetail'];
                $CashBankTujuan = $data_q1['CashBankTujuan'];
                $CashBankTujuanDetail = $data_q1['CashBankTujuanDetail'];
                $JumlahIntTrans = $data_q1['JumlahIntTrans'];
                $KetIntTrans = $data_q1['KetIntTrans'];
                $StatusIntTrans = $data_q1['StatusIntTrans'];
                $IdMsVoucher = $data_q1['IdMsVoucher'];
                $LastUpdateBy  = $data_q1['LastUpdateBy'];

                if ($CashBankAsal == 'cash') {
                    $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE IdMsKas = '$CashBankAsalDetail'");
                    $data_q11 = mysqli_fetch_assoc($q11);
                    $IdMsKasAsal = $data_q11['IdMsKas'];
                    $NmMsKasAsal = $data_q11['NmMsKas'];

                    $MunculAsal = $NmMsKasAsal;
                } else {
                    $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE IdMsBank = '$CashBankAsalDetail'");
                    $data_q11 = mysqli_fetch_assoc($q11);
                    $IdMsBankAsal = $data_q11['IdMsBank'];
                    $NmMsBankAsal = $data_q11['NmMsBank'];
                    $KetMsBankAsal = $data_q11['KetMsBank'];
                    $NoRekeningAsal = $data_q11['NoRekening'];

                    $MunculAsal = $KetMsBankAsal . ' - ' . $NoRekeningAsal;
                }

                if ($CashBankTujuan == 'cash') {
                    $q12 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE IdMsKas = '$CashBankTujuanDetail'");
                    $data_q12 = mysqli_fetch_assoc($q12);
                    $IdMsKasTujuan = $data_q12['IdMsKas'];
                    $NmMsKasTujuan = $data_q12['NmMsKas'];

                    $MunculTujuan = $NmMsKasTujuan;
                } else {
                    $q12 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE IdMsBank = '$CashBankTujuanDetail'");
                    $data_q12 = mysqli_fetch_assoc($q12);
                    $IdMsBankTujuan  = $data_q12['IdMsBank'];
                    $NmMsBankTujuan  = $data_q12['NmMsBank'];
                    $KetMsBankTujuan  = $data_q12['KetMsBank'];
                    $NoRekeningTujuan  = $data_q12['NoRekening'];

                    $MunculTujuan  = $KetMsBankTujuan . ' - ' . $NoRekeningTujuan;
                }

                if ($StatusIntTrans == 'a') {
                    $StatusKata = '<i class="fa-solid fa-lock-open text-info"></i> Open by ' . $LastUpdateBy;
                } else if ($StatusIntTrans == 'g') {
                    $StatusKata = '<i class="fa-solid fa-lock text-success"></i>  Saved';
                } else if ($StatusIntTrans == 'b') {
                    $StatusKata = '<i class="fa-solid fa-lock text-success"></i>   Submitted';
                } else if ($StatusIntTrans == 'c') {
                    $StatusKata = '<i class="fa-solid fa-lock text-warning"></i>    Waiting for receivement';
                } else if ($StatusIntTrans == 'e') {
                    $StatusKata = '<i class="fa-solid fa-lock text-danger"></i>      Completed';
                } else if ($StatusIntTrans == 'v') {
                    $StatusKata = '<i class="fa-solid fa-ban text-danger"></i>       Void';
                }


            ?>
                <tr>
                    <td scope="row"><?php echo $IdIntTrans; ?></td>
                    <td>
                        <quote hidden><?php echo $TglIntTrans; ?></quote>
                        <?php echo datetoindo($TglIntTrans); ?>
                    </td>
                    <td><?php echo $MunculAsal; ?></td>
                    <td><?php echo $MunculTujuan; ?></td>
                    <td class="text-right"><?php echo number_format($JumlahIntTrans, 2, ',', '.'); ?></td>
                    <td><?php echo ucfirst($KetIntTrans); ?></td>
                    <td><?php echo $IdMsVoucher; ?></td>
                    <td><?php echo $StatusKata; ?></td>
                    <td>
                        <div class="row">
                            <a href="media?page=d235&<?php echo ('detail_1=5&detail_2=' . $IdIntTrans); ?>" class="btn btn-info btn-xs col-sm">view</a>

                            <?php
                            if ($StatusIntTrans == 'b' or $StatusIntTrans == 'c') {
                                echo '<a href="Pages/Finance/CashBank/Report/InternalVoucherDraft?' . ('detail_1=' . $IdIntTrans) . '" class="btn btn-outline-secondary btn-xs col-sm" target="_new">Draft</a>';
                            } else if ($StatusIntTrans == 'e') {
                                echo '<a href="Pages/Finance/CashBank/Report/InternalVoucherDraft?' . ('detail_1=' . $IdIntTrans) . '" class="btn btn-secondary btn-xs  col-sm" target="_new">Voucher</a>';
                            }
                            ?>
                        </div>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <!-- table properties -->
    <script>
        $(function() {
            $('#TableInternal').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "order": [7, "desc"],
                "language": {
                    "decimal": ",",
                    "thousands": "."
                }
            });
        });
    </script>

<?php
}
?>