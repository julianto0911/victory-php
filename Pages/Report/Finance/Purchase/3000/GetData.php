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
                                        AND TypeTransaksiFinInvTag in ('SPS','SOS') 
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
                                        AND TypeTransaksi IN ('SPS', 'SOS')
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
        $SubkonList = [];
        $t01 = mysqli_query($koneksi, "SELECT 
                                            IdSpkSubkonHd AS IdPoHd, 
                                            TotalTagihan, 
                                            TipePembayaran AS TypePayment, 
                                            DppTagihan AS TotalDpp, 
                                            IdSubkonPayment AS IdMaterialPayment, 
                                            TagihanPpn AS TotalPpn, 
                                            TagihanPph AS TotalPph, 
                                            IdTaskHd,
                                            IdOpnameSubkonHd AS IdOpHd,
                                            DppRetensi,
                                            DppAdvPayment,
                                            BiayaLain
                                        FROM 
                                            tr_subkon_payment
                                        WHERE
                                            StatusSubPay !='v'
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
                'DppRetensi'        => $row['DppRetensi'],
                'DppAdvPayment'     => $row['DppAdvPayment'],
                'BiayaLain'         => $row['BiayaLain'],
            ];

            $SubkonList[$row['IdPoHd']][$row['TotalTagihan']][$row['IdTaskHd']]  = $entry;
        }

        $OpSubkonList = [];
        $t02 = mysqli_query($koneksi, "SELECT 
                                            tr_opname_subkon_dt.IdOpnameSubkonDt,
                                            tr_opname_subkon_dt.OpnameVolumeInstall,
                                            tr_opname_subkon_dt.IdSpkSubkonDt,
                                            tr_opname_subkon_dt.IdOpnameSubkonHd
                                        FROM
                                            tr_opname_subkon_hd
                                            JOIN tr_opname_subkon_dt ON tr_opname_subkon_hd.IdOpnameSubkonHd = tr_opname_subkon_dt.IdOpnameSubkonHd 
                                        WHERE 
                                            tr_opname_subkon_dt.OpnameVolumeInstall > 0
                                        ");
        while ($row = mysqli_fetch_assoc($t02)) {
            $OpSubkonList[$row['IdOpnameSubkonHd']][] = [
                'OpnameVolume' => $row['OpnameVolumeInstall'],
                'IdSpkDt' => $row['IdSpkSubkonDt'],
                'IdOpnameDt' => $row['IdOpnameSubkonDt'],
            ];
        }

        $SpsItemList = [];
        $t03 = mysqli_query($koneksi, "SELECT 
                                            tr_spk_subkon_dt.IdSpkSubkonDt,
                                            tr_spk_subkon_dt.DppSatuan AS HargaSatuanDt,
                                            tr_spk_subkon_dt.NmPekerjaanSubkonDt AS KetSpkDt,
                                            tax_ppn.NilaiTax AS PersenPpn,
                                            tax_pph.NilaiTax AS PersenPph,
                                            tr_spk_subkon_hd.Retensi AS PersenRetensi
                                        FROM 
                                            tr_spk_subkon_dt
                                            JOIN tr_spk_subkon_hd ON tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd
                                            LEFT JOIN ms_tax AS tax_ppn ON tr_spk_subkon_dt.IdPpn = tax_ppn.IdTax
                                            LEFT JOIN ms_tax AS tax_pph ON tr_spk_subkon_dt.IdPph = tax_pph.IdTax
                                            
                                    ");
        while ($row = mysqli_fetch_assoc($t03)) {
            $entry = [
                'HargaSatuanDt'         => $row['HargaSatuanDt'],
                'KetSpkDt'              => $row['KetSpkDt'],
                'PersenPpn'              => $row['PersenPpn'],
                'PersenPph'              => $row['PersenPph'],
                'PersenRetensi'             => $row['PersenRetensi'],
            ];

            $SpsItemList[$row['IdSpkSubkonDt']] = $entry;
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

        function getSelisihDppConst($TotalDpp, $OpSubkonList, $SpsItemList, $IdOpHd)
        {
            $gt = 0;

            if (!isset($OpSubkonList[$IdOpHd])) return 0;

            foreach ($OpSubkonList[$IdOpHd] as $detailOp) {
                $IdSpkDt = $detailOp['IdSpkDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpsItemList[$IdSpkDt])) {
                    $Harga = (float) $SpsItemList[$IdSpkDt]['HargaSatuanDt'];
                    $gt += ($Qty * $Harga);
                }
            }

            return $TotalDpp - $gt;
        }

        function getSelisihRetensiConst($TotalRetensi, $OpSubkonList, $SpsItemList, $IdOpHd)
        {
            $gt = 0;

            if (!isset($OpSubkonList[$IdOpHd])) return 0;

            foreach ($OpSubkonList[$IdOpHd] as $detailOp) {
                $IdSpkDt = $detailOp['IdSpkDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpsItemList[$IdSpkDt])) {

                    $Harga = (float) $SpsItemList[$IdSpkDt]['HargaSatuanDt'];
                    $PersenRetensi = (float) $SpsItemList[$IdSpkDt]['PersenRetensi'];

                    $Subtotal = $Qty * $Harga;

                    // retensi real harus minus
                    $RetensiReal = 0 - (($Subtotal * $PersenRetensi) / 100);

                    $gt += $RetensiReal;
                }
            }

            return $TotalRetensi - $gt;
        }

        function getSelisihAdvConst($TotalAdv, $TotalDpp, $OpSubkonList, $SpsItemList, $IdOpHd)
        {
            // tidak ada opname
            if (!isset($OpSubkonList[$IdOpHd])) return 0;

            // jika tidak ada adv atau totalDpp 0 -> kembalikan TotalAdv (atau 0 sesuai kebutuhan)
            if ($TotalAdv == 0) return 0;
            if ($TotalDpp == 0) return $TotalAdv; // tidak bisa alokasikan karena pembagi 0

            // hitung total subtotal opname (gt_OpBruto_Dpp)
            $gt_OpBruto_Dpp = 0.0;
            foreach ($OpSubkonList[$IdOpHd] as $detailOp) {
                $IdSpkDt = $detailOp['IdSpkDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpsItemList[$IdSpkDt])) {
                    $Harga = (float) $SpsItemList[$IdSpkDt]['HargaSatuanDt'];
                    $gt_OpBruto_Dpp += ($Qty * $Harga);
                }
            }

            // jika subtotal opname 0, tidak ada alokasi -> selisih = TotalAdv
            if ($gt_OpBruto_Dpp == 0) return $TotalAdv;

            // total adv yang teralokasi = TotalAdv * (gt_OpBruto_Dpp / TotalDpp)
            $totalAdvTeralokasi = $TotalAdv * ($gt_OpBruto_Dpp / $TotalDpp);

            // selisih
            $selisih = $TotalAdv - $totalAdvTeralokasi;

            // samakan pembulatan/format dengan kode Anda (pakai fixFloat4 jika tersedia)
            if (function_exists('fixFloat4')) {
                return ($selisih);
            }

            return $selisih;
        }

        function getSelisihPphConst($TotalPph, $TotalAdv, $TotalDpp, $OpSubkonList, $SpsItemList, $IdOpHd, $SelisihRetensiConst, $SelisihAdvConst)
        {
            $gt = 0;

            if (!isset($OpSubkonList[$IdOpHd])) return 0;

            foreach ($OpSubkonList[$IdOpHd] as $detailOp) {
                $IdSpkUpahDt = $detailOp['IdSpkDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpsItemList[$IdSpkUpahDt])) {
                    $Harga = (float) $SpsItemList[$IdSpkUpahDt]['HargaSatuanDt'];
                    $PersenPph = (float) $SpsItemList[$IdSpkUpahDt]['PersenPph'];
                    $PersenRetensi = (float) $SpsItemList[$IdSpkUpahDt]['PersenRetensi'];

                    $SubtotalKotor = fixFloat4($Qty * $Harga);
                    $RetensiReal = 0 - (($SubtotalKotor * $PersenRetensi) / 100);


                    $RasioAdv = $SubtotalKotor / $TotalDpp;
                    $AdvPerRow = $RasioAdv * $TotalAdv;

                    $Subtotal = $SubtotalKotor + $RetensiReal + $AdvPerRow + $SelisihRetensiConst + $SelisihAdvConst;

                    // nilai PPH real (selalu minus)
                    $PphReal = 0 - (($Subtotal * $PersenPph) / 100);


                    $gt += $PphReal;
                }
            }

            // PPH selisih konsisten
            return $TotalPph - $gt;
        }

        function getSelisihPpnConst($TotalPpn, $TotalAdv, $TotalDpp, $OpSubkonList, $SpsItemList, $IdOpHd, $SelisihRetensiConst, $SelisihAdvConst)
        {
            $gt = 0;

            if (!isset($OpSubkonList[$IdOpHd])) return 0;

            foreach ($OpSubkonList[$IdOpHd] as $detailOp) {
                $IdSpkUpahDt = $detailOp['IdSpkDt'];
                $Qty = $detailOp['OpnameVolume'];

                if (isset($SpsItemList[$IdSpkUpahDt])) {
                    $Harga = (float) $SpsItemList[$IdSpkUpahDt]['HargaSatuanDt'];
                    $PersenPpn = (float) $SpsItemList[$IdSpkUpahDt]['PersenPpn'];
                    $PersenRetensi = (float) $SpsItemList[$IdSpkUpahDt]['PersenRetensi'];

                    $SubtotalKotor = fixFloat4($Qty * $Harga);
                    $RetensiReal = 0 - (($SubtotalKotor * $PersenRetensi) / 100);


                    $RasioAdv = $SubtotalKotor / $TotalDpp;
                    $AdvPerRow = $RasioAdv * $TotalAdv;

                    $Subtotal = $SubtotalKotor + $RetensiReal + $AdvPerRow + $SelisihRetensiConst + $SelisihAdvConst;

                    // nilai PPH real (selalu minus)
                    $PpnReal =  (($Subtotal * $PersenPpn) / 100);

                    $gt += $PpnReal;
                }
            }

            // PPH selisih konsisten
            return $TotalPpn - $gt;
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
        echo ' <th>Opname</th>';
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
        echo ' <th class="text-right">Adv Payment</th>';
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


            //==============> 3000 SPS, SOS
            if (strpos($IdTransaksi, 'SPS') !== false || strpos($IdTransaksi, 'SOS') !== false) {
                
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

                //CHECK PAYMENT
                if (isset($SubkonList[$IdTransaksi][$TotalInv][$IdTaskHdFin])) {
                    $data = $SubkonList[$IdTransaksi][$TotalInv][$IdTaskHdFin];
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
                    $TotalRetensi   = round($data['DppRetensi']);
                    $TotalAdv       = $data['DppAdvPayment'];
                }

                /*
                echo 'IdPayment = ' . $IdPayment . '<br>';
                echo 'TypePayment = ' . $TypePayment . '<br>';
                echo 'IdOpHd = ' . $IdOpHd . '<br>';
                echo '<br>';
                */

                //======> DP
                if ($TypePayment == 1) {
                    $TotalDownPay = $TotalInv;
                    $NilaiNetAdv = 0;

                    $NetSubtotalAfterRetensi = $TotalDpp;
                    $NilaiNetPpn = $TotalPpn;
                    $NilaiNetPph = $TotalPph;
                    $GrandTotal = 0;


                    echo "
                            <tr>
                                <td>$IdFin</td>
                                <td data-order='$InvDate' data-search='$InvDate'>" . DateTigaDigit($InvDate) . "</td>
                                <td data-order='$TglFp' data-search='$TglFp'>$TglFp_tampil</td>
                                <td>$InvNo</td>
                                
                                <td>$IdTransaksi $IdOpHd</td>
                                <td>-</td>
                                <td>$NoFp</td>
                                <td>$IdSupplier</td>
                                <td>$NmSupplier</td>
                                <td>$Keterangan</td>
                                <td>$IdPayment</td>
                                <td class ='text-right'>" . fmtQty2($TotalDownPay) . "</td>
    
                                <td>$IdSpkDt - $KetSpkDt</td>
                                <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                                <td class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                                <td class ='text-right'>" . fmtQty2($SubtotalBrutoNet) . "</td>
                                <td class ='text-right'>" . fmtQty2($NilaiNetRetensi) . "</td>
                                <td class ='text-right'>" . fmtQty2($NilaiNetAdv) . "</td> 
                                <td class ='text-right'>" . fmtQty2($NetSubtotalAfterRetensi) . "</td>
                                <td class ='text-right'>" . fmtQty2($NilaiNetPpn) . "</td>
                                <td class ='text-right'>" . fmtQty2($NilaiNetPph) . "</td>
                                <td class ='text-right'>" . fmtQty2($GrandTotal) . "</td>
                                
                            </tr>
                        ";
                }


                //======> SELAIN DP
                else {
                    $TotalDownPay = 0;

                    if (isset($OpSubkonList[$IdOpHd])) {

                        $jumlahRowOp = count($OpSubkonList[$IdOpHd]);
                        $SelisihDppConst = getSelisihDppConst($TotalDpp, $OpSubkonList, $SpsItemList, $IdOpHd);
                        $SelisihRetensiConst = getSelisihRetensiConst($TotalRetensi, $OpSubkonList, $SpsItemList, $IdOpHd);
                        $SelisihAdvConst = getSelisihAdvConst($TotalAdv, $TotalDpp, $OpSubkonList, $SpsItemList, $IdOpHd);
                        $SelisihPphConst = getSelisihPphConst($TotalPph, $TotalAdv, $TotalDpp, $OpSubkonList, $SpsItemList, $IdOpHd, $SelisihRetensiConst, $SelisihAdvConst);
                        $SelisihPpnConst = getSelisihPpnConst($TotalPpn, $TotalAdv, $TotalDpp, $OpSubkonList, $SpsItemList, $IdOpHd, $SelisihRetensiConst, $SelisihAdvConst);

                        /*
                        echo 'SelisihDppConst = ' . $SelisihDppConst . '<br>';
                        echo 'SelisihRetensiConst = ' . $SelisihRetensiConst . '<br>';
                        echo 'SelisihAdvConst = ' . $SelisihAdvConst . '<br>';
                        echo 'SelisihPphConst = ' . $SelisihPphConst . '<br>';
                        echo 'SelisihPpnConst = ' . $SelisihPpnConst . '<br>';
                        echo '<br>';
                        */

                        //helper 
                        $gt_OpBruto_Dpp = 0;
                        $gt_OpBruto_Retensi = 0;
                        $gt_OpBruto_Pph = 0;
                        $gt_OpBruto_Adv = 0;
                        $gt_OpBruto_Ppn = 0;

                        foreach ($OpSubkonList[$IdOpHd] as $detailOp) {
                            $IdSpkDt = $detailOp['IdSpkDt'];
                            $Qty = $detailOp['OpnameVolume'];

                            if (isset($SpsItemList[$IdSpkDt])) {
                                $KetSpkDt = $SpsItemList[$IdSpkDt]['KetSpkDt'];
                                $HargaSatuan = fixFloat4($SpsItemList[$IdSpkDt]['HargaSatuanDt']);
                                $Subtotal = fixFloat4($Qty * $HargaSatuan);

                                $PersenPpn = $SpsItemList[$IdSpkDt]['PersenPpn'];
                                $PersenPph = $SpsItemList[$IdSpkDt]['PersenPph'];

                                $PersenRetensi = $SpsItemList[$IdSpkDt]['PersenRetensi'];

                                //DPP BRUTO
                                $RasioDpp = ($TotalDpp != 0) ? ($Subtotal / $TotalDpp) : 0;
                                $PembulanDppPerRow = $RasioDpp * $SelisihDppConst;
                                $NilaiNetMisc = ($PembulanDppPerRow);
                                $SubtotalBrutoNet = fixFloat4($Subtotal + $NilaiNetMisc);

                                //RETENSI
                                $RetensiRealRow = 0 - (($Subtotal * $PersenRetensi) / 100);
                                $RasioRetensi = ($TotalRetensi != 0) ? (abs($RetensiRealRow) / abs($TotalRetensi)) : 0;
                                $PembulanRetensiPerRow = $SelisihRetensiConst * $RasioRetensi;
                                $NilaiNetRetensi = fixFloat4($RetensiRealRow + $PembulanRetensiPerRow);

                                //ADVANCED PAYMENT
                                $AdvRealRow = $TotalAdv * $RasioDpp;
                                $PembulanAdvPerRow = $SelisihAdvConst * $RasioDpp;
                                $NilaiNetAdv = fixFloat4($AdvRealRow + $PembulanAdvPerRow);

                                $NetSubtotalAfterRetensi = $SubtotalBrutoNet + $NilaiNetRetensi + $NilaiNetAdv;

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

                                $GrandTotal = $NetSubtotalAfterRetensi + $NilaiNetPph + $NilaiNetPpn;




                                /*
                                echo 'IdOpHd = ' . $IdOpHd . '<br>';
                                echo 'IdPayment = ' . $IdPayment . '<br>';

                                echo 'NetSubtotalAfterRetensi = ' . $NetSubtotalAfterRetensi . '<br>';
                                echo 'NilaiNetPph = ' . $NilaiNetPph . '<br>';
                                echo 'NilaiNetPpn = ' . $NilaiNetPpn . '<br>';
                                echo 'GrandTotal = ' . $GrandTotal . '<br>';

                                echo '==============================================<br>';
                                */





                                echo "
                                    <tr>
                                        <td>$IdFin</td>
                                        <td data-order='$InvDate' data-search='$InvDate'>" . DateTigaDigit($InvDate) . "</td>
                                        <td data-order='$TglFp' data-search='$TglFp'>$TglFp_tampil</td>
                                        <td>$InvNo</td>
                                        
                                        <td>$IdTransaksi</td>
                                        <td>$IdOpHd</td>
                                        <td>$NoFp</td>
                                        <td>$IdSupplier</td>
                                        <td>$NmSupplier</td>
                                        <td>$Keterangan</td>
                                        <td>$IdPayment</td>
                                        <td class ='text-right'>" . fmtQty2($TotalDownPay) . "</td>
            
                                        <td>$IdSpkDt - $KetSpkDt</td>
                                        <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                                        <td class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                                        <td class ='text-right'>" . fmtQty2($SubtotalBrutoNet) . "</td>
                                        <td class ='text-right'>" . fmtQty2($NilaiNetRetensi) . "</td>
                                        <td class ='text-right'>" . fmtQty2($NilaiNetAdv) . "</td>
                                        <td class ='text-right'>" . fmtQty2($NetSubtotalAfterRetensi) . "</td>
            
                                        <td class ='text-right'>" . fmtQty2($NilaiNetPpn) . "</td>
                                        <td class ='text-right'>" . fmtQty2($NilaiNetPph) . "</td>
                                        <td class ='text-right'>" . fmtQty2($GrandTotal) . "</td>
                                        
                                    </tr>
                                ";
                            }

                            //helper
                            $gt_OpBruto_Dpp = $gt_OpBruto_Dpp + $Subtotal;
                            $gt_OpBruto_Retensi = $gt_OpBruto_Retensi + $RetensiRealRow;
                            $gt_OpBruto_Pph = $gt_OpBruto_Pph + $PphRealRow;
                            $gt_OpBruto_Adv = $gt_OpBruto_Adv + $AdvRealRow;
                            $gt_OpBruto_Ppn = $gt_OpBruto_Ppn + $PpnRealRow;
                        }

                        //helper
                        $Selisih_Op_Dpp = $TotalDpp - $gt_OpBruto_Dpp;
                        $Selisih_Op_Retensi = $TotalRetensi - $gt_OpBruto_Retensi;
                        $Selisih_Op_Pph = $TotalPph - $gt_OpBruto_Pph;
                        $Selisih_Op_Adv = $TotalAdv - $gt_OpBruto_Adv;
                        $Selisih_Op_Ppn = $TotalPpn - $gt_OpBruto_Ppn;

                        /*
                        echo 'TotalDpp Payment = ' . $TotalDpp . '<br>';
                        echo 'gt_OpBruto_Dpp = ' . $gt_OpBruto_Dpp . '<br>';
                        echo 'Selisih_Op_Dpp = ' . $Selisih_Op_Dpp . '<br>';
                        echo '<br>';
                        echo 'TotalRetensi Payment = ' . $TotalRetensi . '<br>';
                        echo 'gt_OpBruto_Retensi = ' . $gt_OpBruto_Retensi . '<br>';
                        echo 'Selisih_Op_Retensi = ' . $Selisih_Op_Retensi . '<br>';
                        echo '<br>';
                        echo 'TotalPph Payment = ' . $TotalPph . '<br>';
                        echo 'gt_OpBruto_Pph = ' . $gt_OpBruto_Pph . '<br>';
                        echo 'Selisih_Op_Pph = ' . $Selisih_Op_Pph . '<br>';
                        echo '<br>';
                        echo 'TotalAdv Payment = ' . $TotalAdv . '<br>';
                        echo 'gt_OpBruto_Adv = ' . $gt_OpBruto_Adv . '<br>';
                        echo 'Selisih_Op_Adv = ' . $Selisih_Op_Adv . '<br>';
                        echo '<br>';
                        echo 'TotalPpn Payment = ' . $TotalPpn . '<br>';
                        echo 'gt_OpBruto_Ppn = ' . $gt_OpBruto_Ppn . '<br>';
                        echo 'Selisih_Op_Ppn = ' . $Selisih_Op_Ppn . '<br>';
                        */
                    }
                }















                //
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