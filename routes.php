<?php
/**
 * New Route Handler
 * Uses routes.php array instead of large switch statement
 * This is a cleaner, more maintainable approach
 */

// Load routes configuration
$routes = [
    // DASHBOARD
    'dashboard' => 'dashboard.php',
    
    // DASHBOARD - Telegram Connection
    'a002' => 'Pages/Dashboard/TelegramConnection/index.php',
    
    // UPDATE TOOLS
    'a003' => 'Pages/UpdateTools/index.php',
    
    // TELEGRAM NOTIFICATION
    't000' => 'Pages/Telegram/index.php',
    
    // SEARCH BAR
    't100' => 'Pages/SearchBar/index.php',
    't101' => 'Pages/SearchBar/Shortcut/index.php',
    
    // MY TASK / TODO LIST
    'f001' => 'Pages/ToDoList/index.php',
    
    // ========== MASTER DATA ==========
    
    // USER
    'a000' => 'Pages/MasterData/MasterUser/UserLogin/index.php',
    'a001' => 'Pages/MasterData/MasterUser/UserAccess/index.php',
    'a004' => 'Pages/MasterData/MasterUser/UserTeam/index.php',
    'a005' => 'Pages/MasterData/MasterUser/MasterDivision/index.php',
    
    // PROJECT
    'b000' => 'Pages/MasterData/MasterProject/ChartOfAccount/index.php',
    'b100' => 'Pages/MasterData/MasterProject/TypeOfDocumentations/index.php',
    'b200' => 'Pages/MasterData/MasterProject/MasterPreliminaries/index.php',
    'b300' => 'Pages/MasterData/MasterProject/LegalTermCondition/index.php',
    
    // INVENTORY
    'd000' => 'Pages/MasterData/MasterInventory/MasterBarang/index.php',
    'e000' => 'Pages/MasterData/MasterInventory/MasterMerek/index.php',
    'e100' => 'Pages/MasterData/MasterInventory/MasterVendors/index.php',
    
    // UPAH (Wages)
    'g100' => 'Pages/MasterData/Project/Upah/MasterTukang/index.php',
    
    // ALAT (Tools/Equipment)
    'g101' => 'Pages/MasterData/Project/Alat/index.php',
    
    // ACCOUNTING
    'm001' => 'Pages/MasterData/MasterAccounting/MasterCoa/index.php',
    
    // FINANCE
    'n001' => 'Pages/MasterData/Finance/Customers/index.php',
    'n002' => 'Pages/MasterData/Finance/Cash/index.php',
    'n003' => 'Pages/MasterData/Finance/Bank/index.php',
    
    // APP INFO
    'z000' => 'Pages/AppInfo/index.php',
    
    // ========== PROJECT SIDE ==========
    
    // PROJECT LIST
    'c000' => 'Pages/Project/ProjectList/index.php',
    'c001' => 'Pages/Project/ProjectList/ProjectDetail/index.php',
    
    // PROJECT PROPERTIES
    'c100' => 'Pages/Project/ProjectProperties/ProjectDocumentations/index.php',
    'c101' => 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/index.php',
    'c102' => 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/index.php',
    'c103' => 'Pages/Project/ProjectProperties/Scheduling/index.php',
    'c104' => 'Pages/Project/ProjectProperties/Scheduling/Setup/index.php',
    
    // BUDGETING / RAP
    'c110' => 'Pages/Project/ProjectRap/RapList/index.php',
    'c111' => 'Pages/Project/ProjectRap/RapList/RapDetail/index.php',
    'c120' => 'Pages/Project/ProjectRap/RapKonversi/index.php',
    
    // PRELIMINARIES
    'c232' => 'Pages/Project/ProjectPurchaseOrder/Preliminaries/index.php',
    'c233' => 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/index.php',
    'c234' => 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/index.php',
    'c235' => 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/RevisiHarian/RevisiHarian.php',
    
    // MATERIAL (2000)
    'J000' => 'Pages/Project/ProjectPurchaseOrder/Material/index.php',
    'J001' => 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/index.php',
    'J101' => 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/index.php',
    'J201' => 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/index.php',
    'J202' => 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/PoReturn/ViewSetup/index.php',
    'J301' => 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/index.php',
    'J302' => 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/RevisiHarian/RevisiHarian.php',
    'J401' => 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/Finance/index.php',
    
    // SUBCONTRACTOR (3000)
    's001' => 'Pages/Project/ProjectPurchaseOrder/Subcontractor/index.php',
    's101' => 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/index.php',
    's201' => 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/index.php',
    's301' => 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/index.php',
    's401' => 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/index.php',
    'c279' => 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/OpnameSpk/Report/index.php',
    
    // MANDOR BORONG (4000)
    'c258' => 'Pages/Project/ProjectPurchaseOrder/MandorBorong/index.php',
    'c259' => 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/index.php',
    'c252' => 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/index.php',
    'c268' => 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/index.php',
    'c266' => 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/index.php',
    'c257' => 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/index.php',
    'c400' => 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/NewOpname/index.php',
    
    // PAYROLL (6000)
    'a100' => 'Pages/Payroll/index.php',
    'a101' => 'Pages/Payroll/PayrollPerProject/index.php',
    'a102' => 'Pages/Payroll/PayrollPerProject/MasterData/index.php',
    'a103' => 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/index.php',
    'a104' => 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/index.php',
    'a300' => 'Pages/Payroll/PayrollPerProject/SelfRegistration/indexUtama.php',
    
    // PAYROLL TRANSACTION
    'a200' => 'Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/index.php',
    'a220' => 'Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/Transaction/DetailTransaksi/index.php',
    'a210' => 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/index.php',
    
    // PAYROLL MANAGEMENT
    'a400' => 'Pages/Payroll/PayrollPerProject/PayrollManagement/index.php',
    'a430' => 'Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/DetailTransaksi/index.php',
    'a440' => 'Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/index.php',
    
    // ATTENDANCE
    'a500' => 'Pages/Payroll/PayrollPerProject/Attendance/index.php',
    
    // ADJUSTMENT
    'a600' => 'Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/index.php',
    'a610' => 'Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/index.php',
    
    // LOAN MANAGEMENT
    'a700' => 'Pages/Payroll/PayrollPerProject/LoanManagement/index.php',
    'a710' => 'Pages/Payroll/PayrollPerProject/LoanManagement/DetailLoan/index.php',
    
    // ALAT (NEW) (6000)
    'c301' => 'Pages/Project/ProjectPurchaseOrder/Alat/index.php',
    'c302' => 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/index.php',
    'c292' => 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Setup/index.php',
    'c293' => 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Monitoring/index.php',
    'c299' => 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Setup/index.php',
    'C287' => 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/index.php',
    'c291' => 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoBeliAlat/Setup/index.php',
    'c297' => 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoBeliAlat/Monitoring/index.php',
    
    // PROJECT SIDE (GABUNGAN)
    'c200' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/index.php',
    'c230' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Prelim/Report/index.php',
    'c231' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Prelim/index.php',
    'C286' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Alat/index.php',
    'c298' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Alat/ProjectMonitoring/index.php',
    'C205' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Material/index.php',
    
    // UPAH (Project Side)
    'c251' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/DetailUpah/index.php',
    'c253' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/DetailUpah/Form_PostSpk.php',
    'c254' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/DetailUpah/Form_ApproveSpk.php',
    'c255' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/DetailUpah/ReportSpkUpah/index.php',
    'c256' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/DetailUpah/ReportSpkUpah/PrintSpk.php',
    'c257' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/Opname/index.php',
    
    // SUBCONTRACTOR (Project Side)
    'c280' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Subcontractor/Opname/index.php',
    
    // ALAT (Project Side)
    'C285' => 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Alat/index.php',
    
    // HEAD OFFICE SIDE - PRELIMINARIES
    'c240' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Preliminaries/index.php',
    'c244' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Preliminaries/DetailPrelim/Monitoring/index.php',
    'c241' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Preliminaries/DetailPrelim/index.php',
    'c242' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Preliminaries/DetailPrelim/StartPrelim/index.php',
    'c243' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Preliminaries/DetailPrelim/StartPrelim/SaveSubmitReim.php',
    
    // HEAD OFFICE SIDE - MATERIALS
    'c210' => 'Pages/Project/ProjectPurchaseOrder/HoSide/index.php',
    'c211' => 'Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/index.php',
    'c212' => 'Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/CreateNewPo/index.php',
    'c213' => 'Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/Report/index.php',
    'c214' => 'Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/Report/PoReport-print.php',
    'c215' => 'Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/Monitoring/index.php',
    
    // HEAD OFFICE SIDE - UPAH
    'c260' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/index.php',
    'c261' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/index.php',
    'c262' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/SuratPerintahKerja/DetailPekerjaanUpah/index.php',
    'c264' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/Form_ApproveSpk.php',
    'c265' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/ReportSpkUpah/index.php',
    'c267' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/ReportOpname/PrintOut.php',
    
    // HEAD OFFICE SIDE - SUBCONTRACTOR
    'c270' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/index.php',
    'c271' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/index.php',
    'c272' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/index.php',
    'c273' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/DraftSpk/FormPostingDraft.php',
    'c274' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/DraftSpk/FormApproveDraft.php',
    'c275' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/DraftSpk/Report/index.php',
    'c276' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/DraftSpk/KomparasiHarga/index.php',
    'c277' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/FinalSpk/Perhitungan/index.php',
    'c278' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Report/index.php',
    'c282' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Setup/index.php',
    'c281' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Monitoring/index.php',
    
    // HEAD OFFICE SIDE - ALAT
    'c290' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Alat/index.php',
    'c300' => 'Pages/Project/ProjectPurchaseOrder/HoSide/Alat/AlatPerProject/indexPerProject.php',
    
    // LOGISTICS
    'c226' => 'Pages/Project/ProjectLogistik/index.php',
    'c225' => 'Pages/Project/ProjectLogistik/LogistikPerProject/index.php',
    'c221' => 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanMaterial/AddNew.php',
    'c227' => 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanMaterial/EditNew.php',
    'c228' => 'Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/AddNumbers.php',
    'c222' => 'Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/AddNewOut.php',
    'c220' => 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/AddNumbers.php',
    'c239' => 'Pages/Project/ProjectLogistik/LogistikPerProject/ReturPemakaian/AddNumbers.php',
    'c229' => 'Pages/Project/ProjectLogistik/LogistikPerProject/ReturPemakaian/AddNewRetur.php',
    'c224' => 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/index.php',
    'c303' => 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanAlat/AddNumbers.php',
    'c320' => 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanAlat/AddNew.php',
    'c223' => 'Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/DetailPersediaan/index.php',
    'c236' => 'Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/DetailPersediaan/index.php',
    
    // PROGRESS
    'c310' => 'Pages/Project/ProjectProgress/Work/index.php',
    'c311' => 'Pages/Project/ProjectProgress/Work/WorkPerProject/index.php',
    'c312' => 'Pages/Project/ProjectProgress/Work/WorkPerProject/Pengajuan/SetupPengajuan/index.php',
    'c313' => 'Pages/Project/ProjectProgress/Work/WorkPerProject/PengajuanKeOwner/SetupPengajuanKeOwner/ReportPengajuanOwner/index.php',
    'c314' => 'Pages/Project/ProjectProgress/Work/WorkPerProject/PengajuanKeOwner/SetupPengajuanKeOwner/index.php',
    'c315' => 'Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/index.php',
    'c316' => 'Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/ReportRealisasi/index.php',
    
    // ========== FINANCE ==========
    
    // DASHBOARD
    'd200' => 'Pages/Finance/index.php',
    
    // CASH BANK
    'd230' => 'Pages/Finance/CashBank/index.php',
    'd231' => 'Pages/Finance/CashBank/AddNewDoc.php',
    'd232' => 'Pages/Finance/CashBank/Outflow/AddNewOutflow.php',
    'd233' => 'Pages/Finance/CashBank/Inflow/AddNewInflow.php',
    'd234' => 'Pages/Finance/CashBank/InternalFlow/AddNoTransfer.php',
    'd235' => 'Pages/Finance/CashBank/InternalFlow/NewTransferIndex.php',
    
    // MANUAL BILLS
    'd240' => 'Pages/Finance/ManualBills/index.php',
    'd241' => 'Pages/Finance/ManualBills/List/DetailTransaksi/index.php',
    
    // SALES INVOICE
    'd250' => 'Pages/Finance/SalesInvoice/index.php',
    'd251' => 'Pages/Finance/SalesInvoice/NewInv/AddNumbers.php',
    'd252' => 'Pages/Finance/SalesInvoice/NewInv/NewInvoice.php',
    
    // BANK REKON
    'd253' => 'Pages/Finance/BankRekon/index.php',
    'd254' => 'Pages/Finance/BankRekon/NewRecon/AddNewRecon.php',
    
    // DP REKON
    'd255' => 'Pages/Finance/DpRekon/index.php',
    
    // DEPOSITS
    'd256' => 'Pages/Finance/Deposits/index.php',
    
    // PEMBAYARAN
    'd100' => 'Pages/Finance/Pembayaran/InvoiceMatching/index.php',
    'd101' => 'Pages/Finance/Pembayaran/InvoiceMatching/StartMatching/index.php',
    'd102' => 'Pages/Finance/Pembayaran/InvoiceMatching/StartMatching/StartMatching_2.php',
    'd103' => 'Pages/Finance/Pembayaran/InvoiceMatching/StartMatching/StartMatching_4.php',
    
    // INVOICING
    'd110' => 'Pages/Finance/Invoicing/Project/index.php',
    'd111' => 'Pages/Finance/Invoicing/Project/InvPerProject/index.php',
    
    // CASH BANK TASK (Legacy)
    'd120' => 'Pages/Finance/CashBankTask/index.php',
    'd121' => 'Pages/Finance/CashBankTask/Bank/index.php',
    'd122' => 'Pages/Finance/CashBankTask/Bank/Manual/index.php',
    
    // ========== ACCOUNTING ==========
    'k000' => 'Pages/Accounting/index.php',
    'k100' => 'Pages/Accounting/ManualJournal/index.php',
    'k101' => 'Pages/Accounting/ManualJournal/AddNumbers.php',
    'k102' => 'Pages/Accounting/ManualJournal/AddNewJournal.php',
    'k200' => 'Pages/Accounting/Assets/index.php',
    'k300' => 'Pages/Accounting/Setting/index.php',
    'k210' => 'Pages/Accounting/AssetDisposal/index.php',
    'k211' => 'Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/index.php',
    
    // ========== TAX ==========
    'f000' => 'Pages/Tax/index.php',
    'f100' => 'Pages/Tax/VatIncoming/index.php',
    'f200' => 'Pages/Tax/VatOutgoing/index.php',
    'f300' => 'Pages/Tax/PphMix/index.php',
    'f301' => 'Pages/Tax/PphMix/Transaksi/NewTransaction/AddNumbers.php',
    'f302' => 'Pages/Tax/PphMix/Transaksi/NewTransaction/AddNew.php',
    'f303' => 'Pages/Tax/PphMix/Transaksi/NewTransaction/FilterIndex.php',
    'f400' => 'Pages/Tax/VatTransaction/index.php',
    'f401' => 'Pages/Tax/VatTransaction/TransactionList/NewTransaction/AddNumber.php',
    'f402' => 'Pages/Tax/VatTransaction/TransactionList/NewTransaction/AddNew.php',
    
    // ========== ASSET MANAGEMENT ==========
    'h200' => 'Pages/AssetManagement/index.php',
    'h000' => 'Pages/AssetManagement/Dashboard/index.php',
    'h001' => 'Pages/AssetManagement/AssetPerProject/index.php',
    'h002' => 'Pages/AssetManagement/AssetPerProject/DetailAsset/index.php',
    'h100' => 'Pages/AssetManagement/OnSiteRequest/index.php',
    'h103' => 'Pages/AssetManagement/OnSiteRequest/NewRequest/indexUtama.php',
    'h101' => 'Pages/AssetManagement/OnSiteRequest/NewRequest/index.php',
    'h102' => 'Pages/AssetManagement/OnSiteRequest/ProsesRequest/index.php',
    
    // ========== REPORTS ==========
    
    // INVENTORY
    'r110' => 'Pages/Report/1000/DailyTransaction/index.php',
    'r101' => 'Pages/Report/Inventory/StockcardDetail/index.php',
    'r102' => 'Pages/Report/Inventory/StockcardPosisi/index.php',
    'r103' => 'Pages/Report/Inventory/StockCardPeriodik/index.php',
    'r105' => 'Pages/Report/Inventory/StockcardPosisiBatch/index.php',
    'r106' => 'Pages/Report/Inventory/StockcardBatch/index.php',
    'r107' => 'Pages/Report/Inventory/StockcardBatchPeriodik/index.php',
    'r108' => 'Pages/Report/Logistik/RecAndIsu/RecAndIssued.php',
    
    // PROJECT
    'p000' => 'Pages/Project/Dashboard/index.php',
    'p100' => 'Pages/Project/Dashboard/Rap/1000/DetailAcwp1000.php',
    'p200' => 'Pages/Project/Dashboard/Rap/2000/DetailAcwp2000.php',
    'p300' => 'Pages/Project/Dashboard/Rap/3000/DetailAcwp3000.php',
    'r201' => 'Pages/Report/Project/PaymentProgress/index.php',
    'r211' => 'Pages/Report/Project/PoAndSpk/index.php',
    'r216' => 'Pages/Report/Project/BudgetingNew/index.php',
    'r212' => 'Pages/Report/Project/Budgeting/index.php',
    'r213' => 'Pages/Report/Project/BudgetingDetail/index.php',
    
    // ACCOUNTING
    'r301' => 'Pages/Report/Accounting/JurnalReport.php',
    'r305' => 'Pages/Report/Accounting/JournalItems/index.php',
    'r302' => 'Pages/Report/Accounting/GeneralLedger/GeneralLedger.php',
    'r303' => 'Pages/Report/Accounting/TrialBalance/index.php',
    'r304' => 'Pages/Report/Accounting/ProfitAndLoss/index.php',
    
    // LOGISTICS
    'r401' => 'Pages/Report/Logistik/RecAndIssued.php',
    
    // FINANCE
    'r502' => 'Pages/Report/Finance/CashBank/index.php',
    'r503' => 'Pages/Report/Finance/Ap/ApAging.php',
    'r504' => 'Pages/Report/Finance/Ar/ArAging.php',
    'r506' => 'Pages/Report/Finance/Sales/index.php',
    'r507' => 'Pages/Report/Finance/Purchase/index.php',
    
    // PAYROLL
    'r601' => 'Pages/Report/Payroll/index.php',
    'r602' => 'Pages/Report/Payroll/AttendanceList/index.php',
    
    // TAX
    'r701' => 'Pages/Report/Tax/Wht/index.php',
];


$pg = isset($_GET['page']) ? $_GET['page'] : '';


// Check if route exists
if (isset($routes[$pg])) {
    $filePath = $routes[$pg];
    
    // Check if file exists
    if (file_exists($filePath)) {
        include($filePath);
    } else {
        die("File untuk halaman '$pg' tidak tersedia: $filePath");
    }
} else {
    // Route not found - you can handle this however you want
    // Option 1: Show 404 page
    // Option 2: Redirect to dashboard
    // Option 3: Show error message
    
    if (!empty($pg)) {
        die("Halaman '$pg' tidak ditemukan.");
    } else {
        // No page specified, redirect to dashboard or show default
        if (file_exists('dashboard.php')) {
            include('dashboard.php');
        } else {
            die("Halaman tidak ditemukan.");
        }
    }
}

