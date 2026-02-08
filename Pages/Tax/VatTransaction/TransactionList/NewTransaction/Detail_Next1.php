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
include('../../../../../Function/NotifTelegramVuk.php');

header('Content-Type: application/json'); // Memberitahu browser bahwa kita akan mengirimkan response dalam format JSON

// Membaca input JSON dari body request
$inputData = file_get_contents('php://input');

// Mengurai JSON menjadi array PHP
$data = json_decode($inputData, true);

// Periksa apakah penguraian JSON berhasil
if ($data === null) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
    exit;
}


// Ambil data tax dan project
$dataTax = $data['dataTax']; // Data Pph yang tercentang
$dataProject = $data['dataProject']; // Data Project yang tercentang


// Proses dataTax
$IdPphArray = []; // Array kosong untuk menampung data
$TotalCheck = 0;
foreach ($dataTax as $tax) {
    $IdPph = $tax['a_IdPph'];
    $NilaiNext1 = $tax['a_NilaiNext1'];
    $TotalCheck = $TotalCheck + $NilaiNext1;
    $TaxPeriode = $tax['a_TaxPeriode'];

    $Pecah  = explode("-", $TaxPeriode);
    $Bulan = $Pecah[0];
    $Tahun = $Pecah[1];
    $FilterMasa = $Tahun . '-' . $Bulan . '%';

    // Masukkan IdProject ke dalam array $contoh
    $IdPphArray[] = $IdPph;
}

// Proses dataProject
$IdProjectArray = [];
foreach ($dataProject as $project) {
    $IdProject = $project['a_IdProject'];

    $IdProjectArray[] = $IdProject;
}

//Pecah
$IdPhpString = implode(",", $IdPphArray);
$IdProjectString = implode(",", $IdProjectArray);


