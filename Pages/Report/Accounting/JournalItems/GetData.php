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

$NamaFile = 'JournalItems_'.$TglAwalNama.'_'.$TglAkhirNama;

?>

<?php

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


    $q1 = mysqli_query($koneksi, "SELECT
                                    tr_gl_hd.IdGlHd,
                                    tr_gl_hd.TglGlHd,
                                    tr_gl_hd.NoRef,
                                    tr_gl_hd.KetGlHd,
                                    tr_gl_hd.StatusGlHd,
                                    tr_gl_dt.NilaiDt,
                                    tr_gl_dt.Posisi,
                                    tr_gl_dt.IdProject,
                                    tr_project.NmProject,
                                    tr_gl_dt.KdCoaDetail,
                                    mscoa4_detail.NmCoaDetail,
                                    tr_gl_dt.NoRefDt,
                                    tr_gl_dt.KetGlDt
                                FROM
                                    tr_gl_hd
                                    JOIN tr_gl_dt ON tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd
                                    JOIN tr_project ON tr_gl_dt.IdProject = tr_project.IdProject
                                    JOIN mscoa4_detail ON tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                                WHERE
                                    tr_gl_hd.StatusGlHd = 'c' AND
                                    tr_gl_hd.TglGlHd BETWEEN '$TglAwal' AND '$TglAkhir'
                                    AND (
                                        tr_gl_hd.NoRef LIKE '%$Keywords%' OR
                                        tr_gl_hd.KetGlHd LIKE '%$Keywords%' OR
                                        tr_gl_hd.IdGlHd LIKE '%$Keywords%'
                                    )
                                ORDER BY
                                    tr_gl_hd.IdGlHd
                            ");

    $AdaData1 = mysqli_num_rows($q1);

    //===> supplier
    $SupplierList = [];
    $q30 = mysqli_query($koneksi, "SELECT
                                        IdSupplier,
                                        NmSupplier
                                    FROM
                                        ms_supplier
                                ");
    while ($r = mysqli_fetch_assoc($q30)) {
        $SupplierList[$r['IdSupplier']] = $r['NmSupplier'];
    }

    //===> cash
    $KasList = [];
    $q40 = mysqli_query($koneksi, "SELECT
                                        IdMsKas,
                                        NmMsKas
                                    FROM
                                        ms_kas
                                ");
    while ($r = mysqli_fetch_assoc($q40)) {
        $KasList[$r['IdMsKas']] = $r['NmMsKas'];
    }

    //===> Bank
    $BankList = [];
    $q50 = mysqli_query($koneksi, "SELECT
                                        IdMsBank,
                                        NmMsBank
                                    FROM
                                        ms_bank
                                ");
    while ($r = mysqli_fetch_assoc($q50)) {
        $BankList[$r['IdMsBank']] = $r['NmMsBank'];
    }

    //==> employee
    $EmployeeList = [];
    $q31 = mysqli_query($koneksi, "SELECT
                                        IdEmployee,
                                        NmEmployee
                                    FROM
                                        payroll_ms_employee
                                    ");
    while ($r = mysqli_fetch_assoc($q31)) {
        $EmployeeList[$r['IdEmployee']] = $r['NmEmployee'];
    }


    //===> Mandor
    $MandorList = [];
    $q33 = mysqli_query($koneksi, "SELECT
                                        IdMandor,
                                        NmMandor
                                    FROM
                                        ms_mandor
                                ");
    while ($r = mysqli_fetch_assoc($q33)) {
        $MandorList[$r['IdMandor']] = $r['NmMandor'];
    }

    //==Customer
    $CustomerList = [];
    $q34 = mysqli_query($koneksi, "SELECT
                                        IdCustomer,
                                        NmCustomer
                                    FROM
                                        ms_customer
                                ");
    while ($r = mysqli_fetch_assoc($q34)) {
        $CustomerList[$r['IdCustomer']] = $r['NmCustomer'];
    }
    
    
  
    //== Barang
    $BarangList = [];
    $q35 = mysqli_query($koneksi, "SELECT IdBarang, NmBarang FROM ms_inventory_barang");
    while ($data_q35 = mysqli_fetch_assoc($q35)) {
        $BarangList[$data_q35['IdBarang']] = $data_q35['NmBarang'];
    }
    
    //asset project
    $AssetProjectHdList = [];
    $q36 = mysqli_query($koneksi, "SELECT IdAssetProject, NmAsset FROM tr_asset_project_hd");
    while ($data_q36 = mysqli_fetch_assoc($q36)) {
        $AssetProjectHdList[$data_q36['IdAssetProject']] = $data_q36['NmAsset'];
    }
    

    
    //===> MPO optimized
    $GrnById = [];
    $GrnByPo = [];
    
    $q60 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_gr_hd.IdPoHd AS NoPoSpk,
                                        tr_po_hd.IdSupplier,
                                        tr_gr_hd.IdGrHd
                                    FROM
                                        tr_gr_hd
                                        JOIN tr_po_hd ON tr_gr_hd.IdPoHd = tr_po_hd.IdPoHd
                                ");
    while ($data_q60 = mysqli_fetch_assoc($q60)) {
        $GrnById[$data_q60['IdGrHd']] = [
            'IdSupplier' => $data_q60['IdSupplier'],
            'NoPoSpk'    => $data_q60['NoPoSpk']
        ];
        $GrnByPo[$data_q60['NoPoSpk']] = [
            'IdSupplier' => $data_q60['IdSupplier'],
            'IdGrHd'     => $data_q60['IdGrHd']
        ];
    }



    //===> VCR
    $VcrList = [];
    $q70 = mysqli_query($koneksi, "
                                SELECT
                                    tr_ncb_hd.InternalMemo,
                                    tr_ncb_hd.IdSupplier,
                                    tr_ncb_hd.IdMsVoucher,
                                    NULL AS NoPoSpk
                                FROM tr_ncb_hd
                                JOIN tr_ncb_dt ON tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd
                                WHERE tr_ncb_hd.TipeTransHd = 'E'
                            
                                UNION ALL
                            
                                SELECT
                                    tr_ncb_hd.InternalMemo,
                                    tr_ncb_hd.IdSupplier,
                                    tr_ncb_hd.IdMsVoucher,
                                    tr_finance_invtagihan.IdTransaksi AS NoPoSpk
                                FROM tr_ncb_hd
                                JOIN tr_ncb_dt ON tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd
                                JOIN tr_finance_invtagihan ON tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag
                                WHERE tr_ncb_hd.TipeTransHd <> 'E'
                            ");
    while ($row = mysqli_fetch_assoc($q70)) {
        $VcrList[] = $row;
    }


    //=== NCI (Indexed by IdIntTrans)
    $NciList = [];
    $q80 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_internaltransfer.CashBankTujuan,
                                        tr_internaltransfer.CashBankTujuanDetail,
                                        tr_internaltransfer.CashBankAsal,
                                        tr_internaltransfer.CashBankAsalDetail,
                                        tr_internaltransfer.IdIntTrans,
                                        tr_internaltransfer.KetIntTrans
                                    FROM
                                        tr_internaltransfer
                                ");
    
    while ($data_q80 = mysqli_fetch_assoc($q80)) {
        // jadikan IdIntTrans sebagai key utama
        $NciList[$data_q80['IdIntTrans']] = [
            'CashBankTujuan'       => $data_q80['CashBankTujuan'],
            'CashBankTujuanDetail' => $data_q80['CashBankTujuanDetail'],
            'CashBankAsal'         => $data_q80['CashBankAsal'],
            'CashBankAsalDetail'   => $data_q80['CashBankAsalDetail'],
            'KetIntTrans'          => $data_q80['KetIntTrans']
        ];
    }



    //===> SOP pengeluaran material
    $SopList = [];
    $q90 = mysqli_query($koneksi, "SELECT
                                        tr_stockout_hd.IdProjectStockOut,
                                        tr_stockout_hd.KetHeader,
                                        tr_stockout_hd.IdEmployee,
                                        payroll_ms_employee.NmEmployee
                                    FROM
                                        tr_stockout_hd
                                        JOIN payroll_ms_employee ON tr_stockout_hd.IdEmployee = payroll_ms_employee.IdEmployee
                                ");
    while ($data_q90 = mysqli_fetch_assoc($q90)) {
        //$SopList[] = $data_q90;
        $SopList[$data_q90['IdProjectStockOut']] = [
            'KetHeader'  => $data_q90['KetHeader'],
            'IdEmployee' => $data_q90['IdEmployee'],
            'NmEmployee' => $data_q90['NmEmployee']
        ];
    }

    //===> GRA penerimaan alat
    $GraList = [];
    $q91 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_gr_alat_hd.IdGrAlatHd,
                                        tr_gr_alat_hd.IdPoHd AS NoPoSpk,
                                        tr_gr_alat_hd.IdSupplier,
                                        tr_gr_alat_dt.IdTransaksiDt AS IdTransaksiAlatDt,
                                        tr_gr_alat_dt.KdCoaDetail AS KdCoaDetailGraDt
                                    FROM
                                        tr_gr_alat_hd
                                        JOIN tr_gr_alat_dt ON tr_gr_alat_hd.IdGrAlatHd = tr_gr_alat_dt.IdGrAlatHd
                                ");
    while ($data_q91 = mysqli_fetch_assoc($q91)) {
        // langsung jadikan IdGrAlatHd sebagai key
        $GraList[$data_q91['IdGrAlatHd']] = [
            'IdSupplier'          => $data_q91['IdSupplier'],
            'NoPoSpk'             => $data_q91['NoPoSpk'],
            'IdTransaksiAlatDt'   => $data_q91['IdTransaksiAlatDt'],
            'KdCoaDetailGraDt'    => $data_q91['KdCoaDetailGraDt']
        ];
    }

    //===> MVB Manual Bills (Indexed by IdMvb)
    $MvbList = [];
    $q92 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_manualbill.IdMvb,
                                        tr_manualbill.InvNo AS NoPoSpk,
                                        tr_manualbill.IdSupplier
                                    FROM
                                        tr_manualbill
                                ");
    while ($data_q92 = mysqli_fetch_assoc($q92)) {
        // langsung jadikan IdMvb sebagai key
        $MvbList[$data_q92['IdMvb']] = [
            'IdSupplier' => $data_q92['IdSupplier'],
            'NoPoSpk'    => $data_q92['NoPoSpk']
        ];
    }


    //===> SPU 
    $SpuList = [];
    $q93 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_spk_upah_hd.IdMandor AS IdSupplier,
                                        tr_spk_upah_hd.IdSpkUpahHd AS NoPoSpk
                                    FROM
                                        tr_spk_upah_hd
                                ");
    while ($data_q93 = mysqli_fetch_assoc($q93)) {
        // jadikan NoPoSpk sebagai key agar akses langsung O(1)
        $SpuList[$data_q93['NoPoSpk']] = $data_q93['IdSupplier'];
    }

    //===> SSA 
    $SsaList = [];
    $q94 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_spk_finalsewaalat_hd.IdSupplier,
                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd AS NoPoSpk
                                    FROM
                                        tr_spk_finalsewaalat_hd
                                ");
    
    // simpan ke array dengan index NoPoSpk
    while ($data_q94 = mysqli_fetch_assoc($q94)) {
        $SsaList[$data_q94['NoPoSpk']] = $data_q94;
    }

    //===> SMA 
    $SmaList = [];
    $q95 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_spk_maintainalat_hd.IdSupplier,
                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd AS NoPoSpk
                                    FROM
                                        tr_spk_maintainalat_hd
                                ");
    
    while ($data_q95 = mysqli_fetch_assoc($q95)) {
        $SmaList[$data_q95['NoPoSpk']] = $data_q95;
    }

    //===> SBA 
    $SbaList = [];
    $q96 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_spk_alatbeli_hd.IdSupplier,
                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd AS NoPoSpk
                                    FROM
                                        tr_spk_alatbeli_hd
                                ");
    while ($data_q96 = mysqli_fetch_assoc($q96)) {
        $SbaList[$data_q96['NoPoSpk']] = $data_q96;
    }

    //===> SPS 
    $SpsList = [];
    $q97 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_spk_subkon_hd.IdSupplier,
                                        tr_spk_subkon_hd.IdSpkSubkonHd AS NoPoSpk
                                    FROM
                                        tr_spk_subkon_hd
                                ");
    while ($data_q97 = mysqli_fetch_assoc($q97)) {
        // jadikan NoPoSpk sebagai key untuk lookup cepat
        $SpsList[$data_q97['NoPoSpk']] = $data_q97['IdSupplier'];
    }


    //===> INV 
    $InvList = [];
    $q98 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_inv_hd.IdInvHd,
                                        tr_inv_hd.IdCustomer AS IdSupplier
                                    FROM
                                        tr_inv_hd
                                ");
    while ($data_q98 = mysqli_fetch_assoc($q98)) {
        // jadikan IdInvHd sebagai key index
        $InvList[$data_q98['IdInvHd']] = [
            'IdSupplier' => $data_q98['IdSupplier']
        ];
    }


    //===> VIN (Indexed by IdMsVoucher)
    $VinList = [];
    $q99 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_ncb_hd.IdMsVoucher,
                                        tr_ncb_hd.InternalMemo,
                                        tr_ncb_hd.IdSupplier,
                                        tr_invoice_inflow.NoTransaksi AS NoPoSpk
                                    FROM
                                        tr_ncb_hd
                                        JOIN tr_ncb_dt ON tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd
                                        JOIN tr_invoice_inflow ON tr_ncb_dt.NoDetailTrans = tr_invoice_inflow.IdInvInf
                                ");
    while ($data_q99 = mysqli_fetch_assoc($q99)) {
        // jadikan IdMsVoucher sebagai key
        $VinList[$data_q99['IdMsVoucher']] = [
            'IdSupplier'    => $data_q99['IdSupplier'],
            'NoPoSpk'       => $data_q99['NoPoSpk'],
            'InternalMemo'  => $data_q99['InternalMemo']
        ];
    }

    
    //===> ASD (Asset Disposal) — Optimized, pakai index TransaksiNo
    $AsdList = [];
    $q81 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_asset_disposal_hd.TransaksiNo AS NoPoSpk,
                                        tr_asset_disposal_hd.IdAssetProject,
                                        tr_asset_disposal_hd.KetReqHd
                                    FROM
                                        tr_asset_disposal_hd
                                ");
    while ($data_q81 = mysqli_fetch_assoc($q81)) {
        // index langsung berdasarkan TransaksiNo (NoPoSpk)
        $AsdList[$data_q81['NoPoSpk']] = [
            'IdAssetProject' => $data_q81['IdAssetProject'],
            'KetReqHd'       => $data_q81['KetReqHd']
        ];
    }


    //===> VCR ==> TCB petty cash
    $TcbList = [];
    $q82 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_cashbank_hd.IdLawanTransaksi AS IdSupplier,
                                        tr_cashbank_hd.IdReferensi AS NoPoSpk,
                                        tr_cashbank_hd.NoReferensi AS IdPrelimTgl
                                    FROM
                                        tr_cashbank_hd
                                ");
    while ($data_q82 = mysqli_fetch_assoc($q82)) {
        // Gunakan NoPoSpk sebagai key unik
        $TcbList[$data_q82['NoPoSpk']] = [
            'IdSupplier'  => $data_q82['IdSupplier'],
            'IdPrelimTgl' => $data_q82['IdPrelimTgl']
        ];
    }



    //===> PPO Request
    $PpoReqList = [];
    $q83 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_prelim_request_dt.IdMsPrelim,
                                        tr_prelim_request_dt.IdPrelim1,
                                        tr_prelim_request_dt.JumlahKeluar,
                                        ms_project_prelim.NmMsPrelim,
                                        tr_prelim_request_dt.KetPrelimReq
                                    FROM
                                        tr_prelim_request_dt
                                        JOIN ms_project_prelim ON tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                                ");
    while ($data_q83 = mysqli_fetch_assoc($q83)) {
        // Index 2 dimensi: [IdPrelim1][JumlahKeluar]
        $PpoReqList[$data_q83['IdPrelim1']][$data_q83['JumlahKeluar']] = [
            'IdMsPrelim'  => $data_q83['IdMsPrelim'],
            'NmMsPrelim'  => $data_q83['NmMsPrelim'],
            'KetPrelimReq'=> $data_q83['KetPrelimReq']
        ];
    }

    
    
    //===> RPL
    $RplList = [];
    $q84 = mysqli_query($koneksi, "
                                    SELECT
                                        tr_retur_pemakaian_hd.IdBarang,
                                        tr_retur_pemakaian_hd.KetRetur,
                                        tr_retur_pemakaian_hd.IdReturPemakaianHd
                                    FROM
                                        tr_retur_pemakaian_hd
                                ");
    while ($data_q84 = mysqli_fetch_assoc($q84)) {
        // langsung jadikan IdReturPemakaianHd sebagai key
        $RplList[$data_q84['IdReturPemakaianHd']] = [
            'IdBarang'  => $data_q84['IdBarang'],
            'KetRetur'  => $data_q84['KetRetur']
        ];
    }
    
    
    
    //===> MPR
    $MprList = [];
    $q85 = mysqli_query($koneksi, "
                                    SELECT
                                        IdPoHd,
                                        KetPoReturHd,
                                        IdPoReturHd
                                    FROM
                                        tr_po_retur_hd
                                ");
    while ($data_q85 = mysqli_fetch_assoc($q85)) {
        $MprList[$data_q85['IdPoReturHd']] = [
            'IdPoHd'  => $data_q85['IdPoHd'],
            'KetPoReturHd'  => $data_q85['KetPoReturHd']
        ];
    }
    
    
    
    //===> SPR spk alat retur
    $SprList = [];
    $q86 = mysqli_query($koneksi, "
                                SELECT
                                    tr_alat_retur_hd.IdALatReturHd AS NoSpr,
                                    tr_alat_retur_hd.IdSupplier,
                                    tr_alat_retur_hd.IdSpkAlatHd,
                                    tr_alat_retur_hd.KetAlatReturHd
                                FROM
                                    tr_alat_retur_hd
                            ");
    while ($data_q86 = mysqli_fetch_assoc($q86)) {
        $SprList[$data_q86['NoSpr']] = $data_q86;
    }
    
    
    //===> PEL employee loan
    $PelList = [];
    $q87 = mysqli_query($koneksi, "
                                SELECT
                                    tr_employee_loan_dt.IdLoanHd,
                                    tr_employee_loan_dt.TujuanKasbon,
                                    tr_employee_loan.IdEmployee
                                FROM
                                    tr_employee_loan_dt
                                    JOIN tr_employee_loan ON tr_employee_loan_dt.IdEmpLoan = tr_employee_loan.IdEmpLoan
                            ");
    while ($data_q87 = mysqli_fetch_assoc($q87)) {
        $PelList[$data_q87['IdLoanHd']] = $data_q87;
    }
    
    
    



    //===> func 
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


    function fmtQty($qty)
    {
        if ($qty == 0 || $qty == null) return '-';

        $formatted = number_format($qty, 2);
        // Pisahkan bagian sebelum dan sesudah koma
        [$intPart, $decimalPart] = explode('.', $formatted);

        return $intPart . '.<span class="text-muted" style="font-size: 0.8em;">' . $decimalPart . '</span>';
    }
    
    function getNamaBarang($idBarang, $BarangList) {
        return isset($BarangList[$idBarang]) ? $BarangList[$idBarang] : '';
    }
    
    function getNamaAssetHd($idAssetHd, $AssetProjectHdList) {
        // 1. Cek exact match dulu
        if (isset($AssetProjectHdList[$idAssetHd])) {
            return $AssetProjectHdList[$idAssetHd];
        }
    
        // 2. Kalau tidak ada, cari yang mirip (LIKE %)
        foreach ($AssetProjectHdList as $key => $nmAsset) {
            if (stripos($key, $idAssetHd) === 0) { // mulai dari depan
                return $nmAsset;
            }
        }
    
        return ''; // kalau benar-benar tidak ketemu
    }


    if ($AdaData1 == 0) {
        echo '<script>$("#loaderIcon-Broker").hide();</script>';
        echo 'No Data recorded';
    } else {
        ?>

        <!--  Floating Action Button -->
        <style>
            .fab-container {
                position: fixed;
                right: 20px;
                bottom: 24px;
                z-index: 1050;
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            /* tombol bulat */
            .fab-btn {
                width: 48px;
                height: 48px;
                border-radius: 50%;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                border: none;
                transition: transform 0.2s ease, opacity 0.2s ease;
            }

            .fab-btn:hover {
                transform: scale(1.05);
                opacity: 0.9;
            }

            #btn-scroll-up {
                background-color: #17a2b8;
            }

            /* biru muda */
            #btn-scroll-down {
                background-color: #dc3545;
            }

            /* merah */
        </style>

        <div class="fab-container">
            <!-- Tombol Scroll ke Atas -->
            <button id="btn-scroll-up" class="fab-btn" title="Scroll ke atas">
                <i class="fas fa-chevron-up"></i>
            </button>

            <!-- Tombol Scroll ke Bawah -->
            <button id="btn-scroll-down" class="fab-btn" title="Scroll ke bawah">
                <i class="fas fa-chevron-down"></i>
            </button>
        </div>


        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-sm text-nowrap" style="width: 100%;" id="TableProp">
                        <thead>
                            <th>GL No</th>
                            <th>GL Date</th>
                            <th>Module</th>
                            <th>Project</th>
                            <th>Account</th>
                            <th>Note</th>
                            <th>Int Memo</th>
                            <th>Ref</th>
                            <th>Voucher</th>
                            <th>Items</th>
                            <th>GR</th>
                            <th>SOP</th>
                            <th>Inv No</th>
                            <th>Counterparty</th>
                            <th class='text-right'>Debt</th>
                            <th class='text-right'>Credit</th>
                        </thead>
                        <tbody>
                            <?php
                            $prevIdGlHd = null;
                            $rowColor = '';
                            $color1 = '#2c3034'; // warna 1 (dark theme AdminLTE3)
                            $color2 = '#3a3f44'; // warna 2 (dark theme AdminLTE3)
                            
                            // Warna disimpan per GL untuk konsistensi antar baris
                            $warnaGroup = [];

                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                //$IdGlHd = $data_q1['IdGlHd'];
                                $IdGlHd = trim((string)$data_q1['IdGlHd']);

                                $TglGlHd = $data_q1['TglGlHd'];
                                $NoRef = $data_q1['NoRef'];
                                $NilaiDt  = $data_q1['NilaiDt'];
                                $IdProject = $data_q1['IdProject'];
                                $NmProject  = $data_q1['NmProject'];
                                $KdCoaDetail = $data_q1['KdCoaDetail'];
                                $NmCoaDetail = $data_q1['NmCoaDetail'];
                                $NoRefDt = $data_q1['NoRefDt'];
                                $KetGlDt = $data_q1['KetGlDt'];
                                $KetGlHd = $data_q1['KetGlHd'];

                                $Posisi  = $data_q1['Posisi'];
                                if ($Posisi == 'D') {
                                    $Nilai_D = $NilaiDt;
                                    $Nilai_C = '0';
                                } else if ($Posisi == 'C') {
                                    $Nilai_D = '0';
                                    $Nilai_C = $NilaiDt;
                                }

                                //========================================================================> FINANCE
                                //>> VCR Voucher
                                if (strpos($NoRef, 'VCR') !== false) {
                                    $TipeTransaksi = 'VCR';
                                    $NoVoucher = $NoRef;
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';

                                    //pettycash
                                    if (strpos($KetGlHd, 'TCB') !== false) {
                                        $Notes = 'Petty Cash';
                                        $IdPrelim1Mix = explode('/', $NoRefDt);
                                        $IdPrelim1 = $IdPrelim1Mix[1];
                                        
                                        /*
                                        foreach ($PpoReqList as $DetailPpoReq) {
                                            if ($DetailPpoReq['IdPrelim1'] == $IdPrelim1 && $DetailPpoReq['JumlahKeluar'] == $Nilai_D && $Posisi == 'D') {
                                                $IdMsPrelim = $DetailPpoReq['IdMsPrelim'];
                                                $NmMsPrelim = $DetailPpoReq['NmMsPrelim'];
                                                $IdBarang = $IdMsPrelim . '-' . $NmMsPrelim;
                                                $InternalMemo = $DetailPpoReq['KetPrelimReq'];
                                                break;
                                            } else {
                                                $IdBarang = '-';
                                                break;
                                            }
                                        }
                                        */
                                        
                                        if ($Posisi == 'D' && isset($PpoReqList[$IdPrelim1][$Nilai_D])) {
                                            $Detail = $PpoReqList[$IdPrelim1][$Nilai_D];
                                            $IdMsPrelim   = $Detail['IdMsPrelim'];
                                            $NmMsPrelim   = $Detail['NmMsPrelim'];
                                            $IdBarang     = $IdMsPrelim . '-' . $NmMsPrelim;
                                            $InternalMemo = $Detail['KetPrelimReq'];
                                        } else {
                                            $IdBarang = '-';
                                        }


                                        if (isset($TcbList[$NoRef])) {
                                            $IdSupplier = $TcbList[$NoRef]['IdSupplier'];
                                            $NoPoSpk    = $TcbList[$NoRef]['IdPrelimTgl'];
                                        } else {
                                            $IdSupplier = null;
                                            $NoPoSpk    = null;
                                        }

                                    } else {
                                        $Notes = 'Outflow';
                                        $IdBarang = '-';
                                        foreach ($VcrList as $VcrDetail) {
                                            if ($VcrDetail['IdMsVoucher'] == $NoRef) {
                                                $IdSupplier = $VcrDetail['IdSupplier'];
                                                $NoPoSpk = $VcrDetail['NoPoSpk'];
                                                $InternalMemo = $VcrDetail['InternalMemo'];
                                                break;
                                            }
                                        }
                                    }
                                }

                                //>> NCI cashin transit
                                else if (strpos($NoRef, 'NCI') !== false) {
                                    $TipeTransaksi = 'NCI';
                                    $Notes = 'Internal Flow';
                                    $NoVoucher = $NoRef;
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoPoSpk = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';

                                    /*
                                    foreach ($NciList as $NciDetail) {
                                        if ($NciDetail['IdIntTrans'] == $NoRef) {
                                            $CashBankTujuan = $NciDetail['CashBankTujuan'];
                                            $CashBankTujuanDetail = $NciDetail['CashBankTujuanDetail'];
                                            $IdSupplier = $CashBankTujuan . ',' . $CashBankTujuanDetail;
                                            $IdSupplierAddtional = $CashBankAsal . ',' . $CashBankAsalDetail;

                                            $InternalMemo = $NciDetail['KetIntTrans'];
                                            break;
                                        }
                                    }
                                    */
                                    if (isset($NciList[$NoRef])) {
                                        $NciDetail = $NciList[$NoRef];
                                    
                                    
                                        $IdSupplier = $NciDetail['CashBankTujuan'] . ',' . $NciDetail['CashBankTujuanDetail'];
                                        $IdSupplierAddtional = $NciDetail['CashBankAsal'] . ',' . $NciDetail['CashBankAsalDetail'];
                                        $InternalMemo = $NciDetail['KetIntTrans'];
                                    } else {
                                        $IdSupplier = '-';
                                        $IdSupplierAddtional = '-';
                                        $InternalMemo = '-';
                                    }

                                }

                                //>> MVB Manual Bills
                                else if (strpos($NoRef, 'MVB') !== false) {
                                    $TipeTransaksi = 'MVB';
                                    $Notes = 'Manual Bills';
                                    $NoVoucher = '-';
                                    $NoInv = '-';

                                    /*
                                    foreach ($MvbList as $detailMvb) {
                                        if ($detailMvb['IdMvb'] == $NoRef) {
                                            $IdSupplier = $detailMvb['IdSupplier'];
                                            $NoPoSpk = $NoRef;
                                            $InternalMemo =  $detailMvb['NoPoSpk'];
                                            $IdBarang = '-';
                                            $NoGr = '-';
                                            $NoSop = '-';
                                            break;
                                        }
                                    }
                                    */
                                    
                                    if (isset($MvbList[$NoRef])) {
                                        $detailMvb = $MvbList[$NoRef];
                                    
                                        $IdSupplier    = $detailMvb['IdSupplier'];
                                        $NoPoSpk       = $NoRef;
                                        $InternalMemo  = $detailMvb['NoPoSpk'];
                                        $IdBarang      = '-';
                                        $NoGr          = '-';
                                        $NoSop         = '-';
                                    }
                                }

                                //>> INV
                                else if (strpos($NoRef, 'INV') !== false) {
                                    $TipeTransaksi = 'INV';
                                    $Notes = 'Sales Invoice';
                                    $NoVoucher = '-';
                                    $NoInv = $NoRef;

                                    $InternalMemo = '-';
                                    $NoPoSpk = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';

                                    /*
                                    foreach ($InvList as $detailInv) {
                                        if ($detailInv['NoPoSpk'] == $NoRef) {
                                            $IdSupplier = $detailInv['IdSupplier'];
                                            break;
                                        }
                                    }
                                    */
                                    
                                    if (isset($InvList[$NoRef])) {
                                        $detailInv = $InvList[$NoRef];
                                    
                                        $IdSupplier    = $detailInv['IdSupplier'];
                                    } 
                                }

                                //>> VIN
                                else if (strpos($NoRef, 'VIN') !== false) {
                                    $TipeTransaksi = 'VIN';
                                    $Notes = 'Inflow';
                                    $NoVoucher = $NoRef;
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';

                                    if (isset($VinList[$NoRef])) {
                                        $detailVin = $VinList[$NoRef];
                                    
                                        $IdSupplier   = $detailVin['IdSupplier'];
                                        $NoPoSpk      = $detailVin['NoPoSpk'];
                                        $InternalMemo = $detailVin['InternalMemo'];
                                    }
                                }

                                //>> ASD asset disposal
                                else if (strpos($NoRef, 'ASD') !== false) {
                                    $TipeTransaksi = 'ASD';
                                    $Notes = 'Asset Disposal';
                                    $NoVoucher = '-';
                                    $NoPoSpk = $NoRef;

                                    if (isset($AsdList[$NoRef])) {
                                        $detailAsd = $AsdList[$NoRef];
                                    
                                        $IdAsset       = $detailAsd['IdAssetProject'];
                                        $InternalMemo  = $detailAsd['KetReqHd'];
                                    
                                        // ambil NmAsset langsung dari list yang sudah ada
                                        $NmAsset = isset($AssetProjectHdList[$IdAsset]) ? $AssetProjectHdList[$IdAsset] : '-';
                                    
                                        $IdBarang = $IdAsset . ' - ' . $NmAsset;
                                        $NoGr     = '-';
                                        $NoSop    = '-';
                                        $NoInv    = '-';
                                    }
                                }
                                
                                //>>MJ- -- manual jurnal
                                else if (strpos($NoRef, 'MJ-') !== false) {
                                    $TipeTransaksi = 'MJ';
                                    $Notes = 'Manual Journal';
                                    
                                    $InternalMemo = $KetGlHd;
                                    $NoPoSpk = $NoRef;
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';
                                    $IdSupplier = '*INT*';
                                    
                                }
                                
                                //>>VAT
                                else if (strpos($NoRef, 'VAT') !== false) {
                                     $TipeTransaksi = 'VAT';
                                     $Notes = 'SPT PPN Masa';
                                     
                                     $InternalMemo = '-';
                                     $NoPoSpk = $NoRef;
                                     $NoVoucher = '-';
                                     $IdBarang = '-';
                                     $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';
                                    $IdSupplier = '1110'; //penerimaan negara
                                    
                                }



                                //========================================================================> 2000
                                //>> GRN perneimaan barang
                                else if (strpos($NoRef, 'GRN') !== false) {
                                    $TipeTransaksi = 'GRN';
                                    $Notes = 'Logistic good receiving';
                                    $InternalMemo = '-';
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = $NoRef;
                                    $NoSop = '-';
                                    $NoInv = '-';

                                    /*
                                    foreach ($GrnList as $GrnDetail) {
                                        if ($GrnDetail['IdGrHd'] == $NoRef) {
                                            $IdSupplier = $GrnDetail['IdSupplier'];
                                            $NoPoSpk = $GrnDetail['NoPoSpk'];
                                            break;
                                        }
                                    }
                                    */
                                    if (isset($GrnById[$NoRef])) {
                                        $IdSupplier = $GrnById[$NoRef]['IdSupplier'];
                                        $NoPoSpk    = $GrnById[$NoRef]['NoPoSpk'];
                                    }
                                }

                                //>> SOP PENGELUARAN MATERIAL
                                else if (strpos($NoRef, 'SOP') !== false) {
                                    $TipeTransaksi = 'SOP';
                                    $Notes = 'Material Issue for Usage';
                                    $NoVoucher = '-';
                                    $NoGr = '-';
                                    $NoPoSpk = '-';
                                    $NoSop = $NoRef;
                                    $NoInv = '-';
                                
                                    // --- ambil data SOP langsung (tanpa looping)
                                    if (isset($SopList[$NoRef])) {
                                        $IdSupplier   = $SopList[$NoRef]['IdEmployee'];
                                        $InternalMemo = $SopList[$NoRef]['KetHeader'];
                                    } else {
                                        $IdSupplier   = '-';
                                        $InternalMemo = '';
                                    }
                                
                                    // --- ambil nama barang langsung (tanpa looping)
                                    $NmBarang = getNamaBarang($NoRefDt, $BarangList);
                                    $IdBarang = $NoRefDt . ' | ' . $NmBarang;
                                }


                                //>> MPO invoice matching
                                else if (strpos($NoRef, 'MPO') !== false) {
                                    $TipeTransaksi = 'MPO';
                                    $Notes = 'Material Inv Matching';
                                    $NoVoucher = '-';

                                    $NoGr = '-';
                                    $NoPoSpk = $NoRef;
                                    $NoSop = '-';
                                    $IdBarang = '-';
                                    $InternalMemo = '-';
                                    $NoInv = '-';

                                    if (isset($GrnByPo[$NoRef])) {
                                        $IdSupplier = $GrnByPo[$NoRef]['IdSupplier'];
                                    }
                                }

                                //>> DPO Good received direct po
                                else if (strpos($NoRef, 'DPO') !== false) {
                                    $TipeTransaksi = 'DPO';
                                    $Notes = 'DPO good receiving';
                                    $NoVoucher = '-';
                                    $InternalMemo = '-';
                                    $NoPoSpk = $NoRef;
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = $NoRef;
                                    $NoSop = '-';
                                    $IdSupplier = 'cash,1';
                                    $NoInv = '-';
                                   
                                }
                                
                                //>>RPL --> retur pemakaian gudang
                                else if (strpos($NoRef, 'RPL') !== false) {
                                    $TipeTransaksi = 'RPL';
                                    $Notes = 'Retur Pemakaian Logistics';
                                    
                                    $NoPoSpk = $NoRef;
                                    
                                    $NoVoucher = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';
                                    $IdSupplier = '*INT*';
                                    
                                    /*
                                    foreach ($RplList as $detailRpl) {
                                        if ($detailRpl['IdReturPemakaianHd'] == $NoRef) {
                                            $IdBarang_mix = $detailRpl['IdBarang'];
                                            $InternalMemo = $detailRpl['KetRetur'];
                                            $NmBarang_mix = getNamaBarang($IdBarang_mix, $BarangList);

                                            $IdBarang = $IdBarang_mix.' - '.$NmBarang_mix;
                                            break;
                                        }
                                    }
                                    */
                                    
                                    if (isset($RplList[$NoRef])) {
                                        $detailRpl    = $RplList[$NoRef];
                                        $IdBarang_mix = $detailRpl['IdBarang'];
                                        $InternalMemo = $detailRpl['KetRetur'];
                                    
                                        // ambil nama barang dari daftar yang sudah ada
                                        $NmBarang_mix = getNamaBarang($IdBarang_mix, $BarangList);
                                    
                                        $IdBarang = $IdBarang_mix . ' - ' . $NmBarang_mix;
                                    }
                                }


                                //========================================================================> 3000
                                //>> SPS 
                                else if (strpos($NoRef, 'SPS') !== false) {
                                    $TipeTransaksi = 'SPS';
                                    $Notes = 'Work Order Subcontractor';
                                    $InternalMemo = '-';
                                    $NoPoSpk = $NoRef;
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = $KetGlDt;

                                    foreach ($SpsList as $detailSps) {
                                        if ($detailSps['NoPoSpk'] == $NoRef) {
                                            $IdSupplier = $detailSps['IdSupplier'];
                                            break;
                                        }
                                    }
                                    
                                    if (isset($SpsList[$NoRef])) {
                                        $IdSupplier = $SpsList[$NoRef];
                                    }
                                    else {
                                        // fallback kalau tidak ditemukan
                                        $IdSupplier = null;
                                    }

                                }


                                //========================================================================> 4000
                                //>> SPU 
                                else if (strpos($NoRef, 'SPU') !== false) {
                                    $TipeTransaksi = 'SPU';
                                    $Notes = 'Work Order Mandoran';
                                    $InternalMemo = '-';
                                    $NoPoSpk = $NoRef;
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = $KetGlDt;

                                    /*
                                    foreach ($SpuList as $detailSpu) {
                                        if ($detailSpu['NoPoSpk'] == $NoRef) {
                                            $IdSupplier = $detailSpu['IdSupplier'];
                                            break;
                                        }
                                    }
                                    */
                                    if (isset($SpuList[$NoRef])) {
                                        $IdSupplier = $SpuList[$NoRef];
                                    } else {
                                        // fallback jika tidak ditemukan
                                        $IdSupplier = null;
                                    }
                                }


                                //========================================================================> 5000
                                //>> GRA Peneriamaan alat
                                else if (strpos($NoRef, 'GRA') !== false) {
                                    $TipeTransaksi = 'GRA';
                                    $Notes = 'Asset/Maintenance Receipt';
                                    $NoVoucher = '-';
                                    $InternalMemo = '-';
                                    $NoSop = '-';

                                    $NoGr = $NoRef;
                                    $IdBarang = '-';
                                    $NoInv = '-';

                                    /*
                                    foreach ($GraList as $detailGra) {
                                        if ($detailGra['IdGrAlatHd'] == $NoRef) {
                                            $IdSupplier = $detailGra['IdSupplier'];
                                            $NoPoSpk = $detailGra['NoPoSpk'];
                                            $IdTransaksiAlatDt  = $detailGra['IdTransaksiAlatDt'];
                                            $KdCoaDetailGraDt  = $detailGra['KdCoaDetailGraDt'];
                                            $IdTransDet = $IdTransaksiAlatDt;

                                            break;
                                        }
                                    }
                                    */
                                    if (isset($GraList[$NoRef])) {
                                        $detailGra = $GraList[$NoRef];
                                    
                                        $IdSupplier         = $detailGra['IdSupplier'];
                                        $NoPoSpk            = $detailGra['NoPoSpk'];
                                        $IdTransaksiAlatDt  = $detailGra['IdTransaksiAlatDt'];
                                        $KdCoaDetailGraDt   = $detailGra['KdCoaDetailGraDt'];
                                        $IdTransDet         = $IdTransaksiAlatDt;
                                    } else {
                                        // fallback jika tidak ditemukan
                                        $IdSupplier         = null;
                                        $NoPoSpk            = '-';
                                        $IdTransaksiAlatDt  = '-';
                                        $KdCoaDetailGraDt   = '-';
                                        $IdTransDet         = '-';
                                    }
                                }

                                //>> SSA
                                else if (strpos($NoRef, 'SSA') !== false) {
                                    $TipeTransaksi = 'SSA';
                                    $Notes = 'SPK Sewa Alat';
                                    $InternalMemo = '-';
                                    $NoPoSpk = $NoRef;
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';

                                    /*
                                    foreach ($SsaList as $detailSsa) {
                                        if ($detailSsa['NoPoSpk'] == $NoRef) {
                                            $IdSupplier = $detailSsa['IdSupplier'];

                                            break;
                                        }
                                    }
                                    */
                                    if (isset($SsaList[$NoRef])) {
                                        $IdSupplier = $SsaList[$NoRef]['IdSupplier'];
                                    }
                                }

                                //>>SMA
                                else if (strpos($NoRef, 'SMA') !== false) {
                                    $TipeTransaksi = 'SMA';
                                    $Notes = 'SPK Service & maintain';
                                    $InternalMemo = '-';
                                    $NoPoSpk = $NoRef;
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = $NoRefDt;

                                    /*
                                    foreach ($SmaList as $detailSma) {
                                        if ($detailSma['NoPoSpk'] == $NoRef) {
                                            $IdSupplier = $detailSma['IdSupplier'];

                                            break;
                                        }
                                    }
                                    */
                                    if (isset($SmaList[$NoRef])) {
                                        $IdSupplier = $SmaList[$NoRef]['IdSupplier'];
                                    }
                                }

                                //>>SBA
                                else if (strpos($NoRef, 'SBA') !== false) {
                                    $TipeTransaksi = 'SBA';
                                    $Notes = 'SPK Beli Alat';
                                    $InternalMemo = '-';
                                    $NoPoSpk = $NoRef;
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = $NoRefDt;

                                    /*
                                    foreach ($SbaList as $detailSba) {
                                        if ($detailSba['NoPoSpk'] == $NoRef) {
                                            $IdSupplier = $detailSba['IdSupplier'];
                                            break;
                                        }
                                    }
                                    */
                                    if (isset($SbaList[$NoRef])) {
                                        $IdSupplier = $SbaList[$NoRef]['IdSupplier'];
                                    }
                                }
                                
                                //>>ADJ -- asset capitalization
                                else if (strpos($NoRef, 'ADJ') !== false) {
                                    $TipeTransaksi = 'ADJ';
                                    $Notes = 'asset capitalization';
                                 
                                    $NoPoSpk = $NoRef;
                                    $InternalMemo = '-';
                                    $NoVoucher = '-';
                                    
                                    $pecah_adj = explode('/',$NoRef);
                                    $IdAsset_Mix = $pecah_adj[2];
                                    $NmAsset_Mix = getNamaAssetHd($IdAsset_Mix,$AssetProjectHdList);
                                    $IdBarang = $IdAsset_Mix.'-'.$NmAsset_Mix;
                                    
                                    $IdSupplier = '*INT*';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';
                                     
                                }
                                
                                //>>AGL --> penyusutan asset  
                                else if (strpos($NoRef, 'AGL') !== false) {
                                    $TipeTransaksi = 'AGL';
                                    $Notes = 'asset Depreciation';
                                    
                                    $NoPoSpk = $NoRef;
                                    $InternalMemo = '-';
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $IdSupplier = '*INT*';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';
                                }
                                
                                //>>MPR --> Material return to supplier
                                else if (strpos($NoRef, 'MPR') !== false) {
                                    $TipeTransaksi = 'MPR';
                                    $Notes = 'Material PO return';
                                    
                                    $NoPoSpk = $NoRef;
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    
                                    
                                   
                                    if (isset($MprList[$NoRef])) {
                                        $NoInv = $MprList[$NoRef]['IdPoHd'];
                                        $InternalMemo = $MprList[$NoRef]['KetPoReturHd'];
                                    }
                                    
                                    if (isset($GrnByPo[$NoInv])) {
                                        $IdSupplier = $GrnByPo[$NoInv]['IdSupplier'];
                                    }
                                    
                                    
                                }
                                
                                //SPR --> spk alat return
                                else if (strpos($NoRef, 'SPR') !== false) {
                                    $TipeTransaksi = 'SPR';
                                    $Notes = 'Spk Alat return';
                                    $NoPoSpk = $NoRef;
                                    
                                    
                                    if (isset($SprList[$NoRef])) {
                                        $NoInv = $SprList[$NoRef]['IdSpkAlatHd'];
                                        $IdSupplier = $SprList[$NoRef]['IdSupplier'];
                                        $InternalMemo = $SprList[$NoRef]['KetAlatReturHd'];
                                    }
                                    
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    
                                    
                                }
                                
                                //PEL --> employee loan
                                else if (strpos($NoRef, 'PEL') !== false) {
                                    $TipeTransaksi = 'PEL';
                                    $Notes = 'Employee Loan';
                                    $NoPoSpk = $NoRef;
                                    
                                    $NoVoucher = '-';
                                    $IdBarang = '-';
                                    $NoGr = '-';
                                    $NoSop = '-';
                                    $NoInv = '-';
                                   
                                
                                
                                    if (isset($PelList[$NoRef])) {
                                       
                                        $IdSupplier = $PelList[$NoRef]['IdEmployee'];
                                        $InternalMemo = $PelList[$NoRef]['TujuanKasbon'];
                                    }
                                
                                }
                                
                                
                                //========================================================================> OTHERS OTH Manual Jurnal
                                else {
                                    $TipeTransaksi = 'OTH';
                                    $Notes = '<quote class="text-danger"check notes</quote>';
                                    $InternalMemo = '<quote class="text-danger">check int memo</quote>';
                                    $NoVoucher = '<quote class="text-danger">check voucher</quote>';
                                    $IdBarang = '<quote class="text-danger">check barnag</quote>';
                                    $NoGr = '<quote class="text-danger">check GR</quote>';
                                    $NoPoSpk = '<quote class="text-danger">check NoPoSpk</quote>';
                                    $NoSop = '<quote class="text-danger">check NoSop</quote>';
                                    
                                }

                                //=====> SUPPLIER
                                $NmSupplier = getNamaSupplier($IdSupplier, $SupplierList, $KasList, $BankList, $EmployeeList, $MandorList, $TipeTransaksi, $CustomerList);


                                if (($Nilai_C > 0 and $Nilai_D == 0) OR ($Nilai_C == 0 and $Nilai_D > 0)) {

                                    // Jika GL belum punya warna, tetapkan warna baru bergantian
                                    if (!isset($warnaGroup[$IdGlHd])) {
                                        $rowColor = ($rowColor === $color1) ? $color2 : $color1;
                                        $warnaGroup[$IdGlHd] = $rowColor;
                                    }
                                
                                    // Ambil warna sesuai GL yang sedang diproses
                                    $warnaSekarang = $warnaGroup[$IdGlHd];
                                    

                                    echo "
                                            <tr style='background-color: {$warnaSekarang};'>
                                                <td>$IdGlHd</td>
                                                <td>" . DateTigaDigit($TglGlHd) . "</td>
                                                <td>$NoRef</td>
                                                <td>$IdProject - $NmProject</td>
                                                <td>$KdCoaDetail - $NmCoaDetail</td>
                                                <td>$Notes</td>
                                                <td>$InternalMemo</td>
                                                <td>$NoPoSpk</td>
                                                <td>$NoVoucher</td>
                                                <td>$IdBarang</td>
                                                <td>$NoGr</td>
                                                <td>$NoSop</td>
                                                <td>$NoInv</td>
                                                <td>$IdSupplier - $NmSupplier</td>
                                                <td class='text-right'>" . number_format($Nilai_D,2) . "</td>
                                                <td class='text-right'>" . number_format($Nilai_C,2) . "</td>
                                            </tr>
                                        ";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- table prop -->
        <script>
            $(function() {
                
                var namaFile = "<?= $NamaFile ?>";
                
                $("#TableProp").DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": false,
                    buttons: [{
                            extend: "copy",
                            className: "btn-xs mr-2"
                        },
                        {
                            extend: "csv",
                            className: "btn-xs mr-2", title: namaFile 
                        },
                        {
                            extend: "excel",
                            className: "btn-xs mr-2", title: namaFile 
                        },
                        {
                            extend: "pdf",
                            className: "btn-xs mr-2", title: namaFile 
                        },
                        {
                            extend: "print",
                            className: "btn-xs mr-2", title: namaFile 
                        }
                    ]
                }).buttons().container().appendTo('#TableProp_wrapper .col-md-6:eq(0)');

                $("#loaderIcon-Broker").hide();
            });
        </script>


        <?php
    }
}
?>
<script>
    $(function() {
        const $btnUp = $('#btn-scroll-up');
        const $btnDown = $('#btn-scroll-down');

        // Scroll ke atas
        $btnUp.on('click', function(e) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: 0
            }, 600, 'swing');
        });

        // Scroll ke bawah
        $btnDown.on('click', function(e) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: $(document).height() - $(window).height()
            }, 600, 'swing');
        });

        // Sembunyikan tombol saat di posisi tertentu (opsional)
        $(window).on('scroll resize load', function() {
            const scrollTop = $(window).scrollTop();
            const scrollBottom = $(document).height() - $(window).height() - scrollTop;

            // tombol atas muncul kalau scroll > 200px
            if (scrollTop > 200) $btnUp.fadeIn(200);
            else $btnUp.fadeOut(200);

            // tombol bawah sembunyi kalau sudah dekat footer
            if (scrollBottom < 200) $btnDown.fadeOut(200);
            else $btnDown.fadeIn(200);
        }).trigger('scroll');
    });
</script>