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

require_once('../../../../../../Connection/DbaConnection.php');
require_once('../../../../../../Library/inc.session.php');
require_once('../../../../../../Function/DateToIndo.php');
require_once('../../../../../../Function/TglMysql_Vuk.php'); 
require_once('../../../../../../Function/DatePendek.php');
require_once('../../../../../../Function/CompressImage.php');
require_once('../../../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier']));
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['IdNcbHd']));
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['TipeTransHd']));


if ($TipeTransHd == 'I') {
    $Pecah = explode(",", $IdSupplier);
    $IdSumberDana = $Pecah[0];
    $IdSumberDanaDetail = $Pecah[1];
?>
    <input type="text" id="IdSupplier" value="<?php echo $IdSupplier; ?>" name="IdSupplier" hidden readonly>
<?php

}


if ($IdSupplier) {
?>
    <div class="row">
        <div class="col-sm">
            <?php

            $q20 = mysqli_query($koneksi, "SELECT
                                            tr_finance_invtagihan.IdFinInvTag,
                                            tr_finance_invtagihan.InvNo,
                                            tr_finance_invtagihan.TotalInv AS FullAmount,
                                            tr_finance_invtagihan.TypeTransaksiFinInvTag,
                                            tr_finance_invtagihan.IdTransaksi,
                                            tr_finance_invtagihan.IdTaskHd,
                                            tr_finance_invtagihan.IdProject AS IdProjectTagihan,
                                            tr_finance_invtagihan.InvDate,
                                            tr_project.NmProject AS NmProjectTagihan
                                        FROM
                                            tr_finance_invtagihan,
                                            tr_project
                                        WHERE
                                            tr_finance_invtagihan.IdSupplier = '$IdSupplier' AND
                                            tr_finance_invtagihan.StatusFinInvTag = 'b' AND
                                            tr_finance_invtagihan.IdProject = tr_project.IdProject
                                    ");
            $ada_q20 = mysqli_num_rows($q20);

            if ($ada_q20 == 0) {
                echo 'No data recorded for this vendor';
            } else {
            ?>
                <table class="table table-sm table-hover" style="width:100%" id="TableIdVendor">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Inv No</th>
                            <th>Inv Date</th>
                            <th>Account</th>
                            <th>Project</th>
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
                            $TipeTrans = 'V';
                            $TypeTransaksiFinInvTag  = $data_q20['TypeTransaksiFinInvTag'];
                            $IdTransaksi  = $data_q20['IdTransaksi'];
                            $IdTaskHd_Tagihan = $data_q20['IdTaskHd'];
                            $IdProjectTagihan = $data_q20['IdProjectTagihan'];
                            $InvDate = $data_q20['InvDate'];
                            $NmProjectTagihan = $data_q20['NmProjectTagihan'];

                            //2000 material == MPO reguilar po
                            if ($TypeTransaksiFinInvTag == 'MPO') {
                                $q6 = mysqli_query($koneksi, "SELECT
                                                                tr_material_payment.TypePayment
                                                            FROM
                                                                tr_material_payment
                                                            WHERE
                                                                IdPoHd = '$IdTransaksi' AND
                                                                IdTaskHd = '$IdTaskHd_Tagihan' AND
                                                                StatusMaterialPay in ('c','d')
                                                        ");
                                $data_q6 = mysqli_fetch_assoc($q6);
                                $TypePayment = $data_q6['TypePayment'];

                                if ($TypePayment == 2 or $TypePayment == 3) {
                                    //DP to vendor (2) and pembayaran sebagain(3)
                                    $KdCoaAcc = '10008000'; //from coa setting nantinya
                                } else if ($TypePayment == 1) {
                                    //term 
                                    $KdCoaAcc = '20001000'; //AP
                                }
                            }

                            //1000 prelim == toptup + DPO
                            else if ($TypeTransaksiFinInvTag == 'PPO' or $TypeTransaksiFinInvTag == 'DPO') {
                                if ($IdSumberDana == 'cash') {
                                    $q30 = mysqli_query($koneksi, "SELECT KdCoaDetail  FROM ms_kas WHERE IdMsKas = '$IdSumberDanaDetail '");
                                } else if ($IdSumberDana == 'bank') {
                                    $q30 = mysqli_query($koneksi, "SELECT KdCoaDetail  FROM ms_bank WHERE IdMsBank = '$IdSumberDanaDetail '");
                                }

                                $data_q30 = mysqli_fetch_assoc($q30);
                                $KdCoaAcc = $data_q30['KdCoaDetail'];
                            }


                            //3000 SPS and SOS
                            else if ($TypeTransaksiFinInvTag == 'SPS' or $TypeTransaksiFinInvTag == 'SOS') {
                                $KdCoaAcc = '20001000';
                            }

                            //4000 
                            else if ($TypeTransaksiFinInvTag == 'U01') {
                                $KdCoaAcc = '10008000';
                            } else if ($TypeTransaksiFinInvTag == 'U02') {
                                $KdCoaAcc = '20001000';
                            } else if ($TypeTransaksiFinInvTag == 'U03') {
                                $KdCoaAcc = '20001000';
                            } else if ($TypeTransaksiFinInvTag == 'U04') {
                                $KdCoaAcc = '20001000';
                            }

                            //5000 sewa
                            else if ($TypeTransaksiFinInvTag == 'SW1') {
                                //dp
                                $KdCoaAcc = '10008000';
                            } else if ($TypeTransaksiFinInvTag == 'SW2') {
                                //payment
                                $KdCoaAcc = '20001000';
                            }

                            //5000 beli
                            else if ($TypeTransaksiFinInvTag == 'BL1') {
                                //dp
                                $KdCoaAcc = '10008000';
                            } else if ($TypeTransaksiFinInvTag == 'BL2') {
                                //payment
                                $KdCoaAcc = '20001000';
                            }

                            //5000 maintaina
                            else if ($TypeTransaksiFinInvTag == 'MA1') {
                                //dp
                                $KdCoaAcc = '10008000';
                            } else if ($TypeTransaksiFinInvTag == 'MA2') {
                                //payment
                                $KdCoaAcc = '20001000';
                            }


                            //MANUAL BILLS 
                            else if ($TypeTransaksiFinInvTag == 'MVB') {
                                //mabil nonor coa
                                $q100 = mysqli_query($koneksi, "SELECT
                                                                    ms_categorybills.KdCoaDetail as KdCoaDetail_Mvb
                                                                FROM
                                                                    tr_manualbill
                                                                    JOIN ms_categorybills ON tr_manualbill.IdKategoriBills = ms_categorybills.IdKategoriBills
                                                                WHERE
                                                                    tr_manualbill.InvNo = '$InvNo'
                                                            ");
                                $data_q100 = mysqli_fetch_assoc($q100);
                                $KdCoaAcc = $data_q100['KdCoaDetail_Mvb'];



                                //$KdCoaAcc = '20002000';
                                $q30 = mysqli_query($koneksi, "SELECT KdCoaDetail  FROM ms_kas WHERE IdMsKas = '$IdSumberDanaDetail '");




                                //
                            }

                            //VENDOR RETUR
                            else if ($TypeTransaksiFinInvTag == 'MPR') {
                                $KdCoaAcc = '20001000';
                            }

                            //TRANSAKSI TAX PPH
                            else if ($TypeTransaksiFinInvTag == 'PPH') {
                                $KdCoaAcc = '20004001';
                            }

                            //TRANSAKSI TAX PPN
                            else if ($TypeTransaksiFinInvTag == 'PPN') {
                                $KdCoaAcc = '20004998';
                            }

                            //KASBON
                            else if ($TypeTransaksiFinInvTag == 'PEL') {
                                //cek karyawan local atau cina
                                $parts = explode('-', $InvNo);
                                $IdEmployee = $parts[1];

                                $q50 = mysqli_query($koneksi, "SELECT
                                                                    ms_country.KdCoaKasbon AS KdCoaAcc
                                                                FROM
                                                                    ms_country
                                                                    JOIN payroll_ms_employee ON ms_country.IdCountry = payroll_ms_employee.IdCountry
                                                                WHERE
                                                                    payroll_ms_employee.IdEmployee = '$IdEmployee'
                                                            ");
                                $data_q50 = mysqli_fetch_assoc($q50);
                                $KdCoaAcc = $data_q50['KdCoaAcc'];
                            }

                            //pAYROLL pROCCESING ==> JAMINAN JAMSOSTEK
                            else if ($TypeTransaksiFinInvTag == 'PAY') {
                                $KdCoaAcc = '20003002';
                            }

                            //pAYROLL pROCCESING ==> Hutang gaji dibayar
                            else if ($TypeTransaksiFinInvTag == 'PCL') {
                                $KdCoaAcc = '20003001';
                            }

                            //retur sewa alat yang potong tagihan
                            else if ($TypeTransaksiFinInvTag == 'SPR') {
                                $KdCoaAcc = '60004008';
                            }

                            //Deposit
                            else if ($TypeTransaksiFinInvTag == 'DPS') {
                                $q50 = mysqli_query($koneksi, "SELECT
                                                                    KdCoaAcc
                                                                FROM
                                                                    tr_deposit_hd
                                                                WHERE
                                                                    NoTransaksi = '$IdTransaksi'
                                                            ");
                                $data_q50 = mysqli_fetch_assoc($q50);
                                $KdCoaAcc = $data_q50['KdCoaAcc'];
                            }


                            //nama coa
                            $q40 = mysqli_query($koneksi, "SELECT
                                                                mscoa4_detail.NmCoaDetail AS NmCoaAcc
                                                            FROM
                                                                mscoa4_detail
                                                            WHERE
                                                                mscoa4_detail.KdCoaDetail  = '$KdCoaAcc'
                                                            ");
                            $data_q40 = mysqli_fetch_assoc($q40);
                            $NmCoaAcc = $data_q40['NmCoaAcc'];


                            //MENGAMBIL INV YAG SUDAH TERBAYAR
                            $q7 = mysqli_query($koneksi, "SELECT 
                                                            SUM(e_amount) AS TotalPaid
                                                        FROM
                                                            tr_ncb_dt,
                                                            tr_ncb_hd
                                                        WHERE
                                                            tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                            tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                            tr_ncb_hd.IdNcbHd != '$IdNcbHd' AND
                                                            tr_ncb_hd.KeluarMasuk = 'K'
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
                                $TotalCurrent =  $TotalCurrentCek;
                            }

                            $TotalBalance_cek = $FullAmount - $TotalPaid - $TotalCurrent;
                            $TotalBalance = round($TotalBalance_cek, 2);

                            //echo '$TotalBalance_cek = '.$TotalBalance_cek.'<br>';
                            //echo '$TotalBalance = '.$TotalBalance.'<br>';

                        ?>
                            <tr>
                                <td scope="row">
                                    <?php echo $IdFinInvTag; ?><br>
                                    <input type="text" name="IdFinInvTag-<?php echo $NoVb; ?>" value="<?php echo $IdFinInvTag; ?>" hidden>
                                </td>
                                <td>
                                    <?php
                                    echo $InvNo . '<br>';


                                    if ($TypeTransaksiFinInvTag == 'MPR') {
                                        echo '<div class="badge badge-danger text-xs"> RETURN </div>';
                                    } else {
                                        echo "<quote class='text-muted'>$IdTransaksi</quote>";
                                    }
                                    ?>

                                </td>
                                <td>
                                    <quote hidden><?php echo $InvDate; ?></quote>
                                    <?php echo DateTigaDigit($InvDate); ?>
                                    <input type="text" name="InvDate-<?php echo $NoVb; ?>" value="<?php echo $InvDate; ?>" hidden>
                                </td>
                                <td>
                                    <?php echo $KdCoaAcc; ?><br>
                                    <quote class="text-muted"><?php echo $NmCoaAcc; ?></quote>
                                    <input type="text" name="KdCoaAcc-<?php echo $NoVb; ?>" value="<?php echo $KdCoaAcc; ?>" hidden>
                                </td>

                                <td>
                                    <?php echo $IdProjectTagihan; ?><br>
                                    <quote class="text-muted"><?php echo $NmProjectTagihan; ?></quote>
                                    <input type="number" name="IdProjectTagihan-<?php echo $NoVb; ?>" value="<?php echo $IdProjectTagihan; ?>" hidden>
                                </td>
                                <td class="text-right"><?php echo number_format($FullAmount, 0, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($TotalPaid, 0, ',', '.'); ?></td>
                                <td class="text-right">
                                    <?php echo number_format($TotalBalance, 0, ',', '.'); ?><br>
                                    <input type="text" id="myInput-<?php echo $NoVb; ?>" value="<?php echo round($TotalBalance); ?>" hidden>
                                    <a type="button" onclick="myFunction(<?php echo $NoVb; ?>)" value="Copy"
                                        class="btn btn-xs btn-warning">
                                        <i class="fa-solid fa-copy fa-xs"></i>
                                    </a>
                                </td>
                                <td class="text-right">
                                    <?php
                                    /*
                                    //MATERIAL RETUR
                                    if ($TypeTransaksiFinInvTag == 'MPR') {
                                    ?>
                                        <input type="number" class="form-control form-control-sm text-right" name="CurrentPay-<?php echo $NoVb; ?>" id="CurrentPay-<?php echo $NoVb; ?>" min="<?php echo $TotalBalance; ?>" max="0" required="true" onchange="kalkulator()" value="<?php echo $TotalCurrent; ?>" onclick="this.value=''">
                                        <input type="number" class="form-control form-control-sm text-right" name="CurrentPay-<?php echo $NoVb; ?>" id="CurrentPay-<?php echo $NoVb; ?>" min="<?php echo $TotalBalance; ?>" max="0" required="true" onchange="kalkulator()" value="<?php echo $TotalCurrent; ?>" onclick="this.value=''">

                                    <?php
                                    }

                                    //MANUAL BILLS
                                    else if ($TypeTransaksiFinInvTag == 'MVB') {
                                    ?>
                                        <input type="number" class="form-control form-control-sm text-right" name="CurrentPay-<?php echo $NoVb; ?>" id="CurrentPay-<?php echo $NoVb; ?>" required="true" onchange="kalkulator()" value="<?php echo $TotalCurrent; ?>" onclick="this.value=''">
                                    <?php
                                    }

                                    //OTHERS
                                    else {
                                    ?>
                                        <input type="number" class="form-control form-control-sm text-right" name="CurrentPay-<?php echo $NoVb; ?>" id="CurrentPay-<?php echo $NoVb; ?>" max="<?php echo $TotalBalance; ?>" min="0" required="true" onchange="kalkulator()" value="<?php echo $TotalCurrent; ?>" onclick="this.value=''">
                                    <?php
                                    }
                                    */
                                    ?>

                                    <?php
                                    $displayValue = number_format($TotalCurrent, 2, ',', '.'); // Format tampilan
                                    $realValue = number_format($TotalCurrent, 2, '.', '');    // Format asli untuk kirim

                                    // MATERIAL RETUR
                                    if ($TypeTransaksiFinInvTag == 'MPR') {
                                    ?>
                                        <!-- Tampil untuk user -->
                                        <input type="text" class="form-control form-control-sm text-right"
                                            id="CurrentPayDisplay-<?php echo $NoVb; ?>"
                                            value="<?php echo $displayValue; ?>"
                                            onclick="this.select()"
                                            oninput="updateHiddenValue('<?php echo $NoVb; ?>')">

                                        <!-- Hidden untuk kirim -->
                                        <input type="hidden"
                                            name="CurrentPay-<?php echo $NoVb; ?>"
                                            id="CurrentPay-<?php echo $NoVb; ?>"
                                            value="<?php echo $realValue; ?>">

                                    <?php
                                    }

                                    // MANUAL BILLS
                                    else if ($TypeTransaksiFinInvTag == 'MVB') {
                                    ?>
                                        <input type="text" class="form-control form-control-sm text-right"
                                            id="CurrentPayDisplay-<?php echo $NoVb; ?>"
                                            value="<?php echo $displayValue; ?>"
                                            onclick="this.select()"
                                            oninput="updateHiddenValue('<?php echo $NoVb; ?>')">

                                        <input type="hidden"
                                            name="CurrentPay-<?php echo $NoVb; ?>"
                                            id="CurrentPay-<?php echo $NoVb; ?>"
                                            value="<?php echo $realValue; ?>">

                                    <?php
                                    }

                                    // OTHERS
                                    else {
                                    ?>
                                        <input type="text" class="form-control form-control-sm text-right"
                                            id="CurrentPayDisplay-<?php echo $NoVb; ?>"
                                            value="<?php echo $displayValue; ?>"
                                            onclick="this.select()"
                                            oninput="updateHiddenValue('<?php echo $NoVb; ?>')">

                                        <input type="hidden"
                                            name="CurrentPay-<?php echo $NoVb; ?>"
                                            id="CurrentPay-<?php echo $NoVb; ?>"
                                            value="<?php echo $realValue; ?>">

                                    <?php
                                    }
                                    ?>

                                </td>
                            </tr>

                            <input type="text" name="TipeTrans-<?php echo $NoVb; ?>" value="<?php echo $TipeTrans; ?>" hidden>
                        <?php
                            $NoVb++;
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="8">TOTAL</th>
                            <th>
                                <!-- Display untuk user -->
                                <input type="text" id="TotalNcbHdSatuanDisplay"
                                    class="form-control form-control-sm text-right" readonly>

                                <!-- Hidden untuk submit -->
                                <input type="hidden" id="TotalNcbHdSatuan"
                                    name="TotalNcbHdSatuan" value="0">
                            </th>
                        </tr>
                    </tfoot>


                </table>
                <input type="number" name="JumlahDataVb" value="<?php echo $NoVb - 1; ?>" id="JumlahDataVb" hidden>
            <?php
            }
            ?>
            <!-- fungsi calculator subtotal 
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
            -->

            <script>
                function kalkulator() {
                    var JumlahDataVb = document.getElementById('JumlahDataVb').value;

                    var TotalVbPilih = 0;
                    for (var i = 1; i <= JumlahDataVb; i++) {
                        var val = parseFloat(document.getElementById('CurrentPay-' + i).value || 0);
                        TotalVbPilih += val;
                    }

                    // Set hidden (asli)
                    document.getElementById('TotalNcbHdSatuan').value = TotalVbPilih.toFixed(2);

                    // Set display (format Indonesia)
                    document.getElementById('TotalNcbHdSatuanDisplay').value =
                        new Intl.NumberFormat('id-ID', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }).format(TotalVbPilih);
                }
            </script>


        </div>
    </div>

    <!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>

    <!-- table properies -->
    <script>
        $(function() {
            $('#TableIdVendor').DataTable({
                "paging": false,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": false,
                "autoWidth": false,
                "responsive": false,
                "language": {
                    "decimal": ",",
                    "thousands": "."
                }
            });
        });
    </script>

    <!-- copy button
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
    --->

    <script>
        function myFunction(noVb) {
            // Ambil nilai asli dari hidden myInput
            let value = document.getElementById("myInput-" + noVb).value;

            // Format untuk tampilan
            let formattedValue = new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(value);

            // Set tampilan dan hidden
            document.getElementById("CurrentPayDisplay-" + noVb).value = formattedValue;
            document.getElementById("CurrentPay-" + noVb).value = parseFloat(value).toFixed(2);

            // Copy ke clipboard
            navigator.clipboard.writeText(value).then(() => {
                console.log("Copied to clipboard: " + value);
            }).catch(err => {
                console.error("Clipboard copy failed", err);
            });

            // Jalankan kalkulator kalau ada
            if (typeof kalkulator === "function") {
                kalkulator();
            }
        }

        function updateHiddenValue(noVb) {
            let inputEl = document.getElementById("CurrentPayDisplay-" + noVb);
            let raw = inputEl.value;

            // Ganti koma dengan titik untuk parsing angka
            let numericValue = parseFloat(raw.replace(/\./g, '').replace(',', '.')) || 0;

            // Simpan ke hidden (format PHP dengan 2 desimal)
            document.getElementById("CurrentPay-" + noVb).value = numericValue.toFixed(2);

            // Cek apakah user sedang mengetik koma dan angka desimal
            let parts = raw.split(',');
            if (parts.length > 1) {
                // Ada desimal → format ribuan hanya untuk bagian integer, lalu gabung lagi dengan bagian desimal yg diketik user
                let intPart = parts[0].replace(/\./g, '');
                let decPart = parts[1].replace(/[^0-9]/g, ''); // hanya angka
                inputEl.value = new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0
                }).format(intPart) + ',' + decPart;
            } else {
                // Tidak ada desimal → format ribuan biasa tanpa ,00
                inputEl.value = new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(numericValue);
            }

            // Jalankan kalkulator
            if (typeof kalkulator === "function") {
                kalkulator();
            }
        }
    </script>

<?php
}
