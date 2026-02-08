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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/DateTigaDigit.php');
include('../../../../../Function/MixFuncAll.php');

$Keywords_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_Keywords']));
$TglAwal_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwal']));
$TglAkhir_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhir']));
$TabSet = mysqli_real_escape_string($koneksi, trim($_POST['c_TabSet']));

// ubah format YYYY-MM-DD → DDMMYYYY
$TglAwalNama  = date("dmY", strtotime($TglAwal_Form));
$TglAkhirNama = date("dmY", strtotime($TglAkhir_Form));

$NamaFile = 'Purchase_5000_' . $TglAwalNama . '_' . $TglAkhirNama;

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


    $qAll = mysqli_query($koneksi, "SELECT 
                                        InvDate,
                                        InvNo,
                                        IdSupplier AS IdLawanTransaksi,
                                        IdTransaksi,
                                        TotalInv,
                                        IdFinInvTag AS IdFin,
                                        TypeTransaksiFinInvTag AS TipeFin,
                                        IdTaskHd AS IdTaskHdFin,
                                        KetFinInvTag AS KetFin
                                    FROM 
                                        tr_finance_invtagihan
                                    WHERE 
                                        InvDate BETWEEN '$TglAwal' AND '$TglAkhir'
                                        AND (
                                                InvNo        LIKE '$Keywords' OR
                                                IdTransaksi  LIKE '$Keywords' OR
                                                IdVoucherHd  LIKE '$Keywords'
                                            )
                                        AND TypeTransaksiFinInvTag in ('MVB') 
                                        AND StatusFinInvTag != 'v'

                                    UNION ALL

                                    SELECT 
                                        InvDate,
                                        InvNo,
                                        IdCustomer AS IdLawanTransaksi,
                                        NoTransaksi AS IdTransaksi,
                                        Amount AS TotalInv,
                                        IdInvInf AS IdFin,
                                        TypeTransaksi AS TipeFin,
                                        0 AS IdTaskHdFin,
                                        KetInvInflow AS KetFin
                                    FROM 
                                        tr_invoice_inflow
                                    WHERE 
                                        InvDate BETWEEN '$TglAwal' AND '$TglAkhir'
                                        AND (
                                                InvNo        LIKE '$Keywords' OR
                                                NoTransaksi  LIKE '$Keywords'
                                            )
                                        AND TypeTransaksi IN ('MVB', 'RMB')
                                        AND StatusInvInf != 'v'
                                ");

    $ada_qAll = mysqli_num_rows($qAll);


    if ($ada_qAll == 0) {
        echo 'No Data Recorded';
    } else {
        //===> supplier
        $SupplierList = [];
        $f01 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier");
        while ($r = mysqli_fetch_assoc($f01)) {
            $SupplierList[$r['IdSupplier']] = $r['NmSupplier'];
        }

        //===> Customer
        $CustomerList = [];
        $f02 = mysqli_query($koneksi, "SELECT IdCustomer, NmCustomer FROM ms_customer");
        while ($r = mysqli_fetch_assoc($f02)) {
            $CustomerList[$r['IdCustomer']] = $r['NmCustomer'];
        }

        //===> cash
        $KasList = [];
        $f03 = mysqli_query($koneksi, "SELECT IdMsKas,NmMsKas FROM ms_kas");
        while ($r = mysqli_fetch_assoc($f03)) {
            $KasList[$r['IdMsKas']] = $r['NmMsKas'];
        }

        //===> Mandor
        $MandorList = [];
        $f04 = mysqli_query($koneksi, "SELECT IdMandor,NmMandor FROM ms_mandor");
        while ($r = mysqli_fetch_assoc($f04)) {
            $MandorList[$r['IdMandor']] = $r['NmMandor'];
        }

        $BankList = [];
        $EmployeeList = [];
        $TipeTransaksi = [];



        //========================================================================================> Data collector Payment
        $MvbHdList = [];
        $t01 = mysqli_query($koneksi, "SELECT 
                                            IdMvb AS IdPoHd, 
                                            TotalInv AS TotalTagihan, 
                                            TotalDpp AS TotalDpp, 
                                            InvNo AS InvNo, 
                                            TotalPpn, 
                                            TotalPph, 
                                            IdSupplier AS IdSupplierHd
                                        FROM 
                                            tr_manualbill
                                        WHERE
                                            StatusMvb !='v'
                                        ");

        while ($row = mysqli_fetch_assoc($t01)) {
            $entry = [
                'TotalDpp'              => $row['TotalDpp'],
                'TotalPpn'              => $row['TotalPpn'],
                'TotalPph'              => $row['TotalPph'],
                'TotalTagihan'          => $row['TotalTagihan'],
                'InvNo'                 => $row['InvNo'],
                'IdSupplierHd'          => $row['IdSupplierHd'],
            ];

            $MvbHdList[$row['IdPoHd']][$row['TotalTagihan']][$row['InvNo']][$row['IdSupplierHd']] = $entry;
        }

        $MvbDtList = [];
        $t02 = mysqli_query($koneksi, "SELECT 
                                            tr_manualbill_dt.IdMvbDt,
                                            tr_manualbill_dt.NmDetailMvb,
                                            tr_manualbill_dt.NilaiDpp As DppSatuan,
                                            tr_manualbill_dt.NilaiPpn AS NilaiPpnSatuan,
                                            tr_manualbill_dt.NilaiPph AS NilaiPphSatuan,
                                            tr_manualbill_dt.Subtotal AS SubtotalSatuan,
                                            tr_manualbill_dt.IdMvb,
                                            tr_manualbill_dt.KdCoaDetail AS KdCoaAccSatuan,
                                            mscoa4_detail.NmCoaDetail AS NmCoaAccSatuan
                                        FROM
                                            tr_manualbill_dt 
                                            JOIN mscoa4_detail ON tr_manualbill_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                                        ");

        while ($row = mysqli_fetch_assoc($t02)) {
            $MvbDtList[$row['IdMvb']][] = [
                'IdMvbDt' => $row['IdMvbDt'],
                'DppSatuan' => $row['DppSatuan'],
                'NilaiPpnSatuan' => $row['NilaiPpnSatuan'],
                'NilaiPphSatuan' => $row['NilaiPphSatuan'],
                'SubtotalSatuan' => $row['SubtotalSatuan'],
                'NmDetailMvb' => $row['NmDetailMvb'],
                'KdCoaAccSatuan' => $row['KdCoaAccSatuan'],
                'NmCoaAccSatuan' => $row['NmCoaAccSatuan'],
            ];
        }

        $FpList = [];
        $t04 = mysqli_query($koneksi, "
                                    SELECT 
                                        tr_tax_hd.NoFaktur AS NoFp,
                                        tr_tax_hd.TglFaktur AS TglFp,
                                        tr_tax_hd.NoReferensi,
                                        tr_tax_hd.NoDoc AS NoInvFp
                                    FROM 
                                        tr_tax_hd
                                        JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax AND ms_tax.NmTax = 'PPN'
                                ");
        while ($row = mysqli_fetch_assoc($t04)) {
            // Buat key unik dari kombinasi NoReferensi dan NoInvFp
            $key = $row['NoReferensi'] . '|' . $row['NoInvFp'];

            $FpList[$key] = [
                'NoFp'  => $row['NoFp'],
                'TglFp' => $row['TglFp']
            ];
        }





        //========================================================================================> Function
        //get nama supplier
        function getNamaSupplier($IdSupplier, $SupplierList, $KasList, $BankList, $EmployeeList, $MandorList, $TipeTransaksi, $CustomerList)
        {
            // supplier numeric
            if (is_numeric($IdSupplier)) {
                return $SupplierList[$IdSupplier] ?? '<quote class="text-danger">Check Supplier</quote>';
            }

            // kas / bank: "cash,123" atau "bank,001"
            if (strpos($IdSupplier, ',') !== false) {
                [$tipe, $kode] = explode(',', $IdSupplier, 2);
                if ($tipe === 'cash') {
                    return $KasList[$kode] ?? '<quote class="text-danger">Check Cash</quote>';
                } elseif ($tipe === 'bank') {
                    return $BankList[$kode] ?? '<quote class="text-danger">Check Bank</quote>';
                }
            }

            // employee: mengandung titik (.)
            if (strpos($IdSupplier, '.') !== false) {
                return $EmployeeList[$IdSupplier] ?? '<quote class="text-danger">Check Employee</quote>';
            }

            // mandor / customer: mengandung -
            if (strpos($IdSupplier, '-') !== false) {
                if ($TipeTransaksi === 'VIN' or $TipeTransaksi === 'INV') {
                    return $CustomerList[$IdSupplier] ?? '<quote class="text-danger">Check Customer</quote>';
                } else {
                    return $MandorList[$IdSupplier] ?? '<quote class="text-danger">Check Mandor</quote>';
                }
            }

            // OTHER
            if (strpos($IdSupplier, '*INT*') !== false) {
                return '<quote class="text-danger"></quote>';
            }

            // fallback
            return '<quote class="text-danger">Check Supplier</quote>';
        }






        //========================================================================================> Start Tables
        echo ' <div class="card">';
        echo ' <div class="card-body">';
        echo ' <div class="table-responsive">';
        echo ' <table class="table table-sm table-hover text-nowrap " id="TableIdPurchase' . $TabSet . '">';
        echo ' <thead>';
        echo ' <tr>';
        echo ' <th>IdFin</th>';
        echo ' <th>Inv Date</th>';
        echo ' <th>Tax Inv Date</th>';
        echo ' <th>Comercial Inv</th>';
        echo ' <th>Ref</th>';
        echo ' <th>Tax Inv</th>';
        echo ' <th>Vendor Code</th>';
        echo ' <th>Vendor name</th>';
        echo ' <th>Item</th>';
        echo ' <th>Account</th>';
        echo ' <th>Account Name</th>';
        echo ' <th class="text-right">Unit price</th>';
        echo ' <th class="text-right">PPN</th>';
        echo ' <th class="text-right">PPH</th>';
        echo ' <th class="text-right">Total</th>';
        echo ' </tr>';
        echo ' </thead>';
        echo ' <tbody>';


        $NoUrut = 1;
        while ($data_qAll = mysqli_fetch_assoc($qAll)) {
            $TipeFin = $data_qAll['TipeFin'];
            $IdFin = $data_qAll['IdFin'];
            $InvDate = $data_qAll['InvDate'];
            $InvNo = $data_qAll['InvNo'];
            $IdSupplier = $data_qAll['IdLawanTransaksi'];
            $NmSupplier = getNamaSupplier($IdSupplier, $SupplierList, $KasList, $BankList, $EmployeeList, $MandorList, $TipeTransaksi, $CustomerList);

            $IdTransaksi = $data_qAll['IdTransaksi'];
            $TotalInv = $data_qAll['TotalInv'];
            $IdTaskHdFin = $data_qAll['IdTaskHdFin'];
            $KetFin = $data_qAll['KetFin'];

            //echo 'IdSupplier = ' . $IdSupplier;


            //==============> MANUAL BILLS SPS, SOS
            if (strpos($IdTransaksi, 'MVB') !== false || strpos($IdTransaksi, 'RMB') !== false) {

                //=============> faktur pajak
                $key = $IdTransaksi . '|' . $InvNo;
                if (isset($FpList[$key])) {
                    $data = $FpList[$key];
                    $NoFp = $data['NoFp'];
                    $TglFp = $data['TglFp'];

                    // Format tanggal jika perlu
                    if ($TglFp) {
                        $TglFp_tampil = DateTigaDigit($TglFp);
                    } else {
                        $TglFp_tampil = "-";
                    }
                } else {
                    $NoFp = "-";
                    $TglFp_tampil = "-";
                }

                if (isset($MvbHdList[$IdTransaksi][$TotalInv][$InvNo][$IdSupplier])) {
                    $data = $MvbHdList[$IdTransaksi][$TotalInv][$InvNo][$IdSupplier];

                    $TotalDpp       = $data['TotalDpp'];
                    $TotalPpn       = $data['TotalPpn'];
                    $TotalPph       = $data['TotalPph'];

                    if (isset($MvbDtList[$IdTransaksi])) {
                        $jumlahRowOp = count($MvbDtList[$IdTransaksi]);

                        /*
                        echo 'IdFin = ' . $IdFin . '<br>';
                        echo 'IdTransaksi = ' . $IdTransaksi . '<br>';
                        echo '<br>';
                        echo 'TotalDpp = ' . $TotalDpp . '<br>';
                        echo 'TotalPpn = ' . $TotalPpn . '<br>';
                        echo 'TotalPph = ' . $TotalPph . '<br>';
                        echo '<br>';
                        echo 'jumlahRowOp = ' . $jumlahRowOp . '<br>';
                        echo '=====================================<br>';
                        echo '<br>';
                        */

                        foreach ($MvbDtList[$IdTransaksi] as $detailOp) {
                            $IdMvbDt = $detailOp['IdMvbDt'];
                            $NmDetailMvb = $detailOp['NmDetailMvb'];
                            $DppSatuan = $detailOp['DppSatuan'];
                            $NilaiPpnSatuan = $detailOp['NilaiPpnSatuan'];
                            $NilaiPphSatuan = $detailOp['NilaiPphSatuan'];
                            $SubtotalSatuan = $detailOp['SubtotalSatuan'];
                            $KdCoaAccSatuan = $detailOp['KdCoaAccSatuan'];
                            $NmCoaAccSatuan = $detailOp['NmCoaAccSatuan'];

                            /*
                            echo 'IdMvbDt = ' . $IdMvbDt . '<br>';
                            echo '=====================================<br>';
                            echo '<br>';
                            */

                            echo "
                                    <tr>
                                        <td>$IdFin</td>
                                        <td data-order='$InvDate' data-search='$InvDate'>" . DateTigaDigit($InvDate) . "</td>
                                        <td data-order='$TglFp' data-search='$TglFp'>$TglFp_tampil</td>
                                        <td>$InvNo</td>
                                        <td>$IdTransaksi</td>
                                        <td>$NoFp</td>
                                        <td>$IdSupplier</td>
                                        <td>$NmSupplier</td>
                                        <td>$NmDetailMvb</td>
                                        <td>$KdCoaAccSatuan</td>
                                        <td>$NmCoaAccSatuan</td>
                                        <td class ='text-right'>" . fmtQty2($DppSatuan) . "</td>
                                        <td class ='text-right'>" . fmtQty2($NilaiPpnSatuan) . "</td>
                                        <td class ='text-right'>" . fmtQty2($NilaiPphSatuan) . "</td>
                                        <td class ='text-right'>" . fmtQty2($SubtotalSatuan) . "</td>
                                    </tr>
                                ";
                        }
                    }
                }
            }

            $NoUrut++;
        }


        echo '              </tbody>';
        echo '          </table>';
        echo '      </div>';
        echo '      </div>';
        echo '  </div>';
    }
}
?>

<!-- table prop -->
<script>
    $(function() {

        var namaFile = "<?= $NamaFile ?>";

        $("#TableIdPurchase<?php echo $TabSet; ?>").DataTable({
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
        }).buttons().container().appendTo('#TableIdPurchase<?php echo $TabSet; ?>_wrapper .col-md-6:eq(0)');

        $("#loaderIcon-Broker<?php echo $TabSet; ?>").hide();
    });
</script>