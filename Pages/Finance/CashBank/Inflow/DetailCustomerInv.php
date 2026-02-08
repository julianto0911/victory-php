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
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//dedfault
$IdCustomer = mysqli_real_escape_string($koneksi, trim($_POST['IdCustomer']));
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['IdNcbHd']));
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['TipeTransHd']));

if ($IdCustomer) {
?>
    <div class="row">
        <div class="col-sm">
            <?php

            $q20 = mysqli_query($koneksi, "SELECT
                                                tr_invoice_inflow.IdInvInf,
                                                tr_invoice_inflow.NoTransaksi,
                                                tr_invoice_inflow.Amount,
                                                tr_invoice_inflow.StatusInvInf,
                                                tr_invoice_inflow.IdProject,
                                                tr_invoice_inflow.InvDate,
                                                tr_invoice_inflow.InvDueDate,
                                                tr_project.NmProject,
                                                ms_customer.NmCustomer,
                                                tr_invoice_inflow.IdCustomer,
                                                tr_invoice_inflow.TypeTransaksi
                                            FROM
                                                tr_invoice_inflow,
                                                tr_project,
                                                ms_customer
                                            WHERE
                                                tr_invoice_inflow.IdCustomer = '$IdCustomer' AND
                                                tr_invoice_inflow.StatusInvInf = 'a' AND
                                                tr_invoice_inflow.IdProject = tr_project.IdProject AND
                                                tr_project.IdCustomer = ms_customer.IdCustomer
                                        ");
            $ada_q20 = mysqli_num_rows($q20);

            if ($ada_q20 == 0) {
                echo 'No data recorded for this customer';
            } else {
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
                            $IdInvInf = $data_q20['IdInvInf'];
                            $NoTransaksi = $data_q20['NoTransaksi'];
                            $FullAmount = $data_q20['Amount'];
                            $StatusInvInf = $data_q20['StatusInvInf'];
                            $IdProject = $data_q20['IdProject'];
                            $InvDate = $data_q20['InvDate'];
                            $InvDueDate = $data_q20['InvDueDate'];
                            $NmProject = $data_q20['NmProject'];
                            $IdCustomer  = $data_q20['IdCustomer'];
                            $TypeTransaksi = $data_q20['TypeTransaksi'];

                            //AMBIL COA
                            if ($TypeTransaksi == 'INV') {
                                $q6 = mysqli_query($koneksi, "SELECT
                                                                    tr_inv_hd.KdCoaDetailAr
                                                                from
                                                                    tr_inv_hd,
                                                                    mscoa4_detail
                                                                where
                                                                    tr_inv_hd.IdInvHd  = '$NoTransaksi' AND
                                                                    mscoa4_detail.KdCoaDetail = tr_inv_hd.KdCoaDetailAr
                                                            ");
                                $data_q6 = mysqli_fetch_assoc($q6);
                                $KdCoaDetailAr = $data_q6['KdCoaDetailAr'];
                            } else  if ($TypeTransaksi == 'IVM') {
                                $KdCoaDetailAr = '10004000';
                            }
                            
                         

                            //nama coa
                            $q40 = mysqli_query($koneksi, "SELECT
                                                                mscoa4_detail.NmCoaDetail AS NmCoaDetailAr
                                                            FROM
                                                                mscoa4_detail
                                                            WHERE
                                                                mscoa4_detail.KdCoaDetail  = '$KdCoaDetailAr'
                                                            ");
                            $data_q40 = mysqli_fetch_assoc($q40);
                            $NmCoaDetailAr = $data_q40['NmCoaDetailAr'];


                            //MENGAMBIL INV YAG SUDAH TERBAYAR
                            $q7 = mysqli_query($koneksi, "SELECT 
                                                            SUM(tr_ncb_dt.e_amount) AS TotalPaid
                                                        FROM
                                                            tr_ncb_dt,
                                                            tr_ncb_hd
                                                        WHERE
                                                            tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                            tr_ncb_dt.NoDetailTrans = '$IdInvInf' AND
                                                            tr_ncb_dt.IdNcbHd != '$IdNcbHd' AND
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
                                                                NoDetailTrans = '$IdInvInf' AND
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
                                <td scope="row"><?php echo $IdInvInf; ?></td>
                                <td><?php echo $NoTransaksi; ?></td>
                                <td><?php echo datetoindo($InvDate); ?></td>
                                <td><?php echo $IdProject . ' - ' . $NmProject; ?></td>
                                <td><?php echo $KdCoaDetailAr . ' - ' . $NmCoaDetailAr; ?></td>
                                <td class="text-right"><?php echo number_format($FullAmount, 0, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($TotalPaid, 0, ',', '.'); ?></td>
                                <td class="text-right">
                                    <?php echo number_format($TotalBalance, 0, ',', '.'); ?><br>
                                    <input type="text" id="myInput-<?php echo $NoVb; ?>" value="<?php echo round($TotalBalance); ?>" hidden>
                                    <a type="button" onclick="myFunction(<?php echo $NoVb; ?>)" value="Copy" class="btn btn-xs btn-warning "> <i class="fa-solid fa-copy fa-xs"></i></a>
                                </td>
                                <td class="text-right">
                                    <input type="number" class="form-control form-control-sm text-right" name="CurrentPay-<?php echo $NoVb; ?>" id="CurrentPay-<?php echo $NoVb; ?>" max="<?php echo $TotalBalance; ?>" min="0" required="true" onchange="kalkulator()" value="<?php echo $TotalCurrent; ?>" onclick="this.value=''">
                                </td>
                            </tr>

                            <input type="text" name="IdFinInvTag-<?php echo $NoVb; ?>" value="<?php echo $IdInvInf; ?>" hidden readonly>
                            <input type="text" name="TipeTrans-<?php echo $NoVb; ?>" value="C" hidden readonly>
                            <input type="text" name="KdCoaAcc-<?php echo $NoVb; ?>" value="<?php echo $KdCoaDetailAr; ?>" hidden readonly>
                            <input type="text" name="IdProjectTagihan-<?php echo $NoVb; ?>" value="<?php echo $IdProject; ?>" hidden readonly>
                            <input type="text" name="InvDate-<?php echo $NoVb; ?>" value="<?php echo $InvDate; ?>" hidden readonly>

                        <?php
                            $NoVb++;
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="8">TOTAL</th>
                            <th><input type="number" id="TotalNcbHdSatuan" class="form-control form-control-sm text-right" name="TotalNcbHdSatuan" required='true' min='10' step="any" value="0" readonly></th>
                        </tr>
                    </tfoot>
                </table>

                <input type="number" name="JumlahDataVb" value="<?php echo $NoVb - 1; ?>" id="JumlahDataVb" hidden readonly>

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
            <?php
            }
            ?>
        </div>
    </div>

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
