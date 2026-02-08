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

// ubah format YYYY-MM-DD → DDMMYYYY
$TglAwalNama  = date("dmY", strtotime($TglAwal_Form));
$TglAkhirNama = date("dmY", strtotime($TglAkhir_Form));

$NamaFile = 'Purchase_2000_' . $TglAwalNama . '_' . $TglAkhirNama;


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
                                        IdTaskHd AS IdTaskHdFin
                                    FROM 
                                        tr_finance_invtagihan
                                    WHERE 
                                        InvDate BETWEEN '$TglAwal' AND '$TglAkhir'
                                        AND (
                                                InvNo        LIKE '$Keywords' OR
                                                IdTransaksi  LIKE '$Keywords' OR
                                                IdVoucherHd  LIKE '$Keywords'
                                            )
                                        AND TypeTransaksiFinInvTag in ('MPO','MPR','00')

                                    UNION ALL

                                    SELECT 
                                        InvDate,
                                        InvNo,
                                        IdCustomer AS IdLawanTransaksi,
                                        NoTransaksi AS IdTransaksi,
                                        Amount AS TotalInv,
                                        IdInvInf AS IdFin,
                                        TypeTransaksi AS TipeFin,
                                        0 AS IdTaskHdFin
                                    FROM 
                                        tr_invoice_inflow
                                    WHERE 
                                        InvDate BETWEEN '$TglAwal' AND '$TglAkhir'
                                        AND (
                                                InvNo        LIKE '$Keywords' OR
                                                NoTransaksi  LIKE '$Keywords'
                                            )
                                        AND TypeTransaksi IN ('MPO', 'MPR')
                                ");

    $ada_qAll = mysqli_num_rows($qAll);


    //========================================================================================> Data collector Master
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
    $MpoList = [];
    $MpoMatchList = [];
    $t01 = mysqli_query($koneksi, "SELECT IdPoHd, TotalTagihan, TypePayment, TotalDpp, IdMaterialPayment, NilaiDpOffset, TotalPpn, TotalPph, IdTaskHd FROM tr_material_payment");
    while ($row = mysqli_fetch_assoc($t01)) {
        $entry = [
            'TypePayment'       => $row['TypePayment'],
            'TotalDpp'          => $row['TotalDpp'],
            'IdMaterialPayment' => $row['IdMaterialPayment'],
            'NilaiDpOffset'     => $row['NilaiDpOffset'],
            'TotalPpn'          => $row['TotalPpn'],
            'TotalPph'          => $row['TotalPph'],
            'TotalTagihan'      => $row['TotalTagihan'],
            'IdTaskHd'          => $row['IdTaskHd'],

        ];

        // Pisahkan langsung ke 2 list
        if ($row['TypePayment'] == '100') {
            $MpoMatchList[$row['IdPoHd']][$row['TotalTagihan']] = $entry;
        } else {
            $MpoList[$row['IdPoHd']][$row['TotalTagihan']][$row['IdTaskHd']]  = $entry;
        }
    }

    $GrnList = [];
    $t02 = mysqli_query($koneksi, "SELECT 
                                    tr_gr_dt.IdBarang,
                                    tr_gr_dt.QtyTerima,
                                    tr_gr_hd.IdPayment,
                                    tr_gr_dt.IdPoReqDt
                                FROM
                                    tr_gr_dt
                                    JOIN tr_gr_hd ON tr_gr_dt.IdGrHd = tr_gr_hd.IdGrHd 
                                WHERE
                                    QtyTerima > 0
                                ");
    while ($row = mysqli_fetch_assoc($t02)) {
        $GrnList[$row['IdPayment']][] = [
            'IdBarang' => $row['IdBarang'],
            'QtyTerima' => $row['QtyTerima'],
            'IdPoReqDt' => $row['IdPoReqDt']
        ];
    }


    $UnitPriceList = [];
    $t03 = mysqli_query($koneksi, "
                                    SELECT IdPoReqDt, HargaSatuan
                                    FROM tr_po_dt
                                ");
    while ($row = mysqli_fetch_assoc($t03)) {
        // Gunakan 1 harga per IdPoReqDt
        if (!isset($UnitPriceList[$row['IdPoReqDt']])) {
            $UnitPriceList[$row['IdPoReqDt']] = $row['HargaSatuan'];
        }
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

        // Composite key
        $key = $row['NoReferensi'] . '|' . $row['NoInvFp'];

        // Store data
        $FpList[$key] = [
            'NoFp'  => $row['NoFp'],
            'TglFp' => $row['TglFp']
        ];
    }

    //========================================================================================> Functions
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

    // selish antara harga GR dan harga dpp payment
    function getSelisih($GrnList, $IdPayment, $UnitPriceList, $TotalDpp)
    {
        $total = 0;
        foreach ($GrnList[$IdPayment] as $item) {
            if (isset($UnitPriceList[$item['IdPoReqDt']])) {
                $harga = fixFloat2($UnitPriceList[$item['IdPoReqDt']]);
                $total += (count($GrnList[$IdPayment]) == 1) ? $TotalDpp : ($item['QtyTerima'] * $harga);
            }
        }
        return ($TotalDpp - $total);
    }








    if ($ada_qAll == 0) {
        echo 'No Data Recorded';
    } else {
        echo '  <div class="card">';
        echo '      <div class="card-body">';
        echo '          <div class="table-responsive">';
        echo '          <table class="table table-sm table-hover text-nowrap" id = "TableIdPurchase">';
        echo '              <thead>';
        echo '                  <tr>';
        echo '                      <th>IdFin</th>';
        echo '                      <th>Inv Date</th>';
        echo '                      <th>Tax Inv Date</th>';
        echo '                      <th>Comercial Inv</th>';
        echo '                      <th>Ref</th>';
        echo '                      <th>Tax Inv</th>';
        echo '                      <th>Vendor Code</th>';
        echo '                      <th>Vendor name</th>';
        echo '                      <th>Tipe Payment</th>';
        echo '                      <th>ID Payment</th>';
        echo '                      <th class ="text-right">Down Payment</th>';

        echo '                      <th>Item</th>';
        echo '                      <th class ="text-right">Qty</th>';
        echo '                      <th class ="text-right">Harga</th>';
        echo '                      <th class ="text-right">Subtotal</th>';
        echo '                      <th class ="text-right">Misc</th>';
        echo '                      <th class ="text-right">Net Subtotal</th>';
        echo '                      <th class ="text-right">PPN</th>';
        echo '                      <th class ="text-right">PPH</th>';
        echo '                      <th class ="text-right">Total</th>';
        echo '                  </tr>';
        echo '              </thead>';
        echo '              <tbody>';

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

            

            //=============> faktur pajak
            $key = $IdTransaksi . '|' . $InvNo;
            if (isset($FpList[$key])) {
                $NoFp  = $FpList[$key]['NoFp'];
                $TglFp_dba = $FpList[$key]['TglFp'];

                if ($TglFp) {
                    $TglFp = DateTigaDigit($TglFp_dba);
                } else {
                    $TglFp = "-";
                }
            }

            //==============> 2000
            if (strpos($IdTransaksi, 'MPO') !== false) {

                // DEFAULT supaya variabel selalu aman
                $TypePayment = null;
                $TotalDpp = 0;
                $IdPayment = null;
                $TipePayPakai = null;



                //MATCHING
                if ($TipeFin == '00') {
                    if (isset($MpoMatchList[$IdTransaksi][$TotalInv])) {

                        $data = $MpoMatchList[$IdTransaksi][$TotalInv];
                        $TypePayment = $data['TypePayment'];
                        $TipePayPakai = 'MT'; //TypePayment == 100
                    }
                }

                //SELAIN MATCHING
                else {
                    if (isset($MpoList[$IdTransaksi][$TotalInv][$IdTaskHdFin])) {

                        $data = $MpoList[$IdTransaksi][$TotalInv][$IdTaskHdFin];
                        $TypePayment = $data['TypePayment'];



                        switch ($TypePayment) {
                            case '2':
                                $TipePayPakai = 'DP';
                                break;

                            case '1':
                            case '3': // parsial
                                $TipePayPakai = 'SP';
                                break;

                            case '5':
                                $TipePayPakai = 'RD';
                                break;

                            default:
                                $TipePayPakai = 'OT';
                        }
                    }
                }

                

                $TotalTagihan   = $data['TotalTagihan'];
                $IdPayment   = $data['IdMaterialPayment'];
                $TotalDpp    = $data['TotalDpp'];
                $TotalPpn   = $data['TotalPpn'];
                $TotalPph   = $data['TotalPph'];
                $NilaiDpOffset = $data['NilaiDpOffset'];
            }
            
            


            //=============> PEMILIHAN
            //DP
            if ($TipePayPakai == 'DP') {
                $Qty = 0;
                $HargaSatuan = 0;
                $Subtotal = $Qty * $HargaSatuan;
                $Keterangan = 'DP To Vendor';

                $TotalDownPay = $TotalInv;
                $IdBarang = '-';

                $TglFp = '-';
                $NoFp = '-';

                $SelishPerRow = 0;
                $NetSubtotal = $Subtotal + $SelishPerRow;

                echo "
                        <tr>
                            <td>$IdFin</td>
                            <td data-order='$InvDate' data-search='$InvDate'>" . DateTigaDigit($InvDate) . "</td>
                            <td data-order='$TglFp_dba' data-search='$TglFp_dba'>" . ($TglFp) . "</td>
                            <td>$InvNo</td>
                            <td>$IdTransaksi</td>
                            <td>$NoFp</td>
                            <td>$IdSupplier</td>
                            <td>$NmSupplier</td>
                            <td>$Keterangan</td>
                            <td>$IdPayment</td>
                            <td class ='text-right'>" . fmtQty2($TotalDownPay) . "</td>
                            <td>$IdBarang</td>
                            <td  class ='text-right'>" . fmtQty2($Qty) . "</td>
                            <td  class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                            <td class ='text-right'>" . fmtQty2($Subtotal) . "</td>
                            <td class ='text-right'>" . fmtQty2($SelishPerRow) . "</td>
                            <td class ='text-right'>" . fmtQty2($NetSubtotal) . "</td>
                            <td  class ='text-right'>" . fmtQty2($TotalPpn) . "</td>
                            <td  class ='text-right'>" . fmtQty2($TotalPph) . "</td>
                            <td  class ='text-right'>" . fmtQty2($TotalDownPay) . "</td>
                        </tr>
                    ";
            }

            //sp
            else if ($TipePayPakai == 'SP') {
                //$Qty = 'SP';
                //$HargaSatuan = 'SP';
                //$Subtotal = 'SP';
                $Keterangan = 'Single Payment';
                //$TotalDownPay = '0';
            }

            //mt
            else if ($TipePayPakai == 'MT') {
                //$Qty = 'MT';
                //$HargaSatuan = 'MT';
                //$Subtotal = 'MT';
                $Keterangan = 'Matching';
                //$TotalDownPay = '0';
            }

            //retur vendor DP
            else if ($TipePayPakai == 'RD') {
                $Qty = 0;
                $HargaSatuan = 0;
                $Subtotal = $Qty * $HargaSatuan;
                $Keterangan = 'DP Refund';

                $TotalDownPay = 0 - $TotalInv;
                $IdBarang = '-';

                $TglFp = '-';
                $NoFp = '-';

                $SelishPerRow = 0;
                $NetSubtotal = $Subtotal + $SelishPerRow;

                echo "
                        <tr>
                            <td>$IdFin</td>
                            <td data-order='$InvDate' data-search='$InvDate'>" . DateTigaDigit($InvDate) . "</td>
                            <td data-order='$TglFp_dba' data-search='$TglFp_dba'>" . ($TglFp) . "</td>
                            <td>$InvNo</td>
                            <td>$IdTransaksi</td>
                            <td>$NoFp</td>
                            <td>$IdSupplier</td>
                            <td>$NmSupplier</td>
                            <td>$Keterangan</td>
                            <td>$IdPayment</td>
                            <td class ='text-right'>" . fmtQty2($TotalDownPay) . "</td>
                            <td>$IdBarang</td>
                            <td  class ='text-right'>" . fmtQty2($Qty) . "</td>
                            <td  class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                            <td class ='text-right'>" . fmtQty2($Subtotal) . "</td>
                            <td class ='text-right'>" . fmtQty2($SelishPerRow) . "</td>
                            <td class ='text-right'>" . fmtQty2($NetSubtotal) . "</td>
                            <td  class ='text-right'>" . fmtQty2($TotalPpn) . "</td>
                            <td  class ='text-right'>" . fmtQty2($TotalPph) . "</td>
                            <td  class ='text-right'>" . fmtQty2($TotalDownPay) . "</td>
                        </tr>
                    ";
            }

            //ot
            else {
                $Keterangan = '<quote class="text-danger">Others</quote>';
            }

            

            //==============> 2000
            if (strpos($IdTransaksi, 'MPO') !== false) {
                if (isset($GrnList[$IdPayment])) {

                    $jumlahRowGrn = count($GrnList[$IdPayment]);
                    $selisih = getSelisih($GrnList, $IdPayment, $UnitPriceList, $TotalDpp);
                    
                    //echo 'selisih = '.$selisih.'<br>';

                    //helper 
                    //$gt_NetSubtotal = 0;
                    //$gt_Selisih = 0;
                    //$gt_Subtotal = 0;
                    //$gt_NilaiPpn = 0;
                    //$gt_GrandTotal = 0;
                    //echo 'check <br>';

                    foreach ($GrnList[$IdPayment] as $detailGrn) {

                        $IdBarang = $detailGrn['IdBarang'];
                        $Qty = $detailGrn['QtyTerima'];
                        $IdPoReqDt = $detailGrn['IdPoReqDt'];
                        
                        /*
                        echo "IdFin = ".$IdFin.'<br>';
                        echo '$TipeFin = '.$TipeFin.'<br>';
                        echo "TypePayment = ".$TypePayment.'<br>';
                        echo "TipePayPakai = ".$TipePayPakai.'<br>';
                        echo '<br>';
                        echo "IdBarang = ".$IdBarang.'<br>';
                        echo "Qty = ".$Qty.'<br>';
                        echo "IdPoReqDt = ".$IdPoReqDt.'<br>';
                        */
                        
                        
                    
                        
                        

                        //harga satuan
                        if (isset($UnitPriceList[$IdPoReqDt])) {
                            $HargaSatuan = fixFloat2($UnitPriceList[$IdPoReqDt]);

                            if ($jumlahRowGrn == 1) {
                                $Subtotal = $TotalDpp;
                                $Subtotal_tampil = fixFloat4($Subtotal);
                                $PpnRasio = $TotalPpn;
                                $PphRasio = $TotalPph;
                                $GrandTotal = $Subtotal + $PpnRasio + $PphRasio;
                            } else {
                                //hitungan
                                $Subtotal = ($Qty *  $HargaSatuan);
                                $PersenRasio = ($Subtotal / $TotalDpp);
                                $SelishPerRow = ($selisih * $PersenRasio);
                                $NetSubtotal = $Subtotal + $SelishPerRow;
                                $DpOffsetRow = $NilaiDpOffset * $PersenRasio;

                                $Subtotal_tampil = fixFloat4($Subtotal);
                                $SelishPerRow_tampil = fixFloat4($SelishPerRow);
                                $NetSubtotal_tampil = fixFloat4($NetSubtotal);
                                $DpOffsetRow_tampil = fixFloat4($DpOffsetRow);

                                $PersenRasioNet = ($NetSubtotal / $TotalDpp);

                                $PpnRasio = fixFloat4($TotalPpn * $PersenRasioNet);
                                $PphRasio = fixFloat4($TotalPph * $PersenRasioNet);
                                
                                $GrandTotal = $NetSubtotal + $PpnRasio + $PphRasio + $DpOffsetRow_tampil; 
                            }



                            if ($TipePayPakai == 'MT') {
                                $TotalDownPay = 0 - $GrandTotal;
                                $GrandTotal_tampil = $GrandTotal + $TotalDownPay;
                            } else {
                                $TotalDownPay = $DpOffsetRow_tampil;
                                $GrandTotal_tampil = $GrandTotal;
                            }
                            
                            
                            //echo "Subtotal = ".$Subtotal.'<br>';
                            //echo "Subtotal_tampil = ".$Subtotal_tampil.'<br>';
                            //echo "GrandTotal = ".$GrandTotal.'<br>';
                            //echo '========================== <br>';
                            
                           
                        }

                        echo "
                            <tr>
                                <td>$IdFin</td>
                                <td data-order='$InvDate' data-search='$InvDate'>" . DateTigaDigit($InvDate) . "</td>
                                <td data-order='$TglFp_dba' data-search='$TglFp_dba'>$TglFp</td>
                                <td>$InvNo</td>
                                
                                <td>$IdTransaksi</td>
                                <td>$NoFp</td>
                                <td>$IdSupplier</td>
                                <td>$NmSupplier</td>
                                <td>$Keterangan</td>
                                <td>$IdPayment</td>
                                <td class ='text-right'>" . fmtQty2($TotalDownPay) . "</td>
    
                                <td>$IdBarang</td>
                                <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                                <td class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                                <td class ='text-right'>" . fmtQty2($Subtotal_tampil) . "</td>
                                <td class ='text-right'>" . fmtQty2($SelishPerRow_tampil) . "</td>
                                <td class ='text-right'>" . fmtQty2($NetSubtotal_tampil) . "</td>
    
                                <td class ='text-right'>" . fmtQty2($PpnRasio) . "</td>
                                <td class ='text-right'>" . fmtQty2($PphRasio) . "</td>
                                <td class ='text-right'>" . fmtQty2($GrandTotal_tampil) . "</td>
                                
                            </tr>
                        ";

                        //helper
                        //$gt_NetSubtotal = $gt_NetSubtotal + $NetSubtotal;
                        //$gt_Selisih = $gt_Selisih + $SelishPerRow;
                        //$gt_Subtotal = $gt_Subtotal + $Subtotal;
                        //$gt_NilaiPpn = $gt_NilaiPpn + $PpnRasio;
                        //$gt_GrandTotal = $gt_GrandTotal + $GrandTotal;


                    }

                    //echo 'gt_Subtotal = '.$gt_Subtotal.'<br>';
                    //echo 'gt_Selisih = '.$gt_Selisih.'<br>';
                    //echo 'gt_NetSubtotal = '.$gt_NetSubtotal.'<br>';
                    //echo 'gt_NilaiPpn = '.$gt_NilaiPpn.'<br>';
                    //echo 'gt_GrandTotal = '.$gt_GrandTotal.'<br>';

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

        $("#TableIdPurchase").DataTable({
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
        }).buttons().container().appendTo('#TableIdPurchase_wrapper .col-md-6:eq(0)');

        $("#loaderIcon-Broker").hide();
    });
</script>