if ($TotalCheck > 0) {
    if ($TaxPeriode != '') {

?>
        <!------ PAJAK MASUKAN (BUY)------>
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title text-sm">VAT INCOMING</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 3%;">ID</th>
                            <th style="width: 15%;">Vendor</th>
                            <th style="width: 10%;">Tax Id</th>
                            <th style="width: 5%;">Tax Desc</th>
                            <th style="width: 10%;">Tax Invoice</th>
                            <th style="width: 8%;">Tax Date</th>
                            <th style="width: 8%;">Comercial Inv</th>
                            <th style="width: 10%;">Reference</th>
                            <th style="width: 10%;">Op Unit</th>
                            <th class="text-right" style="width: 8%;">Tax Base</th>
                            <th class="text-right" style="width: 8%;">Tax Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $Urut_In = 1;
                        $GtDpp_Total_In = 0; //TOTAL
                        $GtPpn_Total_In = 0; //TOTAL

                        $GtDpp_080_In = 0; //080
                        $GtPpn_080_In = 0; //080

                        $q1 = mysqli_query($koneksi, "SELECT 
                                                            tr_tax_hd.IdTaxHd AS IdTaxHd_In,
                                                            ms_tax.KetTax AS KetTax_In,
                                                            tr_tax_hd.NoDoc AS ComInvNo_In,
                                                            tr_tax_hd.TglFaktur AS TglFaktur_In,
                                                            tr_tax_hd.NoReferensi AS NoRef_In,
                                                            tr_finance_invtagihan.IdSupplier AS IdSupplier_In,
                                                            tr_tax_hd.DppNilaiLain AS Dpp_In,
                                                            tr_tax_hd.Amount AS NilaiTax_In,
                                                            tr_finance_invtagihan.IdProject AS IdProject_In,
                                                            tr_project.NmProject AS NmProject_In,
                                                            tr_tax_hd.NoFaktur AS NoFaktur_In
                                                        FROM
                                                            tr_tax_hd
                                                            JOIN ms_tax 
                                                                ON tr_tax_hd.IdTax = ms_tax.IdTax
                                                            JOIN tr_finance_invtagihan 
                                                                ON tr_tax_hd.NoReferensi = tr_finance_invtagihan.IdTransaksi
                                                            JOIN tr_project 
                                                                ON tr_finance_invtagihan.IdProject = tr_project.IdProject
                                                        WHERE
                                                            tr_tax_hd.TaxAllocate = '$TaxPeriode' AND
                                                            tr_tax_hd.StatusTaxHd = 'b' AND
                                                            tr_tax_hd.IdTax IN ($IdPhpString) AND
                                                            tr_finance_invtagihan.IdProject IN ($IdProjectString) AND
                                                            tr_tax_hd.KeluarMasuk = 'i'
                                                        GROUP BY
                                                            tr_tax_hd.IdTaxHd
                                                        ORDER BY
                                                            tr_tax_hd.TglFaktur;
                                                        ");



                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdTaxHd_In = $data_q1['IdTaxHd_In'];
                            $TglFaktur_In = $data_q1['TglFaktur_In'];

                            $IdSupplier_In = $data_q1['IdSupplier_In'];
                            if (is_numeric($IdSupplier_In)) {
                                //ambil dari table suplier
                                $TaxDoc = 'NPWP';
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    ms_supplier.NmSupplier,
                                                                    ms_supplier.Npwp AS TaxId
                                                                FROM
                                                                    ms_supplier
                                                                WHERE
                                                                    ms_supplier.IdSupplier  = '$IdSupplier_In'
                                                                ");
                            } else {
                                //ambil dari table mandor
                                $TaxDoc = 'NIK';
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    ms_mandor.NmMandor AS NmSupplier,
                                                                    ms_mandor.NoIdPengenal  AS TaxId
                                                                FROM
                                                                    ms_mandor
                                                                WHERE
                                                                    ms_mandor.IdMandor  = '$IdSupplier_In'
                                                                ");
                            }
                            $data_q2 = mysqli_fetch_assoc($q2);
                            $NmSupplier_In = $data_q2['NmSupplier'];
                            $TaxId_In = $data_q2['TaxId'];

                            $NoFaktur_In = $data_q1['NoFaktur_In'];
                            $Dpp_In = $data_q1['Dpp_In'];
                            $NilaiTax_In = $data_q1['NilaiTax_In'];
                            $KetTax_In = $data_q1['KetTax_In'];
                            $ComInvNo_In = $data_q1['ComInvNo_In'];
                            $IdProject_In = $data_q1['IdProject_In'];
                            $NmProject_In = $data_q1['NmProject_In'];
                            $NoRef_In = $data_q1['NoRef_In'];

                            $GtDpp_Total_In = $GtDpp_Total_In + $Dpp_In;
                            $GtPpn_Total_In = $GtPpn_Total_In + $NilaiTax_In;

                            $TigaDigitFp_In = substr($NoFaktur_In, 0, 3);
                            if ($TigaDigitFp_In == '080' OR $TigaDigitFp_In == '081' OR $TigaDigitFp_In == '082' OR $TigaDigitFp_In == '083' OR $TigaDigitFp_In == '084' OR $TigaDigitFp_In == '085' OR $TigaDigitFp_In == '008') {
                                $GtDpp_080_In = $GtDpp_080_In - $Dpp_In;
                                $GtPpn_080_In = $GtPpn_080_In - $NilaiTax_In;
                            }




                        ?>
                            <tr>
                                <td><?php echo $Urut_In; ?></td>
                                <td><?php echo $IdTaxHd_In; ?></td>
                                <td><?php echo $NmSupplier_In; ?></td>
                                <td><?php echo $TaxId_In; ?></td>
                                <td><?php echo $KetTax_In; ?></td>
                                <td>
                                    <?php
                                    if ($TigaDigitFp_In == '080' OR $TigaDigitFp_In == '081' OR $TigaDigitFp_In == '082' OR $TigaDigitFp_In == '083' OR $TigaDigitFp_In == '084' OR $TigaDigitFp_In == '085' OR $TigaDigitFp_In == '008') {
                                        echo $NoFaktur_In;
                                    } else {
                                        echo '<quote class="text-success">' . $NoFaktur_In . '</quote>';
                                    }
                                    ?>
                                </td>
                                <td><?php echo datetoindo($TglFaktur_In); ?></td>

                                <td><?php echo $ComInvNo_In; ?></td>
                                <td><?php echo $NoRef_In; ?></td>
                                <td><?php echo $IdProject_In . ' - ' . $NmProject_In; ?></td>
                                <td class="text-right"><?php echo number_format($Dpp_In); ?></td>
                                <td class="text-right"><?php echo number_format($NilaiTax_In); ?></td>
                            </tr>

                            <input type="number" id="IdTaxHdIn-<?php echo $Urut_In; ?>" name="IdTaxHdIn-<?php echo $Urut_In; ?>" value="<?php echo $IdTaxHd_In; ?>" readonly hidden>
                        <?php
                            $Urut_In++;
                        }

                        $GtDpp_In = $GtDpp_Total_In + $GtDpp_080_In;
                        $GtPpn_In = $GtPpn_Total_In + $GtPpn_080_In;
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="10">VAT INCOMING TOTAL</th>
                            <th class="text-right"><?php echo number_format($GtDpp_Total_In); ?></th>
                            <th class="text-right"><?php echo number_format($GtPpn_Total_In); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <input type="number" id="JumlahData_In" name="JumlahData_In" value="<?php echo $Urut_In - 1; ?>" readonly hidden>


        <!------ PAJAK KELUARAN (SELL) ------>
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title text-sm">VAT OUTGOING</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 3%;">ID</th>
                            <th style="width: 15%;">Vendor</th>
                            <th style="width: 10%;">Tax Id</th>
                            <th style="width: 5%;">Tax Desc</th>
                            <th style="width: 10%;">Tax Invoice</th>
                            <th style="width: 8%;">Tax Date</th>
                            <th style="width: 8%;">Comercial Inv</th>
                            <th style="width: 10%;">Reference</th>
                            <th style="width: 10%;">Op Unit</th>
                            <th class="text-right" style="width: 8%;">Tax Base</th>
                            <th class="text-right" style="width: 8%;">Tax Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $Urut_Out = 1;
                        $GtDpp_Total_Out = 0; //TOTAL
                        $GtPpn_Total_Out = 0; //TOTAL

                        $GtDpp_080_Out = 0; //080
                        $GtPpn_080_Out = 0; //080


                        $q3 = mysqli_query($koneksi, "SELECT 
                                                        tr_tax_hd.IdTaxHd AS IdTaxHd_Out,
                                                        ms_tax.KetTax AS KetTax_Out,
                                                        tr_tax_hd.NoDoc AS ComInvNo_Out,
                                                        tr_tax_hd.TglFaktur AS TglFaktur_Out,
                                                        tr_tax_hd.NoReferensi AS NoRef_Out,
                                                        tr_invoice_inflow.IdCustomer AS IdCustomer_Out,
                                                        tr_tax_hd.DppNilaiLain AS Dpp_Out,
                                                        tr_tax_hd.Amount AS NilaiTax_Out,
                                                        tr_invoice_inflow.IdProject AS IdProject_Out,
                                                        tr_project.NmProject AS NmProject_Out,
                                                        tr_tax_hd.NoFaktur AS NoFaktur_Out
                                                    FROM
                                                        tr_tax_hd
                                                        JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax
                                                        JOIN tr_invoice_inflow ON tr_tax_hd.NoDoc = tr_invoice_inflow.InvNo
                                                        JOIN tr_project ON tr_invoice_inflow.IdProject = tr_project.IdProject
                                                    WHERE
                                                        tr_tax_hd.IdTax = ms_tax.IdTax AND
                                                        tr_tax_hd.TaxAllocate = '$TaxPeriode' AND
                                                        tr_tax_hd.NoDoc = tr_invoice_inflow.InvNo AND
                                                        tr_tax_hd.NoReferensi = tr_invoice_inflow.NoTransaksi AND
                                                        tr_tax_hd.StatusTaxHd = 'b' AND
                                                        tr_tax_hd.IdTax in ($IdPhpString) AND
                                                        tr_invoice_inflow.IdProject in($IdProjectString) AND
                                                        tr_tax_hd.KeluarMasuk = 'o'
                                                    ORDER BY
                                                        tr_tax_hd.TglFaktur
                                                    ");
                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $IdTaxHd_Out = $data_q3['IdTaxHd_Out'];
                            $TglFaktur_Out = $data_q3['TglFaktur_Out'];

                            $IdCustomer_Out = $data_q3['IdCustomer_Out'];

                            //ambil dari table mcustomer
                            $q21 = mysqli_query($koneksi, "SELECT
                                                                    ms_customer.NmCustomer AS NmCustomer,
                                                                    ms_customer.Npwp  AS TaxId
                                                                FROM
                                                                    ms_customer
                                                                WHERE
                                                                    ms_customer.IdCustomer  = '$IdCustomer_Out'
                                                                ");

                            $data_q21 = mysqli_fetch_assoc($q21);
                            $NmCustomer_Out = $data_q21['NmCustomer'];
                            $TaxId_Out = $data_q21['TaxId'];

                            $NoFaktur_Out = $data_q3['NoFaktur_Out'];
                            $Dpp_Out = $data_q3['Dpp_Out'];
                            $NilaiTax_Out = $data_q3['NilaiTax_Out'];
                            $KetTax_Out = $data_q3['KetTax_Out'];
                            $ComInvNo_Out = $data_q3['ComInvNo_Out'];
                            $IdProject_Out = $data_q3['IdProject_Out'];
                            $NmProject_Out = $data_q3['NmProject_Out'];
                            $NoRef_Out = $data_q3['NoRef_Out'];

                            $GtDpp_Total_Out = $GtDpp_Total_Out + $Dpp_Out;
                            $GtPpn_Total_Out = $GtPpn_Total_Out + $NilaiTax_Out;

                            $TigaDigitFp_Out = substr($NoFaktur_Out, 0, 3);
                            if ($TigaDigitFp_Out == '030' OR $TigaDigitFp_Out == '031'  OR $TigaDigitFp_Out == '032'  OR $TigaDigitFp_Out == '033'  OR $TigaDigitFp_Out == '034' OR $TigaDigitFp_Out == '035' OR $TigaDigitFp_Out == '070' OR $TigaDigitFp_Out == '071' OR $TigaDigitFp_Out == '072' OR $TigaDigitFp_Out == '073' OR $TigaDigitFp_Out == '074' OR $TigaDigitFp_Out == '075' OR $TigaDigitFp_Out == '003' OR $TigaDigitFp_Out == '007') {
                                $GtDpp_080_Out = $GtDpp_080_Out - $Dpp_Out;
                                $GtPpn_080_Out = $GtPpn_080_Out - $NilaiTax_Out;
                            }

                        ?>
                            <tr>
                                <td><?php echo $Urut_Out; ?></td>
                                <td><?php echo $IdTaxHd_Out; ?></td>
                                <td><?php echo $NmCustomer_Out; ?></td>
                                <td><?php echo $TaxId_Out; ?></td>
                                <td><?php echo $KetTax_Out; ?></td>
                                <td>
                                    <?php
                                    if ($TigaDigitFp_Out == '030' OR $TigaDigitFp_Out == '031'  OR $TigaDigitFp_Out == '032'  OR $TigaDigitFp_Out == '033'  OR $TigaDigitFp_Out == '034' OR $TigaDigitFp_Out == '035' OR $TigaDigitFp_Out == '070' OR $TigaDigitFp_Out == '071' OR $TigaDigitFp_Out == '072' OR $TigaDigitFp_Out == '073' OR $TigaDigitFp_Out == '074' OR $TigaDigitFp_Out == '075' OR $TigaDigitFp_Out == '003' OR $TigaDigitFp_Out == '007') {
                                        echo '<quote class="text-danger">' . $NoFaktur_Out . '</quote>';
                                    } else {
                                        echo $NoFaktur_Out;
                                    }
                                    ?>
                                </td>
                                <td><?php echo datetoindo($TglFaktur_Out); ?></td>
                                <td><?php echo $ComInvNo_Out; ?></td>
                                <td><?php echo $NoRef_Out; ?></td>
                                <td><?php echo $IdProject_Out . ' - ' . $NmProject_Out; ?></td>
                                <td class="text-right"><?php echo number_format($Dpp_Out); ?></td>
                                <td class="text-right"><?php echo number_format($NilaiTax_Out); ?></td>
                            </tr>

                            <input type="number" id="IdTaxHdOut-<?php echo $Urut_Out; ?>" name="IdTaxHdOut-<?php echo $Urut_Out; ?>" value="<?php echo $IdTaxHd_Out; ?>" readonly hidden>
                        <?php
                            $Urut_Out++;
                        }

                        $GtDpp_Out = $GtDpp_Total_Out + $GtDpp_080_Out;
                        $GtPpn_Out = $GtPpn_Total_Out + $GtPpn_080_Out;
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="10">VAT OUTGOING TOTAL</th>
                            <th class="text-right"><?php echo number_format($GtDpp_Total_Out); ?></th>
                            <th class="text-right"><?php echo number_format($GtPpn_Total_Out); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <input type="number" id="JumlahData_Out" name="JumlahData_Out" value="<?php echo $Urut_Out - 1; ?>" readonly hidden>

        <!------ RESUME ------>
        <?php
        list($bulan, $tahun) = explode('-', $TaxPeriode);
        $TaxPeriodeFix = $tahun . '-' . $bulan;

        $q4 = mysqli_query($koneksi, "
                                    SELECT 
                                        DppAkhirKompensasi,
                                        PpnAkhirKompensasi
                                    FROM 
                                        tr_tax_vat_hd
                                    WHERE 
                                        CONCAT(RIGHT(TaxPeriode, 4), '-', LEFT(TaxPeriode, 2)) < '$TaxPeriodeFix'
                                    ORDER BY 
                                        CONCAT(RIGHT(TaxPeriode, 4), '-', LEFT(TaxPeriode, 2)) DESC
                                ");

        $data_q4 = mysqli_fetch_assoc($q4);
        $PpnAkhirKompensasiCek = $data_q4['PpnAkhirKompensasi'];
        $DppAkhirKompensasiCek = $data_q4['DppAkhirKompensasi'];

        if ($PpnAkhirKompensasiCek == '') {
            $PpnAkhirKompensasi = 0;
            $DppAkhirKompensasi = 0;
        } else {
            $PpnAkhirKompensasi = $PpnAkhirKompensasiCek;
            $DppAkhirKompensasi = $DppAkhirKompensasiCek;
        }

        $SelisihDpp = ($GtDpp_In + $DppAkhirKompensasi) - $GtDpp_Out;
        $SelisihPpn = ($GtPpn_In + $PpnAkhirKompensasi) - $GtPpn_Out;

        //nexr kompensasi
        if ($SelisihPpn <= 0) {
            $DppNextKompensasi = 0;
            $PpnNextKompensasi = 0;
        } else {
            $DppNextKompensasi = $SelisihDpp;
            $PpnNextKompensasi = $SelisihPpn;
        }

        ?>

        <!-- RSUMNE -->
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title text-sm">RESUME</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div style="display: flex; justify-content: space-between;">
                    <!-- PPN MASUK -->
                    <div style="width: 45%;">
                        <h6>VAT INCOMING</h6>
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-right">Tax Base</th>
                                    <th class="text-right">Tax Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Total Transaksi</td>
                                    <td class="text-right"><?php echo number_format($GtDpp_Total_In); ?></td>
                                    <td class="text-right"><?php echo number_format($GtPpn_Total_In); ?></td>
                                </tr>
                                <tr>
                                    <td>Total Transaksi yang dibebaskan dari PPN</td>
                                    <td class="text-right"><?php echo number_format($GtDpp_080_In); ?></td>
                                    <td class="text-right"><?php echo number_format($GtPpn_080_In); ?></td>
                                </tr>
                            </tbody>
                            <tbod>
                                <tr>
                                    <th>PPN Masukan yang dapat diperhitungkan</th>
                                    <td class="text-right"><?php echo number_format($GtDpp_In); ?></td>
                                    <td class="text-right"><?php echo number_format($GtPpn_In); ?></td>
                                </tr>
                            </tbod>
                        </table>
                    </div>


                    <!-- PPN keluaran -->
                    <div style="width: 45%;">
                        <h6>VAT OUTGOING</h6>
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-right">Tax Base</th>
                                    <th class="text-right">Tax Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Total Transaksi</td>
                                    <td class="text-right"><?php echo number_format($GtDpp_Total_Out); ?></td>
                                    <td class="text-right"><?php echo number_format($GtPpn_Total_Out); ?></td>
                                </tr>
                                <tr>
                                    <td>Total Transaksi dipungut oleh pemungut PPN</td>
                                    <td class="text-right"><?php echo number_format($GtDpp_080_Out); ?></td>
                                    <td class="text-right"><?php echo number_format($GtPpn_080_Out); ?></td>
                                </tr>
                            </tbody>
                            <tbod>
                                <tr>
                                    <th>PPN Keluaran yang dapat diperhitungkan</th>
                                    <td class="text-right"><?php echo number_format($GtDpp_Out); ?></td>
                                    <td class="text-right"><?php echo number_format($GtPpn_Out); ?></td>
                                </tr>
                            </tbod>
                        </table>
                    </div>



                </div>

                <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
                    <!-- Resume -->
                    <div style="width: 50%; padding: 10px;" class="border border-warning">
                        <h6>RESUME</h6>
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-right">Tax Base</th>
                                    <th class="text-right">Tax Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Kompensasi</td>
                                    <td class="text-right"><?php echo number_format($DppAkhirKompensasi); ?></td>
                                    <td class="text-right"><?php echo number_format($PpnAkhirKompensasi); ?></td>
                                </tr>
                                <tr>
                                    <td>Incoming VAT</td>
                                    <td class="text-right"><?php echo number_format($GtDpp_In); ?></td>
                                    <td class="text-right"><?php echo number_format($GtPpn_In); ?></td>
                                </tr>

                                <tr>
                                    <td>Outgoing VAT</td>
                                    <td class="text-right"><?php echo number_format($GtDpp_Out); ?></td>
                                    <td class="text-right"><?php echo number_format($GtPpn_Out); ?></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>
                                        <?php
                                        if ($SelisihPpn < 0) {
                                            echo 'PPN YANG HARUS DISETOR ';
                                        } else if ($SelisihPpn > 0) {
                                            echo 'PPN YANG AKAN DIKOMPENSASI KE MASA PAJAK BERIKUTNYA';
                                        } else {
                                            echo 'PPN KELUARAN = PPN MASUKAN';
                                        }
                                        ?>
                                    </th>
                                    <th class="text-right">
                                        <?php
                                        if ($SelisihDpp < 0) {
                                            echo number_format(0 - $SelisihDpp);
                                        } else if ($SelisihDpp > 0) {
                                            echo number_format($SelisihDpp);
                                        } else {
                                            echo number_format($SelisihDpp);
                                        }
                                        ?>
                                    </th>
                                    <th class="text-right">
                                        <?php
                                        if ($SelisihPpn < 0) {
                                            echo number_format(0 - $SelisihPpn);
                                        } else if ($SelisihPpn > 0) {
                                            echo number_format($SelisihPpn);
                                        } else {
                                            echo number_format($SelisihPpn);
                                        }
                                        ?>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <input type="number" id="TotalDpp_In" name="TotalDpp_In" value="<?php echo $GtDpp_In; ?>" readonly hidden> <!-- in out netto -->
        <input type="number" id="TotalPpn_In" name="TotalPpn_In" value="<?php echo $GtPpn_In; ?>" readonly hidden> <!-- in out netto -->

        <input type="number" id="TotalDpp_Out" name="TotalDpp_Out" value="<?php echo $GtDpp_Out; ?>" readonly hidden> <!-- in out netto -->
        <input type="number" id="TotalPpn_Out" name="TotalPpn_Out" value="<?php echo $GtPpn_Out; ?>" readonly hidden> <!-- in out netto -->

        <input type="number" id="SelisihDpp" name="SelisihDpp" value="<?php echo $SelisihDpp; ?>" readonly hidden> <!-- kurang atau lebih bayar -->
        <input type="number" id="SelisihPpn" name="SelisihPpn" value="<?php echo $SelisihPpn; ?>" readonly hidden> <!-- kurang atau lebih bayar -->

        <input type="number" id="DppNextKompensasi" name="DppNextKompensasi" value="<?php echo $DppNextKompensasi; ?>" readonly hidden> <!-- kompensasi / kalo leboh bayar = 0-->
        <input type="number" id="PpnNextKompensasi" name="PpnNextKompensasi" value="<?php echo $PpnNextKompensasi; ?>" readonly hidden> <!-- kompensasi  / kalo leboh bayar = 0 -->

        <input type="number" id="GtDpp_080_In" name="GtDpp_080_In" value="<?php echo 0 - $GtDpp_080_In; ?>" readonly hidden> <!-- IN tidak di perhitungkan -->
        <input type="number" id="GtPpn_080_In" name="GtPpn_080_In" value="<?php echo 0 - $GtPpn_080_In; ?>" readonly hidden> <!-- IN tidak di perhitungkan -->

        <input type="number" id="GtDpp_080_Out" name="GtDpp_080_Out" value="<?php echo 0 - $GtDpp_080_Out; ?>" readonly hidden> <!-- OUT tidak di perhitungkan -->
        <input type="number" id="GtPpn_080_Out" name="GtPpn_080_Out" value="<?php echo 0 - $GtPpn_080_Out; ?>" readonly hidden> <!-- OUT tidak di perhitungkan -->

        <?php
        if ($Urut_In > 1 or $Urut_Out > 0) {
            echo '<div class="row">';
            echo '<div class="col-sm text-right">';
            echo '<input type="submit" name="Save_AddNew" value="Save" class="btn btn-success btn-xs col-sm-2 form-group" onclick="return confirm(`Apakah anda yakin akan Save data ini ?`);" />';
            echo '</div>';
            echo '</div>';
        }
        ?>

<?php
    } else {
        //text periode belum diisi
        echo 'Tax periode belum diisi !';
    }
} else {
    echo 'check salah satu';
}
