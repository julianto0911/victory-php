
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
                                        AND TypeTransaksiFinInvTag in ('MA2','BL2','SW2','MA1','BL1','SW1','SPR', '00', 'MPR') 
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
                                        0 AS IdTaskHdFin
                                    FROM 
                                        tr_invoice_inflow
                                    WHERE 
                                        InvDate BETWEEN '$TglAwal' AND '$TglAkhir'
                                        AND (
                                                InvNo        LIKE '$Keywords' OR
                                                NoTransaksi  LIKE '$Keywords'
                                            )
                                        AND TypeTransaksi IN ('SMA', 'SBA', 'SSA', 'SPR')
                                        AND StatusInvInf != 'v'
                                ");

    $ada_qAll = mysqli_num_rows($qAll);


    if ($ada_qAll == 0) {
        echo 'No Data Recorded';
    } else {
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
        $AlatList = [];
        $AlatMatchList = [];
        $t01 = mysqli_query($koneksi, "SELECT 
                                            IdSpkSewaHd AS IdPoHd, 
                                            TotalTagihan, 
                                            TipePembayaran AS TypePayment, 
                                            DppTagihan AS TotalDpp, 
                                            IdSewaPayment AS IdMaterialPayment, 
                                            PpnTagihan AS TotalPpn, 
                                            PphTagihan AS TotalPph, 
                                            IdTaskHd 
                                        FROM 
                                            tr_sewaalat_payment
                                        WHERE
                                            StatusSewaPay !='v'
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
            ];

            // Pisahkan langsung ke 2 list
            if ($row['TypePayment'] == '100') {
                $AlatMatchList[$row['IdPoHd']][$row['TotalTagihan']] = $entry;
            } else {
                $AlatList[$row['IdPoHd']][$row['TotalTagihan']][$row['IdTaskHd']]  = $entry;
            }
        }


        /*
        $AlatReturList = [];
        $t05 = mysqli_query($koneksi, "SELECT 
                                            IdSpkHd AS IdPoHd, 
                                            TotalRetur AS TotalTagihan, 
                                            99 AS TypePayment, 
                                            TotalDpp AS TotalDpp, 
                                            IdAlatReturPayment  AS IdMaterialPayment, 
                                            TotalPpn, 
                                            TotalPph, 
                                            0 AS IdTaskHd 
                                        FROM 
                                            tr_alatretur_payment
                                    ");
                                        
        while ($row = mysqli_fetch_assoc($t05)) {
            $entry = [
                'TypePayment'       => $row['TypePayment'],
                'TotalDpp'          => $row['TotalDpp'],
                'IdMaterialPayment' => $row['IdMaterialPayment'],
                'TotalPpn'          => $row['TotalPpn'],
                'TotalPph'          => $row['TotalPph'],
                'TotalTagihan'      => $row['TotalTagihan'],
                'IdTaskHd'          => $row['IdTaskHd'],
            ];

            // Pisahkan langsung ke 2 list
            $AlatReturList[$row['IdPoHd'][$row['TotalTagihan']]] = $entry;
        }
        */
        $AlatReturList = [];
        $t05 = mysqli_query($koneksi, "SELECT 
                                            IdSpkHd AS IdPoHd, 
                                            TotalRetur AS TotalTagihan, 
                                            99 AS TypePayment, 
                                            TotalDpp AS TotalDpp, 
                                            IdAlatReturPayment AS IdMaterialPayment, 
                                            TotalPpn, 
                                            TotalPph, 
                                            0 AS IdTaskHd 
                                        FROM 
                                            tr_alatretur_payment
                                      ");
        
        while ($row = mysqli_fetch_assoc($t05)) {
        
            $IdPoHd        = $row['IdPoHd'];
            $TotalTagihan  = $row['TotalTagihan'];
        
            $entry = [
                'TypePayment'       => $row['TypePayment'],
                'TotalDpp'          => $row['TotalDpp'],
                'IdMaterialPayment' => $row['IdMaterialPayment'],
                'TotalPpn'          => $row['TotalPpn'],
                'TotalPph'          => $row['TotalPph'],
                'TotalTagihan'      => $TotalTagihan,
                'IdTaskHd'          => $row['IdTaskHd'],
            ];
        
            // simpan dalam 2 level array
            $AlatReturList[$IdPoHd][$TotalTagihan] = $entry;
        }


        $GrnAlatList = [];
        $t02 = mysqli_query($koneksi, "SELECT 
                                    tr_gr_alat_dt.KdCoaDetail,
                                    tr_gr_alat_dt.QtyTerima,
                                    tr_gr_alat_hd.IdPayment,
                                    tr_gr_alat_dt.IdTransaksiDt  AS IdPoReqDt
                                FROM
                                    tr_gr_alat_hd
                                    JOIN tr_gr_alat_dt ON tr_gr_alat_hd.IdGrAlatHd = tr_gr_alat_dt.IdGrAlatHd 
                                WHERE
                                    tr_gr_alat_dt.QtyTerima > 0 AND
                                    tr_gr_alat_hd.StatusGrAlatHd IN('e')
                                    
                                ");
        while ($row = mysqli_fetch_assoc($t02)) {
            $GrnAlatList[$row['IdPayment']][] = [
                'KdCoaDetail' => $row['KdCoaDetail'],
                'QtyTerima' => $row['QtyTerima'],
                'IdPoReqDt' => $row['IdPoReqDt']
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
        

        $SmaItemList = [];
        $t03 = mysqli_query($koneksi, "
                                        SELECT 
                                            dt.IdMainAlatDt,
                                            dt.DppSatuan AS HargaSatuanDt,
                                            dt.UraianMainAlatDt AS KetSpkDt,
                                            dt.NilaiPpn AS NilaiPpnDt,
                                            dt.NilaiPph AS NilaiPphDt,
                                            tax_ppn.NilaiTax AS PersenPpn,
                                            tax_pph.NilaiTax AS PersenPph
                                        FROM tr_spk_maintainalat_dt dt
                                        LEFT JOIN ms_tax AS tax_ppn ON dt.IdPpn = tax_ppn.IdTax
                                        LEFT JOIN ms_tax AS tax_pph ON dt.IdPph = tax_pph.IdTax
                                    ");
        while ($row = mysqli_fetch_assoc($t03)) {
            $entry = [
                'HargaSatuanDt'         => $row['HargaSatuanDt'],
                'KetSpkDt'              => $row['KetSpkDt'],
                'NilaiPpnDt'            => $row['NilaiPpnDt'],
                'NilaiPphDt'            => $row['NilaiPphDt'],
                'PersenPpn'             => $row['PersenPpn'],
                'PersenPph'             => $row['PersenPph']
            ];

            $SmaItemList[$row['IdMainAlatDt']] = $entry;
        }
        
        $SsaItemList = [];
        $t06 = mysqli_query($koneksi, "SELECT 
                                            dt.IdSpkSewaDt AS IdMainAlatDt,
                                            dt.DppSatuan AS HargaSatuanDt,
                                            dt.NmAlatSewaDt AS KetSpkDt,
                                            dt.NilaiPpn AS NilaiPpnDt,
                                            dt.NilaiPph AS NilaiPphDt,
                                            tax_ppn.NilaiTax AS PersenPpn,
                                            tax_pph.NilaiTax AS PersenPph
                                        FROM 
                                            tr_spk_finalsewaalat_dt dt
                                            LEFT JOIN ms_tax AS tax_ppn ON dt.IdPpn = tax_ppn.IdTax
                                            LEFT JOIN ms_tax AS tax_pph ON dt.IdPph = tax_pph.IdTax
                                    ");
        while ($row = mysqli_fetch_assoc($t06)) {
            $entry = [
                'HargaSatuanDt'         => $row['HargaSatuanDt'],
                'KetSpkDt'              => $row['KetSpkDt'],
                'NilaiPpnDt'            => $row['NilaiPpnDt'],
                'NilaiPphDt'            => $row['NilaiPphDt'],
                'PersenPpn'             => $row['PersenPpn'],
                'PersenPph'             => $row['PersenPph']
            ];

            $SsaItemList[$row['IdMainAlatDt']] = $entry;
        }
        
        
        $SbaItemList = [];
        $t07 = mysqli_query($koneksi, "SELECT 
                                            dt.IdAlatBeliDt AS IdMainAlatDt,
                                            dt.DppSatuan AS HargaSatuanDt,
                                            dt.NmAsset AS KetSpkDt,
                                            dt.NilaiPpn AS NilaiPpnDt,
                                            dt.NilaiPph AS NilaiPphDt,
                                            tax_ppn.NilaiTax AS PersenPpn,
                                            tax_pph.NilaiTax AS PersenPph
                                        FROM 
                                            tr_spk_alatbeli_dt dt
                                            LEFT JOIN ms_tax AS tax_ppn ON dt.IdPpn = tax_ppn.IdTax
                                            LEFT JOIN ms_tax AS tax_pph ON dt.IdPph = tax_pph.IdTax
                                    ");
        while ($row = mysqli_fetch_assoc($t07)) {
            $entry = [
                'HargaSatuanDt'         => $row['HargaSatuanDt'],
                'KetSpkDt'              => $row['KetSpkDt'],
                'NilaiPpnDt'            => $row['NilaiPpnDt'],
                'NilaiPphDt'            => $row['NilaiPphDt'],
                'PersenPpn'             => $row['PersenPpn'],
                'PersenPph'             => $row['PersenPph']
            ];

            $SbaItemList[$row['IdMainAlatDt']] = $entry;
        }
        
        
        
        //========================================================================================> Functions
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
        
        
        // selish antara PPN GR dan PPN payment
        /*OK UNTUK SMA
        function getSelisihPpn($GrnAlatList, $IdPayment, $SmaItemList, $TotalPpn)
        {
            $TotalPpnGR = 0;
        
            foreach ($GrnAlatList[$IdPayment] as $item) {
        
                $Id = $item['IdPoReqDt'];
                $qty = floatval($item['QtyTerima']);
        
                if (!isset($SmaItemList[$Id])) continue;
                
                // PPN per unit dari SPK
                $PersenPpnPerUnit = $SmaItemList[$Id]['PersenPpn'];
                $HargaSatuanPerUnit = $SmaItemList[$Id]['HargaSatuanDt'];
                $SubtotalPerUnit = $qty*$HargaSatuanPerUnit;
                $PpnPerUnit = ($SubtotalPerUnit * $PersenPpnPerUnit)/100;

                // Total PPN GR BARIS INI
                $PpnRow = $PpnPerUnit;
                
                $TotalPpnGR += $PpnRow;
                

            }
            
             
            return $TotalPpn - $TotalPpnGR;
        }
        */
        // Selisih antara PPN GR dan PPN payment
        function getSelisihPpn($GrnAlatList, $IdPayment, $SmaItemList, $SsaItemList, $SbaItemList, $TotalPpn, $tipeTransaksi)
        {
            $TotalPpnGR = 0;
        
            foreach ($GrnAlatList[$IdPayment] as $item) {
                $Id = $item['IdPoReqDt'];
                $qty = floatval($item['QtyTerima']);
        
                // Pilih item list berdasarkan tipe transaksi
                if ($tipeTransaksi == 'SMA' && isset($SmaItemList[$Id])) {
                    $itemData = $SmaItemList[$Id];
                } 
                elseif ($tipeTransaksi == 'SSA' && isset($SsaItemList[$Id])) {
                    $itemData = $SsaItemList[$Id];
                } 
                elseif ($tipeTransaksi == 'SBA' && isset($SbaItemList[$Id])) {
                    $itemData = $SbaItemList[$Id];
                }
                else {
                    continue;
                }
        
                // PPN per unit dari SPK
                $PersenPpnPerUnit = $itemData['PersenPpn'] ?? 0;
                $HargaSatuanPerUnit = $itemData['HargaSatuanDt'] ?? 0;
                $SubtotalPerUnit = $qty * $HargaSatuanPerUnit;
                $PpnPerUnit = ($SubtotalPerUnit * $PersenPpnPerUnit) / 100;
        
                // Total PPN GR BARIS INI
                $PpnRow = $PpnPerUnit;
                
                $TotalPpnGR += $PpnRow;
            }
            
            return $TotalPpn - $TotalPpnGR;
        }
        
        // selish antara PPH GR dan PPH payment
        /*
        function getSelisihPph($GrnAlatList, $IdPayment, $SmaItemList, $TotalPph)
        {
            $TotalPphGR = 0;
        
            foreach ($GrnAlatList[$IdPayment] as $item) {
        
                $Id = $item['IdPoReqDt'];
                $qty = floatval($item['QtyTerima']);
        
                if (!isset($SmaItemList[$Id])) continue;
        
                // PPH per unit dari SPK
                $PersenPphPerUnit = 0-abs($SmaItemList[$Id]['PersenPph']);
                $HargaSatuanPerUnit = $SmaItemList[$Id]['HargaSatuanDt'];
                $SubtotalPerUnit = $qty*$HargaSatuanPerUnit;
                $PphPerUnit = ($SubtotalPerUnit * $PersenPphPerUnit)/100;
                

                // Total PPN GR BARIS INI
                $PphRow = $PphPerUnit;
        
                $TotalPphGR += $PphRow;
            }
        
            return $TotalPph - $TotalPphGR;
        }
        */
        function getSelisihPph($GrnAlatList, $IdPayment, $SmaItemList, $SsaItemList, $SbaItemList, $TotalPph, $tipeTransaksi)
        {
            $TotalPphGR = 0;
        
            foreach ($GrnAlatList[$IdPayment] as $item) {
                $Id = $item['IdPoReqDt'];
                $qty = floatval($item['QtyTerima']);
        
                // Pilih item list berdasarkan tipe transaksi
                if ($tipeTransaksi == 'SMA' && isset($SmaItemList[$Id])) {
                    $itemData = $SmaItemList[$Id];
                } 
                elseif ($tipeTransaksi == 'SSA' && isset($SsaItemList[$Id])) {
                    $itemData = $SsaItemList[$Id];
                } 
                elseif ($tipeTransaksi == 'SBA' && isset($SbaItemList[$Id])) {
                    $itemData = $SbaItemList[$Id];
                }
                else {
                    continue;
                }
                
              
                // PPH per unit dari SPK
                $PersenPphPerUnit = 0-abs($itemData['PersenPph']) ?? 0;
                $HargaSatuanPerUnit = $itemData['HargaSatuanDt'] ?? 0;
                $SubtotalPerUnit = $qty*$HargaSatuanPerUnit;
                $PphPerUnit = ($SubtotalPerUnit * $PersenPphPerUnit)/100;
                

                // Total PPN GR BARIS INI
                $PphRow = $PphPerUnit;
        
                $TotalPphGR += $PphRow;
            }
            
            return $TotalPph - $TotalPphGR;
        }
        
        // selish antara DPP GR dan DPP payment
        //lanjut ini ===>
        /*
        function getSelisihDpp($GrnAlatList, $IdPayment, $SmaItemList, $TotalDpp)
        {
            $TotalDppGR = 0;
        
            foreach ($GrnAlatList[$IdPayment] as $item) {
        
                $Id = $item['IdPoReqDt'];
                $qty = floatval($item['QtyTerima']);
        
                if (!isset($SmaItemList[$Id])) continue;
        
                // DPP per unit dari SPK
                $DppPerUnit = floatval($SmaItemList[$Id]['HargaSatuanDt']);
        
                // Total PPN GR BARIS INI
                $DppRow = $qty * $DppPerUnit;
        
                $TotalDppGR += $DppRow;
            }
        
            return $TotalDpp - $TotalDppGR;
        }
        */
         
        function getSelisihDpp($GrnAlatList, $IdPayment, $SmaItemList, $SsaItemList, $SbaItemList, $TotalDpp, $tipeTransaksi)
        {
            $TotalDppGR = 0;
        
            foreach ($GrnAlatList[$IdPayment] as $item) {
        
                $Id  = $item['IdPoReqDt'];
                $qty = floatval($item['QtyTerima']);
        
                // Pilih item list berdasarkan tipe transaksi
                if ($tipeTransaksi == 'SMA' && isset($SmaItemList[$Id])) {
                    $itemData = $SmaItemList[$Id];
                }
                elseif ($tipeTransaksi == 'SSA' && isset($SsaItemList[$Id])) {
                    $itemData = $SsaItemList[$Id];
                }
                elseif ($tipeTransaksi == 'SBA' && isset($SbaItemList[$Id])) {
                    $itemData = $SbaItemList[$Id];
                }
                else {
                    continue; // tidak cocok, skip row
                }
        
                // Harga DPP per unit
                $DppPerUnit = floatval($itemData['HargaSatuanDt'] ?? 0);
        
                // Total DPP untuk baris ini
                $DppRow = $qty * $DppPerUnit;
        
                $TotalDppGR += $DppRow;
                
            }
        
            // Selisih DPP
            return $TotalDpp - $TotalDppGR;
        }
        

        
       


        
       

       


        









        //========================================================================================> Start Tables
        echo '  <div class="card">';
        echo '      <div class="card-body">';
        echo '          <div class="table-responsive">';
        echo '          <table class="table table-sm table-hover text-nowrap " id = "TableIdPurchase'.$TabSet.'">';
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
        echo '                      <th class ="text-right">Unit price</th>';
        echo '                      <th class ="text-right">Amount</th>';
        echo '                      <th class ="text-right">Misc</th>';
        echo '                      <th class ="text-right">Net Amount</th>';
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


            



            //==============> 5000 SMA, SSA, SBA, SPR
            if (
                strpos($IdTransaksi, 'SMA') !== false ||
                strpos($IdTransaksi, 'SSA') !== false ||
                strpos($IdTransaksi, 'SBA') !== false ||
                strpos($IdTransaksi, 'SPR') !== false
            ) {
                //DEKLARASI DETAIL
                if (strpos($IdTransaksi, 'SMA') !== false) {
                    $IdTransaksi_Detail = 'SMA';
                }
                else if (strpos($IdTransaksi, 'SSA') !== false) {
                    $IdTransaksi_Detail = 'SSA';
                }
                else if (strpos($IdTransaksi, 'SBA') !== false) {
                    $IdTransaksi_Detail = 'SBA';
                }
                else if (strpos($IdTransaksi, 'SPR') !== false) {
                    $IdTransaksi_Detail = 'SPR';
                }
                
                
                // DEFAULT supaya variabel selalu aman
                $TypePayment = null;
                $TotalDpp = 0;
                $IdPayment = null;
                $TipePayPakai = null;
                
                

                //MATCHING
                if ($TipeFin == '00') {
                    if (isset($AlatMatchList[$IdTransaksi][$TotalInv])) {

                        $data = $AlatMatchList[$IdTransaksi][$TotalInv];
                        $TypePayment = $data['TypePayment'];
                        $TipePayPakai = 'MT'; //TypePayment == 100
                    }
                }

                //SELAIN MATCHING
                else {
                    //payment
                    if (isset($AlatList[$IdTransaksi][$TotalInv][$IdTaskHdFin])) {

                        $data = $AlatList[$IdTransaksi][$TotalInv][$IdTaskHdFin];
                        $TypePayment = $data['TypePayment'];

                        switch ($TypePayment) {
                            case '1':
                                $TipePayPakai = 'DP';
                                break;

                            case '2':
                            case '3': // termin
                                $TipePayPakai = 'SP';
                                break;

                            case '5':
                                $TipePayPakai = 'RD';
                                break;

                            default:
                                $TipePayPakai = 'OT';
                        }
                    }
                    
                    $TotalInvReturn = 0-$TotalInv;

                    //retur
                    if (isset($AlatReturList[$IdTransaksi][$TotalInvReturn])) {

                        $data = $AlatReturList[$IdTransaksi][$TotalInvReturn];
                        $TypePayment = $data['TypePayment'];
                        
                        switch ($TypePayment) {

                            case '99':
                                $TipePayPakai = 'RT';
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
            //dp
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
                            <td data-order='$TglFp' data-search='$TglFp'>" . ($TglFp) . "</td>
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
            
            //matching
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
                            <td data-order='$TglFp' data-search='$TglFp'>" . ($TglFp) . "</td>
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
            


            //==============> 5000
            if (
                strpos($IdTransaksi, 'SMA') !== false ||
                strpos($IdTransaksi, 'SSA') !== false ||
                strpos($IdTransaksi, 'SBA') !== false ||
                strpos($IdTransaksi, 'SPR') !== false
            ) {

                if (isset($GrnAlatList[$IdPayment])) {
                    
                    //helper 
                    $gt_Subtotal = 0;
                    $gt_NilaiPpnDt = 0;
                    $gt_NilaiPphDt = 0;
                    $gt_GrandTotal = 0;
                    
                    //echo '$IdTransaksi_Detail = '.$IdTransaksi_Detail.'<br>';
                    
                    $jumlahRowGrnAlat = count($GrnAlatList[$IdPayment]);
                    
                    //$SelisihPpn = getSelisihPpn($GrnAlatList, $IdPayment, $SmaItemList, $TotalPpn);
                    $SelisihPpn = getSelisihPpn($GrnAlatList, $IdPayment, $SmaItemList, $SsaItemList, $SbaItemList, $TotalPpn, $IdTransaksi_Detail);

                  
                    //$SelisihPph = getSelisihPph($GrnAlatList, $IdPayment, $SmaItemList, $TotalPph);
                    $SelisihPph = getSelisihPph($GrnAlatList, $IdPayment, $SmaItemList, $SsaItemList, $SbaItemList, $TotalPph, $IdTransaksi_Detail);
                    
                    
                    //$SelisihDpp = getSelisihDpp($GrnAlatList, $IdPayment, $SmaItemList, $TotalDpp);
                    $SelisihDpp = getSelisihDpp($GrnAlatList, $IdPayment, $SmaItemList, $SsaItemList, $SbaItemList, $TotalDpp, $IdTransaksi_Detail);
                    
                    /*
                    echo 'SelisihPpn = '.$SelisihPpn.'<br>';
                    echo 'SelisihPph = '.$SelisihPph.'<br>';
                    echo 'SelisihDpp = '.$SelisihDpp.'<br>';
                    echo '<br>';
                    */
                    
                    
                    foreach ($GrnAlatList[$IdPayment] as $detailGrnAlat) {
                        
                        $KdCoaDetail = $detailGrnAlat['KdCoaDetail'];
                        $Qty = $detailGrnAlat['QtyTerima'];
                        $IdPoReqDt = $detailGrnAlat['IdPoReqDt'];
                        
                        
                        //ambil detail spk
                        if($IdTransaksi_Detail == 'SMA'){
                            if (isset($SmaItemList[$IdPoReqDt])) {
                                $KetSpkDt = $SmaItemList[$IdPoReqDt]['KetSpkDt'];
                                $HargaSatuan = fixFloat2($SmaItemList[$IdPoReqDt]['HargaSatuanDt']);
                                $NilaiPpnDt = ($SmaItemList[$IdPoReqDt]['NilaiPpnDt']);
                                $NilaiPphDt = ($SmaItemList[$IdPoReqDt]['NilaiPphDt']);
                                
                                $PersenPpn = ($SmaItemList[$IdPoReqDt]['PersenPpn']);
                                $PersenPph = ($SmaItemList[$IdPoReqDt]['PersenPph']);
                            }
                        }
                        else if($IdTransaksi_Detail == 'SSA'){
                            if (isset($SsaItemList[$IdPoReqDt])) {
                                $KetSpkDt = $SsaItemList[$IdPoReqDt]['KetSpkDt'];
                                $HargaSatuan = fixFloat2($SsaItemList[$IdPoReqDt]['HargaSatuanDt']);
                                $NilaiPpnDt = ($SsaItemList[$IdPoReqDt]['NilaiPpnDt']);
                                $NilaiPphDt = ($SsaItemList[$IdPoReqDt]['NilaiPphDt']);
                                
                                $PersenPpn = ($SsaItemList[$IdPoReqDt]['PersenPpn']);
                                $PersenPph = ($SsaItemList[$IdPoReqDt]['PersenPph']);
                            }
                            
                        }
                        else if($IdTransaksi_Detail == 'SBA'){
                            if (isset($SbaItemList[$IdPoReqDt])) {
                                $KetSpkDt = $SbaItemList[$IdPoReqDt]['KetSpkDt'];
                                $HargaSatuan = fixFloat2($SbaItemList[$IdPoReqDt]['HargaSatuanDt']);
                                $NilaiPpnDt = ($SbaItemList[$IdPoReqDt]['NilaiPpnDt']);
                                $NilaiPphDt = ($SbaItemList[$IdPoReqDt]['NilaiPphDt']);
                                
                                $PersenPpn = ($SbaItemList[$IdPoReqDt]['PersenPpn']);
                                $PersenPph = ($SbaItemList[$IdPoReqDt]['PersenPph']);
                            }
                            
                        }
                        else {
                            break;
                        }
                        
                        
                        if ($jumlahRowGrn == 1) {
                            $Subtotal = $TotalDpp;
                            $NilaiPpnDt = $TotalPpn;
                            $NilaiPphDt = $TotalPph;
                        }
                        else {
                            //Subtotal
                            $Subtotal = fixFloat4($Qty * $HargaSatuan);

                            //DPP
                            $RasioDpp = ($TotalDpp != 0) ? ($Subtotal / $TotalDpp) : 0;
                            $PembulanDppPerRow = $RasioDpp*$SelisihDpp;
                            $NilaiNetMisc = fixFloat4($PembulanDppPerRow);
                            
                            
                            //PPN
                            $PpnRealRow = ($Subtotal*$PersenPpn)/100;
                            $RasioPpn   = ($TotalPpn != 0) ? ($PpnRealRow / $TotalPpn) : 0;
                            $PembulanPpnPerRow = $SelisihPpn * $RasioPpn;
                            $NilaiNetPpn = fixFloat4($PpnRealRow + $PembulanPpnPerRow);
                            
                            
                            //PPH
                            $PphRealRow = 0-(($Subtotal*$PersenPph)/100);
                            $RasioPph = ($TotalPph != 0) ? (abs($PphRealRow) / abs($TotalPph)) : 0;
                            $PembulanPphPerRow = $SelisihPph * $RasioPph;
                            $NilaiNetPph = fixFloat4($PphRealRow + $PembulanPphPerRow);
                            
                            
                            
                            /*
                            echo 'IdPoReqDt = '.$IdPoReqDt.'<br>';
                            echo 'Subtotal = '.$Subtotal.'<br>';
                            
                            echo '<br>';
                            echo 'TotalDpp Payment = '.$TotalDpp.'<br>';
                            echo 'RasioDpp = '.$RasioDpp.'<br>';
                            echo 'PembulanDppPerRow = '.$PembulanDppPerRow.'<br>';
                            echo 'NilaiNetMisc = '.$NilaiNetMisc.'<br>';
                            
                            echo '<br>';
                            echo 'PpnRealRow = '.$PpnRealRow.'<br>';
                            echo 'TotalPpn payment = '.$TotalPpn.'<br>';
                            echo 'RasioPpn = '.$RasioPpn.'<br>';
                            echo 'PembulanPpnPerRow = '.$PembulanPpnPerRow.'<br>';
                            echo 'NilaiNetPpn = '.$NilaiNetPpn.'<br>';
                            
                            echo '<br>';
                            echo 'PersenPph = '.$PersenPph.'<br>';
                            echo 'PphRealRow = '.$PphRealRow.'<br>';
                            echo 'TotalPph payment = '.$TotalPph.'<br>';
                            echo 'RasioPph = '.$RasioPph.'<br>';
                            echo 'PembulanPphPerRow = '.$PembulanPphPerRow.'<br>';
                            echo 'NilaiNetPph = '.$NilaiNetPph.'<br>';
                            
                            echo '<br>';
                            echo '===========================';
                            echo '<br><br>';
                            */
                            
                            
                            
                    
                            

                        }
                        
                        $GrandTotal = fixFloat2($Subtotal) + $NilaiNetPpn + $NilaiNetPph + $NilaiNetMisc;
                        
                        if ($TipePayPakai == 'MT') {
                            $TotalDownPay = 0 - $GrandTotal;
                            $GrandTotal_tampil = $GrandTotal + $TotalDownPay;
                        } 
                        else {
                            $TotalDownPay = 0;
                            $GrandTotal_tampil = $GrandTotal;
                        }
                        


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
    
                                <td>$IdPoReqDt - $KetSpkDt</td>
                                <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                                <td class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                                <td class ='text-right'>" . fmtQty2($Subtotal) . "</td>
                                <td class ='text-right'>" . fmtQty2($NilaiNetMisc) . "</td>
                                <td class ='text-right'>" . fmtQty2($Subtotal) . "</td>
    
                                <td class ='text-right'>" . fmtQty2($NilaiNetPpn) . "</td>
                                <td class ='text-right'>" . fmtQty2($NilaiNetPph) . "</td>
                                <td class ='text-right'>" . fmtQty2($GrandTotal_tampil) . "</td>
                                
                            </tr>
                        ";
                        
                        
                        //helper
                        $gt_Subtotal = $gt_Subtotal + $Subtotal;
                        $gt_NilaiPpnDt = $gt_NilaiPpnDt + $NilaiNetPpn;
                        $gt_NilaiPphDt = $gt_NilaiPphDt + $NilaiPphDt;
                        $gt_GrandTotal = $gt_GrandTotal + $GrandTotal;

                    }
                    
                    //helper
                    
                    //echo 'jumlahRowGrnAlat = '.$jumlahRowGrnAlat.'<br>';
                    
                    //echo 'TotalDpp PAYMENT = '.$TotalDpp.'<br>';
                    //echo 'gt_Subtotal GR = '.$gt_Subtotal.'<br>';
                    //echo 'gt_NilaiPpnDt GR = '.$gt_NilaiPpnDt.'<br>'; 
                    //echo 'TotalPpn Id Payment = '.$TotalPpn.'<br>';
                    //echo 'gt_NilaiPphDt GR= '.$gt_NilaiPphDt.'<br>';
                    //echo 'gt_GrandTotal GR= '.$gt_GrandTotal.'<br>';
                    //echo '<br>';
                    
                    
                }
                
                
                
                
                //RETUR ALAT == pendding
                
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
