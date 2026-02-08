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

$NamaFile = 'Purchase_4000_' . $TglAwalNama . '_' . $TglAkhirNama;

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
                                        AND TypeTransaksiFinInvTag in ('U02','U03') 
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
                                        AND TypeTransaksi IN ('U02', 'U03')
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
        $UpahList = [];
        $t01 = mysqli_query($koneksi, "SELECT 
                                            IdSpkUpahHd AS IdPoHd, 
                                            TotalTagihan, 
                                            TipePembayaran AS TypePayment, 
                                            DppTagihan AS TotalDpp, 
                                            IdUpahPayment  AS IdMaterialPayment, 
                                            TagihanPpn AS TotalPpn, 
                                            TagihanPph AS TotalPph, 
                                            IdTaskHd,
                                            IdOpnameUpahHd AS IdOpHd,
                                            DppRetensi
                                        FROM 
                                            tr_upah_payment
                                        WHERE
                                            StatusUpahPay !='v'
                                        ");
        while ($row = mysqli_fetch_assoc($t01)) {
            $entry = [
                'TypePayment'       => $row['TypePayment'],
                'TotalDpp'          => $row['TotalDpp'],
                'IdMaterialPayment' => $row['IdMaterialPayment'],
                'TotalPpn'          => $row['TotalPpn'],
                'TotalPph'          => $row['TotalPph'],
                'TotalTagihan'      => $row['TotalTagihan'],
                'IdTaskHd'          => $row['IdTaskHd'],
                'IdOpHd'            => $row['IdOpHd'],
                'DppRetensi'            => $row['DppRetensi'],
            ];

            $UpahList[$row['IdPoHd']][$row['TotalTagihan']][$row['IdTaskHd']]  = $entry;
        }


        $OpList = [];
        $t02 = mysqli_query($koneksi, "SELECT 
                                            tr_opname_upah_dt.IdOpnameUpahDt,
                                            tr_opname_upah_dt.OpnameVolume,
                                            tr_opname_upah_dt.IdSpkUpahDt,
                                            tr_opname_upah_dt.IdOpnameUpahHd
                                        FROM
                                            tr_opname_upah_hd
                                            JOIN tr_opname_upah_dt ON tr_opname_upah_hd.IdOpnameUpahHd = tr_opname_upah_dt.IdOpnameUpahHd 
                                        WHERE tr_opname_upah_dt.OpnameVolume > 0
                                        ");
        while ($row = mysqli_fetch_assoc($t02)) {
            $OpList[$row['IdOpnameUpahHd']][] = [
                'OpnameVolume' => $row['OpnameVolume'],
                'IdSpkUpahDt' => $row['IdSpkUpahDt'],
                'IdOpnameUpahDt' => $row['IdOpnameUpahDt'],
            ];
        }


        $SpuItemList = [];
        $t03 = mysqli_query($koneksi, "SELECT 
                                            tr_spk_upah_dt.IdSpkUpahDt,
                                            tr_spk_upah_dt.HargaSatuan AS HargaSatuanDt,
                                            tr_spk_upah_dt.NmPekerjaan AS KetSpkDt,
                                            tax_ppn.NilaiTax AS PersenPpn,
                                            tax_pph.NilaiTax AS PersenPph,
                                            tr_spk_upah_hd.Retensi AS PersenRetensi
                                        FROM 
                                            tr_spk_upah_dt
                                            JOIN tr_spk_upah_hd ON tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd
                                            LEFT JOIN ms_tax AS tax_ppn ON tr_spk_upah_hd.IdPpn = tax_ppn.IdTax
                                            LEFT JOIN ms_tax AS tax_pph ON tr_spk_upah_hd.IdPph = tax_pph.IdTax
                                            
                                    ");
        while ($row = mysqli_fetch_assoc($t03)) {
            $entry = [
                'HargaSatuanDt'         => $row['HargaSatuanDt'],
                'KetSpkDt'              => $row['KetSpkDt'],
                'PersenPpn'              => $row['PersenPpn'],
                'PersenPph'              => $row['PersenPph'],
                'PersenRetensi'             => $row['PersenRetensi'],
            ];

            $SpuItemList[$row['IdSpkUpahDt']] = $entry;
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

        function getSelisihDppConst($TotalDpp, $OpList, $SpuItemList, $IdOpHd)
        {
            $gt = 0;

            if (!isset($OpList[$IdOpHd])) return 0;

            foreach ($OpList[$IdOpHd] as $detailOp) {
                $IdSpkUpahDt = $detailOp['IdSpkUpahDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpuItemList[$IdSpkUpahDt])) {
                    $Harga = (float) $SpuItemList[$IdSpkUpahDt]['HargaSatuanDt'];
                    $gt += ($Qty * $Harga);
                }
            }

            return $TotalDpp - $gt;
        }


        function getSelisihPphConst($TotalPph, $OpList, $SpuItemList, $IdOpHd)
        {
            $gt = 0;

            if (!isset($OpList[$IdOpHd])) return 0;

            foreach ($OpList[$IdOpHd] as $detailOp) {
                $IdSpkUpahDt = $detailOp['IdSpkUpahDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpuItemList[$IdSpkUpahDt])) {
                    $Harga = (float) $SpuItemList[$IdSpkUpahDt]['HargaSatuanDt'];
                    $PersenPph = (float) $SpuItemList[$IdSpkUpahDt]['PersenPph'];
                    $PersenRetensi = (float) $SpuItemList[$IdSpkUpahDt]['PersenRetensi'];

                    $SubtotalKotor = $Qty * $Harga;
                    $RetensiReal = 0 - (($SubtotalKotor * $PersenRetensi) / 100);
                    $Subtotal = $SubtotalKotor + $RetensiReal;

                    // nilai PPH real (selalu minus)
                    $PphReal = 0 - (($Subtotal * $PersenPph) / 100);


                    $gt += $PphReal;
                }
            }

            // PPH selisih konsisten
            return $TotalPph - $gt;
        }

        /*    
        function getSelisihPpnConst($TotalPpn, $OpList, $SpuItemList, $IdOpHd)
        {
            $gt = 0;
        
            if (!isset($OpList[$IdOpHd])) return 0;
        
            foreach ($OpList[$IdOpHd] as $detailOp) {
                $IdSpkUpahDt = $detailOp['IdSpkUpahDt'];
                $Qty = $detailOp['OpnameVolume'];
        
                if (isset($SpuItemList[$IdSpkUpahDt])) {
                    $Harga = (float) $SpuItemList[$IdSpkUpahDt]['HargaSatuanDt'];
                    $PersenPpn = (float) $SpuItemList[$IdSpkUpahDt]['PersenPpn'];
        
                    $Subtotal = $Qty * $Harga;
        
                    // PPN real selalu positif
                    $PpnReal = (($Subtotal * $PersenPpn) / 100);
        
                    $gt += $PpnReal;
                }
            }
        
            return $TotalPpn - $gt;
        }
        */
        function getSelisihPpnConst($TotalPpn, $OpList, $SpuItemList, $IdOpHd)
        {
            $gt = 0;

            if (!isset($OpList[$IdOpHd])) return 0;

            foreach ($OpList[$IdOpHd] as $detailOp) {
                $IdSpkUpahDt = $detailOp['IdSpkUpahDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpuItemList[$IdSpkUpahDt])) {
                    $Harga = (float) $SpuItemList[$IdSpkUpahDt]['HargaSatuanDt'];
                    $PersenPpn = (float) $SpuItemList[$IdSpkUpahDt]['PersenPpn'];
                    $PersenRetensi = (float) $SpuItemList[$IdSpkUpahDt]['PersenRetensi'];

                    $SubtotalKotor = $Qty * $Harga;
                    $RetensiReal = 0 - (($SubtotalKotor * $PersenRetensi) / 100);
                    $Subtotal = $SubtotalKotor + $RetensiReal;

                    // nilai PPN real 
                    $PpnReal = ($Subtotal * $PersenPpn) / 100;


                    $gt += $PpnReal;
                }
            }

            // PPN selisih konsisten
            return $TotalPpn - $gt;
        }


        function getSelisihRetensiConst($TotalRetensi, $OpList, $SpuItemList, $IdOpHd)
        {
            $gt = 0;

            if (!isset($OpList[$IdOpHd])) return 0;

            foreach ($OpList[$IdOpHd] as $detailOp) {
                $IdSpkUpahDt = $detailOp['IdSpkUpahDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpuItemList[$IdSpkUpahDt])) {

                    $Harga = (float) $SpuItemList[$IdSpkUpahDt]['HargaSatuanDt'];
                    $PersenRetensi = (float) $SpuItemList[$IdSpkUpahDt]['PersenRetensi'];

                    $Subtotal = $Qty * $Harga;

                    // retensi real harus minus
                    $RetensiReal = 0 - (($Subtotal * $PersenRetensi) / 100);

                    $gt += $RetensiReal;
                }
            }

            return $TotalRetensi - $gt;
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
        echo ' <th>Tipe Payment</th>';
        echo ' <th>ID Payment</th>';
        echo ' <th class="text-right">Down Payment</th>';
        echo ' <th>Item</th>';
        echo ' <th class="text-right">Qty</th>';
        echo ' <th class="text-right">Unit price</th>';
        echo ' <th class="text-right">Amount</th>';
        echo ' <th class="text-right">Retensi</th>';
        echo ' <th class="text-right">Net Amount</th>';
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



            //==============> 4000 SPU, SOS
            if (strpos($IdTransaksi, 'SPU') !== false || strpos($IdTransaksi, 'SOU') !== false) {

                //CHECK PAYMENT
                if (isset($UpahList[$IdTransaksi][$TotalInv][$IdTaskHdFin])) {
                    $data = $UpahList[$IdTransaksi][$TotalInv][$IdTaskHdFin];
                    $IdPayment   = $data['IdMaterialPayment'];

                    $TypePayment = $data['TypePayment']; //1:DP, 2:Progress, 3:Kasbon, 4:Retensi
                    if ($TypePayment == '1') {
                        $Keterangan = 'Down Payment';
                    } else if ($TypePayment == '2') {
                        $Keterangan = 'Progress';
                    } else if ($TypePayment == '3') {
                        $Keterangan = 'Kasbon';
                    } else if ($TypePayment == '4') {
                        $Keterangan = 'Retensi';
                    }

                    $IdOpHd = $data['IdOpHd'];
                    $TotalDpp       = $data['TotalDpp'];
                    $TotalPpn       = $data['TotalPpn'];
                    $TotalPph       = $data['TotalPph'];
                    $TotalRetensi   = 0 - $data['DppRetensi'];

                    $TotalDownPay = 0;
                }




                if (isset($OpList[$IdOpHd])) {

                    $jumlahRowOp = count($OpList[$IdOpHd]);
                    $SelisihDppConst = getSelisihDppConst($TotalDpp, $OpList, $SpuItemList, $IdOpHd);
                    $SelisihPphConst = getSelisihPphConst($TotalPph, $OpList, $SpuItemList, $IdOpHd);
                    $SelisihPpnConst = getSelisihPpnConst($TotalPpn, $OpList, $SpuItemList, $IdOpHd);
                    $SelisihRetensiConst = getSelisihRetensiConst($TotalRetensi, $OpList, $SpuItemList, $IdOpHd);


                    //echo 'SelisihRetensiConst = '.$SelisihRetensiConst.'<br>';
                    //echo 'SelisihDppConst = '.$SelisihDppConst.'<br>';
                    //echo 'SelisihPphConst = '.$SelisihPphConst.'<br>';
                    //echo 'SelisihPpnConst = '.$SelisihPpnConst.'<br>';
                    //echo '<br>';

                    //helper 
                    $gt_Subtotal = 0;
                    $gt_PphRealRow = 0;
                    $gt_RetensiRealRow = 0;

                    foreach ($OpList[$IdOpHd] as $detailOp) {
                        $IdSpkUpahDt = $detailOp['IdSpkUpahDt'];
                        $Qty = $detailOp['OpnameVolume'];


                        if (isset($SpuItemList[$IdSpkUpahDt])) {
                            $KetSpkDt = $SpuItemList[$IdSpkUpahDt]['KetSpkDt'];

                            $PersenPpn = $SpuItemList[$IdSpkUpahDt]['PersenPpn'];
                            $PersenPph = $SpuItemList[$IdSpkUpahDt]['PersenPph'];

                            $HargaSatuan = fixFloat4($SpuItemList[$IdSpkUpahDt]['HargaSatuanDt']);
                            $Subtotal = fixFloat4($Qty * $HargaSatuan);

                            $PersenRetensi = $SpuItemList[$IdSpkUpahDt]['PersenRetensi'];

                            //DPP BRUTO
                            $RasioDpp = ($TotalDpp != 0) ? ($Subtotal / $TotalDpp) : 0;
                            $PembulanDppPerRow = $RasioDpp * $SelisihDppConst;
                            $NilaiNetMisc = ($PembulanDppPerRow);
                            $SubtotalBrutoNet = fixFloat4($Subtotal + $NilaiNetMisc);

                            /*
                            echo '$IdSpkUpahDt = '.$IdSpkUpahDt.'<br>'; 
                            echo '$RasioDpp = '.$RasioDpp.'<br>'; 
                            echo '$PembulanDppPerRow = '.$PembulanDppPerRow.'<br>'; 
                            echo '$Subtotal = '.$Subtotal.'<br>'; 
                            echo '$SubtotalBrutoNet = '.$SubtotalBrutoNet.'<br>'; 
                            echo '======<br>'; 
                            */

                            //RETENSI
                            $RetensiRealRow = 0 - (($Subtotal * $PersenRetensi) / 100);
                            $RasioRetensi = ($TotalRetensi != 0) ? (abs($RetensiRealRow) / abs($TotalRetensi)) : 0;
                            $PembulanRetensiPerRow = $SelisihRetensiConst * $RasioRetensi;
                            $NilaiNetRetensi = fixFloat4($RetensiRealRow + $PembulanRetensiPerRow);

                            $NetSubtotalAfterRetensi = $SubtotalBrutoNet + $NilaiNetRetensi;





                            //PPH
                            $PphRealRow = 0 - (($NetSubtotalAfterRetensi * $PersenPph) / 100);
                            $RasioPph = ($TotalPph != 0) ? (abs($PphRealRow) / abs($TotalPph)) : 0;
                            $PembulanPphPerRow = $SelisihPphConst * $RasioPph;
                            $NilaiNetPph = fixFloat4($PphRealRow + $PembulanPphPerRow);

                            //PPN
                            $PpnRealRow = (($NetSubtotalAfterRetensi * $PersenPpn) / 100);
                            $RasioPpn = ($TotalPpn != 0) ? (abs($PpnRealRow) / abs($TotalPpn)) : 0;
                            $PembulanPpnPerRow = $SelisihPpnConst * $RasioPpn;
                            $NilaiNetPpn = fixFloat4($PpnRealRow + $PembulanPpnPerRow);

                            $GrandTotal = fixFloat4($NetSubtotalAfterRetensi) + $NilaiNetPpn + $NilaiNetPph;



                            //echo 'IdPayment = '.$IdPayment.'<br>';

                            //echo '$PersenPph = '.$PersenPph.'<br>';
                            //echo '$PphRealRow = '.$PphRealRow.'<br>';
                            //echo '$NetSubtotalAfterRetensi = '.$NetSubtotalAfterRetensi.'<br>';




                            //echo 'PersenRetensi = '.$PersenRetensi.'<br>';
                            //echo '$Subtotal = '.$Subtotal.'<br>';
                            //echo '$TotalRetensi = '.$TotalRetensi.'<br>';
                            //echo 'RasioRetensi = '.$RasioRetensi.'<br>';
                            //echo '$SubtotalNet = '.$SubtotalNet.'<br>';
                            //echo '$RasioDpp = '.$RasioDpp.'<br>';
                            //echo '$PembulanDppPerRow = '.$PembulanDppPerRow.'<br>';
                            //echo '$NilaiNetMisc = '.$NilaiNetMisc.'<br>';
                            //echo '====================<br>';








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
                                    <td>$Keterangan</td>
                                    <td>$IdPayment</td>
                                    <td class ='text-right'>" . fmtQty2($TotalDownPay) . "</td>
        
                                    <td>$IdSpkUpahDt - $KetSpkDt</td>
                                    <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                                    <td class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                                    <td class ='text-right'>" . fmtQty2($SubtotalBrutoNet) . "</td>
                                    <td class ='text-right'>" . fmtQty2($NilaiNetRetensi) . "</td>
                                    <td class ='text-right'>" . fmtQty2($NetSubtotalAfterRetensi) . "</td>
        
                                    <td class ='text-right'>" . fmtQty2($NilaiNetPpn) . "</td>
                                    <td class ='text-right'>" . fmtQty2($NilaiNetPph) . "</td>
                                    <td class ='text-right'>" . fmtQty2($GrandTotal) . "</td>
                                    
                                </tr>
                            ";
                        }












                        //helper
                        $gt_Subtotal = $gt_Subtotal + $Subtotal;
                        $gt_PphRealRow = $gt_PphRealRow + $PphRealRow;
                        $gt_RetensiRealRow = $gt_RetensiRealRow + $RetensiRealRow;
                    }

                    $SelisihDpp = $TotalDpp - $gt_Subtotal;
                    $SelisihPph = $TotalPph - $gt_PphRealRow;
                    $SelisihRetensi = $TotalRetensi - $gt_RetensiRealRow;

                    //helper
                    //echo 'IdPayment = '.$IdPayment.'<br>';
                    //echo 'gt_RetensiRealRow dari opname = '.$gt_RetensiRealRow.'<br>';
                    //echo 'TotalRetensi dari payment = '.$TotalRetensi.'<br>';
                    //echo '$SelisihRetensi BAWAH = '.$SelisihRetensi.'<br>';
                    //echo '==========================<br>';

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