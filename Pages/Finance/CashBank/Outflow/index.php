<?php
session_start();
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];
$MyIdDivision = $_SESSION['MyIdDivision'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php'); 
include('../../../../Function/DatePendek.php');

// Include MVC components
require_once(__DIR__ . '/models/BaseModel.php');
require_once(__DIR__ . '/models/OutflowModel.php');
require_once(__DIR__ . '/config/constants.php');

date_default_timezone_set('Asia/Jakarta');


// Get outflow list using model
$outflowModel = new OutflowModel($koneksi);
$tanggal_bulan_lalu = date("Y-m-d", strtotime("-1 month"));
$outflows = $outflowModel->getList([
    'date_from' => $tanggal_bulan_lalu,
    'direction' => DIRECTION_OUT
]);

?>
<style>
    .active-view {
        border: 2px solid #ff9800 !important;
        box-shadow: 0 0 8px rgba(255, 152, 0, 0.8);
    }
</style>
<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;" id="OutflowIdTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Transaction No</th>
                    <th>Create Date</th>
                    <th>Source of funds</th>
                    <th>fund Account</th>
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
                foreach ($outflows as $data_q1):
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

                    // Get status display text using constants
                    switch ($StatusNcbHd) {
                        case STATUS_OPEN:
                            $StatusNcbHd_Kata = '<i class="fa-solid fa-lock-open text-info"></i> Open by ' . htmlspecialchars($InputBy);
                            break;
                        case STATUS_LOCKED:
                            $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-success"></i>  Saved';
                            break;
                        case STATUS_SUBMITTED:
                            $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-success"></i>  Submitted';
                            break;
                        case STATUS_POSTED:
                            $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-warning"></i>   Voucher Issued';
                            break;
                        case STATUS_ON_PAYMENT:
                            $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-purple"></i>    On Payment';
                            break;
                        case STATUS_COMPLETED:
                            $StatusNcbHd_Kata = '<i class="fa-solid fa-lock text-danger"></i>     Completed';
                            break;
                        default:
                            $StatusNcbHd_Kata = '<i class="fa-solid fa-question text-muted"></i> Unknown';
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
                            if ($TipeTransHd == 'I') {
                                $Pecah = explode(",", $IdSupplier);
                                $CashBank = $Pecah[0];
                                $IdCashBankDetail = $Pecah[1];
                                if ($CashBank == 'cash') {
                                    $q25 = mysqli_query($koneksi, "SELECT NmMsKas AS NmSupplier from ms_kas where IdMsKas = '$IdCashBankDetail'");
                                } else if ($CashBank == 'bank') {
                                    $q25 = mysqli_query($koneksi, "SELECT NmMsBank AS NmSupplier from ms_bank where IdMsBank = '$IdCashBankDetail'");
                                }

                                $data_q25 = mysqli_fetch_assoc($q25);
                                $NmSupplier = $data_q25['NmSupplier'];
                            } else {
                                //echo 'IdSupplier = ' . $IdSupplier . '<br>';

                                if (is_numeric($IdSupplier)) {
                                    //echo 'Num';
                                    $q24 = mysqli_query($koneksi, "SELECT
                                                                        NmSupplier
                                                                    FROM
                                                                        ms_supplier
                                                                    WHERE
                                                                        IdSupplier = '$IdSupplier'
                                                                    ");
                                } else {
                                    //echo 'mix';
                                    $q24 = mysqli_query($koneksi, "SELECT
                                                                        NmMandor AS NmSupplier
                                                                    FROM
                                                                        ms_mandor
                                                                    WHERE
                                                                        IdMandor = '$IdSupplier'
                                                                    ");
                                }

                                $data_q24 = mysqli_fetch_assoc($q24);
                                $NmSupplier = $data_q24['NmSupplier'];
                            }

                            echo '#' . $IdSupplier . '<br>' . $NmSupplier;

                            ?>
                        </td>
                        <td><?php echo $IdMsVoucher; ?></td>
                        <td><?php echo $InternalMemo; ?></td>
                        <td class="text-right"><?php echo number_format($TotalNcbHd, 2, ',', '.'); ?></td>
                        <td class="text-left"><?php echo $StatusNcbHd_Kata; ?></td>
                        <td>
                            <div class="row">

                                <a href="media?page=d232&<?php echo ('detail_1=' . $TabWindow . '&detail_2=' . $KeluarMasuk . '&detail_3=' . $IdNcbHd . '&detail_4=' . $TipeTransHd); ?>"
                                    class="btn btn-info btn-xs col-sm view-btn"
                                    data-id="<?php echo $IdNcbHd; ?>"
                                    target="_new">
                                    view
                                </a>


                                <?php
                                if ($StatusNcbHd == STATUS_SUBMITTED) {
                                    echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-outline-secondary btn-xs col-sm" target="_new">Draft</a>';
                                } else if (in_array($StatusNcbHd, [STATUS_POSTED, STATUS_ON_PAYMENT, STATUS_COMPLETED])) {
                                    echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-secondary btn-xs  col-sm" target="_new">Voucher</a>';
                                }
                                ?>
                            </div>
                        </td>
                    </tr>
                <?php
                    $No++;
                endforeach;
                ?>
            </tbody>
        </table>
    </div>

    <!-- last klick -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let lastId = localStorage.getItem('lastViewId');

            // Kalau ada id terakhir, kasih tanda
            if (lastId) {
                let lastBtn = document.querySelector(`.view-btn[data-id="${lastId}"]`);
                if (lastBtn) {
                    lastBtn.classList.add('active-view');
                }
            }

            // Event klik tombol
            document.querySelectorAll('.view-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    // Hapus tanda dari semua tombol
                    document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active-view'));

                    // Tambahkan tanda ke tombol yang diklik
                    this.classList.add('active-view');

                    // Simpan id terakhir ke localStorage
                    localStorage.setItem('lastViewId', this.dataset.id);
                });
            });
        });
    </script>

</div>

<!-- table properties -->
<script>
    $(function() {
        $('#OutflowIdTable').DataTable({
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