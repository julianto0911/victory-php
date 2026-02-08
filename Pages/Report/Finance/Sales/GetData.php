<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


//mengambil session login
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
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateTigaDigit.php');
include('../../../../Function/MixFuncAll.php');

$Keywords_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_Keywords']));
$TglAwal_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwal']));
$TglAkhir_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhir']));

// ubah format YYYY-MM-DD → DDMMYYYY
$TglAwalNama  = date("dmY", strtotime($TglAwal_Form));
$TglAkhirNama = date("dmY", strtotime($TglAkhir_Form));

$NamaFile = 'Sales_' . $TglAwalNama . '_' . $TglAkhirNama;



if ($Keywords_Form or ($TglAwal_Form and $TglAkhir_Form)) {

    if ($Keywords_Form == '') {
        $Keywords = '%';
    } else {
        $Keywords = '%' . $Keywords_Form . '%';
    }

    if ($TglAwal_Form != '') {
        $TglAwal =  TglMysql_Vuk($TglAwal_Form);
    } else {
        $TglAwal = '1990-01-01';
    }

    if ($TglAkhir_Form != '') {
        $TglAkhir =  TglMysql_Vuk($TglAkhir_Form);
    } else {
        $TglAkhir = '3000-12-31';
    }

    //ambil data dari view
    $q1 = mysqli_query($koneksi, "SELECT
                                        view_salesinv.IdInvGab,
                                        view_salesinv.FromTrans
                                    FROM
                                        view_salesinv
                                    WHERE
                                        view_salesinv.IdInvGab like '$Keywords' AND
                                        view_salesinv.TglInvGab BETWEEN '$TglAwal' AND '$TglAkhir' AND
                                        view_salesinv.FromTrans = 1

                                ");

    $ada_q1 = mysqli_num_rows($q1);


    //func
    $CustomerList = [];
    $q100 = mysqli_query($koneksi, "SELECT
                                        IdCustomer,
                                        NmCustomer
                                    FROM
                                        ms_customer
                                ");
    while ($r = mysqli_fetch_assoc($q100)) {
        $CustomerList[$r['IdCustomer']] = $r['NmCustomer'];
    }

    //end func

    if ($ada_q1 == 0) {
        echo '<script>$("#loaderIcon-Broker").hide();</script>';
        echo 'No Data recorded';
    } else {
?>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover text-nowrap" id='TableSales'>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Commercial Inv</th>
                                <th>Tax Inv</th>
                                <th>Customer</th>
                                <th>Details</th>
                                <th>Account</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-right">Amount</th>
                                <th class="text-right">PPN</th>
                                <th class="text-right">PPH</th>
                                <th class="text-right">Net Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $UrutInv = 1;
                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $IdInvGab = $data_q1['IdInvGab'];
                                $FromTrans = $data_q1['FromTrans']; //1=sales inv; 2:material inv

                                //FromTrans == 1; FINANCE INV ==> hanya yang sudah approve atau sudah bayar
                                if ($FromTrans == '1') {

                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                    hd.TglInv,
                                                                    hd.TransCode,
                                                                    hd.StatusCode,
                                                                    hd.NoFaktur,
                                                                    hd.IdCustomer,
                                                                    dt.NmInvDt AS Keterangan,
                                                                    dt.QtyInvDt AS Qty,
                                                                    dt.UnitPriceInvDt AS DppSatuan,
                                                                    dt.SubtotalInvDt AS SubtotalDpp,
                                                                    ppn.NilaiTax AS PersenPpn,
                                                                    pph.NilaiTax AS PersenPph,
                                                                    dt.KdCoaInvDt AS KdCoaSatuan,
                                                                    coa.NmCoaDetail AS NmCoaSatuan,
                                                                    hd.NilaiPpn,
                                                                    hd.NilaiPph,
                                                                    hd.TotalDpp
                                                                FROM 
                                                                    tr_inv_hd hd
                                                                    JOIN tr_inv_dt dt ON hd.IdInvHd = dt.IdInvHd
                                                                    JOIN mscoa4_detail coa ON dt.KdCoaInvDt = coa.KdCoaDetail
                                                                    LEFT JOIN ms_tax ppn ON ppn.IdTax = hd.IdPpn
                                                                    LEFT JOIN ms_tax pph ON pph.IdTax = hd.IdPph
                                                                WHERE 
                                                                    hd.StatusInvHd IN ('d','e')
                                                                    AND hd.IdInvHd = '$IdInvGab'
                                                            ");

                                }

                                //FromTrans == 2; SALES INV ==> hanya yang sudah approve atau sudah bayar
                                /*
                                else if ($FromTrans == '2') {
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_material_sales_hd.InvDate AS TglInv,
                                                    tr_tax_hd.NoFaktur AS NoFpLengkap,
                                                    tr_material_sales_hd.IdCustomer
                                                FROM
                                                    tr_material_sales_hd
                                                    JOIN tr_tax_hd ON tr_material_sales_hd.IdSalesHd = tr_tax_hd.NoDoc
                                                    JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax
                                                WHERE
                                                    tr_material_sales_hd.StatusSalesHd in('f','g') AND
                                                    tr_material_sales_hd.IdSalesHd = '$IdInvGab' AND
                                                    ms_tax.NmTax = 'PPN' 
                                            ");
                                }
                                */

                                //result
                                while ($data_q2 = mysqli_fetch_assoc($q2)) {

                                    //General
                                    $TglInv = $data_q2['TglInv'];

                                    //faktur pajak
                                    $TransCode = $data_q2['TransCode'];
                                    $StatusCodeMix = $data_q2['StatusCode'];
                                    $StatusCode = str_pad($StatusCodeMix, 2, "0", STR_PAD_LEFT);
                                    $NoFaktur = $data_q2['NoFaktur'];
                                    $NoFpLengkap = $TransCode . $StatusCode . $NoFaktur;

                                    //customer
                                    $IdCustomer = $data_q2['IdCustomer'];
                                    if (isset($CustomerList[$IdCustomer])) {
                                        $NmCustomer = $CustomerList[$IdCustomer];
                                        $CustTampil = $IdCustomer . ' - ' . $NmCustomer;
                                    }

                                    //Items
                                    $Keterangan = $data_q2['Keterangan'];
                                    $Qty = $data_q2['Qty'];
                                    $DppSatuan = $data_q2['DppSatuan'];
                                    $SubtotalDpp = $data_q2['SubtotalDpp'];

                                    $NilaiPpnHd = $data_q2['NilaiPpn'];
                                    $NilaiPphHd = $data_q2['NilaiPph'];
                                    $TotalDppHd = $data_q2['TotalDpp'];

                                    //tax
                                    $PersenPpn = $data_q2['PersenPpn'];
                                    $PersenPph = $data_q2['PersenPph'];

                                    $NilaiPpnSatuan = ($SubtotalDpp / $TotalDppHd) * $NilaiPpnHd;
                                    $NilaiPphSatuan = ($SubtotalDpp / $TotalDppHd) * $NilaiPphHd;

                                    /*
                                    $NilaiPpnSatuan = fixFloat2(($SubtotalDpp * $PersenPpn) / 100);
                                    $NilaiPphSatuan = 0 - fixFloat2(($SubtotalDpp * $PersenPph) / 100);
                                    */

                                    $RowTotal = $SubtotalDpp + $NilaiPpnSatuan + $NilaiPphSatuan;

                                    //coa
                                    $KdCoaSatuan = $data_q2['KdCoaSatuan'];
                                    $NmCoaSatuan = $data_q2['NmCoaSatuan'];
                                    $NmCoaTampil = $KdCoaSatuan . '-' . $NmCoaSatuan;


                                    echo "
                                        <tr>
                                            <td>$UrutInv</td>
                                            <td data-order='$TglInv' data-search='$TglInv'>" . DateTigaDigit($TglInv) . "</td>
                                            <td>$IdInvGab</td>
                                            <td>$NoFpLengkap</td>
                                            <td>$CustTampil</td>
                                            <td>$Keterangan</td>
                                            <td>$NmCoaTampil</td>
                                            <td class='text-right'>" . fmtQty2($Qty) . "</td>
                                            <td class='text-right'>" . fmtQty2($DppSatuan) . "</td>
                                            <td class='text-right'>" . fmtQty2($SubtotalDpp) . "</td>
                                            <td class='text-right'>" . fmtQty2($NilaiPpnSatuan) . "</td>
                                            <td class='text-right'>" . fmtQty2($NilaiPphSatuan) . "</td>
                                            <td class='text-right'>" . fmtQty2($RowTotal) . "</td>
                                        </tr>
                                    ";
                                }
                                $UrutInv++;
                            }
                            ?>
                        </tbody>
                    </table>

                    <!-- table prop -->
                    <script>
                        $(function() {

                            var namaFile = "<?= $NamaFile ?>";

                            $("#TableSales").DataTable({
                                "paging": false,
                                "lengthChange": true,
                                "searching": true,
                                "ordering": true,
                                "info": true,
                                "autoWidth": false,
                                "responsive": false,
                                "order": [1, "asc"],
                                buttons: [{
                                        extend: "copy",
                                        className: "btn-xs mr-2"
                                    },
                                    {
                                        extend: "csv",
                                        className: "btn-xs mr-2",
                                        title: namaFile
                                    },
                                    {
                                        extend: "excel",
                                        className: "btn-xs mr-2",
                                        title: namaFile
                                    },
                                    {
                                        extend: "pdf",
                                        className: "btn-xs mr-2",
                                        title: namaFile
                                    },
                                    {
                                        extend: "print",
                                        className: "btn-xs mr-2",
                                        title: namaFile
                                    }
                                ]
                            }).buttons().container().appendTo('#TableSales_wrapper .col-md-6:eq(0)');

                            $("#loaderIcon-Broker").hide();
                        });
                    </script>
                </div>
            </div>
        </div>
<?php
    }
}